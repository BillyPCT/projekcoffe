<?php

namespace App\Http\Controllers;
 
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
 
class ReservationController extends Controller
{
    public function create()
    {
        $cafes = \App\Models\Cafe::with('menus')->get();
        return view('reservations.create', compact('cafes'));
    }
 
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cafe_id'          => 'required|exists:cafes,id',
            'reservation_date' => 'required|date|after:today',
            'reservation_time' => 'required',
            'guests'           => 'required|integer|min:1|max:50',
            'selected_menus'   => 'nullable',
            'notes'            => 'nullable|string|max:500',
            'payment_proof'    => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);
 
        // Upload payment proof
        if ($request->hasFile('payment_proof')) {
            $validated['payment_proof'] = $request->file('payment_proof')
                ->store('payments', 'public');
        }
 
        // Parse selected_menus — now stored as [{id, name, price, qty}]
        $rawMenus = $request->input('selected_menus');
        if (!empty($rawMenus)) {
            // Input from hidden field is already JSON string like:
            // [{"id":1,"name":"Kopi Susu","price":25000,"qty":2}, ...]
            if (is_string($rawMenus)) {
                $decoded = json_decode($rawMenus, true);
                // Sanitize: only keep known keys
                $cleanMenus = collect($decoded)->map(fn($m) => [
                    'id'    => (int) ($m['id']    ?? 0),
                    'name'  => (string) ($m['name']  ?? ''),
                    'price' => (int) ($m['price'] ?? 0),
                    'qty'   => max(1, (int) ($m['qty']   ?? 1)),
                ])->filter(fn($m) => $m['id'] > 0)->values()->all();
 
                $validated['selected_menus'] = json_encode($cleanMenus);
            } else {
                $validated['selected_menus'] = json_encode([]);
            }
        } else {
            $validated['selected_menus'] = json_encode([]);
        }
 
        Reservation::create([
            'user_id'          => auth()->id(),
            'cafe_id'          => $validated['cafe_id'],
            'reservation_date' => $validated['reservation_date'],
            'reservation_time' => $validated['reservation_time'],
            'guests'           => $validated['guests'],
            'selected_menus'   => $validated['selected_menus'],
            'notes'            => $validated['notes'] ?? null,
            'payment_proof'    => $validated['payment_proof'],
            'status'           => 'pending',
        ]);
 
        return redirect()->route('reservations.index')
            ->with('success', 'Reservasi berhasil dikirim! Kami akan mengkonfirmasi dalam 1×24 jam.');
    }
 
    public function index()
    {
        $reservations = Reservation::with(['cafe'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();
 
        return view('reservations.index', compact('reservations'));
    }


    public function rate(Request $request, Reservation $reservation)
{
    // 🔒 Pastikan hanya user pemilik
    if ($reservation->user_id !== auth()->id()) {
        abort(403);
    }

    // 🔒 Hanya bisa jika status selesai
    if ($reservation->status !== 'completed') {
        return back()->with('error', 'Reservasi belum selesai.');
    }

    $validated = $request->validate([
        'rating' => 'required|integer|min:1|max:5',
        'rating_note' => 'nullable|string|max:500'
    ]);

    $reservation->update([
        'rating' => $validated['rating'],
        'rating_note' => $validated['rating_note'],
        'rated_at' => now()
    ]);

    return back()->with('success', 'Rating berhasil disimpan!');
}
}
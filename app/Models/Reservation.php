<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
 protected $fillable = [
    'user_id',
    'cafe_id',
    'reservation_date',
    'reservation_time',
    'guests',
    'notes',
    'payment_proof',
    'status',
    'selected_menus',   // JSON array of {id, name, price, qty}
    'rating',           // ✅ BARU
    'rating_note',      // ✅ BARU
    'rated_at',         // ✅ BARU
];
 
protected $casts = [
    'reservation_date' => 'date',
    'rated_at'         => 'datetime',
];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function cafe(): BelongsTo
    {
        return $this->belongsTo(Cafe::class);
    }


    public function getMenuTotalAttribute(): int
{
    $menus = json_decode($this->selected_menus ?? '[]', true);
    return collect($menus)->sum(fn($m) => ($m['price'] ?? 0) * ($m['qty'] ?? 1));
}
 
// Accessor untuk mendapatkan daftar menu sebagai Collection
public function getMenuListAttribute(): \Illuminate\Support\Collection
{
    return collect(json_decode($this->selected_menus ?? '[]', true));
}
}
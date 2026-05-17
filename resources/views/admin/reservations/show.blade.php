{{-- resources/views/admin/reservations/show.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Detail Reservasi #{{ $reservation->id }} - Admin PLANOVA</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --white:      #ffffff; --off: #f9f9f7; --surface: #f3f4f0;
            --border:     #e4e5e0; --ink: #1a1a18; --ink2: #4a4a46; --ink3: #9a9a94;
            --green:      #2d7a2d; --green-l: #3d9e3d; --green-bg: #edf7ed;
            --green-bgd:  #d4edce; --green-bdr: #b0d8b0;
            --red-bg:     #fdf2f2; --red-bdr: #f5c2c2; --red-text: #b52a2a;
            --amber-bg:   #fffbf0; --amber-bdr: #f0d990; --amber-text: #8a6800;
            --gold:       #f0b429; --gold-bg: #fffbf0; --gold-bdr: #f0d990;
            --blue-bg:    #eff6ff; --blue-bdr: #bfdbfe; --blue-text: #1d4ed8;
            --radius-sm:  8px; --radius: 12px; --radius-lg: 18px; --radius-xl: 24px;
            --shadow-xs:  0 1px 3px rgba(0,0,0,0.06); --shadow-sm: 0 2px 8px rgba(0,0,0,0.06);
            --shadow-md:  0 8px 24px rgba(0,0,0,0.07); --shadow-lg: 0 20px 60px rgba(0,0,0,0.08);
        }

        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Outfit',sans-serif; background:var(--off); color:var(--ink); min-height:100vh; line-height:1.65; }

        body::before {
            content:''; position:fixed; inset:0;
            background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.02'/%3E%3C/svg%3E");
            pointer-events:none; z-index:0;
        }

        /* ── TOPBAR ── */
        .topbar {
            position:sticky; top:0; z-index:200;
            background:rgba(255,255,255,0.9); backdrop-filter:blur(20px);
            border-bottom:1px solid var(--border);
            padding:0 36px; height:64px;
            display:flex; align-items:center; justify-content:space-between; gap:16px;
        }
        .topbar-left { display:flex; align-items:center; gap:8px; }
        .nav-back {
            display:flex; align-items:center; gap:7px; padding:8px 14px;
            background:var(--white); border:1px solid var(--border); border-radius:var(--radius-sm);
            color:var(--ink2); font-size:13px; font-weight:500; text-decoration:none;
            transition:all 0.2s; box-shadow:var(--shadow-xs);
        }
        .nav-back:hover { border-color:var(--green-bdr); color:var(--green); background:var(--green-bg); }
        .topbar-brand { font-family:'Playfair Display',serif; font-size:20px; font-weight:700; letter-spacing:1px; text-decoration:none; }
        .topbar-brand .brand-ink { color:var(--ink); }
        .topbar-brand .brand-green { color:var(--green); }
        .admin-badge {
            padding:4px 10px; background:var(--green-bg); border:1px solid var(--green-bdr);
            border-radius:20px; font-size:11px; font-weight:600; color:var(--green);
            letter-spacing:1px; text-transform:uppercase; margin-left:10px;
        }

        /* ── LAYOUT ── */
        .page-wrap { position:relative; z-index:1; max-width:1000px; margin:0 auto; padding:48px 24px 80px; }
        .page-grid { display:grid; grid-template-columns:1fr 360px; gap:24px; }

        /* ── CARDS ── */
        .card {
            background:var(--white); border:1px solid var(--border);
            border-radius:var(--radius-xl); overflow:hidden;
            box-shadow:var(--shadow-md); margin-bottom:20px;
        }
        .card-head {
            padding:20px 26px; border-bottom:1px solid var(--border);
            display:flex; align-items:center; gap:10px;
            background:linear-gradient(to right, var(--green-bg), var(--white));
        }
        .card-head-icon {
            width:36px; height:36px; border-radius:10px;
            background:var(--green-bgd); display:flex; align-items:center; justify-content:center;
            color:var(--green); font-size:15px; flex-shrink:0;
        }
        .card-head-title { font-family:'Playfair Display',serif; font-size:15px; font-weight:600; color:var(--ink); }
        .card-body { padding:24px 26px; }

        /* ── PAGE HEADER ── */
        .page-header { margin-bottom:28px; }
        .page-header-top { display:flex; align-items:flex-start; justify-content:space-between; gap:16px; flex-wrap:wrap; }
        .page-title { font-family:'Playfair Display',serif; font-size:28px; font-weight:700; color:var(--ink); }
        .page-title span { color:var(--green); }
        .page-subtitle { font-size:13.5px; color:var(--ink3); margin-top:6px; }

        /* ── STATUS BADGE ── */
        .status-badge {
            display:inline-flex; align-items:center; gap:6px;
            padding:7px 16px; border-radius:20px; font-size:12px; font-weight:600;
            letter-spacing:0.5px; text-transform:uppercase; border:1px solid; flex-shrink:0;
        }
        .status-badge.pending   { background:var(--amber-bg); border-color:var(--amber-bdr); color:var(--amber-text); }
        .status-badge.confirmed { background:var(--blue-bg);  border-color:var(--blue-bdr);  color:var(--blue-text); }
        .status-badge.completed { background:var(--green-bg); border-color:var(--green-bdr); color:var(--green); }
        .status-badge.cancelled { background:var(--red-bg);   border-color:var(--red-bdr);   color:var(--red-text); }
        .status-badge.approved  { background:var(--green-bg); border-color:var(--green-bdr); color:var(--green); }
        .status-badge.rejected  { background:var(--red-bg);   border-color:var(--red-bdr);   color:var(--red-text); }

        /* ── INFO ROWS ── */
        .info-grid { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
        .info-item-label { font-size:11.5px; font-weight:600; color:var(--ink3); text-transform:uppercase; letter-spacing:0.8px; margin-bottom:4px; }
        .info-item-value { font-size:14.5px; font-weight:500; color:var(--ink); }

        .divider { height:1px; background:var(--border); margin:20px 0; }

        /* ── MENU LIST ── */
        .menu-order-list { display:flex; flex-direction:column; gap:10px; }
        .menu-order-item {
            display:flex; align-items:center; justify-content:space-between; gap:12px;
            padding:12px 14px; background:var(--surface); border:1px solid var(--border);
            border-radius:var(--radius); font-size:13.5px;
        }
        .menu-order-name { font-weight:500; color:var(--ink); flex:1; }
        .menu-order-qty  { color:var(--ink3); font-size:12.5px; flex-shrink:0; }
        .menu-order-sub  { font-weight:600; color:var(--green); flex-shrink:0; }
        .menu-order-total {
            display:flex; align-items:center; justify-content:space-between;
            padding:12px 16px; background:var(--green); border-radius:var(--radius);
            color:var(--white); font-weight:600; font-size:14px; margin-top:12px;
        }
        .menu-order-total-amt { font-family:'Playfair Display',serif; font-size:20px; font-weight:700; }

        .no-menu { text-align:center; padding:20px; color:var(--ink3); font-size:13px; }
        .no-menu i { font-size:22px; display:block; margin-bottom:6px; color:var(--border); }

        /* ── PAYMENT PROOF ── */
        .proof-img {
            width:100%; border-radius:var(--radius); border:1px solid var(--border);
            object-fit:cover; max-height:220px; cursor:pointer;
            transition:transform 0.2s;
        }
        .proof-img:hover { transform:scale(1.02); }

        /* ════ RATING DISPLAY (Admin - Read Only) ════ */
        .rating-section {
            background:var(--white);
            border:1px solid var(--border);
            border-radius:var(--radius-xl);
            overflow:hidden;
            margin-bottom:20px;
            box-shadow:var(--shadow-md);
        }

        .rating-section-head {
            padding:20px 24px;
            border-bottom:1px solid var(--gold-bdr);
            display:flex; align-items:center; gap:12px;
            background:linear-gradient(135deg, #fffbf0 0%, #fff9e6 60%, var(--white) 100%);
        }
        .rating-head-icon {
            width:40px; height:40px; border-radius:11px;
            background:linear-gradient(135deg,#f0b429,#f59f0b);
            display:flex; align-items:center; justify-content:center;
            color:#fff; font-size:17px; flex-shrink:0;
            box-shadow:0 4px 12px rgba(240,180,41,0.3);
        }
        .rating-head-title { font-family:'Playfair Display',serif; font-size:15px; font-weight:700; color:var(--ink); }
        .rating-head-sub   { font-size:12px; color:var(--ink3); margin-top:2px; }

        .rating-body { padding:24px; }

        /* Bintang display */
        .stars-row {
            display:flex; align-items:center; gap:5px;
            margin-bottom:14px;
        }
        .star-i {
            font-size:28px;
            transition:transform 0.15s;
        }
        .star-i.filled { color:var(--gold); }
        .star-i.empty  { color:#e2e8f0; }
        .star-i.filled:hover { transform:scale(1.15); }

        .rating-score-row {
            display:flex; align-items:baseline; gap:8px;
            margin-bottom:6px;
        }
        .rating-score-big {
            font-family:'Playfair Display',serif;
            font-size:48px; font-weight:700; color:var(--ink); line-height:1;
        }
        .rating-score-max {
            font-size:16px; color:var(--ink3); font-weight:400;
        }
        .rating-label-pill {
            display:inline-flex; align-items:center; gap:5px;
            padding:4px 12px; border-radius:20px;
            background:var(--gold-bg); border:1px solid var(--gold-bdr);
            font-size:12px; font-weight:600; color:var(--amber-text);
            margin-bottom:16px;
        }
        .rating-date {
            font-size:12px; color:var(--ink3);
            display:flex; align-items:center; gap:5px;
            margin-bottom:16px;
        }

        /* Note */
        .rating-note-box {
            padding:16px 18px;
            background:var(--gold-bg);
            border:1px solid var(--gold-bdr);
            border-left:4px solid var(--gold);
            border-radius:0 var(--radius) var(--radius) 0;
            font-size:13.5px; color:var(--ink2); line-height:1.7;
            font-style:italic; position:relative;
        }
        .rating-note-box::before {
            content:'\201C';
            font-family:'Playfair Display',serif;
            font-size:40px; color:var(--gold); opacity:0.4;
            position:absolute; top:-4px; left:14px;
            line-height:1;
        }
        .rating-note-text { margin-left:20px; }

        /* No rating state */
        .no-rating {
            text-align:center; padding:32px 20px;
        }
        .no-rating-icon {
            width:64px; height:64px; border-radius:50%;
            background:var(--surface); border:1px solid var(--border);
            display:flex; align-items:center; justify-content:center;
            margin:0 auto 14px; font-size:26px; color:var(--border);
        }
        .no-rating-title { font-size:14px; font-weight:600; color:var(--ink3); margin-bottom:6px; }
        .no-rating-sub   { font-size:12.5px; color:var(--ink3); line-height:1.6; }

        /* ── ALERTS ── */
        .alert {
            display:flex; align-items:flex-start; gap:10px; padding:12px 16px;
            border-radius:var(--radius); font-size:13.5px; margin-bottom:16px;
            border:1px solid; animation:fadeUp 0.3s ease;
        }
        .alert-success { background:var(--green-bg); border-color:var(--green-bdr); color:var(--green); }
        .alert-error   { background:var(--red-bg);   border-color:var(--red-bdr);   color:var(--red-text); }
        .alert i { flex-shrink:0; margin-top:2px; }

        @keyframes fadeUp { from{opacity:0;transform:translateY(-8px)} to{opacity:1;transform:translateY(0)} }

        /* ── CUSTOMER CHIP ── */
        .customer-chip {
            display:flex; align-items:center; gap:10px;
            padding:12px 14px; background:var(--surface);
            border:1px solid var(--border); border-radius:var(--radius);
        }
        .customer-avatar {
            width:38px; height:38px; border-radius:50%;
            background:linear-gradient(135deg,var(--green-bgd),var(--green-bg));
            display:flex; align-items:center; justify-content:center;
            color:var(--green); font-size:16px; flex-shrink:0;
            border:1px solid var(--green-bdr);
        }
        .customer-name { font-weight:500; font-size:14px; color:var(--ink); }
        .customer-email{ font-size:12px; color:var(--ink3); }

        @media(max-width:860px) { .page-grid{grid-template-columns:1fr;} }
        @media(max-width:640px) { .topbar{padding:0 16px;} .page-wrap{padding:24px 14px 60px;} .info-grid{grid-template-columns:1fr;} }
    </style>
</head>
<body>

<nav class="topbar">
    <div class="topbar-left">
        <a href="{{ route('admin.reservations.index') }}" class="nav-back">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    <a href="{{ route('home') }}" class="topbar-brand">
        <span class="brand-ink">PLANO</span><span class="brand-green">VA</span>
        <span class="admin-badge">Admin</span>
    </a>
    <div style="width:100px;"></div>
</nav>

<div class="page-wrap">

    @if(session('success'))
    <div class="alert alert-success"><i class="fas fa-circle-check"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="alert alert-error"><i class="fas fa-triangle-exclamation"></i> {{ session('error') }}</div>
    @endif

    <div class="page-header">
        <div class="page-header-top">
            <div>
                <div class="page-title">Reservasi <span>#{{ $reservation->id }}</span></div>
                <div class="page-subtitle">
                    Dibuat {{ $reservation->created_at->diffForHumans() }}
                    · {{ $reservation->created_at->format('d M Y, H:i') }}
                </div>
            </div>
            @php
                $icons = ['pending'=>'fa-clock','confirmed'=>'fa-circle-check','completed'=>'fa-flag-checkered','cancelled'=>'fa-times-circle','approved'=>'fa-circle-check','rejected'=>'fa-circle-xmark'];
            @endphp
            <span class="status-badge {{ $reservation->status }}">
                <i class="fas {{ $icons[$reservation->status] ?? 'fa-circle' }}"></i>
                {{ ucfirst($reservation->status) }}
            </span>
        </div>
    </div>

    <div class="page-grid">

        {{-- LEFT COLUMN --}}
        <div>

            <div class="card">
                <div class="card-head">
                    <div class="card-head-icon"><i class="fas fa-user"></i></div>
                    <div class="card-head-title">Informasi Customer</div>
                </div>
                <div class="card-body">
                    <div class="customer-chip">
                        <div class="customer-avatar"><i class="fas fa-user"></i></div>
                        <div>
                            <div class="customer-name">{{ $reservation->user->name }}</div>
                            <div class="customer-email">{{ $reservation->user->email }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-head">
                    <div class="card-head-icon"><i class="fas fa-calendar-check"></i></div>
                    <div class="card-head-title">Detail Reservasi</div>
                </div>
                <div class="card-body">
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-item-label"><i class="fas fa-store" style="color:var(--green);margin-right:4px;"></i> Café</div>
                            <div class="info-item-value">{{ $reservation->cafe->name }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-item-label"><i class="fas fa-users" style="color:var(--green);margin-right:4px;"></i> Tamu</div>
                            <div class="info-item-value">{{ $reservation->guests }} orang</div>
                        </div>
                        <div class="info-item">
                            <div class="info-item-label"><i class="fas fa-calendar" style="color:var(--green);margin-right:4px;"></i> Tanggal</div>
                            <div class="info-item-value">{{ \Carbon\Carbon::parse($reservation->reservation_date)->translatedFormat('d F Y') }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-item-label"><i class="fas fa-clock" style="color:var(--green);margin-right:4px;"></i> Waktu</div>
                            <div class="info-item-value">{{ \Carbon\Carbon::parse($reservation->reservation_time)->format('H:i') }} WIB</div>
                        </div>
                    </div>
                    @if($reservation->notes)
                    <div class="divider"></div>
                    <div class="info-item">
                        <div class="info-item-label">Catatan</div>
                        <div class="info-item-value" style="font-size:13.5px;color:var(--ink2);">{{ $reservation->notes }}</div>
                    </div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-head">
                    <div class="card-head-icon"><i class="fas fa-utensils"></i></div>
                    <div class="card-head-title">Pesanan Menu</div>
                </div>
                <div class="card-body">
                    @php
                        $menus = json_decode($reservation->selected_menus ?? '[]', true);
                        $total = 0;
                    @endphp
                    @if(!empty($menus))
                        <div class="menu-order-list">
                            @foreach($menus as $m)
                            @php $sub = ($m['price'] ?? 0) * ($m['qty'] ?? 1); $total += $sub; @endphp
                            <div class="menu-order-item">
                                <span class="menu-order-name">{{ $m['name'] ?? '–' }}</span>
                                <span class="menu-order-qty">{{ $m['qty'] ?? 1 }}× Rp {{ number_format($m['price'] ?? 0, 0, ',', '.') }}</span>
                                <span class="menu-order-sub">Rp {{ number_format($sub, 0, ',', '.') }}</span>
                            </div>
                            @endforeach
                        </div>
                        <div class="menu-order-total">
                            <span><i class="fas fa-receipt" style="margin-right:6px;"></i> Total Menu</span>
                            <span class="menu-order-total-amt">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                    @else
                        <div class="no-menu"><i class="fas fa-utensils"></i>Tidak ada menu dipilih</div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-head">
                    <div class="card-head-icon"><i class="fas fa-receipt"></i></div>
                    <div class="card-head-title">Bukti Pembayaran</div>
                </div>
                <div class="card-body">
                    @if($reservation->payment_proof)
                        <img src="{{ asset('storage/'.$reservation->payment_proof) }}"
                             alt="Bukti Pembayaran" class="proof-img"
                             onclick="window.open(this.src,'_blank')">
                        <div style="font-size:12px;color:var(--ink3);margin-top:8px;text-align:center;">
                            <i class="fas fa-search-plus" style="margin-right:4px;"></i> Klik untuk lihat ukuran penuh
                        </div>
                    @else
                        <div class="no-menu"><i class="fas fa-image"></i>Belum ada bukti pembayaran</div>
                    @endif
                </div>
            </div>

        </div>

        {{-- RIGHT COLUMN --}}
        <div>

            {{-- Status Info --}}
            <div class="card">
                <div class="card-head">
                    <div class="card-head-icon"><i class="fas fa-circle-info"></i></div>
                    <div class="card-head-title">Status Reservasi</div>
                </div>
                <div class="card-body">
                    @php
                        $statusConfig = [
                            'pending'   => ['icon'=>'fa-hourglass-half',  'label'=>'Menunggu Konfirmasi', 'bg'=>'var(--amber-bg)',  'bdr'=>'var(--amber-bdr)', 'clr'=>'var(--amber-text)'],
                            'approved'  => ['icon'=>'fa-circle-check',    'label'=>'Disetujui',           'bg'=>'var(--green-bg)', 'bdr'=>'var(--green-bdr)', 'clr'=>'var(--green)'],
                            'rejected'  => ['icon'=>'fa-circle-xmark',    'label'=>'Ditolak',             'bg'=>'var(--red-bg)',   'bdr'=>'var(--red-bdr)',   'clr'=>'var(--red-text)'],
                            'confirmed' => ['icon'=>'fa-calendar-check',  'label'=>'Dikonfirmasi',        'bg'=>'var(--blue-bg)',  'bdr'=>'var(--blue-bdr)',  'clr'=>'var(--blue-text)'],
                            'completed' => ['icon'=>'fa-flag-checkered',  'label'=>'Selesai',             'bg'=>'var(--green-bg)', 'bdr'=>'var(--green-bdr)', 'clr'=>'var(--green)'],
                            'cancelled' => ['icon'=>'fa-ban',             'label'=>'Dibatalkan',          'bg'=>'var(--red-bg)',   'bdr'=>'var(--red-bdr)',   'clr'=>'var(--red-text)'],
                        ];
                        $sc = $statusConfig[$reservation->status] ?? $statusConfig['pending'];
                    @endphp

                    <div style="display:flex;align-items:center;gap:14px;padding:18px 20px;background:{{ $sc['bg'] }};border:1px solid {{ $sc['bdr'] }};border-radius:var(--radius-lg);">
                        <div style="width:46px;height:46px;border-radius:12px;flex-shrink:0;background:{{ $sc['bdr'] }};display:flex;align-items:center;justify-content:center;font-size:20px;color:{{ $sc['clr'] }};">
                            <i class="fas {{ $sc['icon'] }}"></i>
                        </div>
                        <div>
                            <div style="font-size:16px;font-weight:700;color:{{ $sc['clr'] }};font-family:'Playfair Display',serif;">{{ $sc['label'] }}</div>
                            <div style="font-size:12px;color:var(--ink3);margin-top:3px;">Terakhir diperbarui {{ $reservation->updated_at->diffForHumans() }}</div>
                        </div>
                    </div>

                    <a href="{{ route('admin.reservations.index') }}"
                       style="display:flex;align-items:center;justify-content:center;gap:7px;margin-top:16px;padding:10px 16px;background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);font-size:13px;font-weight:500;color:var(--ink2);text-decoration:none;transition:all 0.2s;"
                       onmouseover="this.style.borderColor='var(--green-bdr)';this.style.color='var(--green)';this.style.background='var(--green-bg)'"
                       onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--ink2)';this.style.background='var(--surface)'">
                        <i class="fas fa-list"></i> Kelola Status di Halaman Index
                    </a>
                </div>
            </div>

            {{-- ════ RATING DISPLAY (Admin Read-Only) ════ --}}
            <div class="rating-section">
                <div class="rating-section-head">
                    <div class="rating-head-icon"><i class="fas fa-star"></i></div>
                    <div>
                        <div class="rating-head-title">Rating dari Customer</div>
                        <div class="rating-head-sub">Penilaian yang diberikan setelah kunjungan</div>
                    </div>
                </div>

                <div class="rating-body">
                    @if($reservation->rating)
                        {{-- Bintang --}}
                        <div class="stars-row">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star star-i {{ $i <= $reservation->rating ? 'filled' : 'empty' }}"></i>
                            @endfor
                        </div>

                        {{-- Skor --}}
                        <div class="rating-score-row">
                            <span class="rating-score-big">{{ $reservation->rating }}</span>
                            <span class="rating-score-max">/ 5</span>
                        </div>

                        @php
                            $ratingLabels = [1=>'Sangat Buruk',2=>'Buruk',3=>'Cukup',4=>'Baik',5=>'Sangat Baik'];
                            $ratingIcons  = [1=>'fa-face-frown',2=>'fa-face-meh',3=>'fa-face-meh',4=>'fa-face-smile',5=>'fa-face-grin-stars'];
                        @endphp
                        <div class="rating-label-pill">
                            <i class="fas {{ $ratingIcons[$reservation->rating] ?? 'fa-star' }}"></i>
                            {{ $ratingLabels[$reservation->rating] ?? '' }}
                        </div>

                        @if($reservation->rated_at)
                        <div class="rating-date">
                            <i class="fas fa-clock"></i>
                            Dinilai {{ \Carbon\Carbon::parse($reservation->rated_at)->diffForHumans() }}
                            &nbsp;·&nbsp; {{ \Carbon\Carbon::parse($reservation->rated_at)->format('d M Y, H:i') }}
                        </div>
                        @endif

                        @if($reservation->rating_note)
                        <div class="rating-note-box">
                            <div class="rating-note-text">{{ $reservation->rating_note }}</div>
                        </div>
                        @else
                        <div style="font-size:13px;color:var(--ink3);font-style:italic;padding:10px 0;">
                            Tidak ada ulasan tambahan dari customer.
                        </div>
                        @endif

                    @else
                        <div class="no-rating">
                            <div class="no-rating-icon"><i class="fas fa-star"></i></div>
                            <div class="no-rating-title">Belum ada rating</div>
                            <div class="no-rating-sub">
                                @if($reservation->status === 'completed')
                                    Customer belum memberikan rating untuk kunjungan ini.
                                @else
                                    Rating tersedia setelah reservasi ditandai <strong>Selesai</strong>.
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
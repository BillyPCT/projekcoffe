<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PLANOVA — Reserve Your Moment</title>
    
    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
          :root {
            --espresso:   #1a1008;
            --roast:      #2c1a0a;
            --bark:       #3d2410;
            --mocha:      #6b3a1f;
            --caramel:    #c47d3a;
            --cream:      #f5ead8;
            --ivory:      #fdf8f0;
            --gold:       #d4a855;
            --gold-l:     #e8c07a;
            --mist:       rgba(245,234,216,0.08);
            --mist2:      rgba(245,234,216,0.15);
            --ink-cream:  rgba(245,234,216,0.7);
            --ink-faint:  rgba(245,234,216,0.35);
        }
 
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
        html { scroll-behavior: smooth; }
 
        body {
            font-family: 'Jost', sans-serif;
            background: var(--espresso);
            color: var(--cream);
            min-height: 100vh;
            overflow-x: hidden;
        }
 
        /* ── Grain texture ── */
        body::before {
            content: '';
            position: fixed; inset: 0; z-index: 0; pointer-events: none;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 512 512' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='g'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23g)' opacity='0.04'/%3E%3C/svg%3E");
        }
 
        /* ══════════════════ NAV ══════════════════ */
        nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 60px; height: 72px;
            background: rgba(26,16,8,0.85);
            backdrop-filter: blur(24px);
            border-bottom: 1px solid rgba(212,168,85,0.15);
        }
 
        .nav-brand {
            font-family: 'Cormorant Garamond', serif;
            font-size: 26px; font-weight: 700; letter-spacing: 3px;
            text-decoration: none; color: var(--cream);
        }
        .nav-brand em { font-style: normal; color: var(--gold); }
 
        .nav-links {
            display: flex; align-items: center; gap: 40px; list-style: none;
        }
        .nav-links a {
            font-size: 13px; font-weight: 500; letter-spacing: 1.5px;
            text-transform: uppercase; text-decoration: none;
            color: var(--ink-cream); transition: color 0.25s;
        }
        .nav-links a:hover,
        .nav-links a.active { color: var(--gold); }
 
        /* ══════════════════ HERO ══════════════════ */
        .hero {
            position: relative; min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            padding: 120px 60px 80px;
            overflow: hidden;
        }
 
        /* Coffee ring decorations */
        .ring {
            position: absolute; border-radius: 50%;
            border: 1px solid rgba(212,168,85,0.12);
            pointer-events: none;
        }
        .ring-1 { width: 600px; height: 600px; top: -100px; right: -150px; }
        .ring-2 { width: 400px; height: 400px; top: 50px; right: 50px; border-color: rgba(212,168,85,0.07); }
        .ring-3 { width: 900px; height: 900px; bottom: -300px; left: -250px; border-color: rgba(212,168,85,0.05); }
 
        /* Glowing orb */
        .orb {
            position: absolute; border-radius: 50%; pointer-events: none;
            filter: blur(80px);
        }
        .orb-1 { width: 500px; height: 500px; top: -80px; right: -100px; background: radial-gradient(circle, rgba(100,56,20,0.5), transparent 65%); }
        .orb-2 { width: 350px; height: 350px; bottom: 0; left: -50px; background: radial-gradient(circle, rgba(60,30,10,0.4), transparent 65%); }
 
        .hero-inner {
            position: relative; z-index: 1;
            max-width: 900px; text-align: center;
        }
 
        .eyebrow {
            display: inline-flex; align-items: center; gap: 12px;
            font-size: 11px; font-weight: 600; letter-spacing: 4px; text-transform: uppercase;
            color: var(--gold); margin-bottom: 32px;
        }
        .eyebrow-line { display: block; width: 40px; height: 1px; background: var(--gold); }
 
        .hero-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(56px, 9vw, 110px);
            font-weight: 300; line-height: 0.9;
            letter-spacing: -1px;
            margin-bottom: 36px;
            animation: fadeUp 1s cubic-bezier(0.16,1,0.3,1) both;
        }
        .hero-title em {
            font-style: italic; color: var(--gold);
            font-weight: 300;
        }
 
        .hero-sub {
            font-size: 16px; font-weight: 300; line-height: 1.8;
            color: var(--ink-cream); max-width: 560px; margin: 0 auto 56px;
            animation: fadeUp 1s 0.15s cubic-bezier(0.16,1,0.3,1) both;
        }
 
        .hero-cta {
            display: inline-flex; align-items: center; gap: 10px;
            padding: 16px 36px; border: 1px solid var(--gold);
            border-radius: 2px; color: var(--gold);
            font-size: 12px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase;
            text-decoration: none; transition: all 0.35s;
            animation: fadeUp 1s 0.3s cubic-bezier(0.16,1,0.3,1) both;
        }
        .hero-cta:hover { background: var(--gold); color: var(--espresso); }
        .hero-cta i { transition: transform 0.3s; }
        .hero-cta:hover i { transform: translateX(4px); }
 
        .scroll-hint {
            position: absolute; bottom: 40px; left: 50%; transform: translateX(-50%);
            display: flex; flex-direction: column; align-items: center; gap: 8px;
            font-size: 10px; letter-spacing: 3px; text-transform: uppercase;
            color: var(--ink-faint); animation: pulse 2.5s ease-in-out infinite;
        }
        .scroll-hint::after {
            content: ''; display: block; width: 1px; height: 40px;
            background: linear-gradient(to bottom, var(--gold), transparent);
        }
 
        @keyframes pulse { 0%,100%{opacity:0.4} 50%{opacity:1} }
        @keyframes fadeUp { from{opacity:0;transform:translateY(30px)} to{opacity:1;transform:translateY(0)} }
 
        /* ══════════════════ DIVIDER ══════════════════ */
        .divider-line {
            display: flex; align-items: center; gap: 16px;
            margin: 0 60px 80px;
        }
        .divider-line::before, .divider-line::after {
            content: ''; flex: 1; height: 1px;
            background: linear-gradient(to right, transparent, rgba(212,168,85,0.25), transparent);
        }
        .divider-icon { color: var(--gold); font-size: 18px; opacity: 0.6; }
 
        /* ══════════════════ STORY SECTION ══════════════════ */
        .section {
            position: relative; z-index: 1;
            max-width: 1200px; margin: 0 auto;
            padding: 80px 60px;
        }
 
        .section-label {
            font-size: 10px; font-weight: 600; letter-spacing: 4px; text-transform: uppercase;
            color: var(--gold); margin-bottom: 20px;
            display: flex; align-items: center; gap: 12px;
        }
        .section-label::after { content: ''; display: block; width: 30px; height: 1px; background: var(--gold); }
 
        .story-grid {
            display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: center;
        }
 
        .story-text h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(36px, 4.5vw, 58px); font-weight: 400; line-height: 1.1;
            margin-bottom: 28px; letter-spacing: -0.5px;
        }
        .story-text h2 em { font-style: italic; color: var(--gold); }
 
        .story-text p {
            font-size: 15px; font-weight: 300; line-height: 1.9;
            color: var(--ink-cream); margin-bottom: 20px;
        }
 
        .story-visual {
            position: relative;
        }
        .story-box {
            aspect-ratio: 4/5; border-radius: 2px;
            background: linear-gradient(135deg, var(--bark) 0%, var(--roast) 40%, var(--espresso) 100%);
            border: 1px solid rgba(212,168,85,0.2);
            display: flex; align-items: center; justify-content: center;
            font-family: 'Cormorant Garamond', serif;
            font-size: 100px; color: rgba(212,168,85,0.15);
            position: relative; overflow: hidden;
        }
        .story-box::before {
            content: '';
            position: absolute; inset: 0;
            background: radial-gradient(ellipse at 30% 30%, rgba(196,125,58,0.2), transparent 60%);
        }
        .story-box-badge {
            position: absolute; bottom: -20px; right: -20px;
            width: 120px; height: 120px; border-radius: 50%;
            background: var(--gold); color: var(--espresso);
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            font-family: 'Cormorant Garamond', serif;
            box-shadow: 0 8px 32px rgba(0,0,0,0.4);
            border: 3px solid var(--espresso);
        }
        .story-box-badge .yr { font-size: 28px; font-weight: 700; line-height: 1; }
        .story-box-badge .yrlbl { font-size: 9px; letter-spacing: 2px; text-transform: uppercase; font-family: 'Jost', sans-serif; }
 
        /* ══════════════════ VALUES ══════════════════ */
        .values-section {
            background: var(--roast);
            border-top: 1px solid rgba(212,168,85,0.12);
            border-bottom: 1px solid rgba(212,168,85,0.12);
            padding: 100px 60px;
            position: relative; overflow: hidden;
        }
        .values-section::before {
            content: '';
            position: absolute; top: -200px; right: -200px;
            width: 600px; height: 600px; border-radius: 50%;
            background: radial-gradient(circle, rgba(196,125,58,0.07), transparent 65%);
            pointer-events: none;
        }
 
        .values-inner { max-width: 1200px; margin: 0 auto; }
 
        .values-header {
            text-align: center; margin-bottom: 64px;
        }
        .values-header h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(32px, 4vw, 52px); font-weight: 400;
            margin-top: 16px;
        }
        .values-header h2 em { font-style: italic; color: var(--gold); }
 
        .values-grid {
            display: grid; grid-template-columns: repeat(3, 1fr); gap: 2px;
        }
 
        .value-card {
            padding: 44px 36px;
            background: var(--espresso);
            border: 1px solid rgba(212,168,85,0.1);
            position: relative; overflow: hidden;
            transition: all 0.4s;
        }
        .value-card:hover { background: var(--bark); border-color: rgba(212,168,85,0.3); }
        .value-card::after {
            content: '';
            position: absolute; bottom: 0; left: 0; right: 0; height: 2px;
            background: linear-gradient(to right, transparent, var(--gold), transparent);
            opacity: 0; transition: opacity 0.4s;
        }
        .value-card:hover::after { opacity: 1; }
 
        .value-num {
            font-family: 'Cormorant Garamond', serif;
            font-size: 64px; font-weight: 300; color: rgba(212,168,85,0.1);
            line-height: 1; margin-bottom: 20px;
            transition: color 0.4s;
        }
        .value-card:hover .value-num { color: rgba(212,168,85,0.2); }
 
        .value-icon {
            width: 44px; height: 44px; border-radius: 50%;
            border: 1px solid rgba(212,168,85,0.3);
            display: flex; align-items: center; justify-content: center;
            color: var(--gold); font-size: 18px; margin-bottom: 20px;
        }
 
        .value-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 24px; font-weight: 600; margin-bottom: 12px;
        }
        .value-desc {
            font-size: 13.5px; font-weight: 300; line-height: 1.8;
            color: var(--ink-cream);
        }
 
        /* ══════════════════ STATS ══════════════════ */
        .stats-section {
            padding: 100px 60px;
            max-width: 1200px; margin: 0 auto;
        }
 
        .stats-grid {
            display: grid; grid-template-columns: repeat(4, 1fr);
            gap: 1px; border: 1px solid rgba(212,168,85,0.15);
        }
 
        .stat-item {
            padding: 48px 32px; text-align: center;
            border-right: 1px solid rgba(212,168,85,0.15);
            position: relative;
        }
        .stat-item:last-child { border-right: none; }
 
        .stat-num {
            font-family: 'Cormorant Garamond', serif;
            font-size: 64px; font-weight: 300; color: var(--gold);
            line-height: 1; margin-bottom: 8px;
        }
        .stat-label {
            font-size: 11px; letter-spacing: 2.5px; text-transform: uppercase;
            color: var(--ink-faint); font-weight: 500;
        }
 
        /* ══════════════════ TEAM ══════════════════ */
        .team-section {
            background: var(--roast);
            border-top: 1px solid rgba(212,168,85,0.12);
            padding: 100px 60px;
        }
 
        .team-inner { max-width: 1200px; margin: 0 auto; }
 
        .team-header { text-align: center; margin-bottom: 64px; }
        .team-header h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(32px, 4vw, 52px); font-weight: 400; margin-top: 16px;
        }
        .team-header h2 em { font-style: italic; color: var(--gold); }
 
        .team-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
 
        .team-card {
            border: 1px solid rgba(212,168,85,0.12);
            border-radius: 2px; overflow: hidden;
            transition: all 0.35s;
            background: var(--espresso);
        }
        .team-card:hover { border-color: rgba(212,168,85,0.35); transform: translateY(-6px); box-shadow: 0 24px 60px rgba(0,0,0,0.5); }
 
        .team-photo {
            aspect-ratio: 1; 
            display: flex; align-items: center; justify-content: center;
            font-size: 64px;
            position: relative; overflow: hidden;
        }
        .team-photo.alicia { background: linear-gradient(135deg, #3d1a0a, #6b2a10); }
        .team-photo.iyan   { background: linear-gradient(135deg, #1a2a0a, #2a4a10); }
        .team-photo.zahra  { background: linear-gradient(135deg, #1a0a2a, #2a1040); }
 
        .team-photo::before {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(to bottom, transparent 50%, rgba(0,0,0,0.4));
        }
 
        .team-photo-initial {
            font-family: 'Cormorant Garamond', serif;
            font-size: 80px; font-weight: 300;
            color: rgba(255,255,255,0.15);
            position: relative; z-index: 1;
            letter-spacing: -4px;
        }
 
        .team-info { padding: 24px; }
        .team-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 22px; font-weight: 600; margin-bottom: 4px;
        }
        .team-role {
            font-size: 11px; letter-spacing: 2px; text-transform: uppercase;
            color: var(--gold); margin-bottom: 14px;
        }
        .team-bio {
            font-size: 13px; font-weight: 300; line-height: 1.7;
            color: var(--ink-cream);
        }
        .team-wa {
            display: inline-flex; align-items: center; gap: 7px;
            margin-top: 16px; padding: 8px 16px;
            border: 1px solid rgba(37,211,102,0.3);
            border-radius: 2px; color: #25d366;
            font-size: 12px; font-weight: 500; letter-spacing: 0.5px;
            text-decoration: none; transition: all 0.25s;
        }
        .team-wa:hover { background: rgba(37,211,102,0.1); border-color: #25d366; }
 
        /* ══════════════════ FOOTER ══════════════════ */
        footer {
            padding: 48px 60px;
            border-top: 1px solid rgba(212,168,85,0.15);
            display: flex; align-items: center; justify-content: space-between; gap: 20px;
            flex-wrap: wrap;
        }
        .footer-brand {
            font-family: 'Cormorant Garamond', serif;
            font-size: 20px; letter-spacing: 3px; color: var(--cream);
        }
        .footer-brand em { font-style: normal; color: var(--gold); }
        .footer-copy {
            font-size: 12px; color: var(--ink-faint); letter-spacing: 0.5px;
        }
        .footer-links {
            display: flex; gap: 28px; list-style: none;
        }
        .footer-links a {
            font-size: 12px; letter-spacing: 1.5px; text-transform: uppercase;
            color: var(--ink-cream); text-decoration: none; transition: color 0.2s;
        }
        .footer-links a:hover { color: var(--gold); }
 
        /* ══════════════════ RESPONSIVE ══════════════════ */
        @media (max-width: 1024px) {
            nav { padding: 0 30px; }
            .section, .stats-section { padding: 60px 30px; }
            .story-grid { grid-template-columns: 1fr; gap: 48px; }
            .story-visual { display: none; }
            .values-section { padding: 80px 30px; }
            .values-grid { grid-template-columns: 1fr; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .team-section { padding: 80px 30px; }
            .team-grid { grid-template-columns: 1fr 1fr; }
            footer { padding: 32px 30px; flex-direction: column; text-align: center; }
        }
        @media (max-width: 640px) {
            nav { padding: 0 20px; }
            .nav-links { display: none; }
            .hero { padding: 100px 24px 80px; }
            .divider-line { margin: 0 24px 60px; }
            .section, .stats-section { padding: 60px 24px; }
            .values-section, .team-section { padding: 60px 24px; }
            .stats-grid { grid-template-columns: 1fr 1fr; }
            .stat-item { padding: 32px 16px; }
            .team-grid { grid-template-columns: 1fr; }
            footer { padding: 28px 24px; }
            .footer-links { display: none; }
        }
        /* ─────────────────────────────────────────────────────
           COLOR VARIABLES
           ───────────────────────────────────────────────────── */
        :root {
            --green-deep:    #1a3d17;
            --green-mid:     #2d5a27;
            --green-bright:  #4a8c40;
            --green-accent:  #6dbf5f;
            --black:         #0a0a0a;
            --off-black:     #111111;
            --dark-card:     #161616;
            --white:         #ffffff;
            --gray:          #888888;
            --border:        rgba(255, 255, 255, 0.08);
            --border-hover:  rgba(74, 140, 64, 0.3);
            --shadow-sm:     0 4px 12px rgba(0, 0, 0, 0.3);
            --shadow-lg:     0 24px 60px rgba(0, 0, 0, 0.5);
            --shadow-glow:   0 12px 32px rgba(45, 90, 39, 0.4);
        }

        /* ─────────────────────────────────────────────────────
           RESET & BASE
           ───────────────────────────────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: "DM Sans", sans-serif;
            background: var(--black);
            color: var(--white);
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* ─────────────────────────────────────────────────────
           NAVBAR
           ───────────────────────────────────────────────────── */
        nav {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 48px;
            background: transparent;
            border-bottom: 1px solid transparent;
            transition: all 0.4s ease;
        }

        nav.scrolled {
            padding: 12px 48px;
            background: rgba(10, 10, 10, 0.92);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
        }

        .nav-logo {
            display: flex;
            align-items: center;
            text-decoration: none;
            gap: 12px;
        }

        .nav-logo img {
            height: 46px;
            width: auto;
            background: var(--white);
            border-radius: 10px;
            padding: 4px;
            transition: opacity 0.3s ease, transform 0.3s ease;
        }

        .nav-logo:hover img { opacity: 0.85; transform: scale(1.02); }

        .nav-logo-text {
            font-family: "Playfair Display", serif;
            font-weight: 700;
            font-size: 1.4rem;
            color: var(--white);
            letter-spacing: -0.5px;
        }

        .nav-logo-text span { color: var(--green-accent); }

        .nav-links {
            display: flex;
            gap: 32px;
            list-style: none;
            align-items: center;
        }

        .nav-links a {
            font-size: 0.82rem;
            font-weight: 500;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.75);
            text-decoration: none;
            transition: color 0.2s ease;
            padding: 8px 4px;
        }

        .nav-links a:hover,
        .nav-links a.active { color: var(--white); }

        .nav-cta {
            background: var(--green-mid) !important;
            color: var(--white) !important;
            padding: 9px 22px !important;
            border-radius: 50px;
            font-weight: 600;
            transition: background 0.2s ease, transform 0.2s ease !important;
        }

        .nav-cta:hover {
            background: var(--green-bright) !important;
            transform: translateY(-2px);
        }

        .nav-toggle {
            display: none;
            flex-direction: column;
            gap: 5px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 8px;
        }

        .nav-toggle span {
            width: 24px;
            height: 2px;
            background: var(--white);
            border-radius: 2px;
            transition: 0.3s ease;
        }

        /* ─────────────────────────────────────────────────────
           HERO — FULLSCREEN BACKGROUND IMAGE
           ───────────────────────────────────────────────────── */
        .hero {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            overflow: hidden;
        }

        /* Background image layer */
        .hero-bg {
            position: absolute;
            inset: 0;
            z-index: 0;
        }

        .hero-bg img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            transform: scale(1.05);
            animation: heroZoom 12s ease-out forwards;
        }

        @keyframes heroZoom {
            from { transform: scale(1.05); }
            to   { transform: scale(1.0); }
        }

        /* Dark gradient overlay */
        .hero-overlay {
            position: absolute;
            inset: 0;
            z-index: 1;
            background: linear-gradient(
                105deg,
                rgba(5, 18, 4, 0.90) 0%,
                rgba(10, 25, 8, 0.78) 45%,
                rgba(5, 18, 4, 0.60) 100%
            );
        }

        /* Right side vignette */
        .hero-overlay::after {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at 75% 50%, rgba(45,90,39,0.12) 0%, transparent 65%);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            padding: 0 64px;
            max-width: 700px;
            margin-top: 80px; /* offset for fixed nav */
        }

        .hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--green-accent);
            margin-bottom: 24px;
            opacity: 0;
            animation: fadeUp 0.7s 0.1s forwards;
        }

        .hero-eyebrow::before {
            content: "";
            width: 28px;
            height: 1px;
            background: var(--green-accent);
        }

        .hero-title {
            font-family: "Playfair Display", serif;
            font-size: clamp(3.2rem, 6vw, 5.8rem);
            font-weight: 900;
            line-height: 1.0;
            letter-spacing: -0.02em;
            margin-bottom: 26px;
            text-shadow: 0 4px 24px rgba(0,0,0,0.4);
            opacity: 0;
            animation: fadeUp 0.8s 0.25s forwards;
        }

        .hero-title em {
            font-style: italic;
            color: var(--green-accent);
        }

        .hero-sub {
            font-size: 1rem;
            font-weight: 300;
            line-height: 1.75;
            color: rgba(255,255,255,0.72);
            max-width: 440px;
            margin-bottom: 42px;
            opacity: 0;
            animation: fadeUp 0.8s 0.4s forwards;
        }

        .hero-actions {
            display: flex;
            gap: 16px;
            align-items: center;
            opacity: 0;
            animation: fadeUp 0.8s 0.55s forwards;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: var(--green-mid);
            color: var(--white);
            padding: 15px 34px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid var(--green-bright);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: var(--green-bright);
            transform: translateY(-2px);
            box-shadow: var(--shadow-glow);
        }

        .btn-primary svg { transition: transform 0.3s ease; }
        .btn-primary:hover svg { transform: translateX(4px); }

        .btn-ghost {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: rgba(255,255,255,0.65);
            font-size: 0.9rem;
            font-weight: 500;
            text-decoration: none;
            transition: color 0.2s ease;
            padding: 15px 20px;
        }

        .btn-ghost:hover { color: var(--white); }

        .hero-stats {
            display: flex;
            gap: 40px;
            margin-top: 56px;
            padding-top: 40px;
            border-top: 1px solid rgba(255,255,255,0.12);
            opacity: 0;
            animation: fadeUp 0.8s 0.7s forwards;
        }

        .stat-num {
            font-family: "Playfair Display", serif;
            font-size: 2.2rem;
            font-weight: 700;
            line-height: 1;
        }

        .stat-label {
            font-size: 0.71rem;
            color: rgba(255,255,255,0.48);
            margin-top: 5px;
            letter-spacing: 0.07em;
            text-transform: uppercase;
        }

        /* Floating availability tag — bottom right */
        .hero-float-tag {
            position: absolute;
            bottom: 48px;
            right: 56px;
            z-index: 3;
            background: rgba(10, 10, 10, 0.82);
            border: 1px solid rgba(255,255,255,0.12);
            backdrop-filter: blur(16px);
            padding: 18px 22px;
            border-radius: 16px;
            min-width: 170px;
            opacity: 0;
            animation: fadeUp 0.8s 0.9s forwards;
        }

        .float-tag-label {
            font-size: 0.65rem;
            color: rgba(255,255,255,0.48);
            letter-spacing: 0.12em;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .float-dot {
            display: inline-block;
            width: 7px;
            height: 7px;
            background: var(--green-accent);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        .float-tag-value {
            font-family: "Playfair Display", serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--green-accent);
            margin-top: 6px;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; box-shadow: 0 0 0 0 rgba(109,191,95,0.5); }
            50%       { opacity: 0.6; box-shadow: 0 0 0 5px rgba(109,191,95,0); }
        }

        /* ─────────────────────────────────────────────────────
           MARQUEE STRIP
           ───────────────────────────────────────────────────── */
        .marquee-strip {
            background: var(--green-mid);
            padding: 13px 0;
            overflow: hidden;
            white-space: nowrap;
        }

        .marquee-inner {
            display: inline-flex;
            gap: 48px;
            animation: marquee 20s linear infinite;
        }

        .marquee-item {
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.9);
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .marquee-dot {
            width: 4px;
            height: 4px;
            border-radius: 50%;
            background: var(--green-accent);
        }

        /* ─────────────────────────────────────────────────────
           SECTIONS BASE
           ───────────────────────────────────────────────────── */
        section { padding: 96px 64px; }

        .section-label {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--green-accent);
            margin-bottom: 14px;
        }

        .section-label::before {
            content: "";
            width: 22px;
            height: 1px;
            background: var(--green-accent);
        }

        .section-title {
            font-family: "Playfair Display", serif;
            font-size: clamp(1.9rem, 3.5vw, 3rem);
            font-weight: 700;
            line-height: 1.1;
            letter-spacing: -0.02em;
        }

        /* ─────────────────────────────────────────────────────
           FEATURES STRIP
           ───────────────────────────────────────────────────── */
        .features-strip {
            background: var(--off-black);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            padding: 56px 64px;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 36px;
        }

        .feature-item {
            display: flex;
            flex-direction: column;
            gap: 12px;
            padding: 24px 20px;
            border-radius: 16px;
            border: 1px solid transparent;
            transition: all 0.3s ease;
        }

        .feature-item:hover {
            background: var(--dark-card);
            border-color: var(--border);
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: rgba(45, 90, 39, 0.2);
            border: 1px solid rgba(74, 140, 64, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: var(--green-accent);
        }

        .feature-title {
            font-weight: 600;
            font-size: 0.94rem;
            color: var(--white);
        }

        .feature-desc {
            font-size: 0.8rem;
            color: var(--gray);
            line-height: 1.65;
        }

        /* ─────────────────────────────────────────────────────
           CAFES SECTION
           ───────────────────────────────────────────────────── */
        .cafes-section {
            background: var(--off-black);
            position: relative;
            overflow: hidden;
        }

        /* Subtle texture overlay from cafe image */
        .cafes-section::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image: url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=1400&q=50');
            background-size: cover;
            background-position: center;
            opacity: 0.035;
            pointer-events: none;
            z-index: 0;
        }

        .cafes-section > * { position: relative; z-index: 1; }

        .cafes-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 48px;
            gap: 24px;
        }

        .cafes-header-right {
            font-size: 0.88rem;
            color: var(--gray);
            max-width: 280px;
            line-height: 1.6;
        }

        .cafe-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        /* ── Cafe Card ── */
        .cafe-card {
            background: var(--dark-card);
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            display: flex;
            flex-direction: column;
            text-decoration: none;
            color: inherit;
        }

        .cafe-card:hover {
            transform: translateY(-8px);
            border-color: var(--border-hover);
            box-shadow: var(--shadow-lg);
        }

        .cafe-img-wrap {
            position: relative;
            overflow: hidden;
            height: 230px;
            background: linear-gradient(135deg, var(--green-deep), var(--dark-card));
        }

        .cafe-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .cafe-card:hover .cafe-img-wrap img { transform: scale(1.06); }

        .cafe-img-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5rem;
            color: var(--green-accent);
            opacity: 0.5;
            background: linear-gradient(135deg, var(--green-deep), #0e1e0c);
        }

        .cafe-img-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, transparent 45%, rgba(10,10,10,0.92) 100%);
            pointer-events: none;
        }

        .cafe-badge {
            position: absolute;
            top: 14px;
            left: 14px;
            background: var(--green-mid);
            color: var(--white);
            font-size: 0.67rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 5px 12px;
            border-radius: 50px;
            z-index: 2;
        }

        .cafe-rating {
            position: absolute;
            bottom: 14px;
            right: 14px;
            background: rgba(10, 10, 10, 0.85);
            backdrop-filter: blur(8px);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 6px 11px;
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.8rem;
            font-weight: 600;
            z-index: 2;
        }

        .cafe-rating .star { color: #f5c518; }

        .cafe-body {
            padding: 22px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .cafe-name {
            font-family: "Playfair Display", serif;
            font-size: 1.28rem;
            font-weight: 700;
            margin-bottom: 9px;
            color: var(--white);
        }

        .cafe-desc {
            font-size: 0.85rem;
            color: var(--gray);
            line-height: 1.65;
            margin-bottom: 14px;
            flex-grow: 1;
        }

        .cafe-meta {
            display: flex;
            flex-direction: column;
            gap: 5px;
            margin-bottom: 20px;
        }

        .cafe-meta-item {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 0.78rem;
            color: var(--gray);
        }

        .cafe-meta-item i { color: var(--green-accent); }

        .cafe-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 16px;
            border-top: 1px solid var(--border);
        }

        .price-tag {
            font-size: 0.76rem;
            color: var(--gray);
        }

        .price-tag strong {
            color: var(--white);
            font-size: 0.92rem;
        }

        .btn-reserve {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: transparent;
            border: 1px solid var(--green-mid);
            color: var(--green-accent);
            padding: 9px 18px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.25s ease;
        }

        .btn-reserve:hover {
            background: var(--green-mid);
            color: var(--white);
            box-shadow: 0 6px 20px rgba(45, 90, 39, 0.35);
        }

        .cafes-empty {
            text-align: center;
            padding: 60px 20px;
            color: var(--gray);
        }

        .cafes-empty-icon {
            font-size: 3rem;
            margin-bottom: 16px;
            opacity: 0.5;
        }

        .cafes-empty-title {
            font-family: "Playfair Display", serif;
            font-size: 1.4rem;
            color: var(--white);
            margin-bottom: 8px;
        }

        .cafes-empty-action { margin-top: 20px; }

        /* ─────────────────────────────────────────────────────
           CTA SECTION — BACKGROUND IMAGE
           ───────────────────────────────────────────────────── */
        .cta-section {
            position: relative;
            text-align: center;
            overflow: hidden;
        }

        .cta-bg {
            position: absolute;
            inset: 0;
            z-index: 0;
        }

        .cta-bg img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 60%;
        }

        .cta-overlay {
            position: absolute;
            inset: 0;
            z-index: 1;
            background: linear-gradient(180deg,
                rgba(5, 18, 4, 0.93) 0%,
                rgba(8, 22, 6, 0.88) 50%,
                rgba(5, 18, 4, 0.95) 100%
            );
        }

        .cta-content {
            position: relative;
            z-index: 2;
        }

        .cta-tagline {
            font-family: "Playfair Display", serif;
            font-size: clamp(2.4rem, 5vw, 4.8rem);
            font-weight: 900;
            line-height: 1.05;
            letter-spacing: -0.03em;
            margin: 14px auto 26px;
            max-width: 660px;
            text-shadow: 0 4px 24px rgba(0,0,0,0.4);
        }

        .cta-tagline em {
            font-style: italic;
            color: var(--green-accent);
        }

        .cta-sub {
            color: rgba(255,255,255,0.6);
            font-size: 0.97rem;
            max-width: 400px;
            margin: 0 auto 40px;
            line-height: 1.7;
        }

        /* ─────────────────────────────────────────────────────
           FOOTER
           ───────────────────────────────────────────────────── */
        footer {
            background: var(--black);
            border-top: 1px solid var(--border);
            padding: 36px 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            flex-wrap: wrap;
        }

        .footer-brand { display: flex; align-items: center; gap: 12px; }

        .footer-logo-text {
            font-family: "Playfair Display", serif;
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--white);
        }

        .footer-logo-text span { color: var(--green-accent); }

        .footer-copy { font-size: 0.78rem; color: var(--gray); }

        .footer-links { display: flex; gap: 22px; list-style: none; }

        .footer-links a {
            font-size: 0.78rem;
            color: var(--gray);
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .footer-links a:hover { color: var(--white); }

        /* ─────────────────────────────────────────────────────
           ANIMATIONS
           ───────────────────────────────────────────────────── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(22px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @keyframes marquee {
            from { transform: translateX(0); }
            to   { transform: translateX(-50%); }
        }

        .reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* ─────────────────────────────────────────────────────
           RESPONSIVE
           ───────────────────────────────────────────────────── */
        @media (max-width: 1024px) {
            .hero-content { padding: 0 32px; margin-top: 100px; }
            .hero-float-tag { right: 24px; bottom: 32px; }
            .hero-title { font-size: clamp(2.6rem, 8vw, 4.2rem); }
            .hero-stats { gap: 28px; flex-wrap: wrap; }

            .cafe-grid { grid-template-columns: repeat(2, 1fr); }
            .features-strip { grid-template-columns: repeat(2, 1fr); }

            section { padding: 72px 32px; }
            nav { padding: 16px 24px; }
            nav.scrolled { padding: 10px 24px; }

            .nav-links { display: none; }
            .nav-toggle { display: flex; }

            footer { flex-direction: column; text-align: center; padding: 32px 24px; }
            .footer-links { justify-content: center; }
        }

        @media (max-width: 640px) {
            .cafe-grid { grid-template-columns: 1fr; }
            .features-strip { grid-template-columns: 1fr; padding: 36px 20px; }

            .cafes-header { flex-direction: column; align-items: flex-start; gap: 14px; }
            .cafes-header-right { text-align: left; max-width: 100%; }

            .hero-content { padding: 0 22px; margin-top: 90px; }
            .hero-float-tag { display: none; }
            .hero-actions { flex-direction: column; align-items: flex-start; gap: 12px; }
            .btn-ghost { padding: 12px 0; }

            section { padding: 56px 20px; }
        }
    </style>
</head>
<body>

    {{-- ═══════════════════ NAVBAR ═══════════════════ --}}
<nav id="mainNav">
    <a href="{{ route('home') }}" class="nav-logo">
        @if(file_exists(public_path('images/logo.jpeg')))
            <img src="{{ asset('images/logo.jpeg') }}" alt="PLANOVA Logo">
        @endif
        <span class="nav-logo-text">PLANO<span>VA</span></span>
    </a>

    <ul class="nav-links">
        <li><a href="{{ route('home') }}" class="{{ request()->is('/') ? 'active' : '' }}">Cafe Kami</a></li>
        <li><a href="{{ route('tentang') }}">Tentang</a></li>
        <li><a href="{{ route('kontak') }}">Kontak</a></li>

        @auth
            {{-- ✅ JIKA ADMIN --}}
            @if(auth()->user()->role === 'admin')
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="nav-cta">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
            @else
                {{-- ✅ USER BIASA --}}
                <li><a href="{{ route('reservations.index') }}">Riwayat</a></li>

                <li>
                    <a href="{{ route('reservations.create') }}" class="nav-cta">
                        Reservasi
                    </a>
                </li>
            @endif
        @else
            {{-- ❌ BELUM LOGIN --}}
            <li>
                <a href="{{ route('login') }}" class="nav-cta">Masuk</a>
            </li>
        @endauth
    </ul>

    <button class="nav-toggle" onclick="toggleMobileMenu()">
        <span></span><span></span><span></span>
    </button>
</nav>
 <section class="hero">
        <div class="ring ring-1"></div>
        <div class="ring ring-2"></div>
        <div class="ring ring-3"></div>
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
 
        <div class="hero-inner">
            <div class="eyebrow">
                <span class="eyebrow-line"></span>
                Tentang Kami
                <span class="eyebrow-line"></span>
            </div>
            <h1 class="hero-title">
                Tempat di mana<br>
                <em>kopi menjadi</em><br>
                cerita
            </h1>
            <p class="hero-sub">
                PLANOVA lahir dari cinta mendalam terhadap biji kopi terbaik Nusantara dan obsesi kami menciptakan ruang yang membuat setiap tegukan terasa seperti pelukan hangat.
            </p>
            <a href="#story" class="hero-cta">
                Baca Kisah Kami <i class="fas fa-arrow-right"></i>
            </a>
        </div>
 
        <div class="scroll-hint">Gulir</div>
    </section>
 
    <!-- DIVIDER -->
    <div class="divider-line">
        <i class="fas fa-coffee divider-icon"></i>
    </div>
 
    <!-- STORY -->
    <section class="section" id="story">
        <div class="section-label">Kisah Kami</div>
        <div class="story-grid">
            <div class="story-text">
                <h2>Berawal dari secangkir<br><em>kopi yang jujur</em></h2>
                <p>
                    PLANOVA berdiri atas keyakinan sederhana: setiap orang berhak atas kopi yang luar biasa, dinikmati di ruang yang benar-benar nyaman. Kami hadir bukan sekadar sebagai café, melainkan sebagai destinasi — tempat kamu merencanakan hari, merayakan momen, dan menemukan inspirasi.
                </p>
                <p>
                    Nama <strong style="color:var(--cream);">PLANOVA</strong> berasal dari kata <em style="color:var(--gold);">"plan"</em> — sebuah rencana, sebuah harapan. Kami percaya bahwa setiap pertemuan besar selalu dimulai dari meja kecil dengan secangkir kopi panas.
                </p>
                <p>
                    Dengan sistem reservasi yang dirancang khusus, kami memastikan setiap kunjunganmu terencana sempurna — karena pengalaman terbaik lahir dari persiapan yang matang.
                </p>
            </div>
            <div class="story-visual">
                <div class="story-box">
                    <span style="position:relative;z-index:1;font-style:italic;font-size:120px;opacity:0.08;">☕</span>
                </div>
                <div class="story-box-badge">
                    <span class="yr">2020</span>
                    <span class="yrlbl">Berdiri</span>
                </div>
            </div>
        </div>
    </section>
 
    <!-- VALUES -->
    <section class="values-section">
        <div class="values-inner">
            <div class="values-header">
                <div class="section-label" style="justify-content:center;">Nilai Kami</div>
                <h2>Apa yang membuat<br><em>kami berbeda</em></h2>
            </div>
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-num">01</div>
                    <div class="value-icon"><i class="fas fa-seedling"></i></div>
                    <div class="value-title">Biji Pilihan Nusantara</div>
                    <p class="value-desc">Setiap gram kopi yang kami seduh bersumber langsung dari petani lokal terpilih — dari Gayo, Flores, hingga Toraja. Kualitas tanpa kompromi adalah janji kami.</p>
                </div>
                <div class="value-card">
                    <div class="value-num">02</div>
                    <div class="value-icon"><i class="fas fa-heart"></i></div>
                    <div class="value-title">Dibuat dengan Hati</div>
                    <p class="value-desc">Barista kami bukan sekadar pembuat kopi — mereka adalah seniman. Setiap cangkir adalah karya yang ditangani dengan presisi, kepedulian, dan kebanggaan.</p>
                </div>
                <div class="value-card">
                    <div class="value-num">03</div>
                    <div class="value-icon"><i class="fas fa-calendar-check"></i></div>
                    <div class="value-title">Pengalaman Terencana</div>
                    <p class="value-desc">Sistem reservasi PLANOVA memastikan kamu selalu mendapat meja terbaik. Tidak ada antrian, tidak ada kekecewaan — hanya momen yang kamu layak dapatkan.</p>
                </div>
            </div>
        </div>
    </section>
 
    <!-- STATS -->
    <section class="stats-section">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-num">5K+</div>
                <div class="stat-label">Pelanggan Setia</div>
            </div>
            <div class="stat-item">
                <div class="stat-num">30+</div>
                <div class="stat-label">Varian Menu</div>
            </div>
            <div class="stat-item">
                <div class="stat-num">4.9</div>
                <div class="stat-label">Rating Rata-rata</div>
            </div>
            <div class="stat-item">
                <div class="stat-num">4+</div>
                <div class="stat-label">Tahun Beroperasi</div>
            </div>
        </div>
    </section>
 
    <!-- TEAM -->
    <section class="team-section">
        <div class="team-inner">
            <div class="team-header">
                <div class="section-label" style="justify-content:center;">Tim Kami</div>
                <h2>Orang-orang di balik<br><em>setiap cangkir</em></h2>
            </div>
            <div class="team-grid">
                <div class="team-card">
                    <div class="team-photo alicia">
                        <div class="team-photo-initial">Al</div>
                    </div>
                    <div class="team-info">
                        <div class="team-name">Alicia</div>
                        <div class="team-role">Head of Operations</div>
                        <p class="team-bio">Wajah hangat di balik operasional PLANOVA. Alicia memastikan setiap tamu mendapatkan pengalaman yang tak terlupakan dari momen pertama hingga akhir.</p>
                        <a href="https://wa.me/6288268155481" target="_blank" class="team-wa">
                            <i class="fab fa-whatsapp"></i> +62 882-6815-5481
                        </a>
                    </div>
                </div>
                <div class="team-card">
                    <div class="team-photo iyan">
                        <div class="team-photo-initial">Iy</div>
                    </div>
                    <div class="team-info">
                        <div class="team-name">Iyan</div>
                        <div class="team-role">Lead Barista</div>
                        <p class="team-bio">Ahli di balik setiap racikan sempurna. Iyan memiliki pengetahuan mendalam tentang asal-usul biji kopi dan teknik brewing yang menghasilkan cita rasa terbaik.</p>
                        <a href="https://wa.me/6289513512440" target="_blank" class="team-wa">
                            <i class="fab fa-whatsapp"></i> +62 895-1351-2440
                        </a>
                    </div>
                </div>
                <div class="team-card">
                    <div class="team-photo zahra">
                        <div class="team-photo-initial">Za</div>
                    </div>
                    <div class="team-info">
                        <div class="team-name">Zahra</div>
                        <div class="team-role">Guest Relations</div>
                        <p class="team-bio">Zahra adalah jembatan antara PLANOVA dan para tamu. Dengan senyum tulus dan respons cepat, ia siap membantu setiap pertanyaan dan kebutuhan reservasimu.</p>
                        <a href="https://wa.me/6208972103063" target="_blank" class="team-wa">
                            <i class="fab fa-whatsapp"></i> +62 897-2103-063
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>


    {{-- ═══════════════════ FOOTER ═══════════════════ --}}
    <footer>
        <div class="footer-brand">
            <span class="footer-logo-text">PLANO<span>VA</span></span>
        </div>
        <p class="footer-copy">&#169; {{ date('Y') }} PLANOVA. Hak cipta dilindungi.</p>
        <ul class="footer-links">
            <li><a href="#">Kebijakan Privasi</a></li>
            <li><a href="#">Syarat &amp; Ketentuan</a></li>
            <li><a href="{{ route('home') }}#kontak">Kontak</a></li>
        </ul>
    </footer>

    {{-- ═══════════════════ JAVASCRIPT ═══════════════════ --}}
    <script>
        // Navbar scroll effect
        document.addEventListener('DOMContentLoaded', function () {
            const nav = document.getElementById('mainNav');
            const onScroll = () => {
                nav.classList.toggle('scrolled', window.scrollY > 40);
            };
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
        });

        // Reveal on scroll
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

        // Mobile menu toggle
        function toggleMobileMenu() {
            const navLinks = document.querySelector('.nav-links');
            if (!navLinks) return;
            const isHidden = navLinks.style.display !== 'flex';
            navLinks.style.display        = isHidden ? 'flex' : 'none';
            navLinks.style.flexDirection  = 'column';
            navLinks.style.position       = 'absolute';
            navLinks.style.top            = '100%';
            navLinks.style.left           = '0';
            navLinks.style.right          = '0';
            navLinks.style.background     = 'rgba(10,10,10,0.98)';
            navLinks.style.padding        = '20px';
            navLinks.style.borderBottom   = '1px solid rgba(255,255,255,0.08)';
        }

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (href !== '#' && href.startsWith('#')) {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    </script>

</body>
</html>
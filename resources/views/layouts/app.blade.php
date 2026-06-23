<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>StafGymChampion — @yield('title')</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Rajdhani:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0;}
        :root{--red:#e8001d;--red2:#ff2040;--red3:#8b0010;--dark:#060608;--dark2:#0a0a10;--gold:#c9a84c;--text:#f0f0f0;--muted:#5a5a7a;--success:#2ecc71;--warning:#f5a623;--border:rgba(232,0,29,0.18);--font-d:'Bebas Neue',sans-serif;--font-b:'Rajdhani',sans-serif;}
        body{background:var(--dark2);font-family:var(--font-b);color:var(--text);min-height:100vh;}
        .hdr{background:rgba(4,4,6,0.98);border-bottom:1px solid var(--border);padding:0 24px;height:54px;display:flex;align-items:center;gap:12px;position:sticky;top:0;z-index:100;}
        .hdr::after{content:'';position:absolute;bottom:0;left:0;right:0;height:1px;background:linear-gradient(90deg,transparent,var(--red) 40%,var(--red2) 50%,var(--red) 60%,transparent);}
        .hdr-logo-text{font-family:var(--font-d);font-size:20px;letter-spacing:3px;color:var(--red2);text-decoration:none;}
        .hdr-logo-text span{color:rgba(255,255,255,0.3);}
        .hdr-nav{display:flex;gap:2px;margin-left:12px;}
        .nav-link{padding:6px 16px;border-radius:2px;text-decoration:none;color:var(--muted);font-size:11px;letter-spacing:2px;text-transform:uppercase;transition:all 0.2s;border:1px solid transparent;}
        .nav-link:hover,.nav-link.active{background:rgba(232,0,29,0.15);color:var(--red2);border-color:rgba(232,0,29,0.3);}
        .hdr-right{margin-left:auto;display:flex;align-items:center;gap:10px;}
        .usr-chip{display:flex;align-items:center;gap:8px;background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:20px;padding:4px 14px 4px 6px;}
        .usr-av{width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-family:var(--font-d);font-size:11px;}
        .usr-nm{font-size:12px;font-weight:600;letter-spacing:1px;}
        .role-badge{font-size:9px;padding:1px 8px;border-radius:10px;font-weight:700;text-transform:uppercase;letter-spacing:1px;}
        .role-owner{background:rgba(232,0,29,0.2);color:var(--red2);}
        .role-staff{background:rgba(201,168,76,0.2);color:var(--gold);}
        .logout-form button{background:transparent;border:1px solid rgba(255,255,255,0.08);color:var(--muted);padding:6px 14px;border-radius:2px;font-size:10px;letter-spacing:2px;text-transform:uppercase;cursor:pointer;font-family:var(--font-b);transition:all 0.2s;}
        .logout-form button:hover{border-color:var(--red);color:var(--red2);}
        .main{padding:28px 24px;}
        .page-title{font-family:var(--font-d);font-size:32px;letter-spacing:3px;margin-bottom:4px;}
        .page-sub{font-size:11px;letter-spacing:2px;color:var(--muted);text-transform:uppercase;margin-bottom:24px;}
        .alert{padding:12px 16px;border-radius:2px;margin-bottom:20px;font-size:12px;letter-spacing:1px;border-left:3px solid;}
        .alert-success{background:rgba(46,204,113,0.08);border-color:var(--success);color:var(--success);}
        .alert-error{background:rgba(232,0,29,0.08);border-color:var(--red);color:var(--red2);}
        .stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:24px;}
        .stat-card{background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.07);border-radius:2px;padding:16px;position:relative;}
        .stat-card::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;}
        .stat-card.red::before{background:var(--red);}
        .stat-card.gold::before{background:var(--gold);}
        .stat-card.green::before{background:var(--success);}
        .stat-card.blue::before{background:#4a9eff;}
        .stat-label{font-size:9px;letter-spacing:3px;color:var(--muted);text-transform:uppercase;margin-bottom:6px;font-weight:700;}
        .stat-value{font-family:var(--font-d);font-size:36px;letter-spacing:2px;line-height:1;}
        .stat-sub{font-size:10px;color:var(--muted);margin-top:4px;letter-spacing:1px;}
        .tbl-wrap{background:rgba(255,255,255,0.02);border:1px solid rgba(255,255,255,0.06);border-radius:2px;overflow:hidden;}
        table{width:100%;border-collapse:collapse;font-size:13px;}
        thead tr{background:rgba(232,0,29,0.04);border-bottom:1px solid var(--border);}
        th{padding:10px 14px;font-size:9px;letter-spacing:2px;text-transform:uppercase;color:var(--muted);text-align:left;}
        td{padding:11px 14px;border-bottom:1px solid rgba(255,255,255,0.03);}
        tbody tr:hover td{background:rgba(255,255,255,0.02);}
        tbody tr.row-expired td{background:rgba(232,0,29,0.025);}
        .badge{display:inline-block;padding:3px 10px;border-radius:2px;font-size:10px;font-weight:700;letter-spacing:1px;text-transform:uppercase;}
        .badge-active{background:rgba(46,204,113,0.12);color:var(--success);border:1px solid rgba(46,204,113,0.25);}
        .badge-expiring{background:rgba(245,166,35,0.12);color:var(--warning);border:1px solid rgba(245,166,35,0.25);}
        .badge-expired{background:rgba(232,0,29,0.12);color:var(--red2);border:1px solid rgba(232,0,29,0.25);}
        .staff-pill{padding:2px 8px;border-radius:2px;font-size:9px;font-weight:700;letter-spacing:1px;text-transform:uppercase;}
        .staff-youssef{background:rgba(88,166,255,0.12);color:#58a6ff;}
        .staff-ahmed{background:rgba(63,185,80,0.12);color:#3fb950;}
        .member-av{width:30px;height:30px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-family:var(--font-d);font-size:11px;margin-right:8px;vertical-align:middle;border:1px solid rgba(255,255,255,0.08);}
        .form-card{background:rgba(255,255,255,0.025);border:1px solid rgba(255,255,255,0.07);border-radius:2px;padding:28px;}
        .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
        .form-group{display:flex;flex-direction:column;gap:6px;}
        .form-group.full{grid-column:1/-1;}
        .form-label{font-size:9px;letter-spacing:3px;text-transform:uppercase;color:var(--muted);font-weight:700;}
        .form-input{background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.09);border-radius:2px;padding:10px 14px;color:var(--text);font-size:13px;font-family:var(--font-b);font-weight:500;outline:none;transition:all 0.2s;}
        .form-input:focus{border-color:var(--red);background:rgba(232,0,29,0.04);box-shadow:0 0 0 2px rgba(232,0,96,0.08);}
        .form-input::placeholder{color:rgba(255,255,255,0.2);}
        select.form-input option{background:#0a0a10;}
        .form-divider{grid-column:1/-1;border-top:1px solid rgba(232,0,29,0.1);margin:4px 0;}
        .form-section{grid-column:1/-1;font-size:9px;letter-spacing:3px;color:var(--red2);font-weight:700;text-transform:uppercase;}
        .price-wrap{position:relative;}
        .price-wrap .form-input{padding-right:42px;}
        .price-suffix{position:absolute;right:12px;top:50%;transform:translateY(-50%);color:var(--gold);font-size:12px;font-weight:700;pointer-events:none;}
        .form-error{font-size:10px;color:var(--red2);margin-top:3px;}
        .btn{padding:10px 20px;border:none;border-radius:2px;cursor:pointer;font-family:var(--font-d);letter-spacing:2px;font-size:16px;transition:all 0.2s;text-decoration:none;display:inline-block;}
        .btn-primary{background:linear-gradient(135deg,var(--red3),var(--red));color:white;position:relative;overflow:hidden;}
        .btn-primary:hover{box-shadow:0 0 20px rgba(232,0,29,0.4);}
        .btn-outline{background:transparent;border:1px solid rgba(255,255,255,0.12);color:var(--muted);}
        .btn-outline:hover{border-color:var(--red);color:var(--red2);}
        .btn-danger{background:rgba(232,0,29,0.15);border:1px solid rgba(232,0,29,0.3);color:var(--red2);}
        .btn-danger:hover{background:var(--red);color:white;}
        .btn-sm{padding:5px 12px;font-size:12px;}
        .filters-row{display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;align-items:center;}
        .filter-btn{padding:5px 14px;border-radius:2px;border:1px solid rgba(255,255,255,0.08);background:transparent;color:var(--muted);font-size:10px;letter-spacing:2px;text-transform:uppercase;cursor:pointer;font-family:var(--font-b);text-decoration:none;transition:all 0.2s;}
        .filter-btn:hover,.filter-btn.active{background:rgba(232,0,29,0.15);color:var(--red2);border-color:rgba(232,0,29,0.4);}
        .search-box{background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.09);border-radius:2px;padding:7px 14px;color:var(--text);font-family:var(--font-b);font-size:12px;outline:none;min-width:220px;letter-spacing:1px;}
        .search-box:focus{border-color:var(--red);}
        .section-hdr{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;}
        .section-title{font-family:var(--font-d);font-size:20px;letter-spacing:2px;}
        .days-note{font-size:10px;margin-top:2px;letter-spacing:1px;}
        .days-expired{color:var(--red2);}
        .days-soon{color:var(--warning);}
        .days-ok{color:var(--muted);}
        .price-cell{font-family:var(--font-d);font-size:15px;letter-spacing:1px;color:var(--gold);}
    </style>
</head>
<body>

<header class="hdr">
    <a href="#" class="hdr-logo-text">StafGym<span>Champions</span></a>

    <nav class="hdr-nav">
        @auth
            @if(auth()->user()->isOwner())
                {{-- OWNER LINKS --}}
                <a href="{{ route('owner.dashboard') }}"
                   class="nav-link {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('owner.staff.index') }}"
                   class="nav-link {{ request()->routeIs('owner.staff.*') ? 'active' : '' }}">Staff</a>
                <a href="{{ route('owner.supplements.index') }}"
                   class="nav-link {{ request()->routeIs('owner.supplements.*') ? 'active' : '' }}">Supplements</a>
            @else
                {{-- STAFF LINKS --}}
                <a href="{{ route('staff.members.index') }}"
                   class="nav-link {{ request()->routeIs('staff.members.index') ? 'active' : '' }}">My Members</a>
                <a href="{{ route('staff.members.create') }}"
                   class="nav-link {{ request()->routeIs('staff.members.create') ? 'active' : '' }}">Add Member</a>
                <a href="{{ route('staff.supplements.index') }}"
                   class="nav-link {{ request()->routeIs('staff.supplements.*') ? 'active' : '' }}">Supplements</a>
            @endif
        @endauth
    </nav>

    <div class="hdr-right">
        @auth
        @php $u = auth()->user(); @endphp
        <div class="usr-chip">
            <div class="usr-av" style="background:{{ $u->isOwner() ? 'rgba(232,0,29,0.25)' : 'rgba(201,168,76,0.25)' }};color:{{ $u->isOwner() ? '#ff2040' : '#c9a84c' }};">
                {{ strtoupper(substr($u->name, 0, 1)) }}
            </div>
            <div>
                <div class="usr-nm">{{ $u->name }}</div>
                <div class="role-badge {{ $u->isOwner() ? 'role-owner' : 'role-staff' }}">
                    {{ strtoupper($u->role) }}
                </div>
            </div>
        </div>
        <form class="logout-form" action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">LOGOUT</button>
        </form>
        @endauth
    </div>
</header>

<main class="main">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @yield('content')
</main>

</body>
</html>
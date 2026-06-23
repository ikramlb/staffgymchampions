@extends('layouts.app')
@section('title','Owner Dashboard')

@section('content')
<!-- Fonts & Icons Placeholder (Ensure you have Inter or similar font) -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    :root {
        --primary: #c9a84c;
        --surface: #0d1117;
        --card: rgba(22, 27, 34, 0.7);
        --border: rgba(255, 255, 255, 0.05);
        --text-main: #e6edf3;
        --text-dim: #8b949e;
        --success: #238636;
        --warning: #d29922;
        --danger: #f85149;
        --info: #58a6ff;
    }

    body {
        background-color: var(--surface);
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: var(--text-main);
    }

    .dashboard-wrapper {
        padding: 40px 20px;
        max-width: 1400px;
        margin: 0 auto;
    }

    /* Modern Animations */
    @keyframes slideUpFade {
        from { opacity: 0; transform: translateY(30px); filter: blur(10px); }
        to { opacity: 1; transform: translateY(0); filter: blur(0); }
    }

    .animate-reveal {
        opacity: 0;
        animation: slideUpFade 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
    }

    /* Stats Grid Custom Layout */
    .hero-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
        margin-bottom: 48px;
    }

    .glass-card {
        background: var(--card);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid var(--border);
        border-radius: 24px;
        padding: 28px;
        transition: all 0.3s ease;
    }

    .glass-card:hover {
        border-color: rgba(201, 168, 76, 0.3);
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.4);
    }

    .stat-label {
        font-size: 13px;
        font-weight: 600;
        color: var(--text-dim);
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .stat-value {
        font-size: 42px;
        font-weight: 800;
        margin: 12px 0;
        display: block;
    }

    /* Staff Distribution Section */
    .staff-section {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 20px;
        margin-bottom: 50px;
    }

    .staff-card {
        position: relative;
        overflow: hidden;
        border-left: 4px solid var(--primary);
    }

    .staff-card::after {
        content: '';
        position: absolute;
        top: -50%; right: -50%;
        width: 100%; height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.03) 0%, transparent 70%);
        pointer-events: none;
    }

    /* Professional Table Design */
    .table-container {
        background: var(--card);
        border-radius: 28px;
        border: 1px solid var(--border);
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        overflow: hidden;
    }

    .custom-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .custom-table th {
        background: rgba(255,255,255,0.02);
        padding: 20px 24px;
        color: var(--text-dim);
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        border-bottom: 1px solid var(--border);
    }

    .custom-table td {
        padding: 18px 24px;
        border-bottom: 1px solid var(--border);
        vertical-align: middle;
        transition: background 0.2s ease;
    }

    .custom-table tr:last-child td { border-bottom: none; }

    .custom-table tr:hover td {
        background: rgba(255,255,255,0.015);
    }

    /* Filters & Search */
    .control-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        gap: 16px;
    }

    .filter-pills {
        display: flex;
        gap: 10px;
        background: rgba(255,255,255,0.03);
        padding: 6px;
        border-radius: 16px;
    }

    .pill-btn {
        padding: 10px 20px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-dim);
        transition: all 0.3s;
        text-decoration: none;
    }

    .pill-btn.active {
        background: var(--primary);
        color: #000;
        box-shadow: 0 4px 12px rgba(201, 168, 76, 0.2);
    }

    .search-input-wrapper {
        position: relative;
        flex-grow: 1;
        max-width: 400px;
    }

    .search-input {
        width: 100%;
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 12px 20px;
        color: #fff;
        outline: none;
        transition: 0.3s;
    }

    .search-input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(201, 168, 76, 0.1);
    }

    /* Avatars & Badges */
    .avatar-square {
        width: 44px; height: 44px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-weight: 800; font-size: 14px;
        box-shadow: inset 0 0 10px rgba(0,0,0,0.2);
    }

    .status-badge {
        padding: 6px 14px;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .status-badge::before {
        content: ''; width: 6px; height: 6px; border-radius: 50%;
    }

    .badge-active { background: rgba(35, 134, 54, 0.15); color: #3fb950; }
    .badge-active::before { background: #3fb950; }

    .badge-soon { background: rgba(210, 153, 34, 0.15); color: #d29922; }
    .badge-soon::before { background: #d29922; }

    .badge-expired { background: rgba(248, 81, 73, 0.15); color: #f85149; }
    .badge-expired::before { background: #f85149; }

    .currency { color: var(--primary); font-weight: 800; font-size: 16px; }

</style>

<div class="dashboard-wrapper">
    
    <!-- Header -->
    <header class="animate-reveal" style="margin-bottom: 40px; display: flex; justify-content: space-between; align-items: flex-end;">
        <div>
            <h4 style="color: var(--primary); font-weight: 700; margin-bottom: 8px; letter-spacing: 2px;">OVERVIEW</h4>
            <h1 style="font-size: 36px; font-weight: 800; margin: 0;"> Owner Management <span style="color: rgba(209, 29, 29, 0.4);">Console</span></h1>
            <p style="color:var(--text-muted); font-size: 14px;">Reviewing all memberships managed by your staff.</p>
        </div>
        <div style="text-align: right;">
            <p style="color: var(--text-dim); font-size: 13px; margin-bottom: 5px;">Current Server Time</p>
            <div style="font-weight: 700;">{{ now()->format('H:i') }} • {{ now()->format('d M, Y') }}</div>
        </div>
    </header>

    <!-- Global Stats -->
    <div class="hero-stats animate-reveal" style="animation-delay: 0.1s;">
        <div class="glass-card">
            <span class="stat-label">System Members</span>
            <span class="stat-value">{{ number_format($stats['total']) }}</span>
            <div style="height: 4px; width: 40%; background: var(--primary); border-radius: 2px;"></div>
        </div>
        <div class="glass-card">
            <span class="stat-label" style="color: #3fb950;">Active Now</span>
            <span class="stat-value" style="color: #3fb950;">{{ number_format($stats['active']) }}</span>
            <span style="font-size: 12px; color: var(--text-dim);">Live subscriptions</span>
        </div>
        <div class="glass-card">
            <span class="stat-label" style="color: #d29922;">Expiring Soon</span>
            <span class="stat-value" style="color: #d29922;">{{ number_format($stats['expiring_soon']) }}</span>
            <span style="font-size: 12px; color: var(--text-dim);">Critical within 7 days</span>
        </div>
        <div class="glass-card">
            <span class="stat-label" style="color: #f85149;">Revenue Loss</span>
            <span class="stat-value" style="color: #f85149;">{{ number_format($stats['expired']) }}</span>
            <span style="font-size: 12px; color: var(--text-dim);">Expired accounts</span>
        </div>
    </div>

    <!-- Staff Section -->
    <h3 class="animate-reveal" style="font-size: 18px; margin-bottom: 20px; animation-delay: 0.2s;">Staff Performance</h3>
    <div class="staff-section animate-reveal" style="animation-delay: 0.3s;">
        @foreach($staffStats as $ss)
        @php 
            $n = strtolower($ss['user']->name);
            $color = ['youssef'=>'#58a6ff','ahmed'=>'#3fb950'][$n] ?? '#c9a84c';
            $softColor = $color . '22';
        @endphp
        <div class="glass-card staff-card" style="border-left-color: {{ $color }};">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h4 style="margin:0; font-weight: 700; color: {{ $color }};">{{ strtoupper($ss['user']->name) }}</h4>
                <span style="background: {{ $softColor }}; color: {{ $color }}; padding: 4px 12px; border-radius: 8px; font-size: 12px; font-weight: 700;">
                    {{ $ss['total'] }} Total
                </span>
            </div>
            <div style="display: flex; gap: 15px;">
                <div style="flex: 1;">
                    <div style="font-size: 10px; color: var(--text-dim);">ACTIVE</div>
                    <div style="font-weight: 700; color: #3fb950;">{{ $ss['active'] }}</div>
                </div>
                <div style="flex: 1; border-left: 1px solid var(--border); padding-left: 15px;">
                    <div style="font-size: 10px; color: var(--text-dim);">EXPIRED</div>
                    <div style="font-weight: 700; color: #f85149;">{{ $ss['expired'] }}</div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Controls -->
    <div class="control-bar animate-reveal" style="animation-delay: 0.4s;">
        <div class="filter-pills">
            <a href="{{ route('owner.dashboard',['status'=>'all']) }}" class="pill-btn {{ !request('status')||request('status')==='all'?'active':'' }}">All</a>
            <a href="{{ route('owner.dashboard',['status'=>'active']) }}" class="pill-btn {{ request('status')==='active'?'active':'' }}">Active</a>
            <a href="{{ route('owner.dashboard',['status'=>'expired']) }}" class="pill-btn {{ request('status')==='expired'?'active':'' }}">Expired</a>
        </div>

        <form method="GET" action="{{ route('owner.dashboard') }}" class="search-input-wrapper" style="display:flex; gap: 10px;">
            <input type="text" name="search" class="search-input" placeholder="Search by name, phone or CIN..." value="{{ request('search') }}">
            <button type="submit" style="background: var(--primary); border:none; padding: 0 20px; border-radius: 16px; font-weight:700; cursor:pointer;">FIND</button>
            @if(request()->hasAny(['search','status','staff_id']))
                <a href="{{ route('owner.dashboard') }}" style="display:flex; align-items:center; color: var(--text-dim); text-decoration:none;"><small>Reset</small></a>
            @endif
        </form>
    </div>

    <!-- Main Table -->
    <div class="table-container animate-reveal" style="animation-delay: 0.5s;">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Member Profile</th>
                    <th>Identity & Contact</th>
                    <th>Subscription</th>
                    <th>Timeline</th>
                    <th>Status</th>
                    <th>Revenue</th>
                    <th>Assigned Staff</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $m)
                @php
                    $sn = strtolower($m->creator->name);
                    $sColor = ['youssef'=>'#58a6ff','ahmed'=>'#3fb950'][$sn] ?? '#c9a84c';
                    $sBg = $sColor . '15';
                @endphp
                <tr>
                    <td>
                        <div style="display: flex; align-items: center; gap: 14px;">
                            <div class="avatar-square" style="background: {{ $sBg }}; color: {{ $sColor }}; border: 1px solid {{ $sColor }}33;">
                                {{ $m->initials }}
                            </div>
                            <div style="font-weight: 700; font-size: 15px;">{{ $m->full_name }}</div>
                        </div>
                    </td>
                    <td>
                        <div style="font-family: 'JetBrains Mono', monospace; font-size: 13px; color: var(--text-main);">{{ $m->cin }}</div>
                        <div style="font-size: 12px; color: var(--text-dim);">{{ $m->phone }}</div>
                    </td>
                    <td>
                        <div style="font-weight: 600; font-size: 13px;">{{ $m->subscription_label }}</div>
                    </td>
                    <td>
                        <div style="font-weight: 600;">{{ $m->end_date->format('d/m/Y') }}</div>
                        @if($m->days_left < 0)
                            <div style="color:var(--danger); font-size: 11px; font-weight: 700;">Overdue {{ abs($m->days_left) }}d</div>
                        @elseif($m->days_left <= 7)
                            <div style="color:var(--warning); font-size: 11px; font-weight: 700;">Only {{ $m->days_left }}d left</div>
                        @else
                            <div style="color:var(--success); font-size: 11px; font-weight: 700;">{{ $m->days_left }}d remaining</div>
                        @endif
                    </td>
                    <td>
                        @if($m->status==='active')
                            <span class="status-badge badge-active">Active</span>
                        @elseif($m->status==='expiring_soon')
                            <span class="status-badge badge-soon">Expiring</span>
                        @else
                            <span class="status-badge badge-expired">Inactive</span>
                        @endif
                    </td>
                    <td><span class="currency">{{ number_format($m->price,0) }} <small style="font-size: 10px;">DH</small></span></td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <div style="width: 8px; height: 8px; border-radius: 50%; background: {{ $sColor }};"></div>
                            <span style="font-size: 12px; font-weight: 700; color: {{ $sColor }}; text-transform: uppercase;">{{ $m->creator->name }}</span>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="padding: 100px 0; text-align: center;">
                        <div style="font-size: 40px; margin-bottom: 10px;">🔍</div>
                        <h3 style="color: var(--text-dim); font-weight: 500;">No members found matching your criteria.</h3>
                        <a href="{{ route('owner.dashboard') }}" style="color: var(--primary);">Clear all filters</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div style="margin-top: 40px; display: flex; justify-content: center;">
        {{ $members->links() }}
    </div>
</div>

<script>
    // Smooth entrance logic for staggered cards
    document.querySelectorAll('.animate-reveal').forEach((el, i) => {
        el.style.animationDelay = `${i * 0.1}s`;
    });
</script>
@endsection
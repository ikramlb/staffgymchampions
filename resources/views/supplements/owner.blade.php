@extends('layouts.app')
@section('title', 'Supplement Sales — Overview')
@section('content')

<div class="page-title">Supplement Sales</div>
<div class="page-sub">All supplement sales by your staff</div>

{{-- GLOBAL STATS --}}
<div class="stats-grid" style="margin-bottom:24px;">
    <div class="stat-card gold">
        <div class="stat-label">Total Revenue</div>
        <div class="stat-value" style="color:var(--gold);">{{ number_format($stats['total_revenue'], 0, '.', ' ') }}</div>
        <div class="stat-sub">DH — all time</div>
    </div>
    <div class="stat-card green">
        <div class="stat-label">This Month</div>
        <div class="stat-value" style="color:var(--success);">{{ number_format($stats['month_revenue'], 0, '.', ' ') }}</div>
        <div class="stat-sub">DH</div>
    </div>
    <div class="stat-card blue">
        <div class="stat-label">Total Scoops Sold</div>
        <div class="stat-value" style="color:#4a9eff;">{{ number_format($stats['total_scoops'], 0) }}</div>
        <div class="stat-sub">scoops</div>
    </div>
    <div class="stat-card red">
        <div class="stat-label">Products</div>
        <div class="stat-value" style="color:var(--red2);">4</div>
        <div class="stat-sub">types tracked</div>
    </div>
</div>

{{-- PER PRODUCT BREAKDOWN --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:24px;">
@php
    $pColors = [
        'preworkout' => ['color'=>'var(--red2)',     'border'=>'rgba(232,0,29,0.5)'],
        'creatine'   => ['color'=>'#4a9eff',         'border'=>'rgba(74,158,255,0.5)'],
        'whey'       => ['color'=>'var(--success)',  'border'=>'rgba(46,204,113,0.5)'],
        'protein'    => ['color'=>'var(--gold)',      'border'=>'rgba(201,168,76,0.5)'],
    ];
    $pLabels = ['preworkout'=>'Pre-Workout','creatine'=>'Creatine','whey'=>'Whey','protein'=>'Protein'];
@endphp
@foreach(['preworkout','creatine','whey','protein'] as $prod)
@php
    $row = $stats['by_product']->firstWhere('product', $prod);
    $pc  = $pColors[$prod];
@endphp
<div class="stat-card" style="border-top:2px solid {{ $pc['border'] }};">
    <div class="stat-label" style="color:{{ $pc['color'] }};">{{ $pLabels[$prod] }}</div>
    <div class="stat-value" style="color:{{ $pc['color'] }};font-size:26px;">
        {{ $row ? number_format($row->revenue, 0, '.', ' ') : 0 }}
        <span style="font-size:12px;font-weight:400;">DH</span>
    </div>
    <div class="stat-sub">{{ $row ? number_format($row->scoops) : 0 }} scoops</div>
</div>
@endforeach
</div>

{{-- PER STAFF BREAKDOWN --}}
<div style="display:grid;grid-template-columns:repeat({{ $staffUsers->count() }},1fr);gap:12px;margin-bottom:28px;">
@php
    $sColors = ['youssef'=>'#58a6ff','ahmed'=>'#3fb950'];
@endphp
@foreach($staffUsers as $su)
@php
    $sn  = strtolower($su->name);
    $sc  = $sColors[$sn] ?? '#c9a84c';
    $rev = $stats['by_staff']->firstWhere('user_id', $su->id);
@endphp
<div class="stat-card" style="border-top:2px solid {{ $sc }};">
    <div class="stat-label" style="color:{{ $sc }};">{{ $su->name }}</div>
    <div class="stat-value" style="color:{{ $sc }};font-size:24px;">
        {{ $rev ? number_format($rev->revenue, 0, '.', ' ') : 0 }}
        <span style="font-size:11px;font-weight:400;">DH</span>
    </div>
    <div class="stat-sub">supplement revenue</div>
</div>
@endforeach
</div>

{{-- FILTERS --}}
<form method="GET" action="{{ route('owner.supplements.index') }}">
<div class="filters-row">
    {{-- Staff filter --}}
    <a href="{{ route('owner.supplements.index', array_merge(request()->query(), ['staff_id'=>'all'])) }}"
       class="filter-btn {{ !request('staff_id')||request('staff_id')==='all'?'active':'' }}">All Staff</a>
    @foreach($staffUsers as $su)
    <a href="{{ route('owner.supplements.index', array_merge(request()->query(), ['staff_id'=>$su->id])) }}"
       class="filter-btn {{ request('staff_id')==$su->id?'active':'' }}">{{ $su->name }}</a>
    @endforeach

    <span style="color:var(--muted);font-size:11px;padding:0 4px;">|</span>

    {{-- Product filter --}}
    <a href="{{ route('owner.supplements.index', array_merge(request()->query(), ['product'=>'all'])) }}"
       class="filter-btn {{ !request('product')||request('product')==='all'?'active':'' }}">All Products</a>
    @foreach(['preworkout'=>'Pre-Workout','creatine'=>'Creatine','whey'=>'Whey','protein'=>'Protein'] as $val=>$lbl)
    <a href="{{ route('owner.supplements.index', array_merge(request()->query(), ['product'=>$val])) }}"
       class="filter-btn {{ request('product')===$val?'active':'' }}">{{ $lbl }}</a>
    @endforeach

    <span style="color:var(--muted);font-size:11px;padding:0 4px;">|</span>

    {{-- Month filter --}}
    <input type="month" name="month" class="search-box" style="min-width:160px;"
           value="{{ request('month') }}">
    <button type="submit" class="btn btn-primary btn-sm">Filter</button>
    @if(request()->hasAny(['staff_id','product','month']))
        <a href="{{ route('owner.supplements.index') }}" class="btn btn-outline btn-sm">Reset</a>
    @endif
</div>
</form>

{{-- SALES TABLE --}}
<div class="section-hdr">
    <div class="section-title">All Sales</div>
</div>

<div class="tbl-wrap">
<table>
<thead>
    <tr>
        <th>Date</th>
        <th>Staff</th>
        <th>Product</th>
        <th>Scoops</th>
        <th>Price / Scoop</th>
        <th>Total</th>
        <th>Notes</th>
    </tr>
</thead>
<tbody>
@forelse($sales as $sale)
@php
    $colors = [
        'preworkout' => ['bg'=>'rgba(232,0,29,0.12)',   'color'=>'var(--red2)'],
        'creatine'   => ['bg'=>'rgba(88,166,255,0.12)', 'color'=>'#58a6ff'],
        'whey'       => ['bg'=>'rgba(46,204,113,0.12)', 'color'=>'var(--success)'],
        'protein'    => ['bg'=>'rgba(201,168,76,0.12)', 'color'=>'var(--gold)'],
    ];
    $c  = $colors[$sale->product] ?? ['bg'=>'rgba(255,255,255,0.08)','color'=>'var(--muted)'];
    $sn = strtolower($sale->staff->name);
    $sc = ['youssef'=>'#58a6ff','ahmed'=>'#3fb950'][$sn] ?? '#c9a84c';
    $sb = ['youssef'=>'rgba(88,166,255,0.2)','ahmed'=>'rgba(63,185,80,0.2)'][$sn] ?? 'rgba(201,168,76,0.2)';
@endphp
<tr>
    <td style="color:var(--muted);font-size:12px;letter-spacing:1px;">
        {{ $sale->sale_date->format('d/m/Y') }}
    </td>
    <td>
        <span class="member-av" style="background:{{ $sb }};color:{{ $sc }};width:24px;height:24px;font-size:10px;">
            {{ strtoupper(substr($sale->staff->name, 0, 1)) }}
        </span>
        {{ $sale->staff->name }}
    </td>
    <td>
        <span class="badge" style="background:{{ $c['bg'] }};color:{{ $c['color'] }};border:1px solid {{ $c['color'] }}33;">
            {{ $sale->product_label }}
        </span>
    </td>
    <td style="font-size:15px;font-weight:600;">
        {{ $sale->scoops }}
        <span style="font-size:10px;color:var(--muted);font-weight:400;">sc</span>
    </td>
    <td style="color:var(--muted);">{{ number_format($sale->price_per_scoop, 2) }} DH</td>
    <td class="price-cell">{{ number_format($sale->total, 0, '.', ' ') }} DH</td>
    <td style="color:var(--muted);font-size:12px;">{{ $sale->notes ?? '—' }}</td>
</tr>
@empty
<tr>
    <td colspan="7" style="text-align:center;padding:32px;color:var(--muted);font-size:11px;letter-spacing:2px;text-transform:uppercase;">
        No supplement sales recorded
    </td>
</tr>
@endforelse
</tbody>
</table>
</div>
{{ $sales->links() }}

@endsection
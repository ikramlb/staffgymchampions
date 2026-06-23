@extends('layouts.app')
@section('title', 'Supplement Sales')
@section('content')

<div class="page-title">Supplement Sales</div>
<div class="page-sub">Record your supplement sales — {{ auth()->user()->name }}</div>

{{-- Quick stats --}}
<div class="stats-grid" style="grid-template-columns: repeat(2, 1fr); max-width: 500px; margin-bottom: 28px;">
    <div class="stat-card green">
        <div class="stat-label">Today</div>
        <div class="stat-value" style="color:var(--success); font-size:28px;">
            {{ number_format($totalToday, 0, '.', ' ') }} DH
        </div>
    </div>
    <div class="stat-card gold">
        <div class="stat-label">This Month</div>
        <div class="stat-value" style="color:var(--gold); font-size:28px;">
            {{ number_format($totalMonth, 0, '.', ' ') }} DH
        </div>
    </div>
</div>

{{-- FORM --}}
<div class="form-card" style="max-width:720px; margin-bottom:32px;">
    <div style="font-size:11px;font-weight:600;letter-spacing:4px;text-transform:uppercase;color:var(--red2);margin-bottom:20px;">
        Record New Sale
    </div>
    <form method="POST" action="{{ route('staff.supplements.store') }}">
        @csrf
        <div class="form-grid" style="grid-template-columns: 1fr 1fr 1fr 1fr; gap: 14px;">

            <div class="form-group">
                <label class="form-label">Product</label>
                <select name="product" class="form-input" required>
                    <option value="">-- Select --</option>
                    <option value="preworkout" {{ old('product')==='preworkout'?'selected':'' }}>Pre-Workout</option>
                    <option value="creatine"   {{ old('product')==='creatine'  ?'selected':'' }}>Creatine</option>
                    <option value="whey"       {{ old('product')==='whey'      ?'selected':'' }}>Whey</option>
                    <option value="protein"    {{ old('product')==='protein'   ?'selected':'' }}>Protein</option>
                </select>
                @error('product')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Scoops</label>
                <input type="number" name="scoops" class="form-input"
                       placeholder="Ex: 10" min="1" max="500"
                       value="{{ old('scoops') }}" required>
                @error('scoops')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Price / Scoop (DH)</label>
                <div class="price-wrap">
                    <input type="number" name="price_per_scoop" class="form-input"
                           placeholder="15" min="0" step="0.5"
                           value="{{ old('price_per_scoop') }}" required>
                    <span class="price-suffix">DH</span>
                </div>
                @error('price_per_scoop')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Date</label>
                <input type="date" name="sale_date" class="form-input"
                       value="{{ old('sale_date', date('Y-m-d')) }}" required>
                @error('sale_date')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group full" style="grid-column: 1/-1;">
                <label class="form-label">Notes (optional)</label>
                <input type="text" name="notes" class="form-input"
                       placeholder="Ex: Client name, batch number..."
                       value="{{ old('notes') }}">
            </div>

        </div>
        <div style="margin-top:20px; display:flex; align-items:center; gap:16px;">
            <button type="submit" class="btn btn-primary">Record Sale</button>
            <span style="font-size:11px;color:var(--muted);letter-spacing:1px;">
                Total = Scoops × Price per scoop
            </span>
        </div>
    </form>
</div>

{{-- SALES TABLE --}}
<div class="section-hdr">
    <div class="section-title">My Sales History</div>
</div>

<div class="tbl-wrap">
<table>
<thead>
    <tr>
        <th>Date</th>
        <th>Product</th>
        <th>Scoops</th>
        <th>Price / Scoop</th>
        <th>Total</th>
        <th>Notes</th>
        <th>Action</th>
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
    $c = $colors[$sale->product] ?? ['bg'=>'rgba(255,255,255,0.08)', 'color'=>'var(--muted)'];
@endphp
<tr>
    <td style="color:var(--muted);font-size:12px;letter-spacing:1px;">
        {{ $sale->sale_date->format('d/m/Y') }}
    </td>
    <td>
        <span class="badge" style="background:{{ $c['bg'] }};color:{{ $c['color'] }};border:1px solid {{ $c['color'] }}22;">
            {{ $sale->product_label }}
        </span>
    </td>
    <td style="font-size:16px;font-weight:600;letter-spacing:1px;">
        {{ $sale->scoops }}
        <span style="font-size:10px;color:var(--muted);font-weight:400;">scoops</span>
    </td>
    <td style="color:var(--muted);">{{ number_format($sale->price_per_scoop, 2) }} DH</td>
    <td class="price-cell">{{ number_format($sale->total, 0, '.', ' ') }} DH</td>
    <td style="color:var(--muted);font-size:12px;">{{ $sale->notes ?? '—' }}</td>
    <td>
        <form action="{{ route('staff.supplements.destroy', $sale) }}" method="POST"
              onsubmit="return confirm('Delete this sale?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
        </form>
    </td>
</tr>
@empty
<tr>
    <td colspan="7" style="text-align:center;padding:32px;color:var(--muted);font-size:11px;letter-spacing:2px;text-transform:uppercase;">
        No sales recorded yet
    </td>
</tr>
@endforelse
</tbody>
</table>
</div>
{{ $sales->links() }}

@endsection
@extends('layouts.app')
@section('title','My Members')
@section('content')

<div class="section-hdr">
    <div>
        <div class="page-title">MY MEMBERS</div>
        <div class="page-sub">{{ auth()->user()->name }}</div>
    </div>
    <a href="{{ route('staff.members.create') }}" class="btn btn-primary">+ Add</a>
</div>

<form method="GET" action="{{ route('staff.members.index') }}">
<div class="filters-row">
    <a href="{{ route('staff.members.index',['status'=>'all']) }}"
       class="filter-btn {{ !request('status')||request('status')==='all'?'active':'' }}">All</a>
    <a href="{{ route('staff.members.index',['status'=>'active']) }}"
       class="filter-btn {{ request('status')==='active'?'active':'' }}">Active</a>
    <a href="{{ route('staff.members.index',['status'=>'expiring_soon']) }}"
       class="filter-btn {{ request('status')==='expiring_soon'?'active':'' }}">Expiring</a>
    <a href="{{ route('staff.members.index',['status'=>'expired']) }}"
       class="filter-btn {{ request('status')==='expired'?'active':'' }}">Expired</a>
    <input type="text" name="search" class="search-box"
           placeholder="Search..." value="{{ request('search') }}">
    <button type="submit" class="btn btn-primary btn-sm">GO</button>
    @if(request()->hasAny(['search','status']))
        <a href="{{ route('staff.members.index') }}" class="btn btn-outline btn-sm">Reset</a>
    @endif
</div>
</form>

<div class="tbl-wrap">
<table>
<thead>
    <tr>
        <th>Member</th>
        <th>CIN</th>
        <th>Phone</th>
        <th>Subscription</th>
        <th>End Date</th>
        <th>Status</th>
        <th>Price</th>
        <th>Actions</th>
    </tr>
</thead>
<tbody>
@forelse($members as $membre)
<tr class="{{ $membre->status === 'expired' ? 'row-expired' : '' }}">

    <td>
        <span class="member-av" style="background:rgba(255,255,255,0.07);color:var(--gold);">
            {{ $membre->initials }}
        </span>
        {{ $membre->full_name }}
    </td>

    <td style="font-family:monospace;font-size:12px;color:var(--muted);">
        {{ $membre->cin }}
    </td>

    <td style="color:var(--muted);">
        {{ $membre->phone }}
    </td>

    <td>{{ $membre->subscription_label }}</td>

    <td>
        {{ $membre->end_date->format('d/m/Y') }}
        @if($membre->days_left < 0)
            <div class="days-note days-expired">{{ abs($membre->days_left) }} days ago</div>
        @elseif($membre->days_left <= 7)
            <div class="days-note days-soon">{{ $membre->days_left }} days left</div>
        @else
            <div class="days-note days-ok">{{ $membre->days_left }} days left</div>
        @endif
    </td>

    <td>
        @if($membre->status === 'active')
            <span class="badge badge-active">Active</span>
        @elseif($membre->status === 'expiring_soon')
            <span class="badge badge-expiring">Expiring</span>
        @else
            <span class="badge badge-expired">Expired</span>
        @endif
    </td>

    <td class="price-cell">
        {{ number_format($membre->price, 0, '.', ' ') }} DH
    </td>

    <td>
        <div style="display:flex;gap:6px;flex-wrap:wrap;">

            <a href="{{ route('staff.members.edit', $membre) }}"
               class="btn btn-outline btn-sm">Edit</a>

            <a href="{{ route('staff.members.invoice', $membre) }}"
               target="_blank"
               class="btn btn-sm"
               style="background:transparent;border:1px solid rgba(201,168,76,0.3);color:var(--gold);">
                Invoice
            </a>

            <form action="{{ route('staff.members.destroy', $membre) }}"
                  method="POST"
                  onsubmit="return confirm('Delete this member?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Del</button>
            </form>

        </div>
    </td>

</tr>
@empty
<tr>
    <td colspan="8" style="text-align:center;padding:32px;color:var(--muted);font-size:11px;letter-spacing:2px;">
        No members yet —
        <a href="{{ route('staff.members.create') }}" style="color:var(--red2);">Add now</a>
    </td>
</tr>
@endforelse
</tbody>
</table>
</div>

{{ $members->links() }}

@endsection
@extends('layouts.app')
@section('title', 'Staff Management')
@section('content')

{{-- ── CREDENTIALS CARD (shows once after creating staff) ── --}}
@if(session('show_credentials') && session('new_staff_credentials'))
@php $creds = session('new_staff_credentials'); @endphp
<div style="
    background: rgba(201,168,76,0.07);
    border: 1px solid rgba(201,168,76,0.4);
    border-left: 4px solid var(--gold);
    border-radius: 2px;
    padding: 24px 28px;
    margin-bottom: 28px;
    position: relative;
">
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="#c9a84c">
            <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 4l5 2.18V11c0 3.5-2.33 6.79-5 7.93-2.67-1.14-5-4.43-5-7.93V7.18L12 5z"/>
        </svg>
        <span style="font-size:13px;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:var(--gold);">
            New Staff Credentials — Share Once Only
        </span>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;">
        <div style="background:rgba(0,0,0,0.3);border:1px solid rgba(201,168,76,0.2);border-radius:2px;padding:14px;">
            <div style="font-size:9px;letter-spacing:3px;color:var(--muted);text-transform:uppercase;margin-bottom:6px;">Full Name</div>
            <div style="font-size:16px;font-weight:600;letter-spacing:2px;color:var(--text);">{{ $creds['name'] }}</div>
        </div>
        <div style="background:rgba(0,0,0,0.3);border:1px solid rgba(201,168,76,0.2);border-radius:2px;padding:14px;">
            <div style="font-size:9px;letter-spacing:3px;color:var(--muted);text-transform:uppercase;margin-bottom:6px;">Username</div>
            <div style="font-size:16px;font-weight:600;letter-spacing:2px;color:var(--gold);" id="cred-username">{{ $creds['username'] }}</div>
        </div>
        <div style="background:rgba(0,0,0,0.3);border:1px solid rgba(201,168,76,0.2);border-radius:2px;padding:14px;">
            <div style="font-size:9px;letter-spacing:3px;color:var(--muted);text-transform:uppercase;margin-bottom:6px;">Password</div>
            <div style="font-size:16px;font-weight:600;letter-spacing:2px;color:var(--red2);" id="cred-password">{{ $creds['password'] }}</div>
        </div>
    </div>

    <div style="margin-top:16px;display:flex;align-items:center;gap:12px;">
        <button onclick="copyCredentials()" style="background:rgba(201,168,76,0.15);border:1px solid rgba(201,168,76,0.3);color:var(--gold);padding:7px 18px;border-radius:2px;font-family:var(--font);font-size:10px;font-weight:600;letter-spacing:3px;text-transform:uppercase;cursor:pointer;transition:all 0.2s;" onmouseover="this.style.background='rgba(201,168,76,0.25)'" onmouseout="this.style.background='rgba(201,168,76,0.15)'">
            Copy Credentials
        </button>
        <span style="font-size:10px;color:var(--muted);letter-spacing:1px;">
            ⚠ This message will disappear after you leave this page
        </span>
    </div>
</div>

<script>
function copyCredentials() {
    const text = `Username: {{ $creds['username'] }}\nPassword: {{ $creds['password'] }}`;
    navigator.clipboard.writeText(text).then(() => {
        const btn = event.target;
        btn.textContent = 'Copied!';
        btn.style.color = 'var(--success)';
        setTimeout(() => { btn.textContent = 'Copy Credentials'; btn.style.color = 'var(--gold)'; }, 2000);
    });
}
</script>
@endif

{{-- ── PAGE HEADER ── --}}
<div class="section-hdr">
    <div>
        <div class="page-title">Staff Management</div>
        <div class="page-sub">Manage your gym staff accounts</div>
    </div>
    <a href="{{ route('owner.staff.create') }}" class="btn btn-primary">+ Add Staff</a>
</div>

{{-- ── STAFF TABLE ── --}}
<div class="tbl-wrap">
<table>
<thead>
    <tr>
        <th>Staff Member</th>
        <th>Username</th>
        <th>Email</th>
        <th>Members Registered</th>
        <th>Joined</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>
</thead>
<tbody>
@forelse($staffList as $staff)
<tr>
    <td>
        <span class="member-av" style="background:rgba(88,166,255,0.15);color:#58a6ff;">
            {{ strtoupper(substr($staff->name, 0, 1)) }}
        </span>
        {{ $staff->name }}
    </td>
    <td style="font-family:monospace;color:var(--gold);letter-spacing:2px;">{{ $staff->username }}</td>
    <td style="color:var(--muted);font-size:12px;">{{ $staff->email }}</td>
    <td>
        <span style="font-size:18px;font-weight:700;color:var(--text);">{{ $staff->members_count }}</span>
        <span style="font-size:10px;color:var(--muted);letter-spacing:1px;margin-left:4px;">members</span>
    </td>
    <td style="color:var(--muted);font-size:12px;letter-spacing:1px;">
        {{ $staff->created_at->format('d/m/Y') }}
    </td>
    <td>
        @if($staff->is_active)
            <span class="badge badge-active">Active</span>
        @else
            <span class="badge badge-expired">Inactive</span>
        @endif
    </td>
    <td>
        <div style="display:flex;gap:6px;">
            {{-- Toggle active/inactive --}}
            <form action="{{ route('owner.staff.toggle', $staff) }}" method="POST">
                @csrf @method('PATCH')
                <button type="submit" class="btn btn-outline btn-sm"
                    style="{{ $staff->is_active ? 'color:var(--warning);border-color:rgba(245,166,35,0.3);' : 'color:var(--success);border-color:rgba(46,204,113,0.3);' }}"
                    onclick="return confirm('{{ $staff->is_active ? 'Deactivate' : 'Activate' }} {{ $staff->name }}?')">
                    {{ $staff->is_active ? 'Deactivate' : 'Activate' }}
                </button>
            </form>
            {{-- Delete --}}
            <form action="{{ route('owner.staff.destroy', $staff) }}" method="POST">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm"
                    onclick="return confirm('Delete {{ $staff->name }}? All their members will also be deleted!')">
                    Delete
                </button>
            </form>
        </div>
    </td>
</tr>
@empty
<tr>
    <td colspan="7" style="text-align:center;padding:36px;color:var(--muted);font-size:11px;letter-spacing:3px;text-transform:uppercase;">
        No staff members yet — <a href="{{ route('owner.staff.create') }}" style="color:var(--red2);">Add first staff</a>
    </td>
</tr>
@endforelse
</tbody>
</table>
</div>

@endsection
@extends('layouts.app')
@section('title', 'Add Staff')
@section('content')

<div class="page-title">Add New Staff</div>
<div class="page-sub">Create login credentials for a new staff member</div>

<div class="form-card" style="max-width:600px;">
<form method="POST" action="{{ route('owner.staff.store') }}">
@csrf
<div class="form-grid">

    <div class="form-section">Staff Account Details</div>

    <div class="form-group full">
        <label class="form-label">Full Name</label>
        <input type="text" name="name" class="form-input"
               placeholder="Ex: Karim Benali"
               value="{{ old('name') }}" required>
        @error('name')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-input"
               placeholder="Ex: karim"
               value="{{ old('username') }}"
               autocomplete="off" required>
        <div style="font-size:9px;color:var(--muted);margin-top:4px;letter-spacing:1px;">
            Letters, numbers, underscore only. No spaces.
        </div>
        @error('username')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-input"
               placeholder="karim@gymchampion.ma"
               value="{{ old('email') }}" required>
        @error('email')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
        <label class="form-label">Password</label>
        <input type="text" name="password" class="form-input"
               placeholder="Min 6 characters"
               autocomplete="new-password" required>
        <div style="font-size:9px;color:var(--muted);margin-top:4px;letter-spacing:1px;">
            You will see this once — copy it before leaving.
        </div>
        @error('password')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
        <label class="form-label">Confirm Password</label>
        <input type="text" name="password_confirmation" class="form-input"
               placeholder="Repeat password"
               autocomplete="new-password" required>
    </div>

</div>

<div style="display:flex;gap:12px;margin-top:26px;">
    <button type="submit" class="btn btn-primary">Create Staff Account</button>
    <a href="{{ route('owner.staff.index') }}" class="btn btn-outline">Go Back</a>
</div>
</form>
</div>

@endsection
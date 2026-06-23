@extends('layouts.app')
@section('title','Tsajil Membre')
@section('content')
<div class="page-title">ADD NEW MEMBRE</div>
<div class="page-sub">ADD — <span style="color:var(--gold)">{{ auth()->user()->name }}</span></div>

<div class="form-card" style="max-width:760px;">
<form method="POST" action="{{ route('staff.members.store') }}">
@csrf
<div class="form-grid">
    <div class="form-section">PERSONAL INFORMATIONS</div>
    <div class="form-group">
        <label class="form-label">FIRST NAME</label>
        <input type="text" name="first_name" class="form-input" placeholder="Mohammed" value="{{ old('first_name') }}" required>
        @error('first_name')<div class="form-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label class="form-label">LAST NAME</label>
        <input type="text" name="last_name" class="form-input" placeholder="Alaoui" value="{{ old('last_name') }}" required>
        @error('last_name')<div class="form-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label class="form-label">CIN</label>
        <input type="text" name="cin" class="form-input" placeholder="AB123456" maxlength="20" value="{{ old('cin') }}" required>
        @error('cin')<div class="form-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label class="form-label">Téléphone</label>
        <input type="tel" name="phone" class="form-input" placeholder="06XXXXXXXX" value="{{ old('phone') }}" required>
        @error('phone')<div class="form-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group full">
        <label class="form-label">Adresse</label>
        <input type="text" name="address" class="form-input" placeholder="Adresse complète..." value="{{ old('address') }}">
    </div>
    <div class="form-divider"></div>
    <div class="form-section">INFORMATIONS ABONNEMENT</div>
    <div class="form-group">
        <label class="form-label">Type Abonnement</label>
        <select name="subscription_type" class="form-input" required>
            <option value="">-- Choose --</option>
            <option value="1"  {{ old('subscription_type')=='1' ?'selected':'' }}>Monthly (1 mois)</option>
            <option value="3"  {{ old('subscription_type')=='3' ?'selected':'' }}>3 mois</option>
            <option value="6"  {{ old('subscription_type')=='6' ?'selected':'' }}>6 mois</option>
            <option value="12" {{ old('subscription_type')=='12'?'selected':'' }}>Annuelle (12 mois)</option>
        </select>
        @error('subscription_type')<div class="form-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label class="form-label">date start</label>
        <input type="date" name="start_date" class="form-input" value="{{ old('start_date', date('Y-m-d')) }}" required>
        @error('start_date')<div class="form-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label class="form-label">Prix</label>
        <div class="price-wrap">
            <input type="number" name="price" class="form-input" placeholder="250" min="0" step="0.01" value="{{ old('price') }}" required>
            <span class="price-suffix">DH</span>
        </div>
        @error('price')<div class="form-error">{{ $message }}</div>@enderror
    </div>
</div>
<div style="display:flex;gap:12px;margin-top:24px;">
    <button type="submit" class="btn btn-primary">ADD MEMBRE</button>
    <a href="{{ route('staff.members.index') }}" class="btn btn-outline">BACK</a>
</div>
</form>
</div>
@endsection
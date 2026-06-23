@extends('layouts.app')
@section('title','Edit Membre')
@section('content')
<div class="page-title">EDIT MEMBRE</div>
<div class="page-sub">{{ $member->full_name }}</div>

<div class="form-card" style="max-width:760px;">
<form method="POST" action="{{ route('staff.members.update',$member) }}">
@csrf @method('PUT')
<div class="form-grid">
    <div class="form-section">personal data</div>
    <div class="form-group">
        <label class="form-label">first name</label>
        <input type="text" name="first_name" class="form-input" value="{{ old('first_name',$member->first_name) }}" required>
        @error('first_name')<div class="form-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label class="form-label">Last name</label>
        <input type="text" name="last_name" class="form-input" value="{{ old('last_name',$member->last_name) }}" required>
        @error('last_name')<div class="form-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label class="form-label">CIN</label>
        <input type="text" name="cin" class="form-input" value="{{ old('cin',$member->cin) }}" required>
        @error('cin')<div class="form-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label class="form-label">Téléphone</label>
        <input type="tel" name="phone" class="form-input" value="{{ old('phone',$member->phone) }}" required>
        @error('phone')<div class="form-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group full">
        <label class="form-label">Adresse</label>
        <input type="text" name="address" class="form-input" value="{{ old('address',$member->address) }}">
    </div>
    <div class="form-divider"></div>
    <div class="form-section">INFORMATIONS ABONNEMENT</div>
    <div class="form-group">
        <label class="form-label">Type Abonnement</label>
        <select name="subscription_type" class="form-input" required>
            <option value="1"  {{ old('subscription_type',$member->subscription_type)=='1' ?'selected':'' }}>Shhari</option>
            <option value="3"  {{ old('subscription_type',$member->subscription_type)=='3' ?'selected':'' }}>3 Shhor</option>
            <option value="6"  {{ old('subscription_type',$member->subscription_type)=='6' ?'selected':'' }}>6 Shhor</option>
            <option value="12" {{ old('subscription_type',$member->subscription_type)=='12'?'selected':'' }}>Sanawi</option>
        </select>
    </div>
    <div class="form-group">
        <label class="form-label">date start</label>
        <input type="date" name="start_date" class="form-input" value="{{ old('start_date',$member->start_date->format('Y-m-d')) }}" required>
    </div>
    <div class="form-group">
        <label class="form-label">Prix</label>
        <div class="price-wrap">
            <input type="number" name="price" class="form-input" min="0" step="0.01" value="{{ old('price',$member->price) }}" required>
            <span class="price-suffix">DH</span>
        </div>
    </div>
</div>
<div style="display:flex;gap:12px;margin-top:24px;">
    <button type="submit" class="btn btn-primary">SAVE CHANGES</button>
    <a href="{{ route('staff.members.index') }}" class="btn btn-outline">back</a>
</div>
</form>
</div>
@endsection
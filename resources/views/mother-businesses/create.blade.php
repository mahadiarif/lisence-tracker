@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Register Parent Business</h1>
        <p class="page-subtitle">Configure a new Mother Business on the portal</p>
    </div>
    <div>
        <a href="{{ route('mother-businesses.index') }}" class="btn btn-secondary">
            Cancel
        </a>
    </div>
</div>

<div class="card">
    <form action="{{ route('mother-businesses.store') }}" method="POST">
        @csrf

        <div class="form-grid">
            <div class="form-group">
                <label for="name">Company Name</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required placeholder="e.g. Globex Corp">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="registration_number">Corporate Reg Number</label>
                <input type="text" name="registration_number" id="registration_number" class="form-control" value="{{ old('registration_number') }}" required placeholder="e.g. MB-123456">
                @error('registration_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="business_type">Business Industry / Type</label>
                <input type="text" name="business_type" id="business_type" class="form-control" value="{{ old('business_type') }}" required placeholder="e.g. Retail, Healthcare">
                @error('business_type')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="owner_name">Legal Owner Name</label>
                <input type="text" name="owner_name" id="owner_name" class="form-control" value="{{ old('owner_name') }}" required placeholder="Legal Owner Name">
                @error('owner_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="contact_person">Key Contact Person</label>
                <input type="text" name="contact_person" id="contact_person" class="form-control" value="{{ old('contact_person') }}" required placeholder="Contact Representative">
                @error('contact_person')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Official Corporate Email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required placeholder="info@globex.com">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="phone">Official Corporate Phone</label>
                <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone') }}" required placeholder="e.g. +1-555-0844">
                @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="status">Account Status</label>
                <select name="status" id="status" class="form-control" required>
                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group full-width">
                <label for="address">Corporate Office Address</label>
                <textarea name="address" id="address" class="form-control" required placeholder="Complete physical corporate office address...">{{ old('address') }}</textarea>
                @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid var(--border-color); padding-top: 20px;">
            <a href="{{ route('mother-businesses.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Create Mother Business</button>
        </div>
    </form>
</div>
@endsection

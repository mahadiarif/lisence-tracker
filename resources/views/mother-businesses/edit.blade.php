@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Edit Parent Business</h1>
        <p class="page-subtitle">Modify configurations for {{ $motherBusiness->name }}</p>
    </div>
    <div>
        <a href="{{ route('mother-businesses.show', $motherBusiness->id) }}" class="btn btn-secondary">
            Cancel
        </a>
    </div>
</div>

<div class="card">
    <form action="{{ route('mother-businesses.update', $motherBusiness->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div class="form-group">
                <label for="name">Company Name</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $motherBusiness->name) }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="registration_number">Corporate Reg Number</label>
                <input type="text" name="registration_number" id="registration_number" class="form-control" value="{{ old('registration_number', $motherBusiness->registration_number) }}" required>
                @error('registration_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="business_type">Business Industry / Type</label>
                <input type="text" name="business_type" id="business_type" class="form-control" value="{{ old('business_type', $motherBusiness->business_type) }}" required>
                @error('business_type')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="owner_name">Legal Owner Name</label>
                <input type="text" name="owner_name" id="owner_name" class="form-control" value="{{ old('owner_name', $motherBusiness->owner_name) }}" required>
                @error('owner_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="contact_person">Key Contact Person</label>
                <input type="text" name="contact_person" id="contact_person" class="form-control" value="{{ old('contact_person', $motherBusiness->contact_person) }}" required>
                @error('contact_person')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Official Corporate Email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $motherBusiness->email) }}" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="phone">Official Corporate Phone</label>
                <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $motherBusiness->phone) }}" required>
                @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            @if(Auth::user()->isSuperAdmin())
                <div class="form-group">
                    <label for="status">Account Status</label>
                    <select name="status" id="status" class="form-control" required>
                        <option value="active" {{ old('status', $motherBusiness->status) == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $motherBusiness->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            @endif

            <div class="form-group full-width">
                <label for="address">Corporate Office Address</label>
                <textarea name="address" id="address" class="form-control" required style="min-height: 80px;">{{ old('address', $motherBusiness->address) }}</textarea>
                @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid var(--border-color); padding-top: 20px;">
            <a href="{{ route('mother-businesses.show', $motherBusiness->id) }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Update Mother Business</button>
        </div>
    </form>
</div>
@endsection

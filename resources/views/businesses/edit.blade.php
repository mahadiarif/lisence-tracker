@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Edit Child Business</h1>
        <p class="page-subtitle">Update branch details for {{ $business->name }}</p>
    </div>
    <div>
        <a href="{{ route('businesses.show', $business->id) }}" class="btn btn-secondary">
            Cancel
        </a>
    </div>
</div>

<div class="card">
    <form action="{{ route('businesses.update', $business->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-grid">
            @if(Auth::user()->isSuperAdmin())
                <div class="form-group">
                    <label for="mother_business_id">Parent Mother Business</label>
                    <select name="mother_business_id" id="mother_business_id" class="form-control" required>
                        @foreach($motherBusinesses as $mb)
                            <option value="{{ $mb->id }}" {{ old('mother_business_id', $business->mother_business_id) == $mb->id ? 'selected' : '' }}>
                                {{ $mb->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('mother_business_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            @endif

            <div class="form-group">
                <label for="name">Business Name</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $business->name) }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="branch_name">Branch / Location Name</label>
                <input type="text" name="branch_name" id="branch_name" class="form-control" value="{{ old('branch_name', $business->branch_name) }}">
                @error('branch_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="registration_number">Branch Registration Number</label>
                <input type="text" name="registration_number" id="registration_number" class="form-control" value="{{ old('registration_number', $business->registration_number) }}" required>
                @error('registration_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="trade_license_number">Trade License Number</label>
                <input type="text" name="trade_license_number" id="trade_license_number" class="form-control" value="{{ old('trade_license_number', $business->trade_license_number) }}">
                @error('trade_license_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="contact_person">Representative / Contact Person</label>
                <input type="text" name="contact_person" id="contact_person" class="form-control" value="{{ old('contact_person', $business->contact_person) }}" required>
                @error('contact_person')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="phone">Branch Contact Phone</label>
                <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $business->phone) }}" required>
                @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Branch Email Address</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $business->email) }}" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="status">Business Status</label>
                <select name="status" id="status" class="form-control" required>
                    <option value="active" {{ old('status', $business->status) == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $business->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group full-width">
                <label for="address">Branch Physical Address</label>
                <textarea name="address" id="address" class="form-control" required style="min-height: 80px;">{{ old('address', $business->address) }}</textarea>
                @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid var(--border-color); padding-top: 20px;">
            <a href="{{ route('businesses.show', $business->id) }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Update Child Business</button>
        </div>
    </form>
</div>
@endsection

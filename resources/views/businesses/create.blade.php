@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Register Child Business</h1>
        <p class="page-subtitle">Configure a new child branch or subsidiary entity</p>
    </div>
    <div>
        <a href="{{ route('businesses.index') }}" class="btn btn-secondary">
            Cancel
        </a>
    </div>
</div>

<div class="card">
    <form action="{{ route('businesses.store') }}" method="POST">
        @csrf

        <div class="form-grid">
            @if(Auth::user()->isSuperAdmin())
                <div class="form-group">
                    <label for="mother_business_id">Parent Mother Business</label>
                    <select name="mother_business_id" id="mother_business_id" class="form-control" required>
                        <option value="">Select Parent Business...</option>
                        @foreach($motherBusinesses as $mb)
                            <option value="{{ $mb->id }}" {{ old('mother_business_id', $preselectedMotherId) == $mb->id ? 'selected' : '' }}>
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
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required placeholder="e.g. Acme Retail Outlet">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="branch_name">Branch / Location Name</label>
                <input type="text" name="branch_name" id="branch_name" class="form-control" value="{{ old('branch_name') }}" placeholder="e.g. Manhattan Branch, Plant 1">
                @error('branch_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="registration_number">Branch Registration Number</label>
                <input type="text" name="registration_number" id="registration_number" class="form-control" value="{{ old('registration_number') }}" required placeholder="e.g. REG-CB-99">
                @error('registration_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="trade_license_number">Trade License Number</label>
                <input type="text" name="trade_license_number" id="trade_license_number" class="form-control" value="{{ old('trade_license_number') }}" placeholder="e.g. TL-7788">
                @error('trade_license_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="contact_person">Representative / Contact Person</label>
                <input type="text" name="contact_person" id="contact_person" class="form-control" value="{{ old('contact_person') }}" required placeholder="Key Contact Representative">
                @error('contact_person')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="phone">Branch Contact Phone</label>
                <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone') }}" required placeholder="e.g. +1-555-0231">
                @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Branch Email Address</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required placeholder="e.g. branch@acme.com">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="status">Business Status</label>
                <select name="status" id="status" class="form-control" required>
                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group full-width">
                <label for="address">Branch Physical Address</label>
                <textarea name="address" id="address" class="form-control" required style="min-height: 80px;" placeholder="Full branch physical address details...">{{ old('address') }}</textarea>
                @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid var(--border-color); padding-top: 20px;">
            <a href="{{ route('businesses.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Create Child Business</button>
        </div>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Edit User Account</h1>
        <p class="page-subtitle">Modify profile settings and permissions for {{ $user->name }}</p>
    </div>
    <div>
        <a href="{{ route('settings.index') }}" class="btn btn-secondary">
            Cancel
        </a>
    </div>
</div>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <form action="{{ route('settings.staff.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="display: flex; flex-direction: column; gap: 20px;">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Change Password (Optional)</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Leave blank to keep current password">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="role">User Role</label>
                <select name="role" id="role" class="form-control" required>
                    @if(Auth::user()->isSuperAdmin())
                        <option value="super_admin" {{ old('role', $user->role) === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                    @endif
                    <option value="business_admin" {{ old('role', $user->role) === 'business_admin' ? 'selected' : '' }}>Business Admin</option>
                    <option value="staff" {{ old('role', $user->role) === 'staff' ? 'selected' : '' }}>Staff/User</option>
                </select>
                @error('role')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            @if(Auth::user()->isSuperAdmin())
                <div class="form-group">
                    <label for="mother_business_id">Linked Mother Business</label>
                    <select name="mother_business_id" id="mother_business_id" class="form-control" required>
                        <option value="">Select Corporate Group...</option>
                        @foreach(\App\Models\MotherBusiness::orderBy('name')->get() as $mb)
                            <option value="{{ $mb->id }}" {{ old('mother_business_id', $user->mother_business_id) == $mb->id ? 'selected' : '' }}>
                                {{ $mb->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('mother_business_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            @endif

            <div class="edit-staff-footer">
                <a href="{{ route('settings.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Update User Account</button>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<style>
.edit-staff-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    border-top: 1px solid var(--border-color);
    padding-top: 20px;
    margin-top: 10px;
    flex-wrap: wrap;
}
@media (max-width: 480px) {
    .edit-staff-footer { flex-direction: column; }
    .edit-staff-footer .btn { width: 100%; justify-content: center; }
}
</style>
@endpush

@endsection

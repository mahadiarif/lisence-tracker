@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Application Settings</h1>
        <p class="page-subtitle">Configure credentials, staff permissions, and lookup constants</p>
    </div>
</div>

{{-- Top row: Profile + Document Types --}}
<div class="settings-top-grid">

    {{-- Profile Form --}}
    <div class="card" style="margin-bottom: 0;">
        <div class="card-header">
            <h3 class="card-title">My Profile Settings</h3>
        </div>

        <form action="{{ route('settings.profile') }}" method="POST">
            @csrf
            @method('PUT')

            <div style="display: flex; flex-direction: column; gap: 15px;">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', Auth::user()->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email', Auth::user()->email) }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Change Password <span style="color: var(--text-muted); font-weight: 400;">(Optional)</span></label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Leave blank to keep current password">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirm New Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Re-type new password">
                </div>

                <div style="padding-top: 10px;">
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Update Profile Info</button>
                </div>
            </div>
        </form>
    </div>

    {{-- Document Types --}}
    <div class="card" style="margin-bottom: 0;">
        <div class="card-header">
            <h3 class="card-title">Registered Document Types</h3>
            <span style="font-size: 12px; color: var(--text-muted); font-weight: 500;">{{ count($documentTypes) }} types</span>
        </div>

        <p style="font-size: 13px; color: var(--text-secondary); line-height: 1.5; margin-bottom: 15px;">
            Standard categories supported for compliance uploads. New types can be requested through platform admins.
        </p>

        <ul style="list-style: none; display: flex; flex-direction: column; gap: 8px; max-height: 400px; overflow-y: auto;">
            @foreach($documentTypes as $type)
                <li style="display: flex; align-items: center; justify-content: space-between; padding: 10px 14px; background-color: var(--bg-primary); border-radius: 6px; border: 1px solid var(--border-color); font-size: 14px;">
                    <span style="display: flex; align-items: center; gap: 8px;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0; color: var(--text-muted);"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        {{ $type->name }}
                    </span>
                    <span style="font-size: 11px; color: var(--text-muted); flex-shrink: 0; margin-left: 10px;">#{{ $type->id }}</span>
                </li>
            @endforeach
        </ul>
    </div>

</div>

{{-- Staff Management (Admin only) --}}
@if(!Auth::user()->isStaff())
    <div class="card" style="margin-top: 28px; margin-bottom: 0;">
        <div class="card-header">
            <h3 class="card-title">Manage Staff / User Accounts</h3>
            <span style="font-size: 12px; color: var(--text-muted); font-weight: 500;">{{ count($staffUsers) }} registered</span>
        </div>

        <div class="settings-staff-grid">

            {{-- Create Staff Form --}}
            <div class="settings-staff-form">
                <h4 class="settings-section-title">Create User Account</h4>

                <form action="{{ route('settings.staff.store') }}" method="POST">
                    @csrf

                    <div style="display: flex; flex-direction: column; gap: 14px;">
                        <div class="form-group">
                            <label for="staff_name">Full Name</label>
                            <input type="text" name="name" id="staff_name" class="form-control" required placeholder="e.g. Sarah Connor">
                        </div>

                        <div class="form-group">
                            <label for="staff_email">Email Address</label>
                            <input type="email" name="email" id="staff_email" class="form-control" required placeholder="e.g. sarah@company.com">
                        </div>

                        <div class="form-group">
                            <label for="staff_password">Temporary Password</label>
                            <input type="password" name="password" id="staff_password" class="form-control" required placeholder="Minimum 8 characters">
                        </div>

                        @if(Auth::user()->isSuperAdmin())
                            <div class="form-group">
                                <label for="staff_role">Account Role</label>
                                <select name="role" id="staff_role" class="form-control" required>
                                    <option value="staff">Staff / User</option>
                                    <option value="business_admin">Business Admin</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="staff_mother">Link to Mother Business</label>
                                <select name="mother_business_id" id="staff_mother" class="form-control" required>
                                    <option value="">Select Corporate Group...</option>
                                    @foreach(\App\Models\MotherBusiness::orderBy('name')->get() as $mb)
                                        <option value="{{ $mb->id }}">{{ $mb->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <button type="submit" class="btn btn-primary" style="margin-top: 6px; width: 100%;">Create Account</button>
                    </div>
                </form>
            </div>

            {{-- Staff List Table --}}
            <div class="settings-staff-list">
                <h4 class="settings-section-title">Registered Users ({{ count($staffUsers) }})</h4>

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                @if(Auth::user()->isSuperAdmin())
                                    <th>Corporate Group</th>
                                @endif
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($staffUsers as $su)
                                <tr>
                                    <td><strong>{{ $su->name }}</strong></td>
                                    <td style="font-size: 13px; color: var(--text-secondary);">{{ $su->email }}</td>
                                    <td>
                                        <span class="badge {{ $su->role === 'business_admin' ? 'badge-renewed' : ($su->role === 'super_admin' ? 'badge-expiring_soon' : 'badge-active') }}">
                                            {{ str_replace('_', ' ', $su->role) }}
                                        </span>
                                    </td>
                                    @if(Auth::user()->isSuperAdmin())
                                        <td style="font-size: 13px;">{{ $su->motherBusiness->name ?? 'System Base' }}</td>
                                    @endif
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('settings.staff.edit', $su->id) }}" class="btn btn-secondary btn-sm" style="color: var(--primary); border-color: var(--primary);">Edit</a>
                                            <form action="{{ route('settings.staff.destroy', $su->id) }}" method="POST" onsubmit="return confirm('Delete {{ addslashes($su->name) }}? They will lose all portal access.')" style="margin: 0;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ Auth::user()->isSuperAdmin() ? 5 : 4 }}" style="text-align: center; color: var(--text-secondary); padding: 30px;">
                                        No other accounts registered yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
@endif

@push('scripts')
<style>
/* ── Top 2-col grid ────────────────────────────────────────── */
.settings-top-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    align-items: start;
}

/* ── Staff management inner grid ───────────────────────────── */
.settings-staff-grid {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 0;
    align-items: start;
}
.settings-staff-form {
    padding-right: 28px;
    border-right: 1px solid var(--border-color);
}
.settings-staff-list {
    padding-left: 28px;
}
.settings-section-title {
    font-size: 13px;
    font-weight: 600;
    color: var(--text-secondary);
    margin-bottom: 16px;
    text-transform: uppercase;
    letter-spacing: .4px;
}

/* ── Breakpoint: tablet (≤1024px) ─────────────────────────── */
@media (max-width: 1024px) {
    .settings-top-grid {
        grid-template-columns: 1fr;
    }
    .settings-staff-grid {
        grid-template-columns: 1fr;
    }
    .settings-staff-form {
        padding-right: 0;
        border-right: none;
        border-bottom: 1px solid var(--border-color);
        padding-bottom: 24px;
        margin-bottom: 24px;
    }
    .settings-staff-list {
        padding-left: 0;
    }
}

/* ── Breakpoint: mobile (≤640px) ──────────────────────────── */
@media (max-width: 640px) {
    .page-header { flex-direction: column; align-items: flex-start; gap: 10px; }
    .btn-group   { flex-wrap: wrap; }
}
</style>
@endpush

@endsection

@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Application Settings</h1>
        <p class="page-subtitle">Configure credentials, staff permissions, and lookup constants</p>
    </div>
</div>

<div class="detail-grid">
    <!-- User Profile Form -->
    <div class="card" style="flex: 1; margin-bottom: 0;">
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
                    <label for="password">Change Password (Optional)</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Leave blank to keep current password">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirm New Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Re-type new password">
                </div>

                <div style="padding-top: 15px;">
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Update Profile Info</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Document Types Reference -->
    <div class="card" style="flex: 1; margin-bottom: 0;">
        <div class="card-header">
            <h3 class="card-title">Registered Document Types</h3>
        </div>
        
        <div style="font-size: 13px; color: var(--text-secondary); line-height: 1.4; margin-bottom: 15px;">
            The following are standard categories supported for compliance uploads. Adding new types can be requested through platform admins.
        </div>

        <ul style="list-style: none; display: flex; flex-direction: column; gap: 8px;">
            @foreach($documentTypes as $type)
                <li style="display: flex; align-items: center; justify-content: space-between; padding: 10px 15px; background-color: var(--bg-primary); border-radius: 6px; border: 1px solid var(--border-color); font-size: 14px;">
                    <span>📄 {{ $type->name }}</span>
                    <span style="font-size: 11px; color: var(--text-muted);">ID: #{{ $type->id }}</span>
                </li>
            @endforeach
        </ul>
    </div>
</div>

<!-- Staff Management (Only for Super Admin and Business Admin) -->
@if(!Auth::user()->isStaff())
    <div class="card" style="margin-top: 30px;">
        <div class="card-header">
            <h3 class="card-title">Manage Staff / User Accounts</h3>
        </div>

        <div class="detail-grid">
            
            <!-- Create Staff Form -->
            <div style="flex: 1; border-right: 1px solid var(--border-color); padding-right: 30px;">
                <h4 style="font-size: 14px; color: var(--primary); margin-bottom: 15px; font-weight: 600;">Create User Account</h4>
                
                <form action="{{ route('settings.staff.store') }}" method="POST">
                    @csrf
                    
                    <div style="display: flex; flex-direction: column; gap: 15px;">
                        <div class="form-group">
                            <label for="staff_name">Full Name</label>
                            <input type="text" name="name" id="staff_name" class="form-control" required placeholder="e.g. Sarah Connor">
                        </div>

                        <div class="form-group">
                            <label for="staff_email">Email Address</label>
                            <input type="email" name="email" id="staff_email" class="form-control" required placeholder="e.g. sarah@mycompany.com">
                        </div>

                        <div class="form-group">
                            <label for="staff_password">Temporary Password</label>
                            <input type="password" name="password" id="staff_password" class="form-control" required placeholder="Minimum 8 characters">
                        </div>

                        @if(Auth::user()->isSuperAdmin())
                            <div class="form-group">
                                <label for="staff_role">Account Role</label>
                                <select name="role" id="staff_role" class="form-control" required>
                                    <option value="staff">Staff/User</option>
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

                        <button type="submit" class="btn btn-primary" style="margin-top: 10px;">Create Account</button>
                    </div>
                </form>
            </div>

            <!-- List Staff Members -->
            <div style="flex: 2; padding-left: 10px;">
                <h4 style="font-size: 14px; margin-bottom: 15px; font-weight: 600; color: var(--text-secondary);">
                    Registered Users ({{ count($staffUsers) }})
                </h4>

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
                                <th style="width: 160px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($staffUsers as $su)
                                <tr>
                                    <td><strong>{{ $su->name }}</strong></td>
                                    <td>{{ $su->email }}</td>
                                    <td>
                                        <span class="badge {{ $su->role === 'business_admin' ? 'badge-renewed' : 'badge-active' }}">
                                            {{ str_replace('_', ' ', $su->role) }}
                                        </span>
                                    </td>
                                    @if(Auth::user()->isSuperAdmin())
                                        <td>{{ $su->motherBusiness->name ?? 'System Base' }}</td>
                                    @endif
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('settings.staff.edit', $su->id) }}" class="btn btn-secondary btn-sm" style="border-color: var(--primary); color: var(--primary);">Edit</a>
                                            <form action="{{ route('settings.staff.destroy', $su->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user? They will lose all portal access.')" style="margin: 0;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ Auth::user()->isSuperAdmin() ? 5 : 4 }}" style="text-align: center; color: var(--text-secondary); padding: 20px;">
                                        No other accounts registered.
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
@endsection

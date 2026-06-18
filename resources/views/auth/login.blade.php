<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LicenseTrack</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="auth-centered-wrapper">

    <div class="auth-card-premium" style="max-width: 440px;">
        <div class="auth-header" style="text-align: center; margin-bottom: 30px;">
            <div class="auth-logo" style="justify-content: center; margin-bottom: 12px; font-size: 24px;">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="currentColor" style="color: var(--primary);"><path d="M12 2L3 5v6c0 5.5 3.8 10.1 9 11c5.2-.9 9-5.5 9-11V5l-9-3z"/></svg>
                <span>License<span style="color: var(--primary);">Track</span></span>
            </div>
            <h2 class="form-title" style="font-size: 20px; font-weight: 700; margin-top: 5px;">Sign in to manage compliance</h2>
            <p class="form-subtitle" style="font-size: 13px; color: var(--text-secondary); margin-top: 4px;">Enter your corporate credentials below</p>
        </div>

        @if($errors->has('error'))
            <div class="alert alert-danger" style="padding: 12px 15px; margin-bottom: 20px; font-size: 13px; border-radius: 6px;">
                <span>{{ $errors->first('error') }}</span>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            
            <div class="form-group" style="margin-bottom: 20px;">
                <label for="email" class="auth-premium-label">Email Address</label>
                <input type="email" name="email" id="email" class="auth-premium-input" value="{{ old('email') }}" required autofocus placeholder="admin@license.com">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                    <label for="password" class="auth-premium-label" style="margin-bottom: 0;">Password</label>
                </div>
                <input type="password" name="password" id="password" class="auth-premium-input" required placeholder="••••••••">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer; user-select: none;">
                    <input type="checkbox" name="remember" style="accent-color: var(--primary); cursor: pointer;">
                    <span style="font-size: 13px; color: var(--text-secondary);">Remember my credentials</span>
                </label>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; height: 44px; font-weight: 600; border-radius: 8px;">
                Sign In to Portal
            </button>
        </form>

        <div style="text-align: center; margin-top: 25px; font-size: 13px; color: var(--text-secondary);">
            Don't have an account? 
            <a href="{{ route('register') }}" style="color: var(--primary); font-weight: 600; text-decoration: none;">Register your business</a>
        </div>

        <!-- Quick Login Demo Credentials -->
        <div style="margin-top: 25px; padding: 16px; background-color: var(--bg-primary); border: 1px dashed var(--border-color); border-radius: 10px;">
            <div style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-secondary); margin-bottom: 10px; text-align: center;">
                ⚡ Demo Credentials (Click to pre-fill)
            </div>
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px;">
                <button type="button" class="btn btn-secondary btn-sm" onclick="prefill('admin@license.com', 'password123')" style="font-size: 11px; font-weight: 600; padding: 6px; border-radius: 6px; display: flex; flex-direction: column; gap: 2px; height: auto;">
                    <span>Super Admin</span>
                    <span style="font-size: 9px; font-weight: 400; color: var(--text-secondary);">Full Access</span>
                </button>
                <button type="button" class="btn btn-secondary btn-sm" onclick="prefill('acme_admin@license.com', 'password123')" style="font-size: 11px; font-weight: 600; padding: 6px; border-radius: 6px; display: flex; flex-direction: column; gap: 2px; height: auto;">
                    <span>Biz Admin</span>
                    <span style="font-size: 9px; font-weight: 400; color: var(--text-secondary);">Tenant Admin</span>
                </button>
                <button type="button" class="btn btn-secondary btn-sm" onclick="prefill('acme_staff@license.com', 'password123')" style="font-size: 11px; font-weight: 600; padding: 6px; border-radius: 6px; display: flex; flex-direction: column; gap: 2px; height: auto;">
                    <span>Staff User</span>
                    <span style="font-size: 9px; font-weight: 400; color: var(--text-secondary);">Read-Only</span>
                </button>
            </div>
        </div>

        <script>
            function prefill(email, password) {
                document.getElementById('email').value = email;
                document.getElementById('password').value = password;
            }
        </script>
    </div>

</body>
</html>

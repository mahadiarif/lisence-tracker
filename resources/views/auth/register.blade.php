<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - LicenseTrack</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="auth-centered-wrapper">

    <div class="auth-card-premium" style="max-width: 680px; margin: 20px 0;">
        <div class="auth-header" style="text-align: center; margin-bottom: 30px;">
            <div class="auth-logo" style="justify-content: center; margin-bottom: 12px; font-size: 24px;">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="currentColor" style="color: var(--primary);"><path d="M12 2L3 5v6c0 5.5 3.8 10.1 9 11c5.2-.9 9-5.5 9-11V5l-9-3z"/></svg>
                <span>License<span style="color: var(--primary);">Track</span></span>
            </div>
            <h2 class="form-title" style="font-size: 20px; font-weight: 700; margin-top: 5px;">Create your account</h2>
            <p class="form-subtitle" style="font-size: 13px; color: var(--text-secondary); margin-top: 4px;">Register your administrator credentials & parent business</p>
        </div>

        @if($errors->has('error'))
            <div class="alert alert-danger" style="padding: 12px 15px; margin-bottom: 20px; font-size: 13px; border-radius: 6px;">
                <span>{{ $errors->first('error') }}</span>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf
            
            <div class="form-grid">
                <!-- User account section -->
                <div class="form-group full-width" style="margin-bottom: 5px;">
                    <h3 style="font-size: 13px; border-bottom: 1px solid var(--border-color); padding-bottom: 6px; color: var(--primary); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">
                        1. Administrator Account Details
                    </h3>
                </div>

                <div class="form-group">
                    <label for="name" class="auth-premium-label">Admin Full Name</label>
                    <input type="text" name="name" id="name" class="auth-premium-input" value="{{ old('name') }}" required placeholder="John Doe">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email" class="auth-premium-label">Admin Email Address</label>
                    <input type="email" name="email" id="email" class="auth-premium-input" value="{{ old('email') }}" required placeholder="admin@mycompany.com">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="auth-premium-label">Password</label>
                    <input type="password" name="password" id="password" class="auth-premium-input" required placeholder="Minimum 8 characters">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="auth-premium-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="auth-premium-input" required placeholder="Re-type password">
                </div>

                <!-- Mother Business Section -->
                <div class="form-group full-width" style="margin-top: 15px; margin-bottom: 5px;">
                    <h3 style="font-size: 13px; border-bottom: 1px solid var(--border-color); padding-bottom: 6px; color: var(--primary); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">
                        2. Mother / Parent Business Configuration
                    </h3>
                </div>

                <div class="form-group">
                    <label for="business_name" class="auth-premium-label">Parent Company Name</label>
                    <input type="text" name="business_name" id="business_name" class="auth-premium-input" value="{{ old('business_name') }}" required placeholder="Acme Holdings Ltd">
                    @error('business_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="registration_number" class="auth-premium-label">Corporate Reg Number</label>
                    <input type="text" name="registration_number" id="registration_number" class="auth-premium-input" value="{{ old('registration_number') }}" required placeholder="REG-1234567">
                    @error('registration_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="business_type" class="auth-premium-label">Business Industry / Type</label>
                    <input type="text" name="business_type" id="business_type" class="auth-premium-input" value="{{ old('business_type') }}" required placeholder="Retail, Tech, Logistics">
                    @error('business_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="owner_name" class="auth-premium-label">Legal Owner Name</label>
                    <input type="text" name="owner_name" id="owner_name" class="auth-premium-input" value="{{ old('owner_name') }}" required placeholder="Legal Owner Name">
                    @error('owner_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="contact_person" class="auth-premium-label">Key Contact Person</label>
                    <input type="text" name="contact_person" id="contact_person" class="auth-premium-input" value="{{ old('contact_person') }}" required placeholder="Account Manager / Contact">
                    @error('contact_person')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="business_email" class="auth-premium-label">Corporate Contact Email</label>
                    <input type="email" name="business_email" id="business_email" class="auth-premium-input" value="{{ old('business_email') }}" required placeholder="info@mycompany.com">
                    @error('business_email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group full-width">
                    <label for="phone" class="auth-premium-label">Corporate Phone Number</label>
                    <input type="text" name="phone" id="phone" class="auth-premium-input" value="{{ old('phone') }}" required placeholder="+1-555-0155">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group full-width">
                    <label for="address" class="auth-premium-label">Corporate Address</label>
                    <textarea name="address" id="address" class="auth-premium-input" style="min-height: 80px; resize: vertical;" required placeholder="Complete legal address...">{{ old('address') }}</textarea>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; height: 44px; font-weight: 600; margin-top: 25px; border-radius: 8px;">
                Complete Registration & Setup Business
            </button>
        </form>

        <div style="text-align: center; margin-top: 25px; font-size: 13px; color: var(--text-secondary);">
            Already registered? 
            <a href="{{ route('login') }}" style="color: var(--primary); font-weight: 600; text-decoration: none;">Sign in to your account</a>
        </div>
    </div>

</body>
</html>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('messages.register') }} - Kamed</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="https://i.postimg.cc/T2cDbJPL/Gold-Luxury-Royal-Crown-Logo.png">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Instrument Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #144586 0%, #1a5aa8 50%, #0f3460 100%);
            position: relative;
            overflow-x: hidden;
            padding: 40px 0;
        }

        /* Animated Background */
        .bg-animation {
            position: fixed;
            width: 100%;
            height: 100%;
            overflow: hidden;
            top: 0;
            left: 0;
        }

        .bg-animation::before,
        .bg-animation::after {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            border-radius: 50%;
            background: rgba(182, 180, 173, 0.1);
            animation: float 20s ease-in-out infinite;
        }

        .bg-animation::before {
            top: -300px;
            left: -200px;
            animation-delay: 0s;
        }

        .bg-animation::after {
            bottom: -300px;
            right: -200px;
            animation-delay: 5s;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(100px, -100px) scale(1.1); }
            66% { transform: translate(-50px, 50px) scale(0.9); }
        }

        /* Home Button */
        .home-button {
            position: fixed;
            top: 30px;
            left: 30px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
            padding: 12px 24px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            z-index: 1001;
        }

        .home-button:hover {
            background: white;
            color: #144586;
            border-color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        /* Register Container */
        .register-container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 550px;
            margin: 20px;
        }

        .register-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
            padding: 50px 40px;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .logo-container {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            border-radius: 20px;
            background: linear-gradient(135deg, #144586, #1a5aa8);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 30px rgba(20, 69, 134, 0.3);
        }

        .logo img {
            width: 50px;
            height: 50px;
        }

        .logo-title {
            font-size: 32px;
            font-weight: 700;
            color: #144586;
            margin-bottom: 8px;
        }

        .logo-subtitle {
            font-size: 16px;
            color: #6b7280;
            font-weight: 400;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 24px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
        }

        .form-label i {
            color: #144586;
            margin-right: 8px;
            width: 18px;
        }

        .input-wrapper {
            position: relative;
        }

        .form-input {
            width: 100%;
            padding: 14px 20px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: white;
            color: #1f2937;
        }

        .form-input:focus {
            outline: none;
            border-color: #144586;
            box-shadow: 0 0 0 4px rgba(20, 69, 134, 0.1);
            transform: translateY(-2px);
        }

        .form-input::placeholder {
            color: #9ca3af;
        }

        .toggle-password {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #6b7280;
            cursor: pointer;
            font-size: 18px;
            transition: color 0.3s;
        }

        .toggle-password:hover {
            color: #144586;
        }

        .terms-checkbox {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 24px;
            font-size: 14px;
        }

        .terms-checkbox input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: #144586;
            margin-top: 2px;
            flex-shrink: 0;
        }

        .terms-checkbox label {
            color: #374151;
            cursor: pointer;
            line-height: 1.5;
        }

        .terms-checkbox a {
            color: #144586;
            font-weight: 600;
            text-decoration: none;
        }

        .terms-checkbox a:hover {
            text-decoration: underline;
        }

        .btn-submit {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #144586 0%, #1a5aa8 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 25px rgba(20, 69, 134, 0.3);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-submit:hover {
            background: linear-gradient(135deg, #0f3460 0%, #144586 100%);
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(20, 69, 134, 0.4);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .btn-submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 30px 0;
            color: #6b7280;
            font-size: 14px;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e5e7eb;
        }

        .divider span {
            padding: 0 15px;
            font-weight: 500;
        }

        .signin-link {
            text-align: center;
            margin-top: 24px;
            font-size: 15px;
            color: #6b7280;
        }

        .signin-link a {
            color: #144586;
            font-weight: 700;
            text-decoration: none;
            transition: color 0.3s;
        }

        .signin-link a:hover {
            color: #0f3460;
            text-decoration: underline;
        }

        .error-message {
            background: #fee2e2;
            border-left: 4px solid #ef4444;
            color: #991b1b;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .error-message ul {
            margin: 0;
            padding-left: 20px;
        }

        .password-strength {
            margin-top: 8px;
            font-size: 12px;
        }

        .strength-bar {
            height: 4px;
            background: #e5e7eb;
            border-radius: 2px;
            overflow: hidden;
            margin-bottom: 4px;
        }

        .strength-fill {
            height: 100%;
            width: 0%;
            transition: all 0.3s ease;
            border-radius: 2px;
        }

        .strength-text {
            color: #6b7280;
            font-weight: 500;
        }

        /* Responsive */
        @media (max-width: 640px) {
            .register-card {
                padding: 40px 30px;
                border-radius: 20px;
            }

            .logo-title {
                font-size: 28px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .home-button {
                top: 20px;
                left: 20px;
                padding: 10px 20px;
                font-size: 13px;
            }
        }
    </style>
</head>
<body>
    <!-- Background Animation -->
    <div class="bg-animation"></div>

    <!-- Home Button -->
    <a href="{{ route('home') }}" class="home-button">
        <i class="fas fa-home"></i>
        <span>{{ __('messages.home') }}</span>
    </a>

    <!-- Register Container -->
    <div class="register-container">
        <div class="register-card">
            <!-- Logo -->
            <div class="logo-container">
                <div class="logo">
                    <img src="https://i.postimg.cc/T2cDbJPL/Gold-Luxury-Royal-Crown-Logo.png" alt="Kamed Logo">
                </div>
                <h1 class="logo-title">{{ __('messages.register') }}</h1>
                <p class="logo-subtitle">{{ __('messages.create_your_kamed_account') }}</p>
            </div>

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="error-message">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Register Form -->
            <form method="POST" action="{{ route('register.post') }}" id="registerForm">
                @csrf

                <!-- Name & Username -->
                <div class="form-row">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="register-name" class="form-label">
                            <i class="fas fa-user"></i>
                            {{ __('messages.full_name') }}
                        </label>
                        <input 
                            type="text" 
                            id="register-name" 
                            name="name" 
                            class="form-input" 
                            placeholder="John Doe"
                            value="{{ old('name') }}"
                            required 
                            autofocus
                        >
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="register-username" class="form-label">
                            <i class="fas fa-at"></i>
                            {{ __('messages.username') }}
                        </label>
                        <input 
                            type="text" 
                            id="register-username" 
                            name="username" 
                            class="form-input" 
                            placeholder="johndoe"
                            value="{{ old('username') }}"
                            required
                        >
                    </div>
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label for="register-email" class="form-label">
                        <i class="fas fa-envelope"></i>
                        {{ __('messages.email_address') }}
                    </label>
                    <input 
                        type="email" 
                        id="register-email" 
                        name="email" 
                        class="form-input" 
                        placeholder="{{ __('messages.your_email_placeholder') }}"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                <!-- Phone -->
                <div class="form-group">
                    <label for="register-phone" class="form-label">
                        <i class="fas fa-phone"></i>
                        {{ __('messages.phone_optional') }}
                    </label>
                    <input 
                        type="tel" 
                        id="register-phone" 
                        name="phone" 
                        class="form-input" 
                        placeholder="{{ __('messages.phone_placeholder') }}"
                        value="{{ old('phone') }}"
                    >
                </div>

                <!-- Password & Confirm Password -->
                <div class="form-row">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="register-password" class="form-label">
                            <i class="fas fa-lock"></i>
                            {{ __('messages.password') }}
                        </label>
                        <div class="input-wrapper">
                            <input 
                                type="password" 
                                id="register-password" 
                                name="password" 
                                class="form-input" 
                                placeholder="••••••••"
                                required
                                onkeyup="checkPasswordStrength()"
                            >
                            <button type="button" class="toggle-password" onclick="togglePassword('register-password', 'toggleIcon1')">
                                <i class="fas fa-eye" id="toggleIcon1"></i>
                            </button>
                        </div>
                        <div class="password-strength" id="passwordStrength" style="display: none;">
                            <div class="strength-bar">
                                <div class="strength-fill" id="strengthFill"></div>
                            </div>
                            <div class="strength-text" id="strengthText"></div>
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="register-password-confirmation" class="form-label">
                            <i class="fas fa-lock"></i>
                            {{ __('messages.confirm_password') }}
                        </label>
                        <div class="input-wrapper">
                            <input 
                                type="password" 
                                id="register-password-confirmation" 
                                name="password_confirmation" 
                                class="form-input" 
                                placeholder="••••••••"
                                required
                            >
                            <button type="button" class="toggle-password" onclick="togglePassword('register-password-confirmation', 'toggleIcon2')">
                                <i class="fas fa-eye" id="toggleIcon2"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Terms & Conditions -->
                <div class="terms-checkbox">
                    <input type="checkbox" id="register-terms" name="terms" required>
                    <label for="register-terms">
                        {{ __('messages.i_accept_terms') }} <a href="#">{{ __('messages.terms_of_use') }}</a> {{ __('messages.and') }} <a href="#">{{ __('messages.privacy_policy') }}</a> {{ __('messages.of_kamed') }}
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-submit">
                    <i class="fas fa-user-plus" style="margin-right: 8px;"></i>
                    {{ __('messages.create_my_account') }}
                </button>
            </form>

            <!-- Divider -->
            <div class="divider">
                <span>{{ __('messages.or') }}</span>
            </div>

            <!-- Signin Link -->
            <div class="signin-link">
                {{ __('messages.already_have_account') }} 
                <a href="{{ route('login') }}">{{ __('messages.sign_in_link') }}</a>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const passwordInput = document.getElementById(inputId);
            const toggleIcon = document.getElementById(iconId);
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        function checkPasswordStrength() {
            const password = document.getElementById('password').value;
            const strengthDiv = document.getElementById('passwordStrength');
            const strengthFill = document.getElementById('strengthFill');
            const strengthText = document.getElementById('strengthText');

            if (password.length === 0) {
                strengthDiv.style.display = 'none';
                return;
            }

            strengthDiv.style.display = 'block';

            let strength = 0;
            let text = '';
            let color = '';

            // Length check
            if (password.length >= 8) strength += 25;
            if (password.length >= 12) strength += 10;

            // Contains lowercase
            if (/[a-z]/.test(password)) strength += 15;

            // Contains uppercase
            if (/[A-Z]/.test(password)) strength += 15;

            // Contains numbers
            if (/[0-9]/.test(password)) strength += 15;

            // Contains special characters
            if (/[^a-zA-Z0-9]/.test(password)) strength += 20;

            // Determine strength level
            if (strength < 40) {
                text = '{{ __("messages.password_strength_weak") }}';
                color = '#ef4444';
            } else if (strength < 70) {
                text = '{{ __("messages.password_strength_medium") }}';
                color = '#f59e0b';
            } else {
                text = '{{ __("messages.password_strength_strong") }}';
                color = '#10b981';
            }

            strengthFill.style.width = strength + '%';
            strengthFill.style.backgroundColor = color;
            strengthText.textContent = text;
            strengthText.style.color = color;
        }
    </script>
</body>
</html>

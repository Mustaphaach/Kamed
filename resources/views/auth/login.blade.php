<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('messages.login') }} - Kamed</title>
    <link rel="icon" type="image/png" href="https://i.postimg.cc/T2cDbJPL/Gold-Luxury-Royal-Crown-Logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Instrument Sans', sans-serif; min-height: 100vh; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #144586 0%, #1a5aa8 50%, #0f3460 100%); position: relative; overflow-x: hidden; padding: 40px 0; }
        .bg-animation { position: fixed; width: 100%; height: 100%; overflow: hidden; top: 0; left: 0; }
        .bg-animation::before, .bg-animation::after { content: ''; position: absolute; width: 600px; height: 600px; border-radius: 50%; background: rgba(255, 255, 255, 0.05); animation: float 20s infinite ease-in-out; }
        .bg-animation::before { top: -200px; left: -200px; animation-delay: 0s; }
        .bg-animation::after { bottom: -200px; right: -200px; animation-delay: 10s; }
        @keyframes float { 0%, 100% { transform: translate(0, 0) scale(1); } 50% { transform: translate(50px, 50px) scale(1.1); } }
        .home-button { position: fixed; top: 30px; left: 30px; z-index: 1000; display: flex; align-items: center; gap: 8px; padding: 12px 24px; background: white; color: #144586; border-radius: 50px; text-decoration: none; font-weight: 600; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2); transition: all 0.3s ease; }
        .home-button:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3); }
        .login-container { width: 100%; max-width: 480px; background: white; border-radius: 20px; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3); overflow: hidden; animation: slideUp 0.6s ease-out; position: relative; z-index: 10; }
        @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .login-header { background: linear-gradient(135deg, #144586 0%, #1a5aa8 100%); padding: 40px 30px; text-align: center; color: white; }
        .login-header img { width: 80px; height: 80px; margin-bottom: 15px; animation: pulse 2s infinite; }
        @keyframes pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.05); } }
        .login-header h1 { font-size: 28px; font-weight: 700; margin-bottom: 8px; }
        .login-header p { font-size: 15px; opacity: 0.9; }
        .login-body { padding: 40px 30px; }
        .form-group { margin-bottom: 24px; position: relative; }
        .form-label { display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px; }
        .form-input { width: 100%; padding: 14px 16px; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 15px; font-family: 'Instrument Sans', sans-serif; transition: all 0.3s ease; background: #f9fafb; }
        .form-input:focus { outline: none; border-color: #144586; background: white; box-shadow: 0 0 0 4px rgba(20, 69, 134, 0.1); }
        .password-wrapper { position: relative; }
        .toggle-password { position: absolute; right: 16px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #9ca3af; transition: color 0.3s ease; font-size: 18px; }
        .toggle-password:hover { color: #144586; }
        .form-options { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .remember-me { display: flex; align-items: center; gap: 8px; }
        .remember-me input[type="checkbox"] { width: 18px; height: 18px; cursor: pointer; accent-color: #144586; }
        .remember-me label { font-size: 14px; color: #6b7280; cursor: pointer; }
        .forgot-link { font-size: 14px; color: #144586; text-decoration: none; font-weight: 600; transition: color 0.3s ease; }
        .forgot-link:hover { color: #0d2f5c; }
        .login-button { width: 100%; padding: 16px; background: linear-gradient(135deg, #144586 0%, #1a5aa8 100%); color: white; border: none; border-radius: 12px; font-size: 16px; font-weight: 700; cursor: pointer; transition: all 0.3s ease; font-family: 'Instrument Sans', sans-serif; display: flex; align-items: center; justify-content: center; gap: 10px; }
        .login-button:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(20, 69, 134, 0.3); }
        .login-button:active { transform: translateY(0); }
        .login-footer { text-align: center; padding: 30px; background: #f9fafb; border-top: 1px solid #e5e7eb; }
        .login-footer p { font-size: 14px; color: #6b7280; margin-bottom: 8px; }
        .register-link { color: #144586; text-decoration: none; font-weight: 700; transition: color 0.3s ease; }
        .register-link:hover { color: #0d2f5c; text-decoration: underline; }
        .error-message { background: #fee2e2; border: 1px solid #fecaca; color: #991b1b; padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; font-size: 14px; display: flex; align-items: center; gap: 10px; }
        .error-message i { font-size: 18px; }
        .success-message { background: #d1fae5; border: 1px solid #a7f3d0; color: #065f46; padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; font-size: 14px; display: flex; align-items: center; gap: 10px; }
        .success-message i { font-size: 18px; }
        @media (max-width: 640px) { body { padding: 20px; } .home-button { top: 15px; left: 15px; padding: 10px 20px; font-size: 14px; } .login-container { max-width: 100%; } .login-header { padding: 30px 20px; } .login-header h1 { font-size: 24px; } .login-header p { font-size: 14px; } .login-body { padding: 30px 20px; } .form-options { flex-direction: column; align-items: flex-start; gap: 12px; } }
        .login-button.loading { pointer-events: none; opacity: 0.7; }
        .login-button .spinner { display: none; width: 20px; height: 20px; border: 3px solid rgba(255, 255, 255, 0.3); border-top-color: white; border-radius: 50%; animation: spin 0.6s linear infinite; }
        .login-button.loading .spinner { display: block; }
        @keyframes spin { to { transform: rotate(360deg); } }
    </style>
</head>
<body>
    <div class="bg-animation"></div>
    <a href="{{ route('home') }}" class="home-button"><i class="fas fa-home"></i><span>{{ __('messages.home') }}</span></a>
    <div class="login-container">
        <div class="login-header">
            <img src="https://i.postimg.cc/T2cDbJPL/Gold-Luxury-Royal-Crown-Logo.png" alt="Kamed Logo">
            <h1>{{ __('messages.welcome') }}</h1>
            <p>{{ __('messages.welcome_back_to_account') }}</p>
        </div>
        <div class="login-body">
            @if ($errors->any())
                <div class="error-message"><i class="fas fa-exclamation-circle"></i><div>@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div></div>
            @endif
            @if (session('success'))
                <div class="success-message"><i class="fas fa-check-circle"></i><p>{{ session('success') }}</p></div>
            @endif
            <form method="POST" action="{{ route('login.post') }}" id="loginForm">
                @csrf
                <div class="form-group">
                    <label for="login-email" class="form-label"><i class="fas fa-envelope"></i> {{ __('messages.email_address') }}</label>
                    <input type="email" id="login-email" name="email" class="form-input" placeholder="{{ __('messages.your_email_placeholder') }}" value="{{ old('email') }}" required autofocus>
                </div>
                <div class="form-group">
                    <label for="login-password" class="form-label"><i class="fas fa-lock"></i> {{ __('messages.password') }}</label>
                    <div class="password-wrapper">
                        <input type="password" id="login-password" name="password" class="form-input" placeholder="••••••••" required>
                        <i class="fas fa-eye toggle-password" id="togglePassword"></i>
                    </div>
                </div>
                <div class="form-options">
                    <div class="remember-me">
                        <input type="checkbox" id="login-remember" name="remember">
                        <label for="login-remember">{{ __('messages.remember_me') }}</label>
                    </div>
                    <a href="{{ route('password.request') }}" class="forgot-link">{{ __('messages.forgot_password') }}</a>
                </div>
                <button type="submit" class="login-button" id="loginBtn"><span>{{ __('messages.sign_in') }}</span><i class="fas fa-arrow-right"></i><div class="spinner"></div></button>
            </form>
        </div>
        <div class="login-footer">
            <p>{{ __('messages.dont_have_account') }}</p>
            <a href="{{ route('register') }}" class="register-link">{{ __('messages.create_account') }}</a>
        </div>
        
    </div>
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('login-password');
        if (togglePassword && passwordInput) {
            togglePassword.addEventListener('click', function () {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
            });
        }
        const loginForm = document.getElementById('loginForm');
        const loginBtn = document.getElementById('loginBtn');
        if (loginForm && loginBtn) {
            loginForm.addEventListener('submit', function() {
                loginBtn.classList.add('loading');
            });
        }
        const successMessage = document.querySelector('.success-message');
        if (successMessage) {
            setTimeout(() => {
                successMessage.style.transition = 'opacity 0.5s ease';
                successMessage.style.opacity = '0';
                setTimeout(() => { successMessage.remove(); }, 500);
            }, 5000);
        }
    </script>
</body>
</html>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('messages.forgot_password_title') }} - Kamed</title>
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
        .back-button { position: fixed; top: 30px; left: 30px; z-index: 1000; display: flex; align-items: center; gap: 8px; padding: 12px 24px; background: white; color: #144586; border-radius: 50px; text-decoration: none; font-weight: 600; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2); transition: all 0.3s ease; }
        .back-button:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3); }
        .reset-container { width: 100%; max-width: 500px; background: white; border-radius: 20px; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3); overflow: hidden; animation: slideUp 0.6s ease-out; position: relative; z-index: 10; }
        @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .reset-header { background: linear-gradient(135deg, #144586 0%, #1a5aa8 100%); padding: 40px 30px; text-align: center; color: white; }
        .reset-header i { font-size: 60px; margin-bottom: 15px; animation: pulse 2s infinite; }
        @keyframes pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.1); } }
        .reset-header h1 { font-size: 28px; font-weight: 700; margin-bottom: 8px; }
        .reset-header p { font-size: 15px; opacity: 0.9; line-height: 1.5; }
        .reset-body { padding: 40px 30px; }
        .info-box { background: #eff6ff; border: 2px solid #bfdbfe; border-radius: 12px; padding: 16px; margin-bottom: 24px; display: flex; align-items: start; gap: 12px; }
        .info-box i { font-size: 20px; color: #144586; margin-top: 2px; }
        .info-box p { font-size: 14px; color: #1e40af; line-height: 1.6; margin: 0; }
        .form-group { margin-bottom: 24px; position: relative; }
        .form-label { display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px; }
        .form-input { width: 100%; padding: 14px 16px 14px 45px; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 15px; font-family: 'Instrument Sans', sans-serif; transition: all 0.3s ease; background: #f9fafb; }
        .form-input:focus { outline: none; border-color: #144586; background: white; box-shadow: 0 0 0 4px rgba(20, 69, 134, 0.1); }
        .input-icon { position: absolute; left: 16px; bottom: 14px; color: #9ca3af; font-size: 18px; }
        .reset-button { width: 100%; padding: 16px; background: linear-gradient(135deg, #144586 0%, #1a5aa8 100%); color: white; border: none; border-radius: 12px; font-size: 16px; font-weight: 700; cursor: pointer; transition: all 0.3s ease; font-family: 'Instrument Sans', sans-serif; display: flex; align-items: center; justify-content: center; gap: 10px; }
        .reset-button:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(20, 69, 134, 0.3); }
        .reset-button:active { transform: translateY(0); }
        .reset-footer { text-align: center; padding: 30px; background: #f9fafb; border-top: 1px solid #e5e7eb; }
        .reset-footer p { font-size: 14px; color: #6b7280; margin-bottom: 8px; }
        .login-link { color: #144586; text-decoration: none; font-weight: 700; transition: color 0.3s ease; display: inline-flex; align-items: center; gap: 6px; }
        .login-link:hover { color: #0d2f5c; text-decoration: underline; }
        .error-message { background: #fee2e2; border: 1px solid #fecaca; color: #991b1b; padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; font-size: 14px; display: flex; align-items: center; gap: 10px; }
        .error-message i { font-size: 18px; }
        .success-message { background: #d1fae5; border: 1px solid #a7f3d0; color: #065f46; padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; font-size: 14px; display: flex; align-items: center; gap: 10px; }
        .success-message i { font-size: 18px; }
        @media (max-width: 640px) { body { padding: 20px; } .back-button { top: 15px; left: 15px; padding: 10px 20px; font-size: 14px; } .reset-container { max-width: 100%; } .reset-header { padding: 30px 20px; } .reset-header h1 { font-size: 24px; } .reset-header p { font-size: 14px; } .reset-body { padding: 30px 20px; } }
        .reset-button.loading { pointer-events: none; opacity: 0.7; }
        .reset-button .spinner { display: none; width: 20px; height: 20px; border: 3px solid rgba(255, 255, 255, 0.3); border-top-color: white; border-radius: 50%; animation: spin 0.6s linear infinite; }
        .reset-button.loading .spinner { display: block; }
        @keyframes spin { to { transform: rotate(360deg); } }
    </style>
</head>
<body>
    <div class="bg-animation"></div>
    <a href="{{ route('login') }}" class="back-button"><i class="fas fa-arrow-left"></i><span>{{ __('messages.back') }}</span></a>
    <div class="reset-container">
        <div class="reset-header">
            <i class="fas fa-key"></i>
            <h1>{{ __('messages.forgot_password_title') }}</h1>
            <p>{{ __('messages.forgot_password_subtitle') }}</p>
        </div>
        <div class="reset-body">
            <div class="info-box"><i class="fas fa-info-circle"></i><p>{{ __('messages.forgot_password_info') }}</p></div>
            @if ($errors->any())
                <div class="error-message"><i class="fas fa-exclamation-circle"></i><div>@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div></div>
            @endif
            @if (session('status'))
                <div class="success-message"><i class="fas fa-check-circle"></i><p>{{ session('status') }}</p></div>
            @endif
            <form method="POST" action="{{ route('password.email') }}" id="resetForm">
                @csrf
                <div class="form-group">
                    <label for="reset-email" class="form-label">{{ __('messages.email_address') }}</label>
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" id="reset-email" name="email" class="form-input" placeholder="{{ __('messages.your_email_placeholder') }}" value="{{ old('email') }}" required autofocus>
                </div>
                <button type="submit" class="reset-button" id="resetBtn"><span>{{ __('messages.send_reset_link') }}</span><i class="fas fa-paper-plane"></i><div class="spinner"></div></button>
            </form>
        </div>
        <div class="reset-footer">
            <p>{{ __('messages.remember_password') }}</p>
            <a href="{{ route('login') }}" class="login-link"><i class="fas fa-sign-in-alt"></i>{{ __('messages.sign_in') }}</a>
        </div>
    </div>
    <script>
        const resetForm = document.getElementById('resetForm');
        const resetBtn = document.getElementById('resetBtn');
        if (resetForm && resetBtn) {
            resetForm.addEventListener('submit', function() {
                resetBtn.classList.add('loading');
            });
        }
        const successMessage = document.querySelector('.success-message');
        if (successMessage) {
            setTimeout(() => {
                successMessage.style.transition = 'opacity 0.5s ease';
                successMessage.style.opacity = '0';
                setTimeout(() => { successMessage.remove(); }, 500);
            }, 10000);
        }
    </script>
</body>
</html>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Réinitialiser le mot de passe - Kamed</title>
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
        .reset-container { width: 100%; max-width: 500px; background: white; border-radius: 20px; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3); overflow: hidden; animation: slideUp 0.6s ease-out; position: relative; z-index: 10; }
        @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .reset-header { background: linear-gradient(135deg, #144586 0%, #1a5aa8 100%); padding: 40px 30px; text-align: center; color: white; }
        .reset-header i { font-size: 60px; margin-bottom: 15px; animation: pulse 2s infinite; }
        @keyframes pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.1); } }
        .reset-header h1 { font-size: 28px; font-weight: 700; margin-bottom: 8px; }
        .reset-header p { font-size: 15px; opacity: 0.9; line-height: 1.5; }
        .reset-body { padding: 40px 30px; }
        .form-group { margin-bottom: 24px; position: relative; }
        .form-label { display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px; }
        .form-input { width: 100%; padding: 14px 16px 14px 45px; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 15px; font-family: 'Instrument Sans', sans-serif; transition: all 0.3s ease; background: #f9fafb; }
        .form-input:focus { outline: none; border-color: #144586; background: white; box-shadow: 0 0 0 4px rgba(20, 69, 134, 0.1); }
        .input-icon { position: absolute; left: 16px; bottom: 14px; color: #9ca3af; font-size: 18px; }
        .password-wrapper { position: relative; }
        .toggle-password { position: absolute; right: 16px; top: 38px; cursor: pointer; color: #9ca3af; transition: color 0.3s ease; font-size: 18px; }
        .toggle-password:hover { color: #144586; }
        .reset-button { width: 100%; padding: 16px; background: linear-gradient(135deg, #144586 0%, #1a5aa8 100%); color: white; border: none; border-radius: 12px; font-size: 16px; font-weight: 700; cursor: pointer; transition: all 0.3s ease; font-family: 'Instrument Sans', sans-serif; display: flex; align-items: center; justify-content: center; gap: 10px; }
        .reset-button:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(20, 69, 134, 0.3); }
        .reset-button:active { transform: translateY(0); }
        .error-message { background: #fee2e2; border: 1px solid #fecaca; color: #991b1b; padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; font-size: 14px; display: flex; align-items: center; gap: 10px; }
        .error-message i { font-size: 18px; }
        .success-message { background: #d1fae5; border: 1px solid #a7f3d0; color: #065f46; padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; font-size: 14px; display: flex; align-items: center; gap: 10px; }
        .success-message i { font-size: 18px; }
        @media (max-width: 640px) { body { padding: 20px; } .home-button { top: 15px; left: 15px; padding: 10px 20px; font-size: 14px; } .reset-container { max-width: 100%; } .reset-header { padding: 30px 20px; } .reset-header h1 { font-size: 24px; } .reset-header p { font-size: 14px; } .reset-body { padding: 30px 20px; } }
        .reset-button.loading { pointer-events: none; opacity: 0.7; }
        .reset-button .spinner { display: none; width: 20px; height: 20px; border: 3px solid rgba(255, 255, 255, 0.3); border-top-color: white; border-radius: 50%; animation: spin 0.6s linear infinite; }
        .reset-button.loading .spinner { display: block; }
        @keyframes spin { to { transform: rotate(360deg); } }
    </style>
</head>
<body>
    <div class="bg-animation"></div>
    <a href="{{ route('login') }}" class="home-button"><i class="fas fa-arrow-left"></i><span>Connexion</span></a>
    <div class="reset-container">
        <div class="reset-header">
            <i class="fas fa-shield-alt"></i>
            <h1>Nouveau mot de passe</h1>
            <p>Créez un nouveau mot de passe sécurisé pour votre compte.</p>
        </div>
        <div class="reset-body">
            @if ($errors->any())
                <div class="error-message"><i class="fas fa-exclamation-circle"></i><div>@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div></div>
            @endif
            <form method="POST" action="{{ route('password.update') }}" id="resetForm">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">
                <div class="form-group">
                    <label for="reset-email" class="form-label">Adresse Email</label>
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" id="reset-email" name="email" class="form-input" placeholder="votre@email.com" value="{{ old('email', $request->email) }}" required autofocus>
                </div>
                <div class="form-group">
                    <label for="password-new" class="form-label">Nouveau mot de passe</label>
                    <div class="password-wrapper">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" id="password-new" name="password" class="form-input" placeholder="Minimum 8 caractères" required>
                        <i class="fas fa-eye toggle-password" id="togglePassword1"></i>
                    </div>
                </div>
                <div class="form-group">
                    <label for="password-confirm" class="form-label">Confirmer le mot de passe</label>
                    <div class="password-wrapper">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" id="password-confirm" name="password_confirmation" class="form-input" placeholder="Confirmer votre mot de passe" required>
                        <i class="fas fa-eye toggle-password" id="togglePassword2"></i>
                    </div>
                </div>
                <button type="submit" class="reset-button" id="resetBtn"><span>Réinitialiser le mot de passe</span><i class="fas fa-check"></i><div class="spinner"></div></button>
            </form>
        </div>
    </div>
    <script>
        const togglePassword1 = document.getElementById('togglePassword1');
        const togglePassword2 = document.getElementById('togglePassword2');
        const passwordInput1 = document.getElementById('password-new');
        const passwordInput2 = document.getElementById('password-confirm');
        if (togglePassword1 && passwordInput1) {
            togglePassword1.addEventListener('click', function () {
                const type = passwordInput1.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput1.setAttribute('type', type);
                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
            });
        }
        if (togglePassword2 && passwordInput2) {
            togglePassword2.addEventListener('click', function () {
                const type = passwordInput2.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput2.setAttribute('type', type);
                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
            });
        }
        const resetForm = document.getElementById('resetForm');
        const resetBtn = document.getElementById('resetBtn');
        if (resetForm && resetBtn) {
            resetForm.addEventListener('submit', function() {
                resetBtn.classList.add('loading');
            });
        }
    </script>
</body>
</html>

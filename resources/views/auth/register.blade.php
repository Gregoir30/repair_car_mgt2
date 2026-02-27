@extends('layouts.app')

@section('content')
<div class="auth-shell">
    <div class="row justify-content-center m-0">
        <div class="col-12 col-md-10 col-lg-8 col-xl-6">
            <section class="auth-card">
                <header class="auth-head">
                    <div class="auth-icon"><i class="fas fa-user-plus"></i></div>
                    <h1>Creer un compte</h1>
                    <p>Rejoignez notre plateforme</p>
                </header>

                <div class="auth-body">
                    @if (session('status'))
                        <div class="alert auth-alert-success">
                            <i class="fas fa-check-circle"></i>
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}" id="registerForm">
                        @csrf

                        <div class="auth-field">
                            <label for="name">Nom complet</label>
                            <input id="name" type="text" class="form-control auth-input @error('name') is-invalid @enderror"
                                   name="name" value="{{ old('name') }}" required autocomplete="name"
                                   autofocus placeholder="Votre nom complet">
                            @error('name')
                                <p class="auth-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="auth-field">
                            <label for="email">Adresse email</label>
                            <input id="email" type="email" class="form-control auth-input @error('email') is-invalid @enderror"
                                   name="email" value="{{ old('email') }}" required autocomplete="email"
                                   placeholder="votre@email.com">
                            @error('email')
                                <p class="auth-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="auth-field">
                            <label for="password">Mot de passe</label>
                            <div class="auth-password-wrap">
                                <input id="password" type="password" class="form-control auth-input @error('password') is-invalid @enderror"
                                       name="password" required autocomplete="new-password"
                                       placeholder="Creez un mot de passe">
                                <button type="button" class="auth-toggle-password" id="togglePassword" aria-label="Afficher ou masquer le mot de passe">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="auth-strength" id="passwordStrength">
                                <div class="auth-strength-bar" id="strengthBar"></div>
                                <span class="auth-strength-text" id="strengthText">Faible</span>
                            </div>
                            @error('password')
                                <p class="auth-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="auth-field">
                            <label for="password-confirm">Confirmer le mot de passe</label>
                            <div class="auth-password-wrap">
                                <input id="password-confirm" type="password" class="form-control auth-input"
                                       name="password_confirmation" required autocomplete="new-password"
                                       placeholder="Confirmez votre mot de passe">
                                <button type="button" class="auth-toggle-password" id="toggleConfirmPassword" aria-label="Afficher ou masquer la confirmation">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <p class="auth-error d-none" id="passwordMatchError">Les mots de passe ne correspondent pas.</p>
                        </div>

                        <div class="auth-check-list">
                            <label class="auth-check" for="terms">
                                <input type="checkbox" name="terms" id="terms" required>
                                <span>J'accepte les conditions d'utilisation</span>
                            </label>
                            <label class="auth-check" for="age_confirm">
                                <input type="checkbox" name="age_confirm" id="age_confirm" required>
                                <span>Je confirme avoir au moins 18 ans</span>
                            </label>
                        </div>

                        <button type="submit" class="btn auth-btn-primary" id="registerBtn">
                            <i class="fas fa-user-plus"></i>
                            Creer mon compte
                        </button>

                        @if (Route::has('login'))
                            <p class="auth-meta">Vous avez deja un compte ? <a href="{{ route('login') }}" class="auth-link">Connectez-vous</a></p>
                        @endif
                    </form>
                </div>
            </section>
        </div>
    </div>
</div>

<style>
.auth-shell {
    padding: 1.5rem 0.5rem;
}

.auth-card {
    border: 1px solid rgba(31, 57, 39, 0.12);
    border-radius: 18px;
    overflow: hidden;
    background: rgba(255, 255, 255, 0.9);
    box-shadow: 0 18px 45px rgba(22, 32, 24, 0.1);
}

.auth-head {
    background: linear-gradient(135deg, #2f7a4f, #3f9361);
    color: #fff;
    text-align: center;
    padding: 2rem 1.5rem 1.35rem;
}

.auth-icon {
    width: 68px;
    height: 68px;
    margin: 0 auto 0.85rem;
    display: grid;
    place-items: center;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
    font-size: 1.8rem;
}

.auth-head h1 {
    margin: 0;
    font-size: 1.65rem;
    font-weight: 700;
}

.auth-head p {
    margin: 0.35rem 0 0;
    opacity: 0.92;
}

.auth-body {
    padding: 1.5rem;
}

.auth-body form {
    width: 100%;
    max-width: 720px;
    margin: 0 auto;
}

.auth-alert-success {
    border: 1px solid #b8dfc1;
    background: #e8f7ec;
    color: #17502b;
}

.auth-field {
    margin-bottom: 1.1rem;
}

.auth-field label {
    display: block;
    margin-bottom: 0.4rem;
    font-weight: 700;
    color: #244433;
}

.auth-input {
    width: 100%;
    display: block;
    border: 1px solid #b6c9bc;
    border-radius: 10px;
    padding: 0.68rem 0.88rem;
    background: #fbfdfb;
}

.auth-input:focus {
    border-color: #2f7a4f;
    box-shadow: 0 0 0 0.22rem rgba(47, 122, 79, 0.17);
    background: #fff;
}

.auth-password-wrap {
    position: relative;
}

.auth-password-wrap .auth-input {
    padding-right: 2.8rem;
}

.auth-toggle-password {
    position: absolute;
    top: 50%;
    right: 0.68rem;
    transform: translateY(-50%);
    border: 0;
    background: transparent;
    color: #5a6f60;
}

.auth-toggle-password:hover {
    color: #2f7a4f;
}

.auth-error {
    margin: 0.4rem 0 0;
    color: #b3261e;
    font-size: 0.9rem;
}

.auth-strength {
    display: flex;
    align-items: center;
    gap: 0.65rem;
    margin-top: 0.55rem;
}

.auth-strength-bar {
    height: 7px;
    flex: 1;
    background: #d8e4db;
    border-radius: 99px;
    position: relative;
    overflow: hidden;
}

.auth-strength-bar::after {
    content: "";
    position: absolute;
    inset: 0;
    width: var(--strength, 20%);
    background: var(--strength-color, #dc3545);
    transition: width 0.2s ease;
}

.auth-strength-text {
    min-width: 72px;
    text-align: right;
    font-size: 0.88rem;
    font-weight: 700;
    color: #5f6f65;
}

.auth-check-list {
    border: 1px solid #d7e3d9;
    border-radius: 12px;
    padding: 0.75rem;
    margin-bottom: 1rem;
    background: #f9fcfa;
}

.auth-check {
    display: flex;
    align-items: center;
    gap: 0.45rem;
    color: #415547;
    font-size: 0.95rem;
}

.auth-check + .auth-check {
    margin-top: 0.5rem;
}

.auth-check input {
    accent-color: #2f7a4f;
}

.auth-link {
    color: #2f7a4f;
    font-weight: 700;
    text-decoration: none;
}

.auth-link:hover {
    color: #25633f;
    text-decoration: underline;
}

.auth-btn-primary {
    width: 100%;
    border: 0;
    border-radius: 11px;
    background: linear-gradient(135deg, #2f7a4f, #25633f);
    color: #fff;
    padding: 0.72rem 1rem;
    font-weight: 700;
}

.auth-btn-primary:hover {
    color: #fff;
    filter: brightness(1.04);
}

.auth-meta {
    text-align: center;
    margin: 1rem 0 0;
    color: #5b6d60;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const togglePassword = document.getElementById('togglePassword');
    const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
    const passwordInput = document.getElementById('password');
    const confirmInput = document.getElementById('password-confirm');
    const strengthBar = document.getElementById('strengthBar');
    const strengthText = document.getElementById('strengthText');
    const matchError = document.getElementById('passwordMatchError');
    const registerForm = document.getElementById('registerForm');
    const registerBtn = document.getElementById('registerBtn');

    function setupToggle(button, input) {
        if (!button || !input) return;
        button.addEventListener('click', function() {
            const isPassword = input.getAttribute('type') === 'password';
            input.setAttribute('type', isPassword ? 'text' : 'password');
            const icon = button.querySelector('i');
            icon.classList.toggle('fa-eye', !isPassword);
            icon.classList.toggle('fa-eye-slash', isPassword);
        });
    }

    function passwordScore(value) {
        let score = 0;
        if (value.length >= 8) score += 1;
        if (/[a-z]/.test(value)) score += 1;
        if (/[A-Z]/.test(value)) score += 1;
        if (/\d/.test(value)) score += 1;
        if (/[^A-Za-z0-9]/.test(value)) score += 1;
        return score;
    }

    function updatePasswordUI() {
        const score = passwordScore(passwordInput ? passwordInput.value : '');
        const states = [
            { width: '20%', text: 'Faible', color: '#dc3545' },
            { width: '35%', text: 'Faible', color: '#dc3545' },
            { width: '55%', text: 'Moyen', color: '#f39c12' },
            { width: '75%', text: 'Fort', color: '#2f7a4f' },
            { width: '100%', text: 'Tres fort', color: '#1f5a37' }
        ];
        const state = states[Math.max(0, score - 1)] || states[0];
        strengthBar.style.setProperty('--strength', state.width);
        strengthBar.style.setProperty('--strength-color', state.color);
        strengthText.textContent = state.text;

        if (confirmInput && passwordInput && confirmInput.value && confirmInput.value !== passwordInput.value) {
            matchError.classList.remove('d-none');
        } else {
            matchError.classList.add('d-none');
        }
    }

    setupToggle(togglePassword, passwordInput);
    setupToggle(toggleConfirmPassword, confirmInput);

    if (passwordInput) passwordInput.addEventListener('input', updatePasswordUI);
    if (confirmInput) confirmInput.addEventListener('input', updatePasswordUI);

    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            if (passwordInput && confirmInput && passwordInput.value !== confirmInput.value) {
                e.preventDefault();
                matchError.classList.remove('d-none');
                confirmInput.focus();
                return;
            }

            if (registerBtn) {
                registerBtn.disabled = true;
                registerBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creation...';
            }
        });
    }

    updatePasswordUI();
});
</script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection

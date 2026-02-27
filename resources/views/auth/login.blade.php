@extends('layouts.app')

@section('content')
<div class="auth-shell">
    <div class="row justify-content-center m-0">
        <div class="col-12 col-md-9 col-lg-6 col-xl-5">
            <section class="auth-card">
                <header class="auth-head">
                    <div class="auth-icon"><i class="fas fa-user-circle"></i></div>
                    <h1>Connexion</h1>
                    <p>Accedez a votre espace personnel</p>
                </header>

                <div class="auth-body">
                    @if (session('status'))
                        <div class="alert auth-alert-success">
                            <i class="fas fa-check-circle"></i>
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="auth-field">
                            <label for="email">Adresse email</label>
                            <input id="email" type="email" class="form-control auth-input @error('email') is-invalid @enderror"
                                   name="email" value="{{ old('email') }}" required autocomplete="email"
                                   autofocus placeholder="votre@email.com">
                            @error('email')
                                <p class="auth-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="auth-field">
                            <label for="password">Mot de passe</label>
                            <div class="auth-password-wrap">
                                <input id="password" type="password" class="form-control auth-input @error('password') is-invalid @enderror"
                                       name="password" required autocomplete="current-password"
                                       placeholder="Votre mot de passe">
                                <button type="button" class="auth-toggle-password" id="togglePassword" aria-label="Afficher ou masquer le mot de passe">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <p class="auth-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="auth-row">
                            <label class="auth-check" for="remember">
                                <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <span>Se souvenir de moi</span>
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="auth-link">Mot de passe oublie ?</a>
                            @endif
                        </div>

                        <button type="submit" class="btn auth-btn-primary">
                            <i class="fas fa-sign-in-alt"></i>
                            Se connecter
                        </button>

                        @if (Route::has('register'))
                            <p class="auth-meta">Pas encore de compte ? <a href="{{ route('register') }}" class="auth-link">S'inscrire</a></p>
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

.auth-row {
    margin: 0.4rem 0 1.1rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.8rem;
    flex-wrap: wrap;
}

.auth-check {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    color: #415547;
    font-size: 0.95rem;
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
    const passwordInput = document.getElementById('password');

    if (togglePassword && passwordInput) {
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);

            const icon = this.querySelector('i');
            if (type === 'text') {
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    }
});
</script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection

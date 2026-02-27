<!-- Dans votre template principal (layouts/app.blade.php ou template.layout.blade.php) -->
<nav class="navbar">
    <div class="nav-container">
        <!-- Logo / Nom de l'application -->
        <div class="nav-brand">
            <a href="{{ url('') }}" class="brand-link">
                <i class="fas fa-tools logo-icon"></i>
                <span class="brand-text">AutoLuxe</span>
            </a>
        </div>

        <!-- Menu principal (visible sur desktop) -->
        <div class="nav-menu">
            <!-- Liens pour utilisateurs non connectés -->
            @guest
                <a href="{{ route('login') }}" class="nav-link">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Connexion</span>
                </a>
                <a href="{{ route('register') }}" class="nav-link nav-link-primary">
                    <i class="fas fa-user-plus"></i>
                    <span>Inscription</span>
                </a>
            @endguest

            <!-- Liens pour utilisateurs connectés -->
            @auth
                <div class="user-menu">
                    <button class="user-toggle" id="userToggle">
                        <div class="user-avatar">
                            <img src="{{ Auth::user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=667eea&color=fff&size=32' }}" 
                                 alt="{{ Auth::user()->name }}">
                        </div>
                        <span class="user-name">{{ Auth::user()->name }}</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    
                    <div class="user-dropdown" id="userDropdown">
                        <a href="{{ route('profile') }}" class="dropdown-item">
                            <i class="fas fa-user"></i>
                            <span>Mon Profil</span>
                        </a>
                        {{-- <a href="{{ route('settings') }}" class="dropdown-item">
                            <i class="fas fa-cog"></i>
                            <span>Paramètres</span>
                        </a> --}}
                        <div class="dropdown-divider"></div>
                        <form method="POST" action="{{ route('logout') }}" class="dropdown-form">
                            @csrf
                            <button type="submit" class="dropdown-item dropdown-item-logout">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Déconnexion</span>
                            </button>
                        </form>
                    </div>
                </div>
            @endauth
        </div>

        <!-- Menu hamburger pour mobile -->
        <button class="nav-toggle" id="navToggle">
            <span class="hamburger"></span>
        </button>
    </div>

    <!-- Menu mobile (visible sur mobile) -->
    <div class="nav-mobile" id="navMobile">
        @guest
            <a href="{{ route('login') }}" class="mobile-link">
                <i class="fas fa-sign-in-alt"></i>
                <span>Connexion</span>
            </a>
            <a href="{{ route('register') }}" class="mobile-link mobile-link-primary">
                <i class="fas fa-user-plus"></i>
                <span>Inscription</span>
            </a>
        @endguest

        @auth
            <div class="mobile-user">
                <div class="mobile-user-info">
                    <div class="mobile-avatar">
                        <img src="{{ Auth::user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=667eea&color=fff&size=40' }}" 
                             alt="{{ Auth::user()->name }}">
                    </div>
                    <div>
                        <div class="mobile-user-name">{{ Auth::user()->name }}</div>
                        <div class="mobile-user-email">{{ Auth::user()->email }}</div>
                    </div>
                </div>
                
                <a href="{{ route('profile') }}" class="mobile-link">
                    <i class="fas fa-user"></i>
                    <span>Mon Profil</span>
                </a>
                {{-- <a href="{{ route('settings') }}" class="mobile-link">
                    <i class="fas fa-cog"></i>
                    <span>Paramètres</span>
                </a> --}}
                
                <form method="POST" action="{{ route('logout') }}" class="mobile-form">
                    @csrf
                    <button type="submit" class="mobile-link mobile-link-logout">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Déconnexion</span>
                    </button>
                </form>
            </div>
        @endauth
    </div>
</nav>

<style>
/* Variables */
:root {
    --primary-color: #667eea;
    --primary-dark: #5a67d8;
    --text-color: #333;
    --text-light: #666;
    --border-color: #e0e0e0;
    --bg-color: #ffffff;
    --bg-hover: #f8f9fa;
    --shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    --radius: 8px;
}

/* Reset et base */
.navbar {
    background: var(--bg-color);
    box-shadow: var(--shadow);
    position: sticky;
    top: 0;
    z-index: 1000;
    padding: 0 20px;
}

.nav-container {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 70px;
}

/* Brand */
.nav-brand {
    display: flex;
    align-items: center;
}

.brand-link {
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    color: var(--text-color);
    font-weight: 700;
    font-size: 1.4rem;
    transition: opacity 0.3s ease;
}

.brand-link:hover {
    opacity: 0.8;
}

.brand-icon {
    color: var(--primary-color);
    font-size: 1.6rem;
}

.brand-text {
    background: linear-gradient(135deg, var(--primary-color) 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* Menu desktop */
.nav-menu {
    display: flex;
    align-items: center;
    gap: 20px;
}

.nav-link {
    display: flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    color: var(--text-light);
    font-weight: 500;
    padding: 8px 16px;
    border-radius: var(--radius);
    transition: all 0.3s ease;
}

.nav-link:hover {
    background: var(--bg-hover);
    color: var(--text-color);
    transform: translateY(-1px);
}

.nav-link-primary {
    background: linear-gradient(135deg, var(--primary-color) 0%, #764ba2 100%);
    color: white;
    padding: 10px 20px;
}

.nav-link-primary:hover {
    background: linear-gradient(135deg, var(--primary-dark) 0%, #68438f 100%);
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}

/* Menu utilisateur connecté */
.user-menu {
    position: relative;
}

.user-toggle {
    display: flex;
    align-items: center;
    gap: 10px;
    background: none;
    border: none;
    padding: 8px 12px;
    border-radius: var(--radius);
    cursor: pointer;
    transition: all 0.3s ease;
}

.user-toggle:hover {
    background: var(--bg-hover);
}

.user-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    overflow: hidden;
    border: 2px solid var(--primary-color);
}

.user-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.user-name {
    font-weight: 500;
    color: var(--text-color);
    font-size: 0.95rem;
    max-width: 150px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.user-toggle i {
    color: var(--text-light);
    font-size: 0.8rem;
    transition: transform 0.3s ease;
}

.user-toggle.active i {
    transform: rotate(180deg);
}

/* Dropdown utilisateur */
.user-dropdown {
    position: absolute;
    top: calc(100% + 10px);
    right: 0;
    background: var(--bg-color);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    min-width: 200px;
    opacity: 0;
    visibility: hidden;
    transform: translateY(-10px);
    transition: all 0.3s ease;
    z-index: 100;
}

.user-dropdown.show {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.dropdown-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    text-decoration: none;
    color: var(--text-color);
    transition: all 0.3s ease;
    border: none;
    background: none;
    width: 100%;
    text-align: left;
    cursor: pointer;
    font-size: 0.95rem;
}

.dropdown-item:hover {
    background: var(--bg-hover);
    color: var(--primary-color);
}

.dropdown-item i {
    width: 20px;
    text-align: center;
    color: var(--text-light);
}

.dropdown-item:hover i {
    color: var(--primary-color);
}

.dropdown-divider {
    height: 1px;
    background: var(--border-color);
    margin: 8px 0;
}

.dropdown-item-logout {
    color: #dc3545;
}

.dropdown-item-logout:hover {
    background: #f8d7da;
    color: #dc3545;
}

.dropdown-item-logout:hover i {
    color: #dc3545;
}

.dropdown-form {
    margin: 0;
}

/* Menu hamburger */
.nav-toggle {
    display: none;
    background: none;
    border: none;
    cursor: pointer;
    padding: 10px;
}

.hamburger {
    display: block;
    width: 24px;
    height: 2px;
    background: var(--text-color);
    position: relative;
    transition: background 0.3s ease;
}

.hamburger::before,
.hamburger::after {
    content: '';
    position: absolute;
    width: 24px;
    height: 2px;
    background: var(--text-color);
    left: 0;
    transition: all 0.3s ease;
}

.hamburger::before {
    top: -8px;
}

.hamburger::after {
    bottom: -8px;
}

.nav-toggle.active .hamburger {
    background: transparent;
}

.nav-toggle.active .hamburger::before {
    transform: rotate(45deg);
    top: 0;
}

.nav-toggle.active .hamburger::after {
    transform: rotate(-45deg);
    bottom: 0;
}

/* Menu mobile */
.nav-mobile {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: var(--bg-color);
    border-top: 1px solid var(--border-color);
    box-shadow: var(--shadow);
    padding: 20px;
    opacity: 0;
    transform: translateY(-10px);
    transition: all 0.3s ease;
}

.nav-mobile.show {
    opacity: 1;
    transform: translateY(0);
}

.mobile-link {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 0;
    text-decoration: none;
    color: var(--text-color);
    border-bottom: 1px solid var(--border-color);
    font-weight: 500;
    transition: color 0.3s ease;
}

.mobile-link:last-child {
    border-bottom: none;
}

.mobile-link:hover {
    color: var(--primary-color);
}

.mobile-link i {
    width: 24px;
    text-align: center;
    color: var(--text-light);
}

.mobile-link-primary {
    color: var(--primary-color);
    font-weight: 600;
}

.mobile-link-logout {
    color: #dc3545;
}

.mobile-link-logout:hover {
    color: #c82333;
}

/* Section utilisateur mobile */
.mobile-user {
    margin-bottom: 20px;
}

.mobile-user-info {
    display: flex;
    align-items: center;
    gap: 15px;
    padding-bottom: 20px;
    margin-bottom: 20px;
    border-bottom: 1px solid var(--border-color);
}

.mobile-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    overflow: hidden;
    border: 3px solid var(--primary-color);
}

.mobile-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.mobile-user-name {
    font-weight: 600;
    color: var(--text-color);
    font-size: 1.1rem;
}

.mobile-user-email {
    color: var(--text-light);
    font-size: 0.9rem;
    margin-top: 4px;
}

.mobile-form {
    margin: 0;
}

/* Responsive */
@media (max-width: 768px) {
    .navbar {
        padding: 0 15px;
    }
    
    .nav-menu {
        display: none;
    }
    
    .nav-toggle {
        display: block;
    }
    
    .nav-mobile {
        display: block;
    }
}

/* Animation d'apparition */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.nav-container {
    animation: fadeIn 0.5s ease-out;
}

/* Effets de transition */
.nav-link, .user-toggle, .dropdown-item, .mobile-link {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Scroll behavior */
@media (prefers-reduced-motion: no-preference) {
    .navbar {
        transition: transform 0.3s ease;
    }
    
    .navbar.hidden {
        transform: translateY(-100%);
    }
}

/* Style pour la page active */
.nav-link.active {
    color: var(--primary-color);
    background: rgba(102, 126, 234, 0.1);
}

.nav-link.active i {
    color: var(--primary-color);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Variables
    const navToggle = document.getElementById('navToggle');
    const navMobile = document.getElementById('navMobile');
    const userToggle = document.getElementById('userToggle');
    const userDropdown = document.getElementById('userDropdown');
    
    let lastScrollTop = 0;
    const navbar = document.querySelector('.navbar');
    
    // Toggle menu mobile
    if (navToggle) {
        navToggle.addEventListener('click', function() {
            this.classList.toggle('active');
            navMobile.classList.toggle('show');
            
            // Fermer le dropdown utilisateur si ouvert
            if (userToggle && userDropdown) {
                userToggle.classList.remove('active');
                userDropdown.classList.remove('show');
            }
        });
    }
    
    // Toggle dropdown utilisateur
    if (userToggle && userDropdown) {
        userToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            this.classList.toggle('active');
            userDropdown.classList.toggle('show');
            
            // Fermer le menu mobile si ouvert
            if (navToggle && navMobile) {
                navToggle.classList.remove('active');
                navMobile.classList.remove('show');
            }
        });
    }
    
    // Fermer les dropdowns en cliquant ailleurs
    document.addEventListener('click', function(e) {
        // Fermer le dropdown utilisateur
        if (userToggle && userDropdown && !userToggle.contains(e.target) && !userDropdown.contains(e.target)) {
            userToggle.classList.remove('active');
            userDropdown.classList.remove('show');
        }
        
        // Fermer le menu mobile
        if (navToggle && navMobile && 
            !navToggle.contains(e.target) && 
            !navMobile.contains(e.target) &&
            !e.target.closest('.mobile-link')) {
            navToggle.classList.remove('active');
            navMobile.classList.remove('show');
        }
    });
    
    // Fermer le menu mobile en cliquant sur un lien
    const mobileLinks = document.querySelectorAll('.mobile-link');
    mobileLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (navToggle && navMobile) {
                navToggle.classList.remove('active');
                navMobile.classList.remove('show');
            }
        });
    });
    
    // Masquer le header au scroll down, montrer au scroll up
    window.addEventListener('scroll', function() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        if (scrollTop > lastScrollTop && scrollTop > 100) {
            // Scroll down - masquer
            navbar.classList.add('hidden');
        } else {
            // Scroll up - montrer
            navbar.classList.remove('hidden');
        }
        
        lastScrollTop = scrollTop;
    });
    
    // Animation des liens au survol
    const navLinks = document.querySelectorAll('.nav-link, .dropdown-item, .mobile-link');
    navLinks.forEach(link => {
        link.addEventListener('mouseenter', function() {
            this.style.transform = 'translateX(5px)';
        });
        
        link.addEventListener('mouseleave', function() {
            this.style.transform = 'translateX(0)';
        });
    });
    
    // Marquer la page active
    const currentPath = window.location.pathname;
    const links = document.querySelectorAll('.nav-link[href], .mobile-link[href]');
    
    links.forEach(link => {
        const linkPath = new URL(link.href).pathname;
        
        // Vérifier si le lien correspond à la page actuelle
        if (linkPath === currentPath || 
            (currentPath.startsWith(linkPath) && linkPath !== '/') ||
            (linkPath === '/' && currentPath === '/')) {
            link.classList.add('active');
            
            // Mettre à jour le nom dans le menu utilisateur
            if (link.classList.contains('nav-link') && link.querySelector('span').textContent === 'Mon Profil') {
                const userNameElement = document.querySelector('.user-name');
                if (userNameElement) {
                    userNameElement.style.fontWeight = '600';
                    userNameElement.style.color = 'var(--primary-color)';
                }
            }
        }
    });
    
    // Animation de l'avatar
    const avatars = document.querySelectorAll('.user-avatar img, .mobile-avatar img');
    avatars.forEach(avatar => {
        avatar.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.1)';
        });
        
        avatar.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });
    
    // Prévenir les soumissions multiples
    const logoutForms = document.querySelectorAll('.dropdown-form, .mobile-form');
    logoutForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Déconnexion...';
            }
        });
    });
});
</script>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
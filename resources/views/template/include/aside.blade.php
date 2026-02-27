<aside class="sidebar">
    <!-- Logo et en-tête -->
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <i class="fas fa-tools logo-icon"></i>
            <div>
                <h1 class="logo-text">AutoLuxe</h1>
                <p class="logo-subtitle">Tableau de bord</p>
            </div>
        </div>
        <button class="sidebar-toggle" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    <!-- Navigation -->
    <nav class="sidebar-nav">
        <!-- Menu principal -->
        <div class="nav-section">
            @php
                $menuItems = [
                    ['route' => 'dashboard', 'icon' => 'chart-line', 'label' => 'Dashboard'],
                    ['route' => 'vehicules.index', 'icon' => 'car', 'label' => 'Véhicules'],
                    ['route' => 'reparations.index', 'icon' => 'tools', 'label' => 'Réparations'],
                    ['route' => 'techniciens.index', 'icon' => 'user-cog', 'label' => 'Techniciens'],
                    ['route' => 'clients.index', 'icon' => 'users', 'label' => 'Clients'],
                    ['route' => 'pieces.index', 'icon' => 'cog', 'label' => 'Pièces'],
                    ['route' => 'competences.index', 'icon' => 'graduation-cap', 'label' => 'Compétences'],
                ];
            @endphp

            @foreach($menuItems as $item)
                <a href="{{ route($item['route']) }}" 
                   class="nav-link {{ request()->routeIs($item['route']) ? 'active' : '' }}"
                   data-tooltip="{{ $item['label'] }}">
                    <div class="nav-icon-container">
                        <i class="fas fa-{{ $item['icon'] }} nav-icon"></i>
                    </div>
                    <span class="nav-label">{{ $item['label'] }}</span>
                    @if(request()->routeIs($item['route']))
                        <div class="active-indicator"></div>
                    @endif
                </a>
            @endforeach
        </div>

        <!-- Section administration -->
        @admin
        <div class="nav-section">
            <div class="section-label">
                <span>Administration</span>
                <i class="fas fa-shield-alt"></i>
            </div>
            <a href="{{ route('users.index') }}" 
               class="nav-link {{ request()->routeIs('users.index') ? 'active' : '' }}"
               data-tooltip="Utilisateurs">
                <div class="nav-icon-container">
                    <i class="fas fa-shield-alt nav-icon"></i>
                </div>
                <span class="nav-label">Utilisateurs</span>
                @if(request()->routeIs('users.index'))
                    <div class="active-indicator"></div>
                @endif
            </a>
        </div>
        @endadmin

        <!-- Section compte -->
        <div class="nav-section">
            <div class="section-label">
                <span>Compte</span>
                <i class="fas fa-user-circle"></i>
            </div>
            <a href="{{ route('profile') }}" 
               class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}"
               data-tooltip="Profil">
                <div class="nav-icon-container">
                    <i class="fas fa-user nav-icon"></i>
                </div>
                <span class="nav-label">Profil</span>
                @if(request()->routeIs('profile'))
                    <div class="active-indicator"></div>
                @endif
            </a>
            
            <form method="POST" action="{{ route('logout') }}" class="nav-form">
                @csrf
                <button type="submit" class="nav-link nav-link-logout" data-tooltip="Déconnexion">
                    <div class="nav-icon-container">
                        <i class="fas fa-sign-out-alt nav-icon"></i>
                    </div>
                    <span class="nav-label">Déconnexion</span>
                </button>
            </form>
        </div>
    </nav>

    <!-- Pied de sidebar -->
    @auth
    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar">
                <img src="{{ Auth::user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=667eea&color=fff&size=40' }}" 
                     alt="{{ Auth::user()->name }}">
            </div>
            <div class="user-details">
                <div class="user-name">{{ Auth::user()->name }}</div>
                <div class="user-role">{{ Auth::user()->role ?? 'Utilisateur' }}</div>
            </div>
        </div>
    </div>
    @endauth
</aside>

<style>
/* Variables */
:root {
    --sidebar-bg: #ffffff;
    --sidebar-border: #e5e7eb;
    --primary-color: #3b82f6;
    --primary-light: #eff6ff;
    --text-primary: #1f2937;
    --text-secondary: #6b7280;
    --text-muted: #9ca3af;
    --hover-bg: #f9fafb;
    --active-bg: #eff6ff;
    --active-color: #2563eb;
    --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    --radius: 8px;
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Sidebar base */
.sidebar {
    position: fixed;
    left: 0;
    top: 0;
    bottom: 0;
    width: 260px;
    background: var(--sidebar-bg);
    border-right: 1px solid var(--sidebar-border);
    display: flex;
    flex-direction: column;
    z-index: 100;
    transition: var(--transition);
    box-shadow: var(--shadow);
}

/* En-tête */
.sidebar-header {
    padding: 20px;
    border-bottom: 1px solid var(--sidebar-border);
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.sidebar-logo {
    display: flex;
    align-items: center;
    gap: 12px;
}

.logo-icon {
    font-size: 28px;
    color: var(--primary-color);
    background: var(--primary-light);
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
}

.logo-text {
    font-size: 18px;
    font-weight: 700;
    color: var(--text-primary);
    margin: 0;
    line-height: 1.2;
}

.logo-subtitle {
    font-size: 12px;
    color: var(--text-muted);
    margin: 2px 0 0 0;
    font-weight: 500;
}

.sidebar-toggle {
    display: none;
    background: none;
    border: none;
    color: var(--text-secondary);
    cursor: pointer;
    font-size: 18px;
    padding: 8px;
    border-radius: 6px;
    transition: var(--transition);
}

.sidebar-toggle:hover {
    background: var(--hover-bg);
    color: var(--text-primary);
}

/* Navigation */
.sidebar-nav {
    flex: 1;
    padding: 20px 16px;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 24px;
}

.nav-section {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.section-label {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 12px 8px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--text-muted);
    border-bottom: 1px solid var(--sidebar-border);
    margin-bottom: 8px;
}

.section-label i {
    font-size: 12px;
}

/* Liens de navigation */
.nav-link {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    text-decoration: none;
    color: var(--text-secondary);
    border-radius: var(--radius);
    transition: var(--transition);
    position: relative;
}

.nav-link:hover {
    background: var(--hover-bg);
    color: var(--text-primary);
    transform: translateX(4px);
}

.nav-link.active {
    background: var(--active-bg);
    color: var(--active-color);
    font-weight: 600;
}

.nav-icon-container {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: transparent;
    border-radius: 8px;
    transition: var(--transition);
}

.nav-link:hover .nav-icon-container {
    background: var(--primary-light);
}

.nav-link.active .nav-icon-container {
    background: var(--primary-color);
}

.nav-icon {
    font-size: 16px;
    color: var(--text-secondary);
    transition: var(--transition);
}

.nav-link:hover .nav-icon {
    color: var(--primary-color);
}

.nav-link.active .nav-icon {
    color: white;
}

.nav-label {
    font-size: 14px;
    font-weight: 500;
    flex: 1;
}

/* Indicateur actif */
.active-indicator {
    position: absolute;
    left: -16px;
    top: 50%;
    transform: translateY(-50%);
    width: 4px;
    height: 20px;
    background: var(--primary-color);
    border-radius: 0 2px 2px 0;
    animation: slideIn 0.3s ease-out;
}

@keyframes slideIn {
    from {
        transform: translateY(-50%) translateX(-10px);
        opacity: 0;
    }
    to {
        transform: translateY(-50%) translateX(0);
        opacity: 1;
    }
}

/* Bouton de déconnexion */
.nav-form {
    margin: 0;
}

.nav-link-logout {
    color: #ef4444;
}

.nav-link-logout:hover {
    background: #fef2f2;
    color: #dc2626;
}

.nav-link-logout .nav-icon-container {
    background: #fee2e2;
}

.nav-link-logout .nav-icon {
    color: #ef4444;
}

.nav-link-logout:hover .nav-icon-container {
    background: #fecaca;
}

/* Pied de sidebar */
.sidebar-footer {
    padding: 20px;
    border-top: 1px solid var(--sidebar-border);
    margin-top: auto;
}

.user-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.user-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    overflow: hidden;
    border: 2px solid var(--primary-color);
    flex-shrink: 0;
}

.user-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.user-details {
    flex: 1;
    min-width: 0;
}

.user-name {
    font-size: 14px;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 2px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.user-role {
    font-size: 12px;
    color: var(--text-muted);
    font-weight: 500;
}

/* Scrollbar personnalisée */
.sidebar-nav::-webkit-scrollbar {
    width: 4px;
}

.sidebar-nav::-webkit-scrollbar-track {
    background: transparent;
}

.sidebar-nav::-webkit-scrollbar-thumb {
    background: var(--text-muted);
    border-radius: 2px;
}

.sidebar-nav::-webkit-scrollbar-thumb:hover {
    background: var(--text-secondary);
}

/* Responsive */
@media (max-width: 1024px) {
    .sidebar {
        transform: translateX(-100%);
        width: 280px;
    }
    
    .sidebar.open {
        transform: translateX(0);
        box-shadow: 20px 0 40px rgba(0, 0, 0, 0.1);
    }
    
    .sidebar-toggle {
        display: block;
        position: fixed;
        top: 20px;
        left: 20px;
        z-index: 99;
        background: var(--primary-color);
        color: white;
        box-shadow: var(--shadow);
    }
    
    .sidebar-header {
        padding: 24px 20px;
    }
    
    .sidebar-nav {
        padding: 20px;
    }
}

@media (max-width: 768px) {
    .sidebar {
        width: 100%;
    }
    
    .nav-label {
        font-size: 15px;
    }
    
    .user-name {
        font-size: 15px;
    }
}

/* Overlay pour mobile */
.sidebar-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    z-index: 90;
    backdrop-filter: blur(2px);
}

.sidebar-overlay.active {
    display: block;
    animation: fadeIn 0.3s ease-out;
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

/* Tooltips (pour version réduite) */
.nav-link[data-tooltip] {
    position: relative;
}

.nav-link[data-tooltip]::after {
    content: attr(data-tooltip);
    position: absolute;
    left: calc(100% + 10px);
    top: 50%;
    transform: translateY(-50%);
    background: var(--text-primary);
    color: white;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 500;
    white-space: nowrap;
    opacity: 0;
    visibility: hidden;
    transition: var(--transition);
    z-index: 1000;
    pointer-events: none;
    box-shadow: var(--shadow);
}

.nav-link[data-tooltip]::before {
    content: '';
    position: absolute;
    left: 100%;
    top: 50%;
    transform: translateY(-50%);
    border: 5px solid transparent;
    border-right-color: var(--text-primary);
    opacity: 0;
    visibility: hidden;
    transition: var(--transition);
    z-index: 1001;
    pointer-events: none;
}

.nav-link:hover[data-tooltip]::after,
.nav-link:hover[data-tooltip]::before {
    opacity: 1;
    visibility: visible;
}

/* Animation d'entrée des éléments */
.nav-section {
    animation: slideInUp 0.5s ease-out forwards;
    opacity: 0;
    transform: translateY(20px);
}

.nav-section:nth-child(1) { animation-delay: 0.1s; }
.nav-section:nth-child(2) { animation-delay: 0.2s; }
.nav-section:nth-child(3) { animation-delay: 0.3s; }

@keyframes slideInUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Effets de glow pour l'état actif */
.nav-link.active::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    border-radius: var(--radius);
    box-shadow: 0 0 0 2px var(--primary-color);
    opacity: 0.2;
    animation: glow 2s ease-in-out infinite;
    pointer-events: none;
}

@keyframes glow {
    0%, 100% {
        box-shadow: 0 0 0 2px var(--primary-color);
    }
    50% {
        box-shadow: 0 0 0 4px var(--primary-color);
    }
}

/* Transition pour le contenu principal */
.main-content {
    margin-left: 260px;
    transition: var(--transition);
}

@media (max-width: 1024px) {
    .main-content {
        margin-left: 0;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.querySelector('.sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const overlay = document.createElement('div');
    overlay.className = 'sidebar-overlay';
    document.body.appendChild(overlay);

    // Toggle sidebar sur mobile
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('open');
            overlay.classList.toggle('active');
            document.body.style.overflow = sidebar.classList.contains('open') ? 'hidden' : '';
        });
    }

    // Fermer sidebar en cliquant sur l'overlay
    overlay.addEventListener('click', function() {
        sidebar.classList.remove('open');
        overlay.classList.remove('active');
        document.body.style.overflow = '';
    });

    // Fermer sidebar en cliquant sur un lien (mobile)
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth < 1024) {
                sidebar.classList.remove('open');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
    });

    // Animation des liens au survol
    navLinks.forEach(link => {
        link.addEventListener('mouseenter', function() {
            if (window.innerWidth > 1024) {
                this.style.transform = 'translateX(8px)';
            }
        });
        
        link.addEventListener('mouseleave', function() {
            if (window.innerWidth > 1024) {
                this.style.transform = 'translateX(0)';
            }
        });
    });

    // Mise à jour active state
    function updateActiveState() {
        const currentPath = window.location.pathname;
        navLinks.forEach(link => {
            const linkPath = new URL(link.href).pathname;
            
            // Nettoyer les états précédents
            link.classList.remove('active');
            
            // Vérifier si le lien correspond à la page actuelle
            if (linkPath === currentPath || 
                (currentPath.startsWith(linkPath) && linkPath !== '/') ||
                (linkPath === '/' && currentPath === '/')) {
                link.classList.add('active');
            }
        });
    }

    // Initialiser et écouter les changements d'URL
    updateActiveState();
    window.addEventListener('popstate', updateActiveState);

    // Animation de l'avatar utilisateur
    const userAvatar = document.querySelector('.user-avatar');
    if (userAvatar) {
        userAvatar.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.1)';
            this.style.transition = 'transform 0.3s ease';
        });
        
        userAvatar.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    }

    // Gérer le resize de la fenêtre
    let resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            if (window.innerWidth >= 1024) {
                sidebar.classList.remove('open');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            }
        }, 250);
    });

    // Prévenir les soumissions multiples
    const logoutForm = document.querySelector('.nav-form');
    if (logoutForm) {
        logoutForm.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('.nav-link-logout');
            if (submitBtn) {
                submitBtn.disabled = true;
                const icon = submitBtn.querySelector('.nav-icon');
                const label = submitBtn.querySelector('.nav-label');
                
                icon.classList.remove('fa-sign-out-alt');
                icon.classList.add('fa-spinner', 'fa-spin');
                label.textContent = 'Déconnexion...';
            }
        });
    }
});
</script>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@extends('template.layout')

@section('content')
<div class="profile-container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="profile-card">
                <!-- En-tête simplifiée -->
                <div class="profile-header">
                    <div class="avatar-section">
                        <div class="avatar">
                            <img src="{{ Auth::user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=667eea&color=fff&size=200' }}" 
                                 alt="{{ Auth::user()->name }}">
                            <div class="online-status online" title="En ligne"></div>
                        </div>
                        <h1 class="user-name">{{ Auth::user()->name }}</h1>
                        <p class="user-email">{{ Auth::user()->email }}</p>
                        <div class="member-since">
                            <i class="fas fa-calendar-alt"></i>
                            Membre depuis {{ Auth::user()->created_at->format('d/m/Y') }}
                        </div>
                    </div>
                </div>

                <!-- Corps du profil simplifié -->
                <div class="profile-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('status') }}
                        </div>
                    @endif

                    <div class="profile-info">
                        <!-- Section informations de base -->
                        <div class="info-section">
                            <h3 class="section-title">
                                <i class="fas fa-user-circle me-2"></i>
                                Informations personnelles
                            </h3>
                            <div class="info-list">
                                <div class="info-item">
                                    <div class="info-label">Nom complet</div>
                                    <div class="info-value">{{ Auth::user()->name }}</div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">Adresse email</div>
                                    <div class="info-value">
                                        {{ Auth::user()->email }}
                                        <span class="badge verified">
                                            <i class="fas fa-check-circle"></i>
                                            Vérifiée
                                        </span>
                                    </div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">Dernière connexion</div>
                                    <div class="info-value">
                                        {{ Auth::user()->updated_at->format('d/m/Y à H:i') }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section sécurité -->
                        <div class="info-section">
                            <h3 class="section-title">
                                <i class="fas fa-shield-alt me-2"></i>
                                Sécurité du compte
                            </h3>
                            <div class="security-status">
                                <div class="status-item secure">
                                    <i class="fas fa-check-circle"></i>
                                    <span>Email vérifié</span>
                                </div>
                                <div class="status-item warning">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    <span>Mot de passe à renforcer</span>
                                </div>
                                <div class="status-item secure">
                                    <i class="fas fa-check-circle"></i>
                                    <span>Connexion sécurisée</span>
                                </div>
                            </div>
                            <div class="action-buttons">
                                <button class="btn btn-primary">
                                    <i class="fas fa-key me-2"></i>
                                    Changer le mot de passe
                                </button>
                                <button class="btn btn-outline-primary">
                                    <i class="fas fa-edit me-2"></i>
                                    Modifier le profil
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Styles principaux */
.profile-container {
    min-height: calc(100vh - 200px);
    padding: 40px 15px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.profile-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    animation: slideUp 0.5s ease-out;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* En-tête simplifiée */
.profile-header {
    padding: 40px 30px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    text-align: center;
    color: white;
    position: relative;
}

.avatar-section {
    position: relative;
}

.avatar {
    width: 120px;
    height: 120px;
    margin: 0 auto 20px;
    position: relative;
}

.avatar img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    border: 4px solid rgba(255, 255, 255, 0.3);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    object-fit: cover;
}

.online-status {
    position: absolute;
    bottom: 10px;
    right: 10px;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    border: 3px solid white;
}

.online-status.online {
    background: #4CAF50;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { box-shadow: 0 0 0 0 rgba(76, 175, 80, 0.7); }
    70% { box-shadow: 0 0 0 10px rgba(76, 175, 80, 0); }
    100% { box-shadow: 0 0 0 0 rgba(76, 175, 80, 0); }
}

.user-name {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 5px;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
}

.user-email {
    font-size: 1.1rem;
    opacity: 0.9;
    margin-bottom: 15px;
}

.member-since {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.15);
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 0.9rem;
    backdrop-filter: blur(10px);
}

/* Corps du profil */
.profile-body {
    padding: 40px 30px;
}

.alert {
    border-radius: 12px;
    border: none;
    padding: 15px 20px;
    margin-bottom: 30px;
    background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
    color: #155724;
    border-left: 4px solid #28a745;
}

.alert i {
    font-size: 1.1rem;
}

/* Sections d'informations */
.info-section {
    margin-bottom: 40px;
    animation: fadeIn 0.5s ease-out forwards;
    opacity: 0;
}

.info-section:nth-child(1) { animation-delay: 0.1s; }
.info-section:nth-child(2) { animation-delay: 0.2s; }

@keyframes fadeIn {
    to {
        opacity: 1;
        transform: translateY(0);
    }
    from {
        opacity: 0;
        transform: translateY(10px);
    }
}

.section-title {
    font-size: 1.4rem;
    font-weight: 600;
    color: #333;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 2px solid #f0f0f0;
    display: flex;
    align-items: center;
}

/* Liste d'informations */
.info-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 18px;
    background: #f8f9fa;
    border-radius: 12px;
    transition: all 0.3s ease;
}

.info-item:hover {
    background: #e9ecef;
    transform: translateX(5px);
}

.info-label {
    font-weight: 500;
    color: #666;
    font-size: 0.95rem;
}

.info-value {
    font-weight: 500;
    color: #333;
    font-size: 1.05rem;
    display: flex;
    align-items: center;
    gap: 10px;
}

.badge {
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.badge.verified {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
}

/* État de sécurité */
.security-status {
    display: flex;
    flex-direction: column;
    gap: 15px;
    margin-bottom: 30px;
}

.status-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 12px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.status-item:hover {
    background: #e9ecef;
}

.status-item i {
    font-size: 1.2rem;
    width: 24px;
    text-align: center;
}

.status-item.secure {
    color: #28a745;
}

.status-item.warning {
    color: #ff9800;
}

/* Boutons d'action */
.action-buttons {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.btn {
    padding: 12px 25px;
    border-radius: 12px;
    font-weight: 600;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: none;
    cursor: pointer;
    flex: 1;
    min-width: 200px;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 7px 14px rgba(102, 126, 234, 0.4);
}

.btn-outline-primary {
    background: white;
    color: #667eea;
    border: 2px solid #667eea;
}

.btn-outline-primary:hover {
    background: #667eea;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
}

/* Responsive */
@media (max-width: 768px) {
    .profile-container {
        padding: 20px 10px;
    }
    
    .profile-header {
        padding: 30px 20px;
    }
    
    .profile-body {
        padding: 30px 20px;
    }
    
    .user-name {
        font-size: 1.7rem;
    }
    
    .avatar {
        width: 100px;
        height: 100px;
    }
    
    .info-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .btn {
        min-width: 100%;
    }
}

@media (max-width: 576px) {
    .user-name {
        font-size: 1.5rem;
    }
    
    .section-title {
        font-size: 1.2rem;
    }
    
    .info-value {
        font-size: 1rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animation du statut en ligne
    const onlineStatus = document.querySelector('.online-status');
    if (onlineStatus) {
        setInterval(() => {
            onlineStatus.style.animation = onlineStatus.style.animation ? '' : 'pulse 2s infinite';
        }, 1000);
    }

    // Gestion des boutons
    const buttons = document.querySelectorAll('.btn');
    buttons.forEach(button => {
        button.addEventListener('click', function(e) {
            const btnText = this.querySelector('span, i').textContent || this.textContent;
            
            if (btnText.includes('Changer le mot de passe')) {
                e.preventDefault();
                // Logique pour changer le mot de passe
                alert('Fonctionnalité de changement de mot de passe à implémenter');
            } else if (btnText.includes('Modifier le profil')) {
                e.preventDefault();
                // Logique pour modifier le profil
                alert('Fonctionnalité de modification de profil à implémenter');
            }
        });
    });

    // Effet de chargement de l'avatar
    const avatarImg = document.querySelector('.avatar img');
    if (avatarImg) {
        avatarImg.style.opacity = '0';
        avatarImg.addEventListener('load', function() {
            this.style.transition = 'opacity 0.5s ease';
            this.style.opacity = '1';
        });
    }

    // Mise à jour du temps de dernière connexion
    function updateRelativeTime() {
        const loginElement = document.querySelector('.info-item:nth-child(3) .info-value');
        if (loginElement) {
            const lastLogin = new Date('{{ Auth::user()->updated_at }}');
            const now = new Date();
            const diffMs = now - lastLogin;
            const diffMins = Math.floor(diffMs / 60000);
            const diffHours = Math.floor(diffMs / 3600000);
            const diffDays = Math.floor(diffMs / 86400000);
            
            let timeText;
            if (diffMins < 60) {
                timeText = `Il y a ${diffMins} minute${diffMins > 1 ? 's' : ''}`;
            } else if (diffHours < 24) {
                timeText = `Il y a ${diffHours} heure${diffHours > 1 ? 's' : ''}`;
            } else {
                timeText = `Il y a ${diffDays} jour${diffDays > 1 ? 's' : ''}`;
            }
            
            // Mettre à jour seulement la partie du texte après "Dernière connexion :"
            const originalText = loginElement.textContent;
            const baseText = originalText.split(':')[0] + ': ';
            loginElement.innerHTML = baseText + `<span class="text-primary">${timeText}</span>`;
        }
    }

    // Mettre à jour toutes les minutes
    updateRelativeTime();
    setInterval(updateRelativeTime, 60000);
});
</script>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection
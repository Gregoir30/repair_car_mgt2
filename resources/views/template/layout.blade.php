{{-- resources/views/template/layout.blade.php --}}
<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Garage Manager')</title>
    <meta name="description" content="@yield('description', 'Application de gestion de garage automobile')">

    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Styles personnalisés --}}
    <style>
        :root {
            --primary-color: #3b82f6;
            --primary-dark: #2563eb;
            --primary-light: #eff6ff;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --dark-color: #1f2937;
            --light-color: #f9fafb;
            --border-color: #e5e7eb;
            --text-primary: #111827;
            --text-secondary: #6b7280;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            --radius: 0.5rem;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: var(--text-primary);
            line-height: 1.5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .page-wrapper {
            display: flex;
            min-height: calc(100vh - 70px);
            /* Hauteur du header */
            margin-top: 70px;
            /* Hauteur du header */
            transition: var(--transition);
        }

        main {
            flex: 1;
            padding: 2rem;
            transition: var(--transition);
            margin-left: 260px;
            /* Largeur de la sidebar */
            width: calc(100% - 260px);
        }

        @media (max-width: 1024px) {
            main {
                margin-left: 0;
                width: 100%;
            }

            .page-wrapper {
                flex-direction: column;
            }
        }

        .container-custom {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        /* Card personnalisée */
        .card-custom {
            background: white;
            border-radius: var(--radius);
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            overflow: hidden;
        }

        .card-custom:hover {
            box-shadow: var(--shadow);
            transform: translateY(-2px);
        }

        .card-header-custom {
            background: var(--primary-light);
            border-bottom: 1px solid var(--border-color);
            padding: 1.25rem 1.5rem;
            font-weight: 600;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-body-custom {
            padding: 1.5rem;
        }

        /* Boutons personnalisés */
        .btn-custom {
            padding: 0.625rem 1.25rem;
            border-radius: var(--radius);
            font-weight: 500;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: none;
            cursor: pointer;
        }

        .btn-custom-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
        }

        .btn-custom-primary:hover {
            background: linear-gradient(135deg, var(--primary-dark) 0%, #1e40af 100%);
            transform: translateY(-1px);
            box-shadow: var(--shadow);
        }

        .btn-custom-outline {
            background: transparent;
            border: 2px solid var(--border-color);
            color: var(--text-primary);
        }

        .btn-custom-outline:hover {
            border-color: var(--primary-color);
            color: var(--primary-color);
            background: var(--primary-light);
        }

        /* Alertes personnalisées */
        .alert-custom {
            border-radius: var(--radius);
            border: none;
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Tableaux personnalisés */
        .table-custom {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: white;
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }

        .table-custom thead {
            background: var(--primary-light);
        }

        .table-custom th {
            padding: 1rem;
            font-weight: 600;
            text-align: left;
            border-bottom: 2px solid var(--border-color);
            color: var(--text-primary);
        }

        .table-custom td {
            padding: 1rem;
            border-bottom: 1px solid var(--border-color);
            color: var(--text-secondary);
        }

        .table-custom tbody tr:hover {
            background: var(--primary-light);
        }

        /* Badge personnalisé */
        .badge-custom {
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }

        .badge-primary {
            background: var(--primary-light);
            color: var(--primary-dark);
        }

        .badge-success {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        /* Loader */
        .loader {
            display: inline-block;
            width: 1.5rem;
            height: 1.5rem;
            border: 3px solid var(--border-color);
            border-top-color: var(--primary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* Animation de fade */
        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        /* Scrollbar personnalisée */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary-color);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-dark);
        }

        /* Mode sombre */
        [data-bs-theme="dark"] {
            --primary-color: #60a5fa;
            --primary-dark: #3b82f6;
            --primary-light: #1e3a8a;
            --dark-color: #f9fafb;
            --light-color: #111827;
            --border-color: #374151;
            --text-primary: #f9fafb;
            --text-secondary: #d1d5db;
        }

        /* Responsive */
        @media (max-width: 768px) {
            main {
                padding: 1rem;
            }

            .container-custom {
                padding: 0 0.5rem;
            }

            .card-body-custom {
                padding: 1rem;
            }
        }

        /* Transition pour le mode sombre */
        body,
        .card-custom,
        .table-custom {
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
        }
    </style>
    <style>
    /* Styles pour l'Option 1 */
    .page-header {
        padding: 1rem 0;
        position: relative;
    }
    
    .header-icon .icon-wrapper {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.2);
    }
    
    .bg-primary-gradient {
        background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
    }
    
    .text-gradient-primary {
        background: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .breadcrumb {
        background: transparent;
        padding: 0;
    }
    
    .breadcrumb-item + .breadcrumb-item::before {
        content: "›";
        color: #6c757d;
    }
</style>

    {{-- Styles additionnels --}}
    @yield('styles')
</head>

<body>
    {{-- Preloader --}}
    <div id="preloader"
        style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: white; z-index: 9999; display: flex; align-items: center; justify-content: center;">
        <div class="loader"></div>
    </div>

    {{-- Header --}}
    @include('template.include.header')

    {{-- Wrapper principal --}}
    <div class="page-wrapper">
        {{-- Sidebar --}}
        @include('template.include.aside')

        {{-- Contenu principal --}}
        <main role="main">
            <div class="container-custom">
                {{-- Bouton retour dynamique --}}
                @if(!isset($hideBackButton) || !$hideBackButton)
                    @if(url()->previous() !== url()->current())
                        <div class="mb-4 fade-in">
                            <button onclick="history.back()" class="btn-custom btn-custom-outline">
                                <i class="fas fa-arrow-left me-2"></i>
                                <span>Retour</span>
                            </button>
                        </div>
                    @endif
                @endif

                {{-- Alerte de session --}}
                @if(session('success'))
                    <div class="alert-custom alert alert-success fade-in" role="alert">
                        <i class="fas fa-check-circle text-success"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert-custom alert alert-danger fade-in" role="alert">
                        <i class="fas fa-exclamation-circle text-danger"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('warning'))
                    <div class="alert-custom alert alert-warning fade-in" role="alert">
                        <i class="fas fa-exclamation-triangle text-warning"></i>
                        {{ session('warning') }}
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- Validation errors --}}
                @if($errors->any())
                    <div class="alert-custom alert alert-danger fade-in" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <div>
                            <strong>Veuillez corriger les erreurs suivantes :</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- Breadcrumb dynamique --}}
                @hasSection('breadcrumb')
                    <nav aria-label="breadcrumb" class="mb-4 fade-in">
                        <ol class="breadcrumb">
                            @yield('breadcrumb')
                        </ol>
                    </nav>
                @endif

                {{-- En-tête de page --}}
                @hasSection('page-header')
                    <div class="mb-4 fade-in">
                        @yield('page-header')
                    </div>
                @else
                    <div class="d-flex justify-content-between align-items-center mb-4 fade-in">
                        <div>
                            <div class="page-header mb-4">
                                <div class="d-flex align-items-center">
                                    <div class="header-icon me-3">
                                        <div class="icon-wrapper bg-primary-gradient rounded-circle">
                                            <i class="fas fa-car text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <h1 class="h2 mb-1 fw-bold text-gradient-primary">
                                            @yield('title', 'AutoLuxe')
                                        </h1>
                                        <nav aria-label="breadcrumb">
                                            <ol class="breadcrumb mb-0">
                                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"
                                                        class="text-muted">Dashboard</a></li>
                                                <li class="breadcrumb-item active text-primary" aria-current="page">
                                                    @yield('title', 'AutoLuxe')
                                                </li>
                                            </ol>
                                        </nav>
                                    </div>
                                </div>
                            </div>
                            @hasSection('page-description')
                                <p class="text-muted mb-0">@yield('page-description')</p>
                            @endif
                        </div>

                        {{-- Actions de page --}}
                        @hasSection('page-actions')
                            <div class="d-flex gap-2">
                                @yield('page-actions')
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Contenu principal --}}
                <div class="fade-in">
                    @yield('content')
                </div>

                {{-- Pied de page du contenu --}}
                @hasSection('content-footer')
                    <div class="mt-4 pt-4 border-top fade-in">
                        @yield('content-footer')
                    </div>
                @endif
            </div>
        </main>
    </div>

    {{-- Footer --}}
    @include('template.include.footer')

    {{-- Bouton back to top --}}
    <button id="backToTop" class="btn-custom btn-custom-primary"
        style="position: fixed; bottom: 2rem; right: 2rem; z-index: 100; display: none;">
        <i class="fas fa-arrow-up"></i>
    </button>

    {{-- Bootstrap JS Bundle --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Scripts globaux --}}
    <script>
        // Masquer le preloader
        document.addEventListener('DOMContentLoaded', function () {
            setTimeout(() => {
                document.getElementById('preloader').style.opacity = '0';
                document.getElementById('preloader').style.transition = 'opacity 0.5s ease';
                setTimeout(() => {
                    document.getElementById('preloader').style.display = 'none';
                }, 500);
            }, 500);
        });

        // Back to top button
        const backToTop = document.getElementById('backToTop');
        if (backToTop) {
            window.addEventListener('scroll', function () {
                if (window.pageYOffset > 300) {
                    backToTop.style.display = 'block';
                    setTimeout(() => {
                        backToTop.style.opacity = '1';
                    }, 10);
                } else {
                    backToTop.style.opacity = '0';
                    setTimeout(() => {
                        backToTop.style.display = 'none';
                    }, 300);
                }
            });

            backToTop.addEventListener('click', function () {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        }

        // Gestion des alertes
        document.addEventListener('DOMContentLoaded', function () {
            // Auto-dismiss alerts after 5 seconds
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });

        // Toggle mode sombre
        const themeToggle = document.getElementById('themeToggle');
        if (themeToggle) {
            themeToggle.addEventListener('click', function () {
                const currentTheme = document.documentElement.getAttribute('data-bs-theme');
                const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                document.documentElement.setAttribute('data-bs-theme', newTheme);
                localStorage.setItem('theme', newTheme);

                // Mettre à jour l'icône
                const icon = this.querySelector('i');
                if (newTheme === 'dark') {
                    icon.classList.remove('fa-moon');
                    icon.classList.add('fa-sun');
                } else {
                    icon.classList.remove('fa-sun');
                    icon.classList.add('fa-moon');
                }
            });

            // Restaurer le thème sauvegardé
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', savedTheme);

            // Mettre à jour l'icône
            const icon = themeToggle.querySelector('i');
            if (savedTheme === 'dark') {
                icon.classList.remove('fa-moon');
                icon.classList.add('fa-sun');
            }
        }

        // Confirmation pour les actions critiques
        function confirmAction(message = 'Êtes-vous sûr de vouloir effectuer cette action ?') {
            return confirm(message);
        }

        // Formatage des dates
        function formatDate(dateString) {
            if (!dateString) return '';
            const date = new Date(dateString);
            return date.toLocaleDateString('fr-FR', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric'
            });
        }

        // Formatage des nombres
        function formatNumber(number, decimals = 0) {
            if (number === null || number === undefined) return '';
            return new Intl.NumberFormat('fr-FR', {
                minimumFractionDigits: decimals,
                maximumFractionDigits: decimals
            }).format(number);
        }

        // Validation des formulaires
        document.addEventListener('DOMContentLoaded', function () {
            const forms = document.querySelectorAll('form[data-validate]');
            forms.forEach(form => {
                form.addEventListener('submit', function (e) {
                    const submitBtn = this.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = '<span class="loader me-2"></span>Chargement...';
                    }
                });
            });
        });

        // Tooltips Bootstrap
        document.addEventListener('DOMContentLoaded', function () {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
            popoverTriggerList.map(function (popoverTriggerEl) {
                return new bootstrap.Popover(popoverTriggerEl);
            });
        });

        // API helper
        window.apiRequest = async function (url, method = 'GET', data = null) {
            const options = {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            };

            if (data && method !== 'GET') {
                options.body = JSON.stringify(data);
            }

            try {
                const response = await fetch(url, options);
                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'Une erreur est survenue');
                }

                return result;
            } catch (error) {
                console.error('API Error:', error);
                throw error;
            }
        };

        // Debounce function
        window.debounce = function (func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        };
    </script>

    {{-- Scripts personnalisés --}}
    @yield('scripts')
</body>

</html>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'UNION - Gestion d\'Association')</title>
    
    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/fullscreen.css') }}" rel="stylesheet">
    <link href="{{ asset('css/header.css') }}" rel="stylesheet">
    
    @yield('styles')
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ url('/') }}">UNION</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}">Accueil</a>
                    </li>
                    @auth
                        @if(Auth::user()->hasRole('admin'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.dashboard') }}">Administration</a>
                            </li>
                        @endif
                    @endauth
                    
                    <!-- Barre de recherche -->
                    <div class="header-search d-none d-lg-block">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" class="form-control" placeholder="Rechercher...">
                    </div>
                </ul>
                
                <ul class="navbar-nav ms-auto">
                    <!-- Notifications -->
                    @auth
                    <li class="nav-item header-notifications">
                        <a class="nav-link" href="#">
                            <i class="fas fa-bell"></i>
                            <span class="notification-badge">3</span>
                        </a>
                    </li>
                    @endauth
                    
                    @guest
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Connexion</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">Inscription</a>
                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                {{ Auth::user()->prenom }} {{ Auth::user()->nom }}
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('dashboard') }}">Tableau de bord</a></li>
                                <li><a class="dropdown-item" href="{{ route('profile.show') }}">Mon profil</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        Déconnexion
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Effet de fond -->
    <div class="background-overlay"></div>

    <!-- Bouton menu hamburger -->
    <button class="menu-toggle" id="menuToggle">☰</button>

    <!-- Menu latéral -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h3>Menu UNION</h3>
        </div>
        <ul class="sidebar-menu">
            <li><a href="{{ url('/') }}">Accueil</a></li>
            @auth
                <li><a href="{{ route('dashboard') }}">Tableau de bord</a></li>
                <li><a href="{{ route('profile.show') }}">Mon profil</a></li>
                @if(Auth::user()->hasRole('admin'))
                    <li><a href="{{ route('admin.dashboard') }}">Administration</a></li>
                @endif
                @if(Auth::user()->hasRole('super_admin'))
                    <li><a href="{{ route('super_admin.admins.index') }}">Gestion des admins</a></li>
                @endif
            @else
                <li><a href="{{ route('login') }}">Connexion</a></li>
                <li><a href="{{ route('register') }}">Inscription</a></li>
            @endauth
            <li><a href="#" id="blogLink">Blog</a></li>
            <li><a href="#">À propos</a></li>
            <li><a href="#">Contact</a></li>
        </ul>
    </div>

    <!-- Overlay -->
    <div class="overlay" id="overlay"></div>

    <!-- Contenu principal -->
    <main>
        @yield('content')
    </main>

    <!-- Footer avec les références du super admin -->
    <footer class="bg-dark text-light py-3 mt-4">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 text-center">
                    <p class="mb-0">Super Admin: 2250767294255 | dickoadama08@gmail.com</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Blog flottant -->
    <div class="floating-blog" id="floatingBlog">
        <div class="blog-header">
            <h4>Blog UNION</h4>
            <button class="btn-close btn-close-white" id="closeBlog"></button>
        </div>
        <div class="blog-content">
            <p>Bienvenue sur le blog de l'application UNION. Ici, vous trouverez les dernières actualités et annonces.</p>
            <div class="blog-post">
                <h5>Nouvelle fonctionnalité</h5>
                <p>Nous avons ajouté de nouvelles fonctionnalités pour améliorer votre expérience.</p>
                <small class="text-muted">Publié le 21/11/2025</small>
            </div>
            <div class="blog-post mt-3">
                <h5>Mise à jour de l'interface</h5>
                <p>L'interface a été mise à jour pour une meilleure ergonomie.</p>
                <small class="text-muted">Publié le 20/11/2025</small>
            </div>
        </div>
    </div>

    <!-- Bouton toggle blog -->
    <button class="blog-toggle" id="blogToggle">📝</button>

    <!-- Bouton Back -->
    <button class="back-button" id="backButton">↑</button>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <script>
        // Animation de la navbar au scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        
        // Animation des sections au défilement
        function animateOnScroll() {
            const sections = document.querySelectorAll('.scroll-section');
            sections.forEach(section => {
                const sectionTop = section.getBoundingClientRect().top;
                const windowHeight = window.innerHeight;
                
                if (sectionTop < windowHeight * 0.85) {
                    section.classList.add('visible');
                }
            });
        }
        
        window.addEventListener('scroll', animateOnScroll);
        window.addEventListener('load', animateOnScroll);
        
        // Fonctionnalité du menu latéral
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        
        menuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('open');
            overlay.classList.toggle('open');
        });
        
        overlay.addEventListener('click', function() {
            sidebar.classList.remove('open');
            overlay.classList.remove('open');
            floatingBlog.classList.remove('open');
        });
        
        // Fonctionnalité du blog flottant
        const blogToggle = document.getElementById('blogToggle');
        const floatingBlog = document.getElementById('floatingBlog');
        const closeBlog = document.getElementById('closeBlog');
        const blogLink = document.getElementById('blogLink');
        
        blogToggle.addEventListener('click', function() {
            floatingBlog.classList.toggle('open');
        });
        
        closeBlog.addEventListener('click', function() {
            floatingBlog.classList.remove('open');
        });
        
        blogLink.addEventListener('click', function(e) {
            e.preventDefault();
            floatingBlog.classList.add('open');
        });
        
        // Fonctionnalité du bouton Back
        const backButton = document.getElementById('backButton');
        
        backButton.addEventListener('click', function() {
            // Vérifier s'il y a une page précédente dans l'historique
            if (window.history.length > 1) {
                window.history.back();
            } else {
                // Si aucune page précédente, aller à la page d'accueil
                window.location.href = '/';
            }
        });
    </script>
    @yield('scripts')
</body>
</html>
@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
<div class="fullscreen-container">
    <div class="welcome-section scroll-section">
        <h1 class="slide-in-left">Bienvenue sur UNION</h1>
        
        <p class="slide-in-right">
            Gestion d'Associations - Plateforme de gestion efficace pour vos associations, leurs membres et leurs activités.
        </p>
        
        <div class="row mt-5">
            <div class="col-md-6 mb-3">
                <div class="animated-card card slide-in-left">
                    <div class="card-body">
                        <h4>Fonctionnalités</h4>
                        <ul class="list-unstyled">
                            <li class="mb-2">✓ Gestion des membres</li>
                            <li class="mb-2">✓ Gestion des associations</li>
                            <li class="mb-2">✓ Système de rôles et permissions</li>
                            <li class="mb-2">✓ Interface d'administration</li>
                            <li class="mb-2">✓ Rapports et statistiques</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="animated-card card slide-in-right">
                    <div class="card-body">
                        <h4>Accès rapide</h4>
                        @guest
                            <p>Connectez-vous ou créez un compte pour accéder aux fonctionnalités :</p>
                            <div class="d-grid gap-2">
                                <a href="{{ route('login') }}" class="btn btn-primary btn-animated">Connexion</a>
                                <a href="{{ route('register') }}" class="btn btn-secondary btn-animated">Inscription</a>
                            </div>
                        @else
                            <p>Bienvenue, {{ Auth::user()->prenom }} {{ Auth::user()->nom }} !</p>
                            <div class="d-grid gap-2">
                                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-animated">Tableau de bord</a>
                                
                                @if(Auth::user()->hasRole('admin'))
                                    <a href="{{ route('admin.dashboard') }}" class="btn btn-warning btn-animated">Administration</a>
                                @endif
                            </div>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-4 text-center scroll-section">
            <div class="animated-card card mx-auto" style="max-width: 600px;">
                <div class="card-body">
                    <h5>Plateforme sécurisée et fiable</h5>
                    <p class="mb-0">Gérez vos associations en toute simplicité avec notre solution complète.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
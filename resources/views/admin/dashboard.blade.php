@extends('layouts.app')

@section('title', 'Administration - Tableau de bord')

@section('content')
<div class="fullscreen-container">
    <div class="welcome-section scroll-section" style="max-width: 1200px;">
        <h1 class="slide-in-left">Administration - Tableau de bord</h1>
        
        <div class="row mt-4">
            <div class="col-12 mb-4">
                <div class="animated-card card slide-in-left">
                    <div class="card-body text-center">
                        <h3>Bienvenue dans l'interface d'administration, {{ Auth::user()->prenom }} {{ Auth::user()->nom }}!</h3>
                        <p>Vous êtes connecté en tant que 
                            @if(Auth::user()->isSuperAdmin())
                                <strong>super administrateur</strong>
                            @else
                                <strong>administrateur</strong>
                            @endif
                        .</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-md-3 mb-3">
                <div class="animated-card card text-center slide-in-left">
                    <div class="card-body">
                        <h5 class="card-title">Utilisateurs</h5>
                        <p class="card-text display-4">{{ \App\Models\User::count() }}</p>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-primary btn-animated">Gérer</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="animated-card card text-center slide-in-left">
                    <div class="card-body">
                        <h5 class="card-title">Associations</h5>
                        <p class="card-text display-4">{{ \App\Models\Association::count() }}</p>
                        <a href="{{ route('admin.associations.index') }}" class="btn btn-primary btn-animated">Gérer</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="animated-card card text-center slide-in-right">
                    <div class="card-body">
                        <h5 class="card-title">Rôles</h5>
                        <p class="card-text display-4">{{ \App\Models\Role::count() }}</p>
                        <a href="{{ route('admin.roles.index') }}" class="btn btn-primary btn-animated">Gérer</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="animated-card card text-center slide-in-right">
                    <div class="card-body">
                        <h5 class="card-title">Membres</h5>
                        <p class="card-text display-4">{{ \App\Models\User::sum('association_id') > 0 ? \App\Models\User::count() : 0 }}</p>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-primary btn-animated">Voir tous</a>
                    </div>
                </div>
            </div>
        </div>
        
        @if(Auth::user()->isSuperAdmin())
        <div class="row mt-4">
            <div class="col-md-12 mb-3">
                <div class="animated-card card slide-in-left">
                    <div class="card-header">Fonctions de super administrateur</div>
                    <div class="card-body">
                        <p>En tant que super administrateur, vous avez accès aux fonctions avancées :</p>
                        <a href="{{ route('super_admin.admins.index') }}" class="btn btn-warning btn-animated">Gérer les administrateurs</a>
                    </div>
                </div>
            </div>
        </div>
        @endif
        
        <div class="row mt-4">
            <div class="col-md-6 mb-3">
                <div class="animated-card card slide-in-left">
                    <div class="card-header">Derniers utilisateurs inscrits</div>
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Email</th>
                                    <th>Rôle</th>
                                    <th>Date d'inscription</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach(\App\Models\User::latest()->take(5)->get() as $user)
                                <tr>
                                    <td>{{ $user->prenom }} {{ $user->nom }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->roles->pluck('nom')->implode(', ') }}</td>
                                    <td>{{ $user->created_at->format('d/m/Y') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 mb-3">
                <div class="animated-card card slide-in-right">
                    <div class="card-header">Associations</div>
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Email</th>
                                    <th>Membres</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach(\App\Models\Association::take(5)->get() as $association)
                                <tr>
                                    <td>{{ $association->nom }}</td>
                                    <td>{{ $association->email }}</td>
                                    <td>{{ $association->nombre_membres }}</td>
                                    <td><span class="badge bg-success">Active</span></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-4 text-center scroll-section">
            <div class="animated-card card mx-auto" style="max-width: 600px;">
                <div class="card-body">
                    <h5>Interface d'administration complète</h5>
                    <p class="mb-0">Gérez tous les aspects de votre plateforme d'association depuis cette interface.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
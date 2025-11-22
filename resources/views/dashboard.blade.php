@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<div class="fullscreen-container">
    <div class="welcome-section scroll-section" style="max-width: 900px;">
        <h1 class="slide-in-left">Tableau de bord</h1>
        
        <div class="row mt-4">
            <div class="col-12 mb-4">
                <div class="animated-card card slide-in-left">
                    <div class="card-body text-center">
                        <h3>Bienvenue, {{ Auth::user()->prenom }} {{ Auth::user()->nom }}!</h3>
                        <p>Vous êtes connecté en tant que <strong>{{ Auth::user()->roles->pluck('nom')->implode(', ') }}</strong>.</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-md-6 mb-3">
                <div class="animated-card card slide-in-left">
                    <div class="card-header">Informations personnelles</div>
                    <div class="card-body">
                        <p><strong>Nom complet:</strong> {{ Auth::user()->prenom }} {{ Auth::user()->nom }}</p>
                        <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
                        <p><strong>Téléphone:</strong> {{ Auth::user()->telephone ?? 'Non renseigné' }}</p>
                        <p><strong>Fonction:</strong> {{ Auth::user()->fonction ?? 'Non renseignée' }}</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 mb-3">
                <div class="animated-card card slide-in-right">
                    <div class="card-header">Association</div>
                    <div class="card-body">
                        <p><strong>Nom:</strong> {{ Auth::user()->association->nom }}</p>
                        <p><strong>Email:</strong> {{ Auth::user()->association->email }}</p>
                        <p><strong>Téléphone:</strong> {{ Auth::user()->association->telephone }}</p>
                        <p><strong>Nombre de membres:</strong> {{ Auth::user()->association->nombre_membres }}</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-12 mb-3">
                <div class="animated-card card slide-in-left">
                    <div class="card-header">Actions rapides</div>
                    <div class="card-body">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                            <a href="{{ route('profile.show') }}" class="btn btn-primary btn-animated">Mon profil</a>
                            <a href="#" class="btn btn-secondary btn-animated">Voir les membres</a>
                            <a href="#" class="btn btn-info btn-animated">Mes activités</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-4 text-center scroll-section">
            <div class="animated-card card mx-auto" style="max-width: 600px;">
                <div class="card-body">
                    <h5>Gestion de votre association</h5>
                    <p class="mb-0">Accédez à toutes les fonctionnalités de gestion de votre association depuis ce tableau de bord.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
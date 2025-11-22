@extends('layouts.app')

@section('title', 'Mon Profil')

@section('content')
<div class="fullscreen-container">
    <div class="welcome-section scroll-section" style="max-width: 1200px; padding: 15px;">
        <h1 class="slide-in-left">Mon Profil</h1>
        
        @if(session('success'))
            <div class="alert alert-success animated-card slide-in-left">
                {{ session('success') }}
            </div>
        @endif
        
        <div class="row mt-4">
            <div class="col-md-4 mb-2">
                <div class="animated-card card slide-in-left" style="padding: 10px;">
                    <div class="card-header">Informations personnelles</div>
                    <div class="card-body" style="padding: 10px;">
                        <p><strong>Nom complet:</strong> {{ $user->prenom }} {{ $user->nom }}</p>
                        <p><strong>Email:</strong> {{ $user->email }}</p>
                        <p><strong>Téléphone:</strong> {{ $user->telephone ?? 'Non renseigné' }}</p>
                        <p><strong>Date de naissance:</strong> {{ $user->date_naissance ? $user->date_naissance->format('d/m/Y') : 'Non renseignée' }}</p>
                        <p><strong>Fonction:</strong> {{ $user->fonction ?? 'Non renseignée' }}</p>
                        <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-animated" style="padding: 8px 16px; font-size: 0.9rem;">Modifier mon profil</a>
                    </div>
                </div>
                
                <div class="animated-card card mt-3 slide-in-left" style="padding: 10px;">
                    <div class="card-header">Adresse</div>
                    <div class="card-body" style="padding: 10px;">
                        <p><strong>Adresse:</strong> {{ $user->adresse ?? 'Non renseignée' }}</p>
                        <p><strong>Ville:</strong> {{ $user->ville ?? 'Non renseignée' }}</p>
                        <p><strong>Code postal:</strong> {{ $user->code_postal ?? 'Non renseigné' }}</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-8 mb-2">
                <div class="animated-card card slide-in-right" style="padding: 10px;">
                    <div class="card-header">Mon Association</div>
                    <div class="card-body" style="padding: 10px;">
                        @if($user->association)
                            <p><strong>Nom:</strong> {{ $user->association->nom }}</p>
                            <p><strong>Email:</strong> {{ $user->association->email ?? 'Non renseigné' }}</p>
                            <p><strong>Téléphone:</strong> {{ $user->association->telephone ?? 'Non renseigné' }}</p>
                            <p><strong>Nombre de membres:</strong> {{ $user->association->nombre_membres }}</p>
                        @else
                            <p>Aucune association assignée</p>
                        @endif
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-6 mb-2">
                        <div class="animated-card card slide-in-left" style="padding: 10px;">
                            <div class="card-header">Mes Missions</div>
                            <div class="card-body" style="padding: 10px;">
                                @if(count($missions) > 0)
                                    @foreach($missions as $mission)
                                        <div class="mb-2">
                                            <h5>{{ $mission['titre'] }}</h5>
                                            <p>{{ $mission['description'] }}</p>
                                            <small class="text-muted">Date: {{ \Carbon\Carbon::parse($mission['date'])->format('d/m/Y') }}</small>
                                        </div>
                                    @endforeach
                                @else
                                    <p>Aucune mission assignée</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-2">
                        <div class="animated-card card slide-in-right" style="padding: 10px;">
                            <div class="card-header">Mes Cotisations</div>
                            <div class="card-body" style="padding: 10px;">
                                @if(count($cotisations) > 0)
                                    <table class="table" style="font-size: 0.9rem;">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Montant</th>
                                                <th>Statut</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($cotisations as $cotisation)
                                                <tr>
                                                    <td>{{ \Carbon\Carbon::parse($cotisation['date'])->format('d/m/Y') }}</td>
                                                    <td>{{ $cotisation['montant'] }} FCFA</td>
                                                    <td>
                                                        @if($cotisation['statut'] === 'Payée')
                                                            <span class="badge bg-success">{{ $cotisation['statut'] }}</span>
                                                        @else
                                                            <span class="badge bg-warning">{{ $cotisation['statut'] }}</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                @else
                                    <p>Aucune cotisation</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-12 mb-2">
                        <div class="animated-card card slide-in-left" style="padding: 10px;">
                            <div class="card-header">Mes Activités</div>
                            <div class="card-body" style="padding: 10px;">
                                @if(count($activites) > 0)
                                    @foreach($activites as $activite)
                                        <div class="mb-2">
                                            <h5>{{ $activite['titre'] }}</h5>
                                            <p>{{ $activite['description'] }}</p>
                                            <small class="text-muted">Date: {{ \Carbon\Carbon::parse($activite['date'])->format('d/m/Y') }}</small>
                                        </div>
                                    @endforeach
                                @else
                                    <p>Aucune activité prévue</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-4 text-center scroll-section">
            <div class="animated-card card mx-auto" style="max-width: 600px;">
                <div class="card-body">
                    <h5>Votre espace personnel</h5>
                    <p class="mb-0">Gérez vos informations, missions, cotisations et activités depuis cet espace dédié.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('title', 'Administration - Détails de l\'utilisateur')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1>Détails de l'utilisateur</h1>
            
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Informations de l'utilisateur</span>
                    <div>
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning">Modifier</a>
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')">Supprimer</button>
                        </form>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h4>Informations personnelles</h4>
                            <table class="table table-borderless">
                                <tr>
                                    <th>Nom complet:</th>
                                    <td>{{ $user->prenom }} {{ $user->nom }}</td>
                                </tr>
                                <tr>
                                    <th>Email:</th>
                                    <td>{{ $user->email }}</td>
                                </tr>
                                <tr>
                                    <th>Téléphone:</th>
                                    <td>{{ $user->telephone ?? 'Non renseigné' }}</td>
                                </tr>
                                <tr>
                                    <th>Date de naissance:</th>
                                    <td>{{ $user->date_naissance ? $user->date_naissance->format('d/m/Y') : 'Non renseignée' }}</td>
                                </tr>
                                <tr>
                                    <th>Fonction:</th>
                                    <td>{{ $user->fonction ?? 'Non renseignée' }}</td>
                                </tr>
                            </table>
                        </div>
                        
                        <div class="col-md-6">
                            <h4>Adresse</h4>
                            <table class="table table-borderless">
                                <tr>
                                    <th>Adresse:</th>
                                    <td>{{ $user->adresse ?? 'Non renseignée' }}</td>
                                </tr>
                                <tr>
                                    <th>Ville:</th>
                                    <td>{{ $user->ville ?? 'Non renseignée' }}</td>
                                </tr>
                                <tr>
                                    <th>Code postal:</th>
                                    <td>{{ $user->code_postal ?? 'Non renseigné' }}</td>
                                </tr>
                            </table>
                            
                            <h4>Rôles</h4>
                            @if($user->roles->count() > 0)
                                @foreach($user->roles as $role)
                                    <span class="badge bg-secondary">{{ $role->nom }}</span>
                                @endforeach
                            @else
                                <p>Aucun rôle assigné</p>
                            @endif
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <h4>Association</h4>
                            @if($user->association)
                                <table class="table table-borderless">
                                    <tr>
                                        <th>Nom:</th>
                                        <td>{{ $user->association->nom }}</td>
                                    </tr>
                                    <tr>
                                        <th>Email:</th>
                                        <td>{{ $user->association->email ?? 'Non renseigné' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Téléphone:</th>
                                        <td>{{ $user->association->telephone ?? 'Non renseigné' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Nombre de membres:</th>
                                        <td>{{ $user->association->nombre_membres }}</td>
                                    </tr>
                                </table>
                            @else
                                <p>Aucune association assignée</p>
                            @endif
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <p><strong>Date d'inscription:</strong> {{ $user->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Dernière mise à jour:</strong> {{ $user->updated_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mt-3">
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Retour à la liste</a>
            </div>
        </div>
    </div>
</div>
@endsection
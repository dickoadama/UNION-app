@extends('layouts.app')

@section('title', 'Administration - Détails du rôle')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1>Détails du rôle</h1>
            
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Informations du rôle</span>
                    <div>
                        <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-warning">Modifier</a>
                        <form action="{{ route('admin.roles.destroy', $role) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce rôle ?')">Supprimer</button>
                        </form>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-borderless">
                                <tr>
                                    <th>Nom:</th>
                                    <td>{{ $role->nom }}</td>
                                </tr>
                                <tr>
                                    <th>Description:</th>
                                    <td>{{ $role->description ?? 'Aucune description' }}</td>
                                </tr>
                                <tr>
                                    <th>Nombre d'utilisateurs:</th>
                                    <td>{{ $role->users->count() }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    @if($role->users->count() > 0)
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <h4>Utilisateurs avec ce rôle</h4>
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nom</th>
                                        <th>Email</th>
                                        <th>Association</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($role->users as $user)
                                    <tr>
                                        <td>{{ $user->id }}</td>
                                        <td>{{ $user->prenom }} {{ $user->nom }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->association->nom ?? 'Aucune' }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif
                    
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <p><strong>Date de création:</strong> {{ $role->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Dernière mise à jour:</strong> {{ $role->updated_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mt-3">
                <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">Retour à la liste</a>
            </div>
        </div>
    </div>
</div>
@endsection
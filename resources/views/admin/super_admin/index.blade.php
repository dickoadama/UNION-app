@extends('layouts.app')

@section('title', 'Super Admin - Suivi des utilisateurs')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1>Suivi des utilisateurs</h1>
            
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif
            
            <div class="card mt-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Liste de tous les utilisateurs</span>
                    <div>
                        <a href="{{ route('super_admin.admins.create') }}" class="btn btn-primary">Ajouter un administrateur</a>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nom</th>
                                    <th>Email</th>
                                    <th>Association</th>
                                    <th>Rôles</th>
                                    <th>Date d'inscription</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $user)
                                <tr>
                                    <td>{{ $user->id }}</td>
                                    <td>{{ $user->prenom }} {{ $user->nom }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->association->nom ?? 'Aucune' }}</td>
                                    <td>
                                        @foreach($user->roles as $role)
                                            <span class="badge bg-secondary">{{ $role->nom }}</span>
                                        @endforeach
                                    </td>
                                    <td>{{ $user->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <!-- Bouton pour modifier le rôle -->
                                        <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editRoleModal{{ $user->id }}">
                                            Modifier rôle
                                        </button>
                                        
                                        <!-- Bouton pour réinitialiser le mot de passe -->
                                        <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#resetPasswordModal{{ $user->id }}">
                                            Réinit. MDP
                                        </button>
                                        
                                        <!-- Bouton pour supprimer (sauf pour le super admin) -->
                                        @if(!$user->isSuperAdmin())
                                        <form action="{{ route('super_admin.users.destroy', $user) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')">Supprimer</button>
                                        </form>
                                        @endif
                                    </td>
                                </tr>
                                
                                <!-- Modal pour modifier le rôle -->
                                <div class="modal fade" id="editRoleModal{{ $user->id }}" tabindex="-1" aria-labelledby="editRoleModalLabel{{ $user->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="{{ route('super_admin.users.updateRole', $user) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="editRoleModalLabel{{ $user->id }}">Modifier le rôle de {{ $user->prenom }} {{ $user->nom }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label for="role_id" class="form-label">Sélectionner un rôle</label>
                                                        <select class="form-select" id="role_id" name="role_id" required>
                                                            @foreach($roles as $role)
                                                                <option value="{{ $role->id }}" {{ $user->hasRole($role->nom) ? 'selected' : '' }}>
                                                                    {{ $role->nom }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Modal pour réinitialiser le mot de passe -->
                                <div class="modal fade" id="resetPasswordModal{{ $user->id }}" tabindex="-1" aria-labelledby="resetPasswordModalLabel{{ $user->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="{{ route('super_admin.users.resetPassword', $user) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="resetPasswordModalLabel{{ $user->id }}">Réinitialiser le mot de passe de {{ $user->prenom }} {{ $user->nom }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label for="password" class="form-label">Nouveau mot de passe</label>
                                                        <input type="password" class="form-control" id="password" name="password" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                                                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                    <button type="submit" class="btn btn-primary">Réinitialiser</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">Aucun utilisateur trouvé.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="d-flex justify-content-center">
                        {{ $users->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
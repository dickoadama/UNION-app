@extends('layouts.app')

@section('title', 'Super Admin - Gestion des administrateurs')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1>Gestion des administrateurs</h1>
            
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Liste des administrateurs</span>
                    <a href="{{ route('super_admin.admins.create') }}" class="btn btn-primary">Ajouter un administrateur</a>
                </div>
                
                <div class="card-body">
                    <table class="table table-striped">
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
                            @forelse($admins as $admin)
                            <tr>
                                <td>{{ $admin->id }}</td>
                                <td>{{ $admin->prenom }} {{ $admin->nom }}</td>
                                <td>{{ $admin->email }}</td>
                                <td>{{ $admin->association->nom ?? 'Aucune' }}</td>
                                <td>
                                    @foreach($admin->roles as $role)
                                        <span class="badge bg-secondary">{{ $role->nom }}</span>
                                    @endforeach
                                </td>
                                <td>{{ $admin->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.users.show', $admin) }}" class="btn btn-sm btn-info">Voir</a>
                                    <a href="{{ route('admin.users.edit', $admin) }}" class="btn btn-sm btn-warning">Modifier</a>
                                    @if(!$admin->isSuperAdmin())
                                    <form action="{{ route('admin.users.destroy', $admin) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet administrateur ?')">Supprimer</button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">Aucun administrateur trouvé.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                    
                    <!-- Pagination -->
                    <div class="d-flex justify-content-center">
                        {{ $admins->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
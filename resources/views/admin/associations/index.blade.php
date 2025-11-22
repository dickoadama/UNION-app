@extends('layouts.app')

@section('title', 'Administration - Associations')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1>Gestion des associations</h1>
            
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Liste des associations</span>
                    <a href="{{ route('admin.associations.create') }}" class="btn btn-primary">Ajouter une association</a>
                </div>
                
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nom</th>
                                <th>Email</th>
                                <th>Téléphone</th>
                                <th>Ville</th>
                                <th>Membres</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($associations as $association)
                            <tr>
                                <td>{{ $association->id }}</td>
                                <td>{{ $association->nom }}</td>
                                <td>{{ $association->email ?? 'Non renseigné' }}</td>
                                <td>{{ $association->telephone ?? 'Non renseigné' }}</td>
                                <td>{{ $association->ville ?? 'Non renseignée' }}</td>
                                <td>{{ $association->nombre_membres }}</td>
                                <td>
                                    <a href="{{ route('admin.associations.show', $association) }}" class="btn btn-sm btn-info">Voir</a>
                                    <a href="{{ route('admin.associations.edit', $association) }}" class="btn btn-sm btn-warning">Modifier</a>
                                    <form action="{{ route('admin.associations.destroy', $association) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette association ?')">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">Aucune association trouvée.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                    
                    <!-- Pagination -->
                    <div class="d-flex justify-content-center">
                        {{ $associations->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
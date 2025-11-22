@extends('layouts.app')

@section('title', 'Administration - Détails de l\'association')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1>Détails de l'association</h1>
            
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Informations de l'association</span>
                    <div>
                        <a href="{{ route('admin.associations.edit', $association) }}" class="btn btn-warning">Modifier</a>
                        <form action="{{ route('admin.associations.destroy', $association) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette association ?')">Supprimer</button>
                        </form>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h4>Informations générales</h4>
                            <table class="table table-borderless">
                                <tr>
                                    <th>Nom:</th>
                                    <td>{{ $association->nom }}</td>
                                </tr>
                                <tr>
                                    <th>Description:</th>
                                    <td>{{ $association->description ?? 'Non renseignée' }}</td>
                                </tr>
                                <tr>
                                    <th>Email:</th>
                                    <td>{{ $association->email ?? 'Non renseigné' }}</td>
                                </tr>
                                <tr>
                                    <th>Téléphone:</th>
                                    <td>{{ $association->telephone ?? 'Non renseigné' }}</td>
                                </tr>
                                <tr>
                                    <th>Site web:</th>
                                    <td>{{ $association->site_web ?? 'Non renseigné' }}</td>
                                </tr>
                            </table>
                        </div>
                        
                        <div class="col-md-6">
                            <h4>Informations administratives</h4>
                            <table class="table table-borderless">
                                <tr>
                                    <th>Date de création:</th>
                                    <td>{{ $association->date_creation ? $association->date_creation->format('d/m/Y') : 'Non renseignée' }}</td>
                                </tr>
                                <tr>
                                    <th>Numéro SIRET:</th>
                                    <td>{{ $association->numero_siret ?? 'Non renseigné' }}</td>
                                </tr>
                                <tr>
                                    <th>Statut juridique:</th>
                                    <td>{{ $association->statut_juridique ?? 'Non renseigné' }}</td>
                                </tr>
                                <tr>
                                    <th>Nombre de membres:</th>
                                    <td>{{ $association->nombre_membres }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <h4>Adresse</h4>
                            <table class="table table-borderless">
                                <tr>
                                    <th>Adresse:</th>
                                    <td>{{ $association->adresse ?? 'Non renseignée' }}</td>
                                </tr>
                                <tr>
                                    <th>Ville:</th>
                                    <td>{{ $association->ville ?? 'Non renseignée' }}</td>
                                </tr>
                                <tr>
                                    <th>Code postal:</th>
                                    <td>{{ $association->code_postal ?? 'Non renseigné' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <p><strong>Date de création dans le système:</strong> {{ $association->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Dernière mise à jour:</strong> {{ $association->updated_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mt-3">
                <a href="{{ route('admin.associations.index') }}" class="btn btn-secondary">Retour à la liste</a>
            </div>
        </div>
    </div>
</div>
@endsection
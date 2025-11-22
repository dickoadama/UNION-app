@extends('layouts.app')

@section('title', 'Super Admin - Tableau de bord')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1>Tableau de bord Super Administrateur</h1>
            
            <div class="row mt-4">
                <div class="col-md-3">
                    <div class="card text-white bg-primary mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Total Utilisateurs</h5>
                            <p class="card-text display-4">{{ \App\Models\User::count() }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="card text-white bg-success mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Administrateurs</h5>
                            <p class="card-text display-4">{{ \App\Models\User::whereHas('roles', function($q) { $q->whereIn('nom', ['admin', 'super_admin']); })->count() }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="card text-white bg-warning mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Associations</h5>
                            <p class="card-text display-4">{{ \App\Models\Association::count() }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="card text-white bg-info mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Rôles</h5>
                            <p class="card-text display-4">{{ \App\Models\Role::count() }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card mt-4">
                <div class="card-header">
                    <h4>Actions rapides</h4>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-start">
                        <a href="{{ route('super_admin.users.index') }}" class="btn btn-primary btn-lg">Gestion des utilisateurs</a>
                        <a href="{{ route('super_admin.roles.index') }}" class="btn btn-secondary btn-lg">Gestion des rôles</a>
                        <a href="{{ route('super_admin.associations.index') }}" class="btn btn-success btn-lg">Gestion des associations</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
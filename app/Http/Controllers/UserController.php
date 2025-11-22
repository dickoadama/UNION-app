<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use App\Models\Association;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Afficher la liste des utilisateurs.
     */
    public function index()
    {
        $users = User::with(['roles', 'association'])->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Afficher le formulaire de création d'un utilisateur.
     */
    public function create()
    {
        $roles = Role::all();
        $associations = Association::all();
        return view('admin.users.create', compact('roles', 'associations'));
    }

    /**
     * Enregistrer un nouvel utilisateur.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'telephone' => 'nullable|string|max:20',
            'date_naissance' => 'nullable|date',
            'adresse' => 'nullable|string|max:255',
            'ville' => 'nullable|string|max:100',
            'code_postal' => 'nullable|string|max:10',
            'fonction' => 'nullable|string|max:100',
            'association_id' => 'required|exists:associations,id',
            'roles' => 'array|exists:roles,id',
        ]);

        $user = User::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'telephone' => $request->telephone,
            'date_naissance' => $request->date_naissance,
            'adresse' => $request->adresse,
            'ville' => $request->ville,
            'code_postal' => $request->code_postal,
            'fonction' => $request->fonction,
            'association_id' => $request->association_id,
        ]);

        // Assigner les rôles
        if ($request->roles) {
            $user->roles()->attach($request->roles);
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur créé avec succès.');
    }

    /**
     * Afficher un utilisateur spécifique.
     */
    public function show(User $user)
    {
        $user->load(['roles', 'association']);
        return view('admin.users.show', compact('user'));
    }

    /**
     * Afficher le formulaire d'édition d'un utilisateur.
     */
    public function edit(User $user)
    {
        $user->load(['roles', 'association']);
        $roles = Role::all();
        $associations = Association::all();
        return view('admin.users.edit', compact('user', 'roles', 'associations'));
    }

    /**
     * Mettre à jour un utilisateur.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'telephone' => 'nullable|string|max:20',
            'date_naissance' => 'nullable|date',
            'adresse' => 'nullable|string|max:255',
            'ville' => 'nullable|string|max:100',
            'code_postal' => 'nullable|string|max:10',
            'fonction' => 'nullable|string|max:100',
            'association_id' => 'required|exists:associations,id',
            'roles' => 'array|exists:roles,id',
        ]);

        $userData = [
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'date_naissance' => $request->date_naissance,
            'adresse' => $request->adresse,
            'ville' => $request->ville,
            'code_postal' => $request->code_postal,
            'fonction' => $request->fonction,
            'association_id' => $request->association_id,
        ];

        // Mettre à jour le mot de passe seulement s'il est fourni
        if ($request->password) {
            $userData['password'] = Hash::make($request->password);
        }

        $user->update($userData);

        // Synchroniser les rôles
        if ($request->roles) {
            $user->roles()->sync($request->roles);
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur mis à jour avec succès.');
    }

    /**
     * Supprimer un utilisateur.
     */
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur supprimé avec succès.');
    }
    
    /**
     * Afficher la liste des administrateurs.
     */
    public function admins()
    {
        // Récupérer les utilisateurs avec le rôle admin ou super_admin
        $admins = User::whereHas('roles', function($query) {
            $query->whereIn('nom', ['admin', 'super_admin']);
        })->with(['roles', 'association'])->paginate(10);
        
        return view('admin.users.admins', compact('admins'));
    }
    
    /**
     * Afficher le formulaire de création d'un administrateur.
     */
    public function createAdmin()
    {
        $associations = Association::all();
        return view('admin.users.create_admin', compact('associations'));
    }
    
    /**
     * Enregistrer un nouvel administrateur.
     */
    public function storeAdmin(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'telephone' => 'nullable|string|max:20',
            'date_naissance' => 'nullable|date',
            'adresse' => 'nullable|string|max:255',
            'ville' => 'nullable|string|max:100',
            'code_postal' => 'nullable|string|max:10',
            'fonction' => 'nullable|string|max:100',
            'association_id' => 'required|exists:associations,id',
        ]);

        $user = User::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'telephone' => $request->telephone,
            'date_naissance' => $request->date_naissance,
            'adresse' => $request->adresse,
            'ville' => $request->ville,
            'code_postal' => $request->code_postal,
            'fonction' => $request->fonction,
            'association_id' => $request->association_id,
        ]);

        // Assigner le rôle admin
        $adminRole = Role::where('nom', 'admin')->first();
        if ($adminRole) {
            $user->roles()->attach($adminRole->id);
        }

        return redirect()->route('super_admin.admins.index')
            ->with('success', 'Administrateur créé avec succès.');
    }
    
    /**
     * Afficher le profil de l'utilisateur connecté.
     */
    public function profile()
    {
        $user = auth()->user()->load(['association', 'roles']);
        
        // Récupérer les informations personnalisées de l'utilisateur
        $missions = $user->missions()->get();
        $cotisations = $user->cotisations()->get();
        $activites = $user->activites()->get();
        
        return view('user.profile', compact('user', 'missions', 'cotisations', 'activites'));
    }
    
    /**
     * Afficher le formulaire d'édition du profil.
     */
    public function editProfile()
    {
        $user = auth()->user();
        $associations = Association::all();
        return view('user.edit_profile', compact('user', 'associations'));
    }
    
    /**
     * Mettre à jour le profil de l'utilisateur connecté.
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'telephone' => 'nullable|string|max:20',
            'date_naissance' => 'nullable|date',
            'adresse' => 'nullable|string|max:255',
            'ville' => 'nullable|string|max:100',
            'code_postal' => 'nullable|string|max:10',
            'fonction' => 'nullable|string|max:100',
            'association_id' => 'required|exists:associations,id',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $userData = [
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'date_naissance' => $request->date_naissance,
            'adresse' => $request->adresse,
            'ville' => $request->ville,
            'code_postal' => $request->code_postal,
            'fonction' => $request->fonction,
            'association_id' => $request->association_id,
        ];

        // Mettre à jour le mot de passe seulement s'il est fourni
        if ($request->password) {
            $userData['password'] = Hash::make($request->password);
        }

        $user->update($userData);

        return redirect()->route('profile.show')
            ->with('success', 'Profil mis à jour avec succès.');
    }
}

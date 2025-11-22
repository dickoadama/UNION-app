<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class SuperAdminController extends Controller
{
    /**
     * Afficher la page de suivi des utilisateurs pour le super admin.
     */
    public function index()
    {
        // Récupérer tous les utilisateurs avec leurs rôles et associations
        $users = User::with(['roles', 'association'])->paginate(15);
        $roles = Role::all();
        
        return view('admin.super_admin.index', compact('users', 'roles'));
    }
    
    /**
     * Mettre à jour le rôle d'un utilisateur.
     */
    public function updateUserRole(Request $request, User $user)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,id',
        ]);
        
        // Synchroniser le rôle de l'utilisateur
        $user->roles()->sync([$request->role_id]);
        
        return redirect()->back()->with('success', 'Rôle mis à jour avec succès.');
    }
    
    /**
     * Réinitialiser le mot de passe d'un utilisateur.
     */
    public function resetUserPassword(Request $request, User $user)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);
        
        // Mettre à jour le mot de passe
        $user->update([
            'password' => Hash::make($request->password),
        ]);
        
        return redirect()->back()->with('success', 'Mot de passe réinitialisé avec succès.');
    }
    
    /**
     * Supprimer un utilisateur.
     */
    public function destroyUser(User $user)
    {
        // Empêcher la suppression du super admin lui-même
        if ($user->isSuperAdmin()) {
            return redirect()->back()->with('error', 'Impossible de supprimer le super administrateur.');
        }
        
        $user->delete();
        
        return redirect()->back()->with('success', 'Utilisateur supprimé avec succès.');
    }
}
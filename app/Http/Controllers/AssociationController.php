<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Association;

class AssociationController extends Controller
{
    /**
     * Afficher la liste des associations.
     */
    public function index()
    {
        $associations = Association::paginate(10);
        return view('admin.associations.index', compact('associations'));
    }

    /**
     * Afficher le formulaire de création d'une association.
     */
    public function create()
    {
        return view('admin.associations.create');
    }

    /**
     * Enregistrer une nouvelle association.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'adresse' => 'nullable|string|max:255',
            'ville' => 'nullable|string|max:100',
            'code_postal' => 'nullable|string|max:10',
            'telephone' => 'nullable|string|max:20',
            'email' => 'nullable|string|email|max:255',
            'date_creation' => 'nullable|date',
            'numero_siret' => 'nullable|string|max:14',
            'site_web' => 'nullable|string|max:255',
            'statut_juridique' => 'nullable|string|max:100',
            'nombre_membres' => 'nullable|integer|min:0',
        ]);

        Association::create($request->all());

        return redirect()->route('admin.associations.index')
            ->with('success', 'Association créée avec succès.');
    }

    /**
     * Afficher une association spécifique.
     */
    public function show(Association $association)
    {
        return view('admin.associations.show', compact('association'));
    }

    /**
     * Afficher le formulaire d'édition d'une association.
     */
    public function edit(Association $association)
    {
        return view('admin.associations.edit', compact('association'));
    }

    /**
     * Mettre à jour une association.
     */
    public function update(Request $request, Association $association)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'adresse' => 'nullable|string|max:255',
            'ville' => 'nullable|string|max:100',
            'code_postal' => 'nullable|string|max:10',
            'telephone' => 'nullable|string|max:20',
            'email' => 'nullable|string|email|max:255',
            'date_creation' => 'nullable|date',
            'numero_siret' => 'nullable|string|max:14',
            'site_web' => 'nullable|string|max:255',
            'statut_juridique' => 'nullable|string|max:100',
            'nombre_membres' => 'nullable|integer|min:0',
        ]);

        $association->update($request->all());

        return redirect()->route('admin.associations.index')
            ->with('success', 'Association mise à jour avec succès.');
    }

    /**
     * Supprimer une association.
     */
    public function destroy(Association $association)
    {
        $association->delete();

        return redirect()->route('admin.associations.index')
            ->with('success', 'Association supprimée avec succès.');
    }
}

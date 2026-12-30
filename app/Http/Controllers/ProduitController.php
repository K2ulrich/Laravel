<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProduitController extends Controller
{
    /**
     * GET /shop
     * Affiche la liste des produits.
     * Paramètres de requête pris en charge :
     *  - ?visible=1        filtre les produits visibles (facultatif)
     *  - ?ordre=prix|stock filtre le tri (facultatif, "nom" par défaut)
     */
    public function index(Request $request)
    {
        $query = Produit::query();

        if ($request->has('visible')) {
            $query->where('est_visible', $request->query('visible') === '1');
        }

        $colonnesAutorisees = ['nom', 'prix', 'stock'];
        $ordre = $request->query('ordre', 'nom'); // valeur par défaut : "nom"
        if (!in_array($ordre, $colonnesAutorisees, true)) {
            $ordre = 'nom';
        }

        $produits = $query->orderBy($ordre)->get();

        return view('produits.index', compact('produits', 'ordre'));
    }

    /**
     * GET /shop/{slug}-{id}
     * Affiche le détail d'un produit. Laravel extrait "slug" et "id"
     * comme deux paramètres de route distincts grâce aux contraintes
     * where() définies dans routes/web.php (id = chiffres uniquement).
     */
    public function show(string $slug, int $id)
    {
        $produit = Produit::findOrFail($id);

        return view('produits.show', compact('produit'));
    }

    /**
     * GET /admin/produits/create
     * Affiche le formulaire d'ajout.
     */
    public function create()
    {
        return view('produits.create');
    }

    /**
     * POST /admin/produits
     * Enregistre un nouveau produit avec Eloquent (Produit::create()).
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prix' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $data['slug'] = Str::slug($data['nom']);
        $data['est_visible'] = $request->boolean('est_visible');

        $produit = Produit::create($data);

        return redirect()
            ->route('shop.show', ['slug' => $produit->slug, 'id' => $produit->id])
            ->with('success', 'Produit créé avec succès.');
    }

    /**
     * GET /admin/produits/{id}/edit
     * Récupère le produit existant et pré-remplit le formulaire.
     */
    public function edit(int $id)
    {
        $produit = Produit::findOrFail($id);

        return view('produits.edit', compact('produit'));
    }

    /**
     * PUT /admin/produits/{id}
     * Met à jour le produit avec Eloquent (update()).
     */
    public function update(Request $request, int $id)
    {
        $produit = Produit::findOrFail($id);

        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prix' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $data['slug'] = Str::slug($data['nom']);
        $data['est_visible'] = $request->boolean('est_visible');

        $produit->update($data);

        return redirect()
            ->route('shop.show', ['slug' => $produit->slug, 'id' => $produit->id])
            ->with('success', 'Produit modifié avec succès.');
    }

    /**
     * DELETE /admin/produits/{id}
     * Supprime le produit avec Eloquent (delete()).
     */
    public function destroy(int $id)
    {
        $produit = Produit::findOrFail($id);
        $produit->delete();

        return redirect()
            ->route('shop.index')
            ->with('success', 'Produit supprimé avec succès.');
    }
}

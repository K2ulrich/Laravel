@extends('layouts.app')

@section('titre', 'Modifier ' . $produit->nom)

@section('contenu')
    <p><a href="{{ route('shop.show', ['slug' => $produit->slug, 'id' => $produit->id]) }}">&larr; Retour au produit</a></p>

    <div class="card">
        <h1>Modifier le produit</h1>

        @if ($errors->any())
            <div class="alert-error">
                <ul style="margin:0; padding-left:18px;">
                    @foreach ($errors->all() as $erreur)
                        <li>{{ $erreur }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.produits.update', ['id' => $produit->id, 'role' => 'admin']) }}" method="POST">
            @csrf
            @method('PUT')

            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" value="{{ old('nom', $produit->nom) }}" required>

            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4">{{ old('description', $produit->description) }}</textarea>

            <label for="prix">Prix (FCFA)</label>
            <input type="number" step="0.01" id="prix" name="prix" value="{{ old('prix', $produit->prix) }}" required>

            <label for="stock">Stock</label>
            <input type="number" id="stock" name="stock" value="{{ old('stock', $produit->stock) }}" required>

            <label>
                <input type="checkbox" name="est_visible" value="1" {{ $produit->est_visible ? 'checked' : '' }} style="width:auto; display:inline-block;">
                Visible dans la boutique
            </label>

            <div class="actions">
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
            </div>
        </form>
    </div>
@endsection

@extends('layouts.app')

@section('titre', $produit->nom)

@section('contenu')
    <p><a href="{{ route('shop.index') }}">&larr; Retour à la liste</a></p>

    <div class="card">
        <h1>{{ $produit->nom }}</h1>
        <p><strong>Slug :</strong> {{ $produit->slug }}</p>
        <p><strong>Description :</strong> {{ $produit->description ?: 'Aucune description.' }}</p>
        <p><strong>Prix :</strong> {{ number_format($produit->prix, 0, ',', ' ') }} FCFA</p>
        <p><strong>Stock :</strong> {{ $produit->stock }}</p>
        <p><strong>Visible :</strong> {{ $produit->est_visible ? 'Oui' : 'Non' }}</p>
        <p><strong>Créé le :</strong> {{ $produit->created_at->format('d/m/Y H:i') }}</p>
        <p><strong>Modifié le :</strong> {{ $produit->updated_at->format('d/m/Y H:i') }}</p>

        <div class="actions">
            <a class="btn btn-primary" href="{{ route('admin.produits.edit', ['id' => $produit->id, 'role' => 'admin']) }}">Modifier</a>

            <form action="{{ route('admin.produits.destroy', ['id' => $produit->id, 'role' => 'admin']) }}" method="POST" onsubmit="return confirm('Supprimer ce produit ?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Supprimer</button>
            </form>
        </div>
    </div>
@endsection

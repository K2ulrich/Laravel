@extends('layouts.app')

@section('titre', 'Ajouter un produit')

@section('contenu')
    <p><a href="{{ route('shop.index') }}">&larr; Retour à la liste</a></p>

    <div class="card">
        <h1>Ajouter un produit</h1>

        @if ($errors->any())
            <div class="alert-error">
                <ul style="margin:0; padding-left:18px;">
                    @foreach ($errors->all() as $erreur)
                        <li>{{ $erreur }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.produits.store', ['role' => 'admin']) }}" method="POST">
            @csrf

            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" value="{{ old('nom') }}" required>

            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4">{{ old('description') }}</textarea>

            <label for="prix">Prix (FCFA)</label>
            <input type="number" step="0.01" id="prix" name="prix" value="{{ old('prix') }}" required>

            <label for="stock">Stock</label>
            <input type="number" id="stock" name="stock" value="{{ old('stock', 0) }}" required>

            <label>
                <input type="checkbox" name="est_visible" value="1" checked style="width:auto; display:inline-block;">
                Visible dans la boutique
            </label>

            <div class="actions">
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
@endsection

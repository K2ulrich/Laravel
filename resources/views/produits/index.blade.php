@extends('layouts.app')

@section('titre', 'Liste des produits')

@section('contenu')
    <h1>Nos produits</h1>

    <div class="card">
        <p>Filtres : <a href="{{ route('shop.index') }}">Tous</a> |
           <a href="{{ route('shop.index', ['visible' => 1]) }}">Visibles uniquement</a> |
           Trier par :
           <a href="{{ route('shop.index', ['ordre' => 'nom']) }}">Nom</a>,
           <a href="{{ route('shop.index', ['ordre' => 'prix']) }}">Prix</a>,
           <a href="{{ route('shop.index', ['ordre' => 'stock']) }}">Stock</a>
           (tri actuel : {{ $ordre }})
        </p>
    </div>

    <div class="card">
        @if ($produits->isEmpty())
            <p>Aucun produit disponible pour le moment.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prix</th>
                        <th>Stock</th>
                        <th>Visible</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($produits as $produit)
                        <tr>
                            <td>{{ $produit->nom }}</td>
                            <td>{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</td>
                            <td>{{ $produit->stock }}</td>
                            <td>
                                @if ($produit->est_visible)
                                    <span class="badge-yes">Oui</span>
                                @else
                                    <span class="badge-no">Non</span>
                                @endif
                            </td>
                            <td>
                                <a class="btn btn-secondary" href="{{ route('shop.show', ['slug' => $produit->slug, 'id' => $produit->id]) }}">Voir</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection

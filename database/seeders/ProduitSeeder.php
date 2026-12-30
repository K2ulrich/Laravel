<?php

namespace Database\Seeders;

use App\Models\Produit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProduitSeeder extends Seeder
{
    /**
     * Insère quelques produits de test réalistes (petite boutique locale).
     */
    public function run(): void
    {
        $produits = [
            ['nom' => 'Ordinateur portable', 'description' => 'PC portable 15 pouces, 8 Go de RAM, idéal pour le télétravail.', 'prix' => 350000, 'stock' => 5, 'est_visible' => true],
            ['nom' => 'Sac à dos scolaire', 'description' => 'Sac à dos résistant avec plusieurs compartiments.', 'prix' => 12000, 'stock' => 20, 'est_visible' => true],
            ['nom' => 'Ventilateur de bureau', 'description' => 'Ventilateur silencieux 3 vitesses.', 'prix' => 15000, 'stock' => 0, 'est_visible' => true],
            ['nom' => 'Clé USB 64 Go', 'description' => 'Clé USB 3.0 haute vitesse.', 'prix' => 8000, 'stock' => 30, 'est_visible' => true],
            ['nom' => 'Casque audio filaire', 'description' => 'Casque confortable avec micro intégré.', 'prix' => 10000, 'stock' => 12, 'est_visible' => false],
        ];

        foreach ($produits as $produit) {
            Produit::create(array_merge($produit, [
                'slug' => Str::slug($produit['nom']),
            ]));
        }
    }
}

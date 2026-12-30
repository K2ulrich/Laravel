<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    /**
     * Laravel associe automatiquement ce modèle à la table "produits" :
     * le nom de classe "Produit" est mis au pluriel et en snake_case
     * ("Produit" -> "produits"), donc aucune propriété $table n'est nécessaire.
     */

    /**
     * Champs autorisés à l'assignation massive (create()/update()).
     */
    protected $fillable = [
        'nom',
        'slug',
        'description',
        'prix',
        'stock',
        'est_visible',
    ];

    /**
     * Valeur par défaut appliquée aux nouvelles instances non enregistrées.
     */
    protected $attributes = [
        'est_visible' => true,
        'stock' => 0,
    ];

    /**
     * Conversions de types automatiques.
     */
    protected $casts = [
        'prix' => 'decimal:2',
        'est_visible' => 'boolean',
    ];
}

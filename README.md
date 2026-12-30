# Activité 3 — Mini-catalogue de produits avec Laravel

Ce dossier contient **uniquement les fichiers propres à l'activité** (migration,
modèle, contrôleur, middleware, routes, vues, seeder, rapport). Il n'inclut PAS
le squelette complet Laravel (vendor/, bootstrap/, config/...) car sa génération
nécessite `composer`, qui n'est pas exécutable dans l'environnement où ce
livrable a été préparé (pas d'accès réseau à Packagist).

## 1. Installation (à faire vous-même)

```bash
composer create-project laravel/laravel projet-commerce
cd projet-commerce
```

Copiez ensuite les fichiers de ce dossier dans le projet fraîchement créé,
en respectant les chemins :

```
app/Models/Produit.php                          -> projet-commerce/app/Models/
app/Http/Controllers/ProduitController.php       -> projet-commerce/app/Http/Controllers/
app/Http/Middleware/CheckAdminAccess.php         -> projet-commerce/app/Http/Middleware/
database/migrations/..._create_produits_table.php -> projet-commerce/database/migrations/
database/seeders/ProduitSeeder.php               -> projet-commerce/database/seeders/
routes/web.php                                   -> remplace projet-commerce/routes/web.php
resources/views/layouts/app.blade.php            -> projet-commerce/resources/views/layouts/
resources/views/produits/*.blade.php             -> projet-commerce/resources/views/produits/
```

## 2. Enregistrer le middleware

Vérifiez d'abord votre version : `php artisan --version`.

**Laravel 11 / 12** (fichier `bootstrap/app.php`) :

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'admin' => \App\Http\Middleware\CheckAdminAccess::class,
    ]);
})
```

**Laravel 8 / 9 / 10** (fichier `app/Http/Kernel.php`) :

```php
protected $routeMiddleware = [
    // ...
    'admin' => \App\Http\Middleware\CheckAdminAccess::class,
];
```

## 3. Base de données (.env)

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=projet_commerce
DB_USERNAME=root
DB_PASSWORD=
```

Créez la base `projet_commerce` (via phpMyAdmin, HeidiSQL ou `mysql -u root -e "CREATE DATABASE projet_commerce"`),
puis vérifiez la connexion avec `php artisan migrate:status`.

## 4. Commandes à exécuter, dans l'ordre

```bash
php artisan migrate
php artisan db:seed --class=ProduitSeeder
php artisan serve
```

## 5. URLs à tester

| URL | Attendu |
|---|---|
| http://127.0.0.1:8000/shop | Liste des 5 produits de test |
| http://127.0.0.1:8000/shop?visible=1 | Seuls les produits visibles (4 sur 5) |
| http://127.0.0.1:8000/shop?ordre=prix | Liste triée par prix croissant |
| http://127.0.0.1:8000/shop/ordinateur-portable-1 | Détail du produit (slug-id) |
| http://127.0.0.1:8000/admin/produits/create | 403 (pas de ?role=admin) |
| http://127.0.0.1:8000/admin/produits/create?role=admin | Formulaire d'ajout accessible |

## 6. Scénario de test complet

1. Démarrer `php artisan serve`.
2. Ouvrir `/shop` → la liste des 5 produits de test s'affiche.
3. Cliquer sur « Voir » pour un produit → le détail s'affiche.
4. Ouvrir `/admin/produits/create` sans `?role=admin` → erreur 403 (middleware actif).
5. Ouvrir `/admin/produits/create?role=admin` → formulaire accessible, ajouter un produit.
6. Vérifier que le nouveau produit apparaît dans `/shop`.
7. Depuis la page détail, cliquer sur « Modifier » → changer le prix ou le stock, enregistrer.
8. Vérifier que la modification est bien reflétée dans `/shop` et sur la page détail.
9. Cliquer sur « Supprimer » → confirmer.
10. Vérifier que le produit n'apparaît plus dans `/shop`.
11. Tester `/shop?visible=1` pour confirmer le filtrage.
12. Tester `/admin/produits/create` (sans le paramètre) pour confirmer le refus du middleware.
13. Tester `/admin/produits/create?role=admin` pour confirmer l'accès autorisé.

## 7. Captures à réaliser (dossier `Captures/`)

| Nom suggéré | URL | Action | Ce qu'elle démontre |
|---|---|---|---|
| 01-liste.png | /shop | Aucune | Liste des produits |
| 02-detail.png | /shop/{slug}-{id} | Aucune | Détail d'un produit |
| 03-ajout-formulaire.png | /admin/produits/create?role=admin | Aucune | Formulaire d'ajout |
| 04-ajout-resultat.png | /shop | Après ajout | Nouveau produit visible |
| 05-modification.png | /admin/produits/{id}/edit?role=admin | Aucune | Formulaire pré-rempli |
| 06-modification-resultat.png | /shop/{slug}-{id} | Après modif | Changement reflété |
| 07-suppression-resultat.png | /shop | Après suppression | Produit absent |
| 08-middleware-refuse.png | /admin/produits/create | Sans ?role=admin | Erreur 403 |
| 09-middleware-autorise.png | /admin/produits/create?role=admin | Avec ?role=admin | Accès autorisé |

## 8. Checklist de validation

- [ ] `/shop` affiche la liste (@foreach, données réelles)
- [ ] `/shop/{slug}-{id}` fonctionne avec au moins un produit réel
- [ ] Migration exécutée, table `produits` conforme au cahier des charges
- [ ] `$fillable` couvre tous les champs utilisés dans `create()`/`update()`
- [ ] Ajout, modification, suppression démontrés avec Eloquent
- [ ] Middleware `admin` créé, enregistré, appliqué, testé (refus + autorisation)
- [ ] Paramètre de requête `?visible=1` et `?ordre=` fonctionnels, avec valeur par défaut
- [ ] Toutes les routes pointent vers des méthodes existantes
- [ ] Rapport rédigé (voir `Rapport/Rapport_Activite3_Laravel.docx`)
- [ ] Captures prises et placées dans `Captures/`
- [ ] Dossier final compressé en `KONAN_Ulrich_Activite_Laravel_S3.zip`

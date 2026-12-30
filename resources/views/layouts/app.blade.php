<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>@yield('titre', 'Mini-catalogue de produits')</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; margin: 0; background: #f4f6f8; color: #1f2933; }
        header { background: #1d3557; color: #fff; padding: 16px 24px; }
        header a { color: #fff; text-decoration: none; margin-right: 16px; font-weight: bold; }
        main { max-width: 960px; margin: 24px auto; padding: 0 16px; }
        .card { background: #fff; border-radius: 8px; padding: 16px; margin-bottom: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 10px; border-bottom: 1px solid #e2e8f0; }
        .btn { display: inline-block; padding: 8px 14px; border-radius: 6px; text-decoration: none; font-size: 14px; border: none; cursor: pointer; }
        .btn-primary { background: #1d3557; color: #fff; }
        .btn-danger { background: #e63946; color: #fff; }
        .btn-secondary { background: #edf2f7; color: #1f2933; }
        .badge-yes { color: #2b8a3e; font-weight: bold; }
        .badge-no { color: #c92a2a; font-weight: bold; }
        .alert-success { background: #d3f9d8; color: #2b8a3e; padding: 10px 14px; border-radius: 6px; margin-bottom: 16px; }
        .alert-error { background: #ffe3e3; color: #c92a2a; padding: 10px 14px; border-radius: 6px; margin-bottom: 16px; }
        form label { display: block; margin-top: 12px; font-weight: bold; }
        form input, form textarea { width: 100%; padding: 8px; margin-top: 4px; border: 1px solid #cbd5e0; border-radius: 6px; }
        .actions { margin-top: 16px; display: flex; gap: 8px; }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('shop.index') }}">Boutique</a>
        <a href="{{ route('admin.produits.create', ['role' => 'admin']) }}">+ Ajouter un produit (admin)</a>
    </header>

    <main>
        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @yield('contenu')
    </main>
</body>
</html>

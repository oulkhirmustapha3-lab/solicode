<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bibliothèque</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 0; background: #f4f6fa; color: #1f2937; }
        header { background: #0f766e; color: #fff; padding: 24px 40px; }
        header h1 { margin: 0 0 12px; }
        .stats span { display: inline-block; background: rgba(255,255,255,.18); padding: 6px 12px; border-radius: 20px; margin: 4px 6px 0 0; }
        main { padding: 32px 40px; display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 20px; }
        .carte { background: #fff; border-radius: 12px; padding: 20px; box-shadow: 0 2px 6px rgba(0,0,0,.12); }
        .carte h2 { margin: 0 0 8px; font-size: 1.1rem; }
        .carte p { margin: 4px 0; color: #4b5563; }
        .badge { display: inline-block; margin-top: 10px; padding: 4px 12px; border-radius: 20px; font-weight: 600; font-size: .85rem; }
        .dispo { background: #d1fae5; color: #065f46; }
        .emprunte { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
    <header>
        <h1>Bibliothèque</h1>
        <div class="stats">
            <span>Livres disponibles : <?= $nb_disponibles ?> / <?= $nb_total ?></span>
            <?php foreach ($stats_categories as $nom => $nombre): ?>
                <span><?= htmlspecialchars($nom) ?> : <?= $nombre ?></span>
            <?php endforeach; ?>
        </div>
    </header>

    <main>
        <?php foreach ($livres_affiches as $livre): ?>
            <article class="carte">
                <h2><?= htmlspecialchars($livre['titre']) ?></h2>
                <p>Auteur : <?= htmlspecialchars($livre['auteur']) ?></p>
                <p>Catégorie : <?= htmlspecialchars($livre['categorie']) ?></p>
                <p>Année : <?= $livre['annee_publication'] ?></p>
                <?php if ($livre['disponible']): ?>
                    <span class="badge dispo">Disponible</span>
                <?php else: ?>
                    <span class="badge emprunte">Emprunté</span>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </main>
</body>
</html>
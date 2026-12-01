<!DOCTYPE html>
<html lang="fr">
<head> ... </head>
<body class="bg-slate-50 font-sans text-sm text-slate-900 antialiased">
    <?php include __DIR__ .'/header.php'; ?>

    <main>
        <?= $content ?>   <!-- ici arrive la vue choisie par le contrôleur -->
    </main>

    <?php include __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?? 'Musicode' ?></title>
    <link rel="icon" href="<?= $_ENV['BASE_PATH'] ?? '' ?>/public/img/logo.svg" type="image/svg+xml">

    <!-- Police Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Tailwind v4 (CDN) -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <!-- Police par défaut -->
    <style type="text/tailwindcss">
        @theme {
            --font-sans: "Inter", ui-sans-serif, system-ui, sans-serif;
        }
    </style>
</head>

<body class="flex min-h-screen flex-col bg-slate-50 font-sans text-sm text-slate-900 antialiased">
    <?php include __DIR__ .'/header.php'; ?>

    <main class="flex-1">
        <?php include __DIR__ . '/flash.php'; ?>
        <?= $content ?>   <!-- ici arrive la vue choisie par le contrôleur -->
    </main>

    <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
<?php
$base = $_ENV['BASE_PATH'] ?? '';
$estConnecte = isset($_SESSION['id_utilisateur']);

// Classes d'un lien du menu : souligné en permanence si c'est la page courante
function navClass(string $chemin, string $uri): string {
    $classes = 'text-[13.6px] text-slate-800 underline-offset-4';
    return $uri === $chemin ? $classes . ' underline' : $classes . ' hover:underline';
}
?>
<header class="bg-linear-to-r from-sky-300 to-indigo-400 py-4 drop-shadow-sm">
    <div class="mx-auto flex max-w-[1152px] flex-wrap items-center justify-between gap-x-6 gap-y-3 px-4">
        <a class="inline-flex items-center gap-3 text-[22.7px] leading-8 font-semibold tracking-[0.6px] text-slate-800" href="<?= $base ?>/">
            <img class="block size-10" src="<?= $base ?>/public/img/logo.svg" width="40" height="40" alt="">
            <span>Musicode</span>
        </a>

        <nav class="flex flex-wrap items-center gap-x-4 gap-y-2" aria-label="Navigation principale">
            <a class="<?= navClass('/musics', $uri) ?>" href="<?= $base ?>/musics" <?= $uri === '/musics' ? 'aria-current="page"' : '' ?>>Catalogue</a>

            <?php if ($estConnecte): ?>
                <a class="<?= navClass('/musics/add', $uri) ?>" href="<?= $base ?>/musics/add" <?= $uri === '/musics/add' ? 'aria-current="page"' : '' ?>>Ajouter une musique</a>
                <a class="<?= navClass('/library', $uri) ?>" href="<?= $base ?>/library" <?= $uri === '/library' ? 'aria-current="page"' : '' ?>>Ma bibliothèque</a>
                <a class="<?= navClass('/account', $uri) ?>" href="<?= $base ?>/account" <?= $uri === '/account' ? 'aria-current="page"' : '' ?>>Mon compte</a>
                <form method="post" action="<?= $base ?>/logout">
                    <button type="submit" class="cursor-pointer rounded-sm border border-slate-200 bg-white/60 px-3 py-1 text-[13.6px] leading-5 text-slate-800 shadow-sm hover:bg-white/85">Déconnexion</button>
                </form>
            <?php else: ?>
                <a class="<?= navClass('/login', $uri) ?>" href="<?= $base ?>/login" <?= $uri === '/login' ? 'aria-current="page"' : '' ?>>Connexion</a>
                <a class="<?= navClass('/register', $uri) ?>" href="<?= $base ?>/register" <?= $uri === '/register' ? 'aria-current="page"' : '' ?>>Inscription</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
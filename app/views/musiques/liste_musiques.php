<div class="mx-auto flex max-w-[1120px] flex-col gap-12 px-4 pt-8 pb-16">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-col gap-1">
            <h1 class="text-[28px] leading-9 font-semibold text-slate-900">Catalogue des musiques</h1>
            <p class="text-[15px] leading-6 text-slate-500">Découvrez les morceaux disponibles et ajoutez-les à votre bibliothèque.</p>
        </div>
        <?php if (isset($_SESSION['id_utilisateur'])) : ?>
            <a href="<?= $_ENV['BASE_PATH'] ?>/musics/add" class="inline-flex items-center gap-2 rounded-lg bg-sky-600 px-4 py-2 text-[13.8px] font-medium text-white shadow-sm hover:bg-sky-700">
                <span class="text-lg leading-[18px]" aria-hidden="true">＋</span> Nouvelle musique
            </a>
        <?php endif; ?>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <?php foreach ($musiques as $m) : ?>
            <article class="flex flex-col gap-2 rounded-2xl border border-slate-200 bg-white p-5 shadow-md">
                <h2 class="text-[19px] leading-7 font-semibold"><a class="text-slate-900 hover:text-sky-700" href="<?= $_ENV['BASE_PATH'] ?>/musics/<?= (int) $m['id_musique'] ?>"><?= htmlspecialchars($m['titre']) ?></a></h2>
                <p class="text-[13.6px] text-slate-500"><?= htmlspecialchars($m['auteur']) ?><?php if ($m['album'] !== null) : ?> · Album : <?= htmlspecialchars($m['album']) ?><?php endif; ?></p>
                <p class="pt-2 text-xs text-slate-400">Durée : <?= sprintf("%02d''%02d''", intdiv($m['duree'], 60), $m['duree'] % 60) ?></p>
                <div class="mt-auto flex items-center justify-between gap-2 pt-3">
                    <a href="<?= $_ENV['BASE_PATH'] ?>/musics/<?= (int) $m['id_musique'] ?>" class="text-[13.7px] text-sky-600 hover:underline">Voir la fiche</a>
                    <?php if (!isset($_SESSION['id_utilisateur'])) : ?>
                        <span class="text-xs text-slate-400">Connectez-vous pour ajouter</span>
                    <?php elseif (in_array($m['id_musique'], $dansBibliotheque ?? [])) : ?>
                        <span class="text-xs text-slate-400">Dans ma bibliothèque</span>
                    <?php else : ?>
                        <form method="post" action="<?= $_ENV['BASE_PATH'] ?>/library">
                            <input type="hidden" name="music_id" value="<?= (int) $m['id_musique'] ?>">
                            <button type="submit" class="cursor-pointer rounded-lg border border-sky-200 bg-sky-100 px-3 py-1 text-[13.7px] leading-5 text-sky-700 hover:brightness-95">Ajouter</button>
                        </form>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</div>
<?php $base = $_ENV['BASE_PATH'] ?? ''; ?>
<section class="mx-auto flex max-w-[1152px] flex-col gap-6 px-4 pt-8 pb-16">
    <!-- Titre de page avec action à droite -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-col gap-1">
            <h1 class="text-[28px] leading-9 font-semibold text-slate-900">Catalogue des musiques</h1>
            <p class="text-[15px] leading-6 text-slate-500">Découvrez les morceaux disponibles et ajoutez-les à votre bibliothèque.</p>
        </div>
        <?php if ($estConnecte): ?>
            <a href="<?= $base ?>/musics/add" class="inline-flex items-center gap-2 rounded-lg bg-sky-600 px-4 py-2 text-[13.8px] font-medium text-white shadow-sm hover:bg-sky-700">
                <span class="text-lg leading-[18px]" aria-hidden="true">＋</span> Nouvelle musique
            </a>
        <?php endif; ?>
    </div>

    <?php if (empty($musiques)): ?>
        <p class="text-[15px] leading-6 text-slate-500">Aucune musique dans le catalogue pour le moment.</p>
    <?php else: ?>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($musiques as $musique): ?>
                <?php $id = (int) $musique['id_musique']; ?>
                <article class="flex flex-col gap-2 rounded-2xl border border-slate-200 bg-white p-5 shadow-md">
                    <h2 class="text-[19px] leading-7 font-semibold"><a class="text-slate-900 hover:text-sky-700" href="<?= $base ?>/musics/<?= $id ?>"><?= htmlspecialchars($musique['titre']) ?></a></h2>
                    <p class="text-[13.6px] text-slate-500">
                        <?= htmlspecialchars($musique['auteur']) ?><?php if (!empty($musique['album'])): ?> · Album : <?= htmlspecialchars($musique['album']) ?><?php endif; ?>
                    </p>
                    <p class="pt-2 text-xs text-slate-400">Durée : <?= formatDuree((int) $musique['duree']) ?></p>
                    <div class="mt-auto flex items-center justify-between gap-2 pt-3">
                        <a href="<?= $base ?>/musics/<?= $id ?>" class="text-[13.7px] text-sky-600 hover:underline">Voir la fiche</a>

                        <?php if (!$estConnecte): ?>
                            <span class="text-xs text-slate-400">Connectez-vous pour ajouter</span>
                        <?php elseif (in_array($id, $dansBibliotheque, true)): ?>
                            <span class="text-xs text-slate-400">Dans ma bibliothèque</span>
                        <?php else: ?>
                            <form method="post" action="<?= $base ?>/library">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="id_musique" value="<?= $id ?>">
                                <button type="submit" class="cursor-pointer rounded-lg border border-sky-200 bg-sky-100 px-3 py-1 text-[13.7px] leading-5 text-sky-700 hover:brightness-95">Ajouter</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
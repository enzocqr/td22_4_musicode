<?php $base = $_ENV['BASE_PATH'] ?? ''; ?>
<section class="px-4 pt-8 pb-16">
    <div class="mx-auto flex max-w-[768px] flex-col gap-4">
        <a href="<?= $base ?>/musics" class="self-start text-[13.6px] text-slate-500 hover:text-slate-800">← Retour au catalogue</a>

        <article class="flex flex-col gap-2 rounded-3xl border border-slate-200 bg-white p-6 shadow-lg sm:p-8">
            <h1 class="text-[28px] leading-9 font-semibold text-slate-900 sm:text-[34px] sm:leading-10"><?= htmlspecialchars($musique['titre']) ?></h1>
            <p class="text-[17px] leading-7 text-slate-600">Par <?= htmlspecialchars($musique['auteur']) ?></p>
            <?php if (!empty($musique['album'])): ?>
                <p class="pt-4 text-[13.7px] text-slate-500">Album : <?= htmlspecialchars($musique['album']) ?></p>
            <?php endif; ?>
            <p class="pt-2 text-sm text-slate-500">Durée : <?= formatDuree((int) $musique['duree']) ?></p>

            <div class="pt-9">
                <?php if (!$estConnecte): ?>
                    <span class="text-xs text-slate-400">Connectez-vous pour ajouter</span>
                <?php elseif ($dansBibliotheque): ?>
                    <span class="text-xs text-slate-400">Dans ma bibliothèque</span>
                <?php else: ?>
                    <form method="post" action="<?= $base ?>/library">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="id_musique" value="<?= (int) $musique['id_musique'] ?>">
                        <button type="submit" class="cursor-pointer rounded-lg bg-linear-to-r from-sky-400 to-indigo-400 px-5 py-2 text-[15.4px] leading-6 font-medium text-white hover:brightness-105">Ajouter à ma bibliothèque</button>
                    </form>
                <?php endif; ?>
            </div>
        </article>
    </div>
</section>
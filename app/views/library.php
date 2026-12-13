<?php $base = $_ENV['BASE_PATH'] ?? ''; ?>
<section class="mx-auto flex max-w-[1152px] flex-col gap-6 px-4 pt-8 pb-16">
    <div class="flex flex-col gap-1">
        <h1 class="text-[28px] leading-9 font-semibold text-slate-900">Ma bibliothèque</h1>
        <p class="text-[15px] leading-6 text-slate-500">Gérez vos morceaux préférés et ajustez vos notes.</p>
    </div>

    <?php if (empty($musiques)): ?>
        <p class="text-[15px] leading-6 text-slate-500">Votre bibliothèque est vide. <a href="<?= $base ?>/musics" class="text-[13.7px] text-sky-600 hover:underline">Parcourir le catalogue</a></p>
    <?php else: ?>
        <div class="grid gap-6 sm:grid-cols-2">
            <?php foreach ($musiques as $musique): ?>
                <?php $id = (int) $musique['id_musique']; ?>
                <article class="flex flex-col gap-1 rounded-2xl border border-slate-200 bg-white p-6 shadow-md">
                    <h2 class="text-[19px] leading-7 font-semibold"><a class="text-slate-900 hover:text-sky-700" href="<?= $base ?>/musics/<?= $id ?>"><?= htmlspecialchars($musique['titre']) ?></a></h2>
                    <p class="text-[13.6px] text-slate-500">
                        <?= htmlspecialchars($musique['auteur']) ?><?php if (!empty($musique['album'])): ?> · Album : <?= htmlspecialchars($musique['album']) ?><?php endif; ?>
                    </p>
                    <p class="pt-2 text-xs text-slate-400">Durée : <?= formatDuree((int) $musique['duree']) ?></p>

                    <!-- Note (vide = pas de note) -->
                    <form method="post" action="<?= $base ?>/library" class="flex flex-wrap items-center gap-3 pt-3">
                        <input type="hidden" name="action" value="note">
                        <input type="hidden" name="id_musique" value="<?= $id ?>">
                        <label for="note-<?= $id ?>" class="text-[13.6px] text-slate-600">Note</label>
                        <input type="number" id="note-<?= $id ?>" name="note" min="0" max="5" step="1" value="<?= $musique['note'] ?? '' ?>" class="w-16 rounded-lg border border-slate-300 bg-white px-2 py-1 text-center text-base leading-6 text-slate-900">
                        <button type="submit" class="cursor-pointer rounded-lg border border-purple-200 bg-purple-100 px-3 py-1 text-[13.7px] leading-5 text-purple-700 hover:brightness-95">Mettre à jour</button>
                    </form>

                    <form method="post" action="<?= $base ?>/library" class="pt-3">
                        <input type="hidden" name="action" value="remove">
                        <input type="hidden" name="id_musique" value="<?= $id ?>">
                        <button type="submit" class="cursor-pointer rounded-lg border border-rose-200 bg-rose-100 px-3 py-1 text-[13.7px] leading-5 text-rose-700 hover:brightness-95">Retirer de ma bibliothèque</button>
                    </form>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
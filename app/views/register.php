<form action="<?= $_ENV['BASE_PATH'] ?>/register" method="post" class="mx-auto my-10 flex max-w-sm flex-col gap-4 rounded-lg border border-slate-200 bg-white p-6">
    <h1 class="text-xl font-semibold">Inscription</h1>

    <?php if (!empty($errors)) : ?>
        <ul class="text-red-600">
            <?php foreach ($errors as $error) : ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <div class="flex flex-col gap-1">
        <label for="nom">Nom d'affichage</label>
        <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($nom ?? '') ?>" required class="rounded-md border border-slate-300 px-3 py-2">
    </div>
    <div class="flex flex-col gap-1">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>" required class="rounded-md border border-slate-300 px-3 py-2">
    </div>
    <div class="flex flex-col gap-1">
        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" required class="rounded-md border border-slate-300 px-3 py-2">
    </div>
    <button type="submit" class="cursor-pointer rounded-md bg-indigo-500 px-4 py-2 font-medium text-white hover:bg-indigo-600">S'inscrire</button>
</form>
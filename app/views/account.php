<form action="<?= $_ENV['BASE_PATH'] ?>/account" method="post"
    class="mx-auto my-10 flex max-w-sm flex-col gap-4 rounded-lg border border-slate-200 bg-white p-6">
    <h1 class="text-xl font-semibold">Mon compte</h1>

    <?php if ($success !== ''): ?>
        <p class="text-green-600"><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <ul class="text-red-600">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <div class="flex flex-col gap-1">
        <label for="nom">Nom d'affichage</label>
        <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($nom) ?>" required
            class="rounded-md border border-slate-300 px-3 py-2">
    </div>
    <div class="flex flex-col gap-1">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required
            class="rounded-md border border-slate-300 px-3 py-2">
    </div>
    <div class="flex flex-col gap-1">
        <label for="password">Nouveau mot de passe</label>
        <input type="password" id="password" name="password" class="rounded-md border border-slate-300 px-3 py-2">
        <p class="text-xs text-slate-500">Laisse vide pour garder ton mot de passe actuel</p>
    </div>
    <button type="submit"
        class="cursor-pointer rounded-md bg-indigo-500 px-4 py-2 font-medium text-white hover:bg-indigo-600">Enregistrer</button>
</form>

<?php $flash = getFlash(); ?>
<?php if ($flash): ?>
    <div class="mx-auto max-w-[1152px] px-4 pt-6">
        <?php if ($flash['type'] === 'error'): ?>
            <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-[15px] leading-6 text-rose-800 drop-shadow-sm" role="alert"><?= htmlspecialchars($flash['message']) ?></div>
        <?php else: ?>
            <div class="rounded-lg border border-sky-200 bg-sky-50 px-4 py-3 text-[15px] leading-6 text-sky-900 drop-shadow-sm" role="status"><?= htmlspecialchars($flash['message']) ?></div>
        <?php endif; ?>
    </div>
<?php endif; ?>
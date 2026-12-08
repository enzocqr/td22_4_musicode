<?php
$title = 'Mon compte';

ob_start();
include __DIR__ . '/../views/account.php';
$content = ob_get_clean();

include __DIR__ . '/../views/layout/main.php';
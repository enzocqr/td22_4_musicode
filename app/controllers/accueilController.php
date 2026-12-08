<?php
function accueilController(){
    ob_start();
    include __DIR__ . '/../views/accueil.php';
    $content = ob_get_contents();

    include __DIR__ . '/../layout/main.php';
}

?>
<?php
function controller(){
    ob_start();
    include __DIR__ . '/../views/view.php';
    $content = ob_get_contents();
    ob_end_clean();

    include __DIR__ . '/../layout/main.php';
}

?>
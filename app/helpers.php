<?php
function redirect($path) {
header('Location: ' . $_ENV['BASE_PATH'] . $path);
exit;
}
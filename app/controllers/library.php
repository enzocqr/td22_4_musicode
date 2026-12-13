<?php
require_once __DIR__ . '/../models/musique.php';
require_once __DIR__ . '/../models/libraryModel.php';

requireLogin();

$idUtilisateur = (int) $_SESSION['id_utilisateur'];

// Actions envoyées en POST : add, remove, note
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $idMusique = (int) ($_POST['id_musique'] ?? 0);

    if ($idMusique > 0 && getMusiqueById($pdo, $idMusique)) {
        if ($action === 'add') {
            addToLibrary($pdo, $idUtilisateur, $idMusique);
            setFlash('Musique ajoutée à votre bibliothèque.');
        } elseif ($action === 'remove') {
            removeFromLibrary($pdo, $idUtilisateur, $idMusique);
            setFlash('Musique retirée de votre bibliothèque.');
        } elseif ($action === 'note') {
            $note = trim($_POST['note'] ?? '');
            if ($note === '') {
                setNote($pdo, $idUtilisateur, $idMusique, null); // champ vide = pas de note
                setFlash('Note supprimée.');
            } elseif (ctype_digit($note) && (int) $note <= 5) {
                setNote($pdo, $idUtilisateur, $idMusique, (int) $note);
                setFlash('Note mise à jour.');
            } else {
                setFlash('La note doit être un nombre entier entre 0 et 5.', 'error');
            }
        }
    }

    // Post/Redirect/Get : évite de renvoyer le formulaire en actualisant la page
    redirect('/library');
}

$musiques = getLibrary($pdo, $idUtilisateur);

$title = 'Ma bibliothèque';

ob_start();
require __DIR__ . '/../views/library.php';
$content = ob_get_clean();

require __DIR__ . '/../views/layout/main.php';
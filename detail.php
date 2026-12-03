<?php
require __DIR__ . '/includes/fonctions.php';
$livres = require __DIR__ . '/data/livres.php';

$livre  = null;
$erreur = '';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id === null) {
    $erreur = "Aucun identifiant n'a été fourni.";
    http_response_code(400);
} elseif ($id === false || $id < 1) {
    $erreur = "L'identifiant fourni est invalide.";
    http_response_code(400);
} else {

    $livre = trouverLivreParId($livres, $id);

    if ($livre === null) {
        $erreur = "Aucun livre ne correspond à l'identifiant " . $id . '.';
        http_response_code(404);
    }
}

$titrePage = $livre !== null ? (string) $livre['titre'] : 'Livre introuvable';
require __DIR__ . '/includes/header.php';
?>

<section>
    <?php if ($erreur !== ''): ?>
        <h2>Livre introuvable</h2>
        <p class="erreur"><?= e($erreur) ?></p>
    <?php else: ?>
        <?= afficherDetailLivre($livre) ?>
    <?php endif; ?>

    <p><a class="bouton" href="catalogue.php">&larr; Retour au catalogue</a></p>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

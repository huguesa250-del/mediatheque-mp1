<?php

require __DIR__ . '/includes/fonctions.php';
$livres = require __DIR__ . '/data/livres.php';

$categories = listerCategories($livres);

$brut = $_GET['categorie'] ?? '';
if (!is_string($brut)) {     
    $brut = '';
}
$categorieDemandee = strtolower(trim($brut));

$categorieInvalide = false;

if ($categorieDemandee === '') {

    $livresAffiches = $livres;
} elseif (in_array($categorieDemandee, $categories, true)) {
    $livresAffiches = filtrerParCategorie($livres, $categorieDemandee);
} else {
   
    $categorieInvalide = true;
    $livresAffiches    = [];
}

$titrePage = 'Catalogue';
require __DIR__ . '/includes/header.php';
?>

<section>
    <h2>Catalogue des livres</h2>

    <nav class="filtres">
        <a href="catalogue.php"<?= $categorieDemandee === '' ? ' class="actif"' : '' ?>>Tous</a>
        <?php foreach ($categories as $categorie): ?>
            <a href="catalogue.php?categorie=<?= urlencode($categorie) ?>"<?= $categorieDemandee === $categorie ? ' class="actif"' : '' ?>>
                <?= e(ucfirst($categorie)) ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <?php if ($categorieInvalide): ?>
        <p class="erreur">
            La catégorie « <?= e($brut) ?> » n'existe pas.
            <a href="catalogue.php">Revenir au catalogue complet</a>
        </p>
    <?php else: ?>
        <p class="stats"><strong><?= count($livresAffiches) ?></strong> livre(s) affiché(s)</p>

        <div class="grille">
            <?php foreach ($livresAffiches as $livre): ?>
                <?= afficherLivre($livre) ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

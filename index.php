<?php

require __DIR__ . '/includes/fonctions.php';
$livres = require __DIR__ . '/data/livres.php';


$totalLivres = count($livres);
$disponibles = compterLivresDisponibles($livres);

$titrePage = 'Accueil';
require __DIR__ . '/includes/header.php';
?>

<section>
    <h2>Bienvenue à la Médiathèque IPNET</h2>
    <p>Retrouvez ici le catalogue de nos livres : romans, science-fiction, informatique, histoire et poésie.</p>

    <p class="stats">
        Notre catalogue compte <strong><?= $totalLivres ?></strong> livre(s),
        dont <strong><?= $disponibles ?></strong> actuellement disponible(s).
    </p>

    <p><a class="bouton" href="catalogue.php">Consulter le catalogue</a></p>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

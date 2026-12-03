<?php

require __DIR__ . '/includes/fonctions.php';

$titrePage = 'À propos';
require __DIR__ . '/includes/header.php';
?>

<section>
    <h2>À propos de la Médiathèque IPNET</h2>
    <p>
        La Médiathèque IPNET met à la disposition des étudiants et du personnel
        une collection de livres variés pour soutenir l'étude, la recherche
        et le plaisir de lire.
    </p>
    <p>
        Ce site est un premier projet réalisé en PHP dans le cadre de l'unité
        d'enseignement IT 231 - Développement Web I. Les données sont stockées
        dans un tableau PHP, sans base de données.
    </p>

    <p class="stats">Nous sommes le <strong><?= e(dateDuJour()) ?></strong>.</p>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

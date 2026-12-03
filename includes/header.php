<?php
// En-tête commun à toutes les pages.
// La page qui l'inclut peut définir $titrePage avant de faire le require.
$titrePage = $titrePage ?? 'Médiathèque IPNET';

// Nom du fichier en cours (ex : catalogue.php) pour surligner le menu actif
$pageCourante = basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titrePage) ?> - Médiathèque IPNET</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="entete">
    <h1>Médiathèque IPNET</h1>
    <nav>
        <a href="index.php"<?= $pageCourante === 'index.php' ? ' class="actif"' : '' ?>>Accueil</a>
        <a href="catalogue.php"<?= in_array($pageCourante, ['catalogue.php', 'detail.php'], true) ? ' class="actif"' : '' ?>>Catalogue</a>
        <a href="apropos.php"<?= $pageCourante === 'apropos.php' ? ' class="actif"' : '' ?>>À propos</a>
    </nav>
</header>
<main class="contenu">

<?php
declare(strict_types=1);

// ---------------------------------------------------------------
// Fonctions utilitaires de la Médiathèque IPNET
// ---------------------------------------------------------------

/**
 * Échappe un texte avant de l'afficher en HTML (protection contre le XSS).
 * Raccourci pour htmlspecialchars().
 */
function e(string $texte): string
{
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}

/**
 * Met un prix en forme : 4500 devient "4 500 FCFA".
 */
function formaterPrix(int $prix): string
{
    return number_format($prix, 0, ',', ' ') . ' FCFA';
}

/**
 * Retourne le HTML d'une "carte" pour un livre (page catalogue).
 */
function afficherLivre(array $livre): string
{
    $disponible = (bool) $livre['disponible'];
    $classe     = $disponible ? 'dispo' : 'indispo';
    $etat       = $disponible ? 'Disponible' : 'Indisponible';

    $html  = '<article class="carte">';
    $html .= '<h3>' . e((string) $livre['titre']) . '</h3>';
    $html .= '<p class="auteur">' . e((string) $livre['auteur']) . '</p>';
    $html .= '<ul class="infos">';
    $html .= '<li>Année : ' . e((string) $livre['annee']) . '</li>';
    $html .= '<li>Catégorie : ' . e(ucfirst((string) $livre['categorie'])) . '</li>';
    $html .= '<li>Prix : ' . e(formaterPrix((int) $livre['prix'])) . '</li>';
    $html .= '</ul>';
    $html .= '<p><span class="badge ' . $classe . '">' . $etat . '</span></p>';
    $html .= '<a class="bouton" href="detail.php?id=' . (int) $livre['id'] . '">Voir le détail</a>';
    $html .= '</article>';

    return $html;
}

/**
 * Retourne le HTML des informations complètes d'un livre (page détail).
 */
function afficherDetailLivre(array $livre): string
{
    $disponible = (bool) $livre['disponible'];
    $classe     = $disponible ? 'dispo' : 'indispo';
    $etat       = $disponible ? 'Disponible' : 'Indisponible';

    $html  = '<article class="detail">';
    $html .= '<h2>' . e((string) $livre['titre']) . '</h2>';
    $html .= '<table class="tableau">';
    $html .= '<tr><th>Identifiant</th><td>' . (int) $livre['id'] . '</td></tr>';
    $html .= '<tr><th>Auteur</th><td>' . e((string) $livre['auteur']) . '</td></tr>';
    $html .= '<tr><th>Année</th><td>' . e((string) $livre['annee']) . '</td></tr>';
    $html .= '<tr><th>Catégorie</th><td>' . e(ucfirst((string) $livre['categorie'])) . '</td></tr>';
    $html .= '<tr><th>Prix</th><td>' . e(formaterPrix((int) $livre['prix'])) . '</td></tr>';
    $html .= '<tr><th>Disponibilité</th><td><span class="badge ' . $classe . '">' . $etat . '</span></td></tr>';
    $html .= '</table>';
    $html .= '</article>';

    return $html;
}

/**
 * Retourne uniquement les livres d'une catégorie donnée.
 */
function filtrerParCategorie(array $livres, string $categorie): array
{
    $resultat = [];

    foreach ($livres as $livre) {
        // strcasecmp compare sans tenir compte des majuscules/minuscules
        if (strcasecmp((string) $livre['categorie'], $categorie) === 0) {
            $resultat[] = $livre;
        }
    }

    return $resultat;
}

/**
 * Cherche un livre par son identifiant.
 * Retourne le livre (tableau) ou null s'il n'existe pas.
 */
function trouverLivreParId(array $livres, int $id): ?array
{
    foreach ($livres as $livre) {
        if ((int) $livre['id'] === $id) {
            return $livre;
        }
    }

    return null;
}

/**
 * Compte les livres dont la clé "disponible" vaut true.
 */
function compterLivresDisponibles(array $livres): int
{
    $total = 0;

    foreach ($livres as $livre) {
        if ($livre['disponible']) {
            $total++;
        }
    }

    return $total;
}

/**
 * Retourne la liste (sans doublon, triée) des catégories présentes.
 */
function listerCategories(array $livres): array
{
    $categories = [];

    foreach ($livres as $livre) {
        $categories[] = strtolower((string) $livre['categorie']);
    }

    $categories = array_unique($categories);
    sort($categories);

    return $categories;
}

/**
 * Retourne la date du jour en français, ex : "dimanche 22 novembre 2026".
 */
function dateDuJour(): string
{
    $jours = ['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
    $mois  = [
        1 => 'janvier', 'février', 'mars', 'avril', 'mai', 'juin',
        'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre',
    ];

    $jourSemaine = $jours[(int) date('w')];
    $jour        = date('j');
    $nomMois     = $mois[(int) date('n')];
    $annee       = date('Y');

    return $jourSemaine . ' ' . $jour . ' ' . $nomMois . ' ' . $annee;
}

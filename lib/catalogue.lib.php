<?php

/**** Librairie de code du catalogue de produits TeeTIM */

/**
 * Obtient les thèmes et les produits dans une langue et catégorie donnée.
 * @param string $categorie Catégorie des produits (e.g: teeshirts, hoodies, etc)
 * @param string $codeLangue Code ISO-639-1 de la langue.
 * @return array Tableau contenant les 2 structures contenant les thèmes et les produits de cette catégorie.
 */
function obtenirCatalogue($categorie, $codeLangue)
{
    // Intégrer le fichier JSON contenant le catalogue
    $catalogue = json_decode(file_get_contents("data/$categorie.json"));

    // Obtenir les thèmes et les produits de ce catalogue
    $themes = [];
    $produits = [];
    // "Boucler" à travers le catalogue pour remplir ces deux tableaux
    // print_r($catalogue);
    foreach ($catalogue as $codeTheme => $detailTheme) {
        // Ramasser l'information sur les thèmes
        $themes[$codeTheme] = $detailTheme->theme->$codeLangue;
        // Ramasser l'information sur les produits
        // Il faut joindre tous les petits tableaux des produits 
        $produits = array_merge($produits, $detailTheme->produits);
    }

    return [$themes, $produits];
}

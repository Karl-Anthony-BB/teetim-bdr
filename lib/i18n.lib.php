<?php

/**
 * Obtient la collection des langues disponible
 * 
 * @return array Tableau des codes de langues
 */
function obtenirLanguesDisponibles()
{
    $languesDispo = [];
    $contenuI18n = scandir('i18n');
    for ($i = 0; $i < count($contenuI18n); $i++) {
        $fichier = $contenuI18n[$i];
        if ($fichier != '.' && $fichier != '..') {
            $languesDispo[] = substr($fichier, 0, 2);
        }
    }
    return $languesDispo;
}

/**
 * Détermine la langue active du site.
 * @param array $languesPermises Tableau des codes de langues disponibles.
 * @return string $langue Code ISO-639-1 de la langue active.
 */
function determinerLangue($languesPermises)
{
    // 1. Langue par défaut
    $langue = 'fr';

    // 2. Langue mémorisée dans un témoin HTTP
    if (isset($_COOKIE['choixLangue']) && in_array($_COOKIE['choixLangue'], $languesPermises)) {
        $langue = $_COOKIE['choixLangue'];
    }

    // 3. Langue spécifiée explicitement
    if (isset($_GET['lan']) &&  in_array($_GET['lan'], $languesPermises)) {
        $langue = $_GET['lan'];
        setcookie('choixLangue', $langue, time() + 30 * 24 * 3600);
    }

    return $langue;
}

/**
 * Obtient les textes statiques de la page spécifiée à partir du fichier JSON dans la langue spécifiée par son code.
 * @param string $codeLangue Code ISO-639-1 de la langue d'affichage.
 * @param string $nomPage Nom de la page requise.
 * @return array Tableau contenant trois raccourcis pour les textes de l'entête, du pied de page, et du contenu de la page spécifique 
 * (sous formes d'objets PHP)
 */
function obtenirTextesStatiques($codeLangue, $nomPage)
{
    $textesJSON = file_get_contents("i18n/$codeLangue.json");
    $textes = json_decode($textesJSON);
    // Variables raccourcis pour les parties communes
    $_ent = $textes->entete;
    $_pp = $textes->pp;
    // Variable raccourci pour toutes les pages spécifiques
    $_ = @$textes->$nomPage;
    // Déterminer la direction d'écriture
    return [$_ent, $_pp, $_];
}

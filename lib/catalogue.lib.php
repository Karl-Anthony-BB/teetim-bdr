<?php

/**** Librairie de code du Catalogue de produits TeeTIM */

/**
 * Obtient le tableau des thèmes.
 * @param PDO $cnx Objet de connexion PDO.
 * @return object[] Tableau des thèmes (chaque thème est un objet PHP ayant les props id et nom)
 */
function obtenirThemes($cnx) {
  return lire($cnx, "SELECT * FROM theme");
}

function obtenirProduits($cnx, $filtre, $tri) {
  // On filtre uniquement si on a un nombre entier dans $filtre
  $clauseWhere = ($filtre != 'tous') ? " WHERE thm_id=? " : "";
  // On vérifie que le tri est acceptable (whitelisting)
  $trisAcceptables = ['prix DESC', 'prix ASC', 'nom DESC', 'nom ASC', 'ventes DESC', 'dac DESC']; 
  $tri = (in_array($tri, $trisAcceptables)) ? $tri : 'RAND()';
  $params = ($filtre!='tous') ? [$filtre] : [];
  return lire($cnx, "SELECT * FROM produit $clauseWhere ORDER BY $tri", $params);
}
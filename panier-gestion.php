<?php
// Gérer toute l'interactivité du  panier
$action = $_GET['action'] ?? false;

include('lib/sql.lib.php');
include('lib/panier.lib.php');

$cnx = connexion();
$idPanier = validerPanierSession($cnx);

switch ($action) {
    case 'ajouter':
        $pid = $_GET['pid'] ?? false;
        if ($pid) {
            ajouterArticle($cnx, $idPanier, $pid);
        }
        break;
    case 'modifier':
        break;
    case 'supprimer':
        break;
    default:
        break;
}

// Retourner l'utilisateur vers la page panier.php
header("Location: panier.php");
?>
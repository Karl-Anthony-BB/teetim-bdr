<?php
    function validerPanierSession($cnx) {
        if (!isset($_SESSION['idPanier'])) {
            $idPanier = 0;
            if (isset($_COOKIE['teetim-panier'])) {
                $numeroPanier = $_COOKIE['teetim-panier'];
                $idPanier = obtenirIdPanier($cnx, $numeroPanier);
            }

            // Génère un numero aleatoire
            if ($idPanier === 0)
            {
                $numeroPanier = uniqid("teetim", true);
                // Sauvegarder en cookie
                setcookie("teetim-panier", $numeroPanier, time() + 365*24*3600); // Expire dans un an exactement
                // Et sur la BD (Insérer dans un enregistrement
                creer($cnx, "INSERT INTO panier VALUES (NULL, ?, NOW())", [$numeroPanier]); // numeroPanier rempli le ? sinon risque d'injection sql
            }
            $_SESSION['idPanier'] = $idPanier;
        }
        return $_SESSION['idPanier'];
    }

    function obtenirIdPanier($cnx, $code) {
        $res = lire($cnx, "SELECT id FROM panier WHERE code = ?", [$code]);
        if (count($res) > 0) {
            return $res[0]->id;
        }
        return 0;
    }
    function ajouterArticle($cnx, $idPanier, $idProduit) {
        creer($cnx, "INSERT INTO panier_article VALUES (NULL, ?, 1, ?)", [$idProduit, $idPanier]);
    }
    function obtenirArticle() {}
    function modifierQuantiterArticle() {}
    function retirerArticle() {}
?>
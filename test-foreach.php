<?php
// Tableau Simple
$fruits = [
    "Pamplemousse",
    "Grenade",
    "Kiwi"
];

foreach ($fruits as $unFruit) {
    echo "<p>$unFruit</p>";
}

// Tableau associatif
$groupe = [
    "e2572269" => "Karl",
    "e2957214" => "Raiden",
    "e7291038" => "Vanessa"
];

foreach ($groupe as $noDossier => $nomPersonne) {
    echo "<p>$nomPersonne (<i>$noDossier</i>)</p>";
}

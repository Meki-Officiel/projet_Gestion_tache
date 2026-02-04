<?php
function lireTaches() {
    $file = "../data/taches.json";
    if (!file_exists($file)) return [];
    return json_decode(file_get_contents($file), true);
}

function enregistrerTaches($taches) {
    file_put_contents("../data/taches.json", json_encode($taches, JSON_PRETTY_PRINT));
}

function tacheEnRetard($tache) {
    return $tache['statut'] != 'terminee' && $tache['date_limite'] < date('Y-m-d');
}
?>

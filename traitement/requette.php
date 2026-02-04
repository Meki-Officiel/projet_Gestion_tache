<?php

// Chemin du fichier JSON
define('FICHIER_TACHES', __DIR__ . '/../data/taches.json');

/**
 * Récupérer toutes les tâches
 */
function getTaches() {
    if (!file_exists(FICHIER_TACHES)) {
        return [];
    }
    
    $contenu = file_get_contents(FICHIER_TACHES);
    $taches = json_decode($contenu, true);
    
    return $taches ?? [];
}

/**
 * Sauvegarder les tâches dans le fichier JSON
 */
function sauvegarderTaches($taches) {
    $json = json_encode($taches, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return file_put_contents(FICHIER_TACHES, $json);
}

/**
 * Récupérer une tâche par son ID
 */
function getTacheParId($id) {
    $taches = getTaches();
    
    foreach ($taches as $tache) {
        if ($tache['id'] == $id) {
            return $tache;
        }
    }
    
    return null;
}

/**
 * Ajouter une nouvelle tâche
 */
function ajouterTache($titre, $description, $priorite, $date_limite, $responsable) {
    $taches = getTaches();
    
    // Générer un nouvel ID
    $nouveauId = 1;
    if (!empty($taches)) {
        $ids = array_column($taches, 'id');
        $nouveauId = max($ids) + 1;
    }
    
    // Créer la nouvelle tâche
    $nouvelleTache = [
        'id' => $nouveauId,
        'titre' => $titre,
        'description' => $description,
        'priorite' => $priorite,
        'statut' => 'à faire', // Statut initial obligatoire
        'date_creation' => date('Y-m-d'), // Date générée automatiquement
        'date_limite' => $date_limite,
        'responsable' => $responsable
    ];
    
    // Ajouter au tableau
    $taches[] = $nouvelleTache;
    
    // Sauvegarder
    return sauvegarderTaches($taches);
}

/**
 * Modifier une tâche existante
 */
function modifierTache($id, $titre, $description, $priorite, $statut, $date_limite, $responsable) {
    $taches = getTaches();
    
    foreach ($taches as $index => $tache) {
        if ($tache['id'] == $id) {
            $taches[$index]['titre'] = $titre;
            $taches[$index]['description'] = $description;
            $taches[$index]['priorite'] = $priorite;
            $taches[$index]['statut'] = $statut;
            $taches[$index]['date_limite'] = $date_limite;
            $taches[$index]['responsable'] = $responsable;
            
            return sauvegarderTaches($taches);
        }
    }
    
    return false;
}

/**
 * Supprimer une tâche
 */
function supprimerTache($id) {
    $taches = getTaches();
    
    foreach ($taches as $index => $tache) {
        if ($tache['id'] == $id) {
            unset($taches[$index]);
            // Réindexer le tableau
            $taches = array_values($taches);
            return sauvegarderTaches($taches);
        }
    }
    
    return false;
}

/**
 * Changer le statut d'une tâche
 */
function changerStatut($id, $nouveauStatut) {
    $taches = getTaches();
    
    foreach ($taches as $index => $tache) {
        if ($tache['id'] == $id) {
            $taches[$index]['statut'] = $nouveauStatut;
            return sauvegarderTaches($taches);
        }
    }
    
    return false;
}

/**
 * Vérifier si une tâche est en retard
 */
function estEnRetard($tache) {
    // Une tâche est en retard si :
    // 1. Elle n'est PAS terminée
    // 2. Sa date limite est dépassée
    
    if ($tache['statut'] === 'terminée') {
        return false;
    }
    
    $dateAujourdhui = new DateTime();
    $dateLimite = new DateTime($tache['date_limite']);
    
    return $dateLimite < $dateAujourdhui;
}

/**
 * Filtrer les tâches selon critères
 */
function filtrerTaches($taches, $recherche = '', $statut = '', $priorite = '', $retard = false) {
    $resultat = $taches;
    
    // Filtre par recherche (titre ou description)
    if (!empty($recherche)) {
        $resultat = array_filter($resultat, function($tache) use ($recherche) {
            $recherche = strtolower($recherche);
            return strpos(strtolower($tache['titre']), $recherche) !== false ||
                   strpos(strtolower($tache['description']), $recherche) !== false;
        });
    }
    
    // Filtre par statut
    if (!empty($statut)) {
        $resultat = array_filter($resultat, function($tache) use ($statut) {
            return $tache['statut'] === $statut;
        });
    }
    
    // Filtre par priorité
    if (!empty($priorite)) {
        $resultat = array_filter($resultat, function($tache) use ($priorite) {
            return $tache['priorite'] === $priorite;
        });
    }
    
    // Filtre par retard
    if ($retard) {
        $resultat = array_filter($resultat, 'estEnRetard');
    }
    
    return array_values($resultat);
}

/**
 * Trier les tâches intelligemment
 */
function trierTaches($taches) {
    usort($taches, function($a, $b) {
        // 1. Tâches en retard en premier
        $aEnRetard = estEnRetard($a);
        $bEnRetard = estEnRetard($b);
        if ($aEnRetard != $bEnRetard) {
            return $bEnRetard - $aEnRetard;
        }
        
        // 2. Puis par priorité (haute > moyenne > basse)
        $priorites = ['haute' => 3, 'moyenne' => 2, 'basse' => 1];
        $diffPriorite = $priorites[$b['priorite']] - $priorites[$a['priorite']];
        if ($diffPriorite != 0) {
            return $diffPriorite;
        }
        
        // 3. Enfin par date limite (plus proche en premier)
        return strtotime($a['date_limite']) - strtotime($b['date_limite']);
    });
    
    return $taches;
}

/**
 * Calculer les statistiques
 */
function getStatistiques($taches) {
    $stats = [
        'total' => count($taches),
        'a_faire' => 0,
        'en_cours' => 0,
        'terminees' => 0,
        'en_retard' => 0,
        'haute_priorite' => 0,
        'moyenne_priorite' => 0,
        'basse_priorite' => 0,
        'pourcentage_terminees' => 0
    ];
    
    foreach ($taches as $tache) {
        // Compter par statut
        switch ($tache['statut']) {
            case 'à faire':
                $stats['a_faire']++;
                break;
            case 'en cours':
                $stats['en_cours']++;
                break;
            case 'terminée':
                $stats['terminees']++;
                break;
        }
        
        // Compter par priorité
        switch ($tache['priorite']) {
            case 'haute':
                $stats['haute_priorite']++;
                break;
            case 'moyenne':
                $stats['moyenne_priorite']++;
                break;
            case 'basse':
                $stats['basse_priorite']++;
                break;
        }
        
        // Compter les retards
        if (estEnRetard($tache)) {
            $stats['en_retard']++;
        }
    }
    
    // Calculer le pourcentage de tâches terminées
    if ($stats['total'] > 0) {
        $stats['pourcentage_terminees'] = round(
            ($stats['terminees'] / $stats['total']) * 100, 
            1
        );
    }
    
    return $stats;
}

// Pour compatibilité avec l'ancien code
function getusers() {
    return [
        ['nom' => 'Aicha J. Diagne'],
        ['nom' => 'Moussa Ba'],
        ['nom' => 'Fatou Sall'],
        ['nom' => 'Amadou Ndiaye'],
        ['nom' => 'Khady Sarr']
    ];
}

?>

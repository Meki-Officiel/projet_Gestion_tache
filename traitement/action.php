<?php
require_once __DIR__ . '/requette.php';

// Redirection avec message
function redirigerAvecMessage($message, $type = 'success') {
    header("Location: ../index.php?page=indextache&{$type}=" . urlencode($message));
    exit();
}

// AJOUTER UNE TÂCHE
if (isset($_POST['action']) && $_POST['action'] === 'ajouter') {
    $titre = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $priorite = $_POST['priorite'] ?? 'moyenne';
    $date_limite = $_POST['date_limite'] ?? '';
    $responsable = trim($_POST['responsable'] ?? '');
    
    // Validation
    if (empty($titre) || empty($date_limite) || empty($responsable)) {
        redirigerAvecMessage('Veuillez remplir tous les champs obligatoires', 'error');
    }
    
    // Ajouter la tâche
    if (ajouterTache($titre, $description, $priorite, $date_limite, $responsable)) {
        redirigerAvecMessage('Tâche ajoutée avec succès !');
    } else {
        redirigerAvecMessage('Erreur lors de l\'ajout de la tâche', 'error');
    }
}

// MODIFIER UNE TÂCHE
if (isset($_POST['action']) && $_POST['action'] === 'modifier') {
    $id = $_POST['id'] ?? 0;
    $titre = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $priorite = $_POST['priorite'] ?? 'moyenne';
    $statut = $_POST['statut'] ?? 'à faire';
    $date_limite = $_POST['date_limite'] ?? '';
    $responsable = trim($_POST['responsable'] ?? '');
    
    // Validation
    if (empty($titre) || empty($date_limite) || empty($responsable)) {
        redirigerAvecMessage('Veuillez remplir tous les champs obligatoires', 'error');
    }
    
    // Modifier la tâche
    if (modifierTache($id, $titre, $description, $priorite, $statut, $date_limite, $responsable)) {
        redirigerAvecMessage('Tâche modifiée avec succès !');
    } else {
        redirigerAvecMessage('Erreur lors de la modification de la tâche', 'error');
    }
}

// SUPPRIMER UNE TÂCHE
if (isset($_GET['supprimer'])) {
    $id = $_GET['supprimer'];
    
    if (supprimerTache($id)) {
        redirigerAvecMessage('Tâche supprimée avec succès !');
    } else {
        redirigerAvecMessage('Erreur lors de la suppression de la tâche', 'error');
    }
}

// CHANGER LE STATUT D'UNE TÂCHE
if (isset($_GET['changer_statut']) && isset($_GET['nouveau_statut'])) {
    $id = $_GET['changer_statut'];
    $nouveauStatut = $_GET['nouveau_statut'];
    
    // Vérifier que le statut est valide
    $statutsValides = ['à faire', 'en cours', 'terminée'];
    if (!in_array($nouveauStatut, $statutsValides)) {
        redirigerAvecMessage('Statut invalide', 'error');
    }
    
    if (changerStatut($id, $nouveauStatut)) {
        redirigerAvecMessage('Statut modifié avec succès !');
    } else {
        redirigerAvecMessage('Erreur lors du changement de statut', 'error');
    }
}

// Si aucune action n'est reconnue
redirigerAvecMessage('Action non reconnue', 'error');
?>

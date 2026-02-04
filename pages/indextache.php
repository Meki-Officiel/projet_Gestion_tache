<?php
// Récupérer les tâches
$taches = getTaches();

// Récupération des paramètres de filtrage
$recherche = $_GET['recherche'] ?? '';
$filtreStatut = $_GET['statut'] ?? '';
$filtrePriorite = $_GET['priorite'] ?? '';
$filtreRetard = isset($_GET['retard']) ? true : false;

// Appliquer les filtres
$taches = filtrerTaches($taches, $recherche, $filtreStatut, $filtrePriorite, $filtreRetard);

// Trier les tâches
$taches = trierTaches($taches);

// Vérifier si on doit modifier une tâche
$tache_a_modifier = null;
if (isset($_GET['modifier'])) {
    $tache_a_modifier = getTacheParId($_GET['modifier']);
}
?>

<div class="container-fluid">
    <h1 class="text-center mb-4"> Gestion des Tâches</h1>

    <!-- Messages de succès/erreur -->
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong> Succès !</strong> <?= htmlspecialchars($_GET['success']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong> Erreur !</strong> <?= htmlspecialchars($_GET['error']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- FORMULAIRE AJOUT / MODIFICATION -->
    <div class="card mb-4 shadow">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <?= $tache_a_modifier ? "✏️ Modifier une tâche" : "➕ Ajouter une nouvelle tâche" ?>
            </h5>
        </div>

        <div class="card-body">
            <form method="POST" action="traitement/action.php">
                <input type="hidden" name="action" value="<?= $tache_a_modifier ? 'modifier' : 'ajouter' ?>">
                
                <?php if ($tache_a_modifier): ?>
                    <input type="hidden" name="id" value="<?= $tache_a_modifier['id'] ?>">
                <?php endif; ?>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Titre <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="titre" required
                            value="<?= htmlspecialchars($tache_a_modifier['titre'] ?? '') ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Responsable <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="responsable" required
                            placeholder="Nom et Prénom"
                            value="<?= htmlspecialchars($tache_a_modifier['responsable'] ?? '') ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="description" rows="3"><?= htmlspecialchars($tache_a_modifier['description'] ?? '') ?></textarea>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Priorité <span class="text-danger">*</span></label>
                        <select class="form-select" name="priorite" required>
                            <option value="basse" <?= (isset($tache_a_modifier) && $tache_a_modifier['priorite'] == 'basse') ? 'selected' : '' ?>>
                                🟢 Basse
                            </option>
                            <option value="moyenne" <?= (isset($tache_a_modifier) && $tache_a_modifier['priorite'] == 'moyenne') ? 'selected' : '' ?>>
                                🟡 Moyenne
                            </option>
                            <option value="haute" <?= (isset($tache_a_modifier) && $tache_a_modifier['priorite'] == 'haute') ? 'selected' : '' ?>>
                                🔴 Haute
                            </option>
                        </select>
                    </div>

                    <?php if ($tache_a_modifier): ?>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Statut <span class="text-danger">*</span></label>
                            <select class="form-select" name="statut" required>
                                <option value="à faire" <?= $tache_a_modifier['statut'] == 'à faire' ? 'selected' : '' ?>>
                                    📝 À faire
                                </option>
                                <option value="en cours" <?= $tache_a_modifier['statut'] == 'en cours' ? 'selected' : '' ?>>
                                    ⚡ En cours
                                </option>
                                <option value="terminée" <?= $tache_a_modifier['statut'] == 'terminée' ? 'selected' : '' ?>>
                                     Terminée
                                </option>
                            </select>
                        </div>
                    <?php else: ?>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Statut initial</label>
                            <input type="text" class="form-control" value="📝 À faire" disabled>
                            <small class="text-muted">Le statut initial est automatiquement "À faire"</small>
                        </div>
                    <?php endif; ?>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Date limite <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="date_limite" required
                            value="<?= $tache_a_modifier['date_limite'] ?? '' ?>">
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        <?= $tache_a_modifier ? " Enregistrer les modifications" : "➕ Ajouter la tâche" ?>
                    </button>

                    <?php if ($tache_a_modifier): ?>
                        <a href="?page=indextache" class="btn btn-secondary">❌ Annuler</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- RECHERCHE ET FILTRAGE -->
    <div class="card mb-4 shadow">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <input type="hidden" name="page" value="indextache">
                
                <div class="col-md-4">
                    <label class="form-label">🔍 Rechercher</label>
                    <input type="text" class="form-control" name="recherche" 
                           placeholder="Rechercher par titre ou description..."
                           value="<?= htmlspecialchars($recherche) ?>">
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Statut</label>
                    <select class="form-select" name="statut">
                        <option value="">Tous les statuts</option>
                        <option value="à faire" <?= $filtreStatut == 'à faire' ? 'selected' : '' ?>>📝 À faire</option>
                        <option value="en cours" <?= $filtreStatut == 'en cours' ? 'selected' : '' ?>>⚡ En cours</option>
                        <option value="terminée" <?= $filtreStatut == 'terminée' ? 'selected' : '' ?>>✅ Terminée</option>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Priorité</label>
                    <select class="form-select" name="priorite">
                        <option value="">Toutes les priorités</option>
                        <option value="haute" <?= $filtrePriorite == 'haute' ? 'selected' : '' ?>>🔴 Haute</option>
                        <option value="moyenne" <?= $filtrePriorite == 'moyenne' ? 'selected' : '' ?>>🟡 Moyenne</option>
                        <option value="basse" <?= $filtrePriorite == 'basse' ? 'selected' : '' ?>>🟢 Basse</option>
                    </select>
                </div>
                
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Filtrer</button>
                </div>

                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="retard" value="1" 
                               id="filtreRetard" <?= $filtreRetard ? 'checked' : '' ?>>
                        <label class="form-check-label" for="filtreRetard">
                            ⏰ Afficher uniquement les tâches en retard
                        </label>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- LISTE DES TÂCHES -->
    <h2 class="mb-3">📑 Liste des tâches (<?= count($taches) ?>)</h2>

    <?php if (empty($taches)): ?>
        <div class="alert alert-info text-center">
            <h4>Aucune tâche trouvée</h4>
            <p>Ajoutez une nouvelle tâche pour commencer !</p>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($taches as $tache): ?>
                <?php
                // Déterminer les classes CSS selon priorité et statut
                $prioriteClass = [
                    'haute' => 'danger',
                    'moyenne' => 'warning',
                    'basse' => 'success'
                ];
                
                $prioriteIcon = [
                    'haute' => '🔴',
                    'moyenne' => '🟡',
                    'basse' => '🟢'
                ];
                
                $statutClass = [
                    'à faire' => 'secondary',
                    'en cours' => 'info',
                    'terminée' => 'success'
                ];
                
                $statutIcon = [
                    'à faire' => '📝',
                    'en cours' => '⚡',
                    'terminée' => '✅'
                ];
                
                $enRetard = estEnRetard($tache);
                ?>
                
                <div class="col-md-4 mb-3">
                    <div class="card h-100 shadow-sm <?= $enRetard ? 'border-danger' : '' ?>">
                        <div class="card-body">
                            <h5 class="card-title">
                                <?= htmlspecialchars($tache['titre']) ?>
                            </h5>

                            <p class="card-text text-muted">
                                <?= htmlspecialchars($tache['description']) ?>
                            </p>

                            <?php if ($enRetard): ?>
                                <div class="alert alert-danger p-2 mb-2">
                                    <small>
                                        <strong>⏰ EN RETARD !</strong><br>
                                        Date limite dépassée : <?= date('d/m/Y', strtotime($tache['date_limite'])) ?>
                                    </small>
                                </div>
                            <?php endif; ?>

                            <div class="mb-2">
                                <span class="badge bg-<?= $prioriteClass[$tache['priorite']] ?>">
                                    <?= $prioriteIcon[$tache['priorite']] ?> <?= strtoupper($tache['priorite']) ?>
                                </span>
                                
                                <span class="badge bg-<?= $statutClass[$tache['statut']] ?>">
                                    <?= $statutIcon[$tache['statut']] ?> <?= strtoupper($tache['statut']) ?>
                                </span>
                            </div>

                            <hr>

                            <small class="text-muted d-block mb-2">
                                👤 <strong><?= htmlspecialchars($tache['responsable']) ?></strong>
                            </small>

                            <small class="text-muted d-block mb-2">
                                📅 Date limite : <strong><?= date('d/m/Y', strtotime($tache['date_limite'])) ?></strong>
                            </small>

                            <hr>

                            <!-- Changement rapide de statut -->
                            <?php if ($tache['statut'] === 'à faire'): ?>
                                <a href="traitement/action.php?changer_statut=<?= $tache['id'] ?>&nouveau_statut=en cours" 
                                   class="btn btn-sm btn-info mb-2 w-100">
                                    ⚡ Passer en cours
                                </a>
                            <?php elseif ($tache['statut'] === 'en cours'): ?>
                                <a href="traitement/action.php?changer_statut=<?= $tache['id'] ?>&nouveau_statut=terminée" 
                                   class="btn btn-sm btn-success mb-2 w-100">
                                    ✅ Terminer
                                </a>
                            <?php endif; ?>

                            <!-- Boutons Modifier et Supprimer -->
                            <div class="d-flex gap-2">
                                <?php if ($tache['statut'] !== 'terminée'): ?>
                                    <a href="?page=indextache&modifier=<?= $tache['id'] ?>" 
                                       class="btn btn-sm btn-primary flex-fill">
                                        ✏️ Modifier
                                    </a>
                                <?php endif; ?>

                                <a href="traitement/action.php?supprimer=<?= $tache['id'] ?>"
                                   class="btn btn-sm btn-danger flex-fill"
                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette tâche ?');">
                                    🗑️ Supprimer
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

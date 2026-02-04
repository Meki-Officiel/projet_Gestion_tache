<?php
// Récupérer toutes les tâches et calculer les statistiques
$taches = getTaches();
$stats = getStatistiques($taches);
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"> Tableau de Bord</h1>

    <!-- Barre de progression globale -->
    <div class="card mb-4 shadow">
        <div class="card-body">
            <h5 class="card-title">Progression globale</h5>
            <div class="progress" style="height: 30px;">
                <div class="progress-bar bg-success progress-bar-striped progress-bar-animated" 
                     role="progressbar"
                     style="width: <?= $stats['pourcentage_terminees'] ?>%"
                     aria-valuenow="<?= $stats['pourcentage_terminees'] ?>" 
                     aria-valuemin="0" 
                     aria-valuemax="100">
                    <strong>
                        <?= $stats['terminees'] ?>/<?= $stats['total'] ?> terminées 
                        (<?= $stats['pourcentage_terminees'] ?>%)
                    </strong>
                </div>
            </div>
        </div>
    </div>

    <!-- Cartes de statistiques principales -->
    <div class="row">
        <!-- Total des tâches -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card bg-primary text-white shadow h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-uppercase mb-1">
                                 Total des tâches
                            </div>
                            <div class="h2 mb-0 font-weight-bold">
                                <?= $stats['total'] ?>
                            </div>
                        </div>
                        <div>
                            <i class="fas fa-clipboard-list fa-3x opacity-50"></i>
                        </div>
                    </div>
                    <hr class="my-2 bg-white">
                    <a href="?page=indextache" class="text-white small">
                        Voir les détails →
                    </a>
                </div>
            </div>
        </div>

        <!-- Tâches à faire -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card bg-secondary text-white shadow h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-uppercase mb-1">
                                 Tâches à faire
                            </div>
                            <div class="h2 mb-0 font-weight-bold">
                                <?= $stats['a_faire'] ?>
                            </div>
                        </div>
                        <div>
                            <i class="fas fa-tasks fa-3x opacity-50"></i>
                        </div>
                    </div>
                    <hr class="my-2 bg-white">
                    <a href="?page=indextache&statut=à faire" class="text-white small">
                        Voir les détails →
                    </a>
                </div>
            </div>
        </div>

        <!-- Tâches en cours -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card bg-info text-white shadow h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-uppercase mb-1">
                                 Tâches en cours
                            </div>
                            <div class="h2 mb-0 font-weight-bold">
                                <?= $stats['en_cours'] ?>
                            </div>
                        </div>
                        <div>
                            <i class="fas fa-spinner fa-3x opacity-50"></i>
                        </div>
                    </div>
                    <hr class="my-2 bg-white">
                    <a href="?page=indextache&statut=en cours" class="text-white small">
                        Voir les détails →
                    </a>
                </div>
            </div>
        </div>

        <!-- Tâches terminées -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card bg-success text-white shadow h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-uppercase mb-1">
                                 Tâches terminées
                            </div>
                            <div class="h2 mb-0 font-weight-bold">
                                <?= $stats['terminees'] ?>
                            </div>
                            <small>(<?= $stats['pourcentage_terminees'] ?>%)</small>
                        </div>
                        <div>
                            <i class="fas fa-check-circle fa-3x opacity-50"></i>
                        </div>
                    </div>
                    <hr class="my-2 bg-white">
                    <a href="?page=indextache&statut=terminée" class="text-white small">
                        Voir les détails →
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Tâches en retard -->
    <div class="row">
        <div class="col-xl-12 mb-4">
            <div class="card bg-danger text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-uppercase mb-1">
                                 Tâches en retard
                            </div>
                            <div class="h2 mb-0 font-weight-bold">
                                <?= $stats['en_retard'] ?>
                            </div>
                            <?php if ($stats['en_retard'] > 0): ?>
                                <small class="mt-2"> Attention ! Des tâches nécessitent une action urgente</small>
                            <?php else: ?>
                                <small class="mt-2"> Excellent ! Aucune tâche en retard</small>
                            <?php endif; ?>
                        </div>
                        <div>
                            <i class="fas fa-exclamation-triangle fa-3x opacity-50"></i>
                        </div>
                    </div>
                    <hr class="my-2 bg-white">
                    <a href="?page=indextache&retard=1" class="text-white small">
                        Voir les détails →
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Répartition par priorité -->
    <div class="row mt-4">
        <div class="col-12">
            <h3 class="mb-3"> Répartition par priorité</h3>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card border-danger shadow h-100">
                <div class="card-body text-center">
                    <div class="text-danger mb-3">
                        <i class="fas fa-exclamation-circle fa-4x"></i>
                    </div>
                    <h5 class="card-title">🔴 Priorité Haute</h5>
                    <div class="display-4 text-danger font-weight-bold">
                        <?= $stats['haute_priorite'] ?>
                    </div>
                    <p class="text-muted mt-2">
                        Tâches urgentes et importantes
                    </p>
                    <a href="?page=indextache&priorite=haute" class="btn btn-outline-danger btn-sm">
                        Voir les tâches
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card border-warning shadow h-100">
                <div class="card-body text-center">
                    <div class="text-warning mb-3">
                        <i class="fas fa-exclamation fa-4x"></i>
                    </div>
                    <h5 class="card-title">🟡 Priorité Moyenne</h5>
                    <div class="display-4 text-warning font-weight-bold">
                        <?= $stats['moyenne_priorite'] ?>
                    </div>
                    <p class="text-muted mt-2">
                        Tâches importantes mais non urgentes
                    </p>
                    <a href="?page=indextache&priorite=moyenne" class="btn btn-outline-warning btn-sm">
                        Voir les tâches
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card border-success shadow h-100">
                <div class="card-body text-center">
                    <div class="text-success mb-3">
                        <i class="fas fa-info-circle fa-4x"></i>
                    </div>
                    <h5 class="card-title">🟢 Priorité Basse</h5>
                    <div class="display-4 text-success font-weight-bold">
                        <?= $stats['basse_priorite'] ?>
                    </div>
                    <p class="text-muted mt-2">
                        Tâches qui peuvent attendre
                    </p>
                    <a href="?page=indextache&priorite=basse" class="btn btn-outline-success btn-sm">
                        Voir les tâches
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Graphique de répartition par statut -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header">
                    <h5 class="mb-0"> Répartition par statut</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <i class="fas fa-circle text-secondary fa-2x"></i>
                            </div>
                            <h6 class="text-secondary">À faire</h6>
                            <div class="h4 font-weight-bold">
                                <?= $stats['a_faire'] ?>
                            </div>
                            <?php if ($stats['total'] > 0): ?>
                                <small class="text-muted">
                                    <?= round(($stats['a_faire'] / $stats['total']) * 100, 1) ?>%
                                </small>
                            <?php endif; ?>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <i class="fas fa-circle text-info fa-2x"></i>
                            </div>
                            <h6 class="text-info">En cours</h6>
                            <div class="h4 font-weight-bold">
                                <?= $stats['en_cours'] ?>
                            </div>
                            <?php if ($stats['total'] > 0): ?>
                                <small class="text-muted">
                                    <?= round(($stats['en_cours'] / $stats['total']) * 100, 1) ?>%
                                </small>
                            <?php endif; ?>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <i class="fas fa-circle text-success fa-2x"></i>
                            </div>
                            <h6 class="text-success">Terminées</h6>
                            <div class="h4 font-weight-bold">
                                <?= $stats['terminees'] ?>
                            </div>
                            <small class="text-muted">
                                <?= $stats['pourcentage_terminees'] ?>%
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Résumé rapide -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-light">
                    <h5 class="mb-0"> Résumé</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                             <strong><?= $stats['terminees'] ?></strong> tâche(s) terminée(s) 
                            sur <strong><?= $stats['total'] ?></strong> au total
                        </li>
                        <li class="mb-2">
                             <strong><?= $stats['en_cours'] ?></strong> tâche(s) actuellement en cours
                        </li>
                        <li class="mb-2">
                             <strong><?= $stats['a_faire'] ?></strong> tâche(s) à démarrer
                        </li>
                        <?php if ($stats['en_retard'] > 0): ?>
                            <li class="mb-2 text-danger">
                                 <strong><?= $stats['en_retard'] ?></strong> tâche(s) en retard - 
                                <a href="?page=indextache&retard=1">Action requise</a>
                            </li>
                        <?php endif; ?>
                        <li class="mb-2">
                            🔴 <strong><?= $stats['haute_priorite'] ?></strong> tâche(s) de priorité haute
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Récupérer toutes les tâches et calculer les statistiques
$taches = getTaches();
$stats = getStatistiques($taches);
?>

<div class="container-fluid px-4">
    <!-- En-tête du Dashboard -->
    <h1 class="mt-4">Dashboard</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Dashboard</li>
    </ol>

    <!-- Cartes statistiques colorées -->
    <div class="row">
        <!-- Carte Bleue - Total des tâches -->
        <div class="col-xl-3 col-md-6">
            <div class="card bg-primary text-white mb-4" style="border-radius: 10px;">
                <div class="card-body">
                    <h5 class="card-title">Total des Tâches</h5>
                    <div class="display-4 fw-bold"><?= $stats['total'] ?></div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between bg-transparent border-0">
                    <a class="small text-white stretched-link text-decoration-none" href="?page=indextache">Voir Détails</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>

        <!-- Carte Jaune - Tâches en retard -->
        <div class="col-xl-3 col-md-6">
            <div class="card bg-warning text-white mb-4" style="border-radius: 10px;">
                <div class="card-body">
                    <h5 class="card-title">En Retard</h5>
                    <div class="display-4 fw-bold"><?= $stats['en_retard'] ?></div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between bg-transparent border-0">
                    <a class="small text-white stretched-link text-decoration-none" href="?page=indextache">Voir Détails</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>

        <!-- Carte Verte - Tâches terminées -->
        <div class="col-xl-3 col-md-6">
            <div class="card bg-success text-white mb-4" style="border-radius: 10px;">
                <div class="card-body">
                    <h5 class="card-title">Terminées</h5>
                    <div class="display-4 fw-bold"><?= $stats['terminees'] ?></div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between bg-transparent border-0">
                    <a class="small text-white stretched-link text-decoration-none" href="?page=indextache&statut=terminée">Voir Détails</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>

        <!-- Carte Rouge - Haute priorité -->
        <div class="col-xl-3 col-md-6">
            <div class="card bg-danger text-white mb-4" style="border-radius: 10px;">
                <div class="card-body">
                    <h5 class="card-title">Haute Priorité</h5>
                    <div class="display-4 fw-bold"><?= $stats['haute_priorite'] ?></div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between bg-transparent border-0">
                    <a class="small text-white stretched-link text-decoration-none" href="?page=indextache">Voir Détails</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Deuxième ligne de cartes avec bordure gauche -->
    <div class="row">
        <!-- À faire -->
        <div class="col-xl-3 col-md-6">
            <div class="card mb-4 border-start border-primary border-4" style="border-radius: 10px;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-primary text-uppercase mb-1 fw-bold small">
                                <i class="fas fa-clipboard-list me-2"></i>À Faire
                            </div>
                            <div class="h2 mb-0 fw-bold text-primary"><?= $stats['a_faire'] ?></div>
                        </div>
                        <div>
                            <i class="fas fa-clipboard-list fa-3x text-primary opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- En cours -->
        <div class="col-xl-3 col-md-6">
            <div class="card mb-4 border-start border-warning border-4" style="border-radius: 10px;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-warning text-uppercase mb-1 fw-bold small">
                                <i class="fas fa-spinner me-2"></i>En Cours
                            </div>
                            <div class="h2 mb-0 fw-bold text-warning"><?= $stats['en_cours'] ?></div>
                        </div>
                        <div>
                            <i class="fas fa-spinner fa-3x text-warning opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Priorité moyenne -->
        <div class="col-xl-3 col-md-6">
            <div class="card mb-4 border-start border-info border-4" style="border-radius: 10px;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-info text-uppercase mb-1 fw-bold small">
                                <i class="fas fa-flag me-2"></i>Priorité Moyenne
                            </div>
                            <div class="h2 mb-0 fw-bold text-info"><?= $stats['moyenne_priorite'] ?></div>
                        </div>
                        <div>
                            <i class="fas fa-flag fa-3x text-info opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Priorité basse -->
        <div class="col-xl-3 col-md-6">
            <div class="card mb-4 border-start border-success border-4" style="border-radius: 10px;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-success text-uppercase mb-1 fw-bold small">
                                <i class="fas fa-check-circle me-2"></i>Priorité Basse
                            </div>
                            <div class="h2 mb-0 fw-bold text-success"><?= $stats['basse_priorite'] ?></div>
                        </div>
                        <div>
                            <i class="fas fa-check-circle fa-3x text-success opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Barre de progression globale -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4 shadow border-0">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">
                            <i class="fas fa-chart-bar me-2 text-success"></i>
                            Progression Globale
                        </h5>
                        <span class="badge bg-success fs-6">
                            <?= $stats['pourcentage_terminees'] ?>% complété
                        </span>
                    </div>
                    <div class="progress" style="height: 30px; border-radius: 10px;">
                        <div class="progress-bar bg-success progress-bar-striped progress-bar-animated" 
                             role="progressbar"
                             style="width: <?= $stats['pourcentage_terminees'] ?>%"
                             aria-valuenow="<?= $stats['pourcentage_terminees'] ?>" 
                             aria-valuemin="0" 
                             aria-valuemax="100">
                            <strong><?= $stats['terminees'] ?> / <?= $stats['total'] ?> tâches terminées</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Graphiques de répartition -->
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card shadow border-0 h-100">
                <div class="card-header bg-primary text-white p-3">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-pie me-2"></i>
                        Répartition par Priorité
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span><i class="fas fa-circle text-success me-2"></i>Basse</span>
                            <strong><?= $stats['basse_priorite'] ?> tâches</strong>
                        </div>
                        <div class="progress" style="height: 25px;">
                            <div class="progress-bar bg-success" style="width: <?= $stats['total'] > 0 ? ($stats['basse_priorite'] / $stats['total'] * 100) : 0 ?>%">
                                <?= $stats['total'] > 0 ? round($stats['basse_priorite'] / $stats['total'] * 100) : 0 ?>%
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span><i class="fas fa-circle text-warning me-2"></i>Moyenne</span>
                            <strong><?= $stats['moyenne_priorite'] ?> tâches</strong>
                        </div>
                        <div class="progress" style="height: 25px;">
                            <div class="progress-bar bg-warning" style="width: <?= $stats['total'] > 0 ? ($stats['moyenne_priorite'] / $stats['total'] * 100) : 0 ?>%">
                                <?= $stats['total'] > 0 ? round($stats['moyenne_priorite'] / $stats['total'] * 100) : 0 ?>%
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span><i class="fas fa-circle text-danger me-2"></i>Haute</span>
                            <strong><?= $stats['haute_priorite'] ?> tâches</strong>
                        </div>
                        <div class="progress" style="height: 25px;">
                            <div class="progress-bar bg-danger" style="width: <?= $stats['total'] > 0 ? ($stats['haute_priorite'] / $stats['total'] * 100) : 0 ?>%">
                                <?= $stats['total'] > 0 ? round($stats['haute_priorite'] / $stats['total'] * 100) : 0 %>%
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card shadow border-0 h-100">
                <div class="card-header bg-success text-white p-3">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-bar me-2"></i>
                        Répartition par Statut
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span><i class="fas fa-circle text-secondary me-2"></i>À faire</span>
                            <strong><?= $stats['a_faire'] ?> tâches</strong>
                        </div>
                        <div class="progress" style="height: 25px;">
                            <div class="progress-bar bg-secondary" style="width: <?= $stats['total'] > 0 ? ($stats['a_faire'] / $stats['total'] * 100) : 0 ?>%">
                                <?= $stats['total'] > 0 ? round($stats['a_faire'] / $stats['total'] * 100) : 0 ?>%
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span><i class="fas fa-circle text-info me-2"></i>En cours</span>
                            <strong><?= $stats['en_cours'] ?> tâches</strong>
                        </div>
                        <div class="progress" style="height: 25px;">
                            <div class="progress-bar bg-info" style="width: <?= $stats['total'] > 0 ? ($stats['en_cours'] / $stats['total'] * 100) : 0 ?>%">
                                <?= $stats['total'] > 0 ? round($stats['en_cours'] / $stats['total'] * 100) : 0 ?>%
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span><i class="fas fa-circle text-success me-2"></i>Terminées</span>
                            <strong><?= $stats['terminees'] ?> tâches</strong>
                        </div>
                        <div class="progress" style="height: 25px;">
                            <div class="progress-bar bg-success" style="width: <?= $stats['total'] > 0 ? ($stats['terminees'] / $stats['total'] * 100) : 0 ?>%">
                                <?= $stats['total'] > 0 ? round($stats['terminees'] / $stats['total'] * 100) : 0 ?>%
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
}

.card-footer a:hover {
    opacity: 0.8;
}

.progress-bar {
    transition: width 1.5s ease-in-out;
}
</style>

<script>
// Animation des compteurs au chargement
document.addEventListener('DOMContentLoaded', function() {
    const counters = document.querySelectorAll('.display-4, .h2');
    counters.forEach(counter => {
        const target = parseInt(counter.textContent);
        if (!isNaN(target)) {
            let current = 0;
            const increment = target / 30;
            
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    counter.textContent = target;
                    clearInterval(timer);
                } else {
                    counter.textContent = Math.floor(current);
                }
            }, 40);
        }
    });
});
</script>

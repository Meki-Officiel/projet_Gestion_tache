<?php
$stats = getStatistiques(getTaches());
?>

<div class="container-fluid">
    <!-- Hero Section -->
    <div class="jumbotron bg-gradient-primary text-white text-center p-5 rounded shadow-lg mb-4">
        <h1 class="display-3">🎯 Bienvenue dans votre Gestionnaire de Tâches</h1>
        <p class="lead mt-3">
            Organisez, suivez et accomplissez vos tâches avec efficacité
        </p>
        <hr class="my-4 bg-white">
        <p>Gérez les tâches de votre équipe en toute simplicité</p>
        <div class="mt-4">
            <a class="btn btn-light btn-lg mx-2" href="?page=indextache" role="button">
                📋 Voir les tâches
            </a>
            <a class="btn btn-outline-light btn-lg mx-2" href="?page=dashbord" role="button">
                📊 Dashboard
            </a>
        </div>
    </div>

    <!-- Statistiques rapides -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center shadow">
                <div class="card-body">
                    <h1 class="text-primary"><?= $stats['total'] ?></h1>
                    <p class="mb-0">Tâches totales</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow">
                <div class="card-body">
                    <h1 class="text-success"><?= $stats['terminees'] ?></h1>
                    <p class="mb-0">Tâches terminées</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow">
                <div class="card-body">
                    <h1 class="text-info"><?= $stats['en_cours'] ?></h1>
                    <p class="mb-0">En cours</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow">
                <div class="card-body">
                    <h1 class="text-danger"><?= $stats['en_retard'] ?></h1>
                    <p class="mb-0">En retard</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Fonctionnalités -->
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-plus-circle fa-4x text-primary"></i>
                    </div>
                    <h5 class="card-title">Ajouter des tâches</h5>
                    <p class="card-text">
                        Créez facilement de nouvelles tâches avec titre, description, priorité et date limite.
                    </p>
                    <a href="?page=indextache" class="btn btn-primary">Commencer</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-search fa-4x text-success"></i>
                    </div>
                    <h5 class="card-title">Rechercher et filtrer</h5>
                    <p class="card-text">
                        Trouvez rapidement vos tâches par mot-clé, statut ou priorité.
                    </p>
                    <a href="?page=indextache" class="btn btn-success">Explorer</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-chart-bar fa-4x text-info"></i>
                    </div>
                    <h5 class="card-title">Suivre les statistiques</h5>
                    <p class="card-text">
                        Consultez votre tableau de bord pour suivre votre progression en temps réel.
                    </p>
                    <a href="?page=dashbord" class="btn btn-info">Voir stats</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Alertes -->
    <?php if ($stats['en_retard'] > 0): ?>
        <div class="alert alert-danger shadow">
            <h5 class="alert-heading">⏰ Attention !</h5>
            <p>
                Vous avez <strong><?= $stats['en_retard'] ?></strong> tâche(s) en retard.
                <a href="?page=indextache&retard=1" class="alert-link">Voir les tâches en retard</a>
            </p>
        </div>
    <?php endif; ?>

    <?php if ($stats['haute_priorite'] > 0): ?>
        <div class="alert alert-warning shadow">
            <h5 class="alert-heading">🔴 Priorités hautes</h5>
            <p>
                Vous avez <strong><?= $stats['haute_priorite'] ?></strong> tâche(s) de priorité haute.
                <a href="?page=indextache&priorite=haute" class="alert-link">Voir les tâches prioritaires</a>
            </p>
        </div>
    <?php endif; ?>
</div>

<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
</style>

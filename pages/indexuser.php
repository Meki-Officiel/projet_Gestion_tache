<?php
$utilisateurs = getusers();
?>

<div class="container-fluid page-transition">
    <!-- En-tête -->
    <div class="row align-items-center mb-4 slide-in-left">
        <div class="col">
            <h1 class="mb-0">
                <i class="fas fa-users text-primary me-3"></i>
                Gestion des Utilisateurs
            </h1>
            <p class="text-muted mb-0">Liste complète des membres de l'équipe</p>
        </div>
        <div class="col-auto">
            <span class="badge bg-primary fs-5">
                <?= count($utilisateurs) ?> utilisateur<?= count($utilisateurs) > 1 ? 's' : '' ?>
            </span>
        </div>
    </div>

    <!-- Statistiques rapides -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card stat-card shadow-lg border-0 h-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body text-white p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-2 opacity-75">Total</div>
                            <div class="display-5 fw-bold"><?= count($utilisateurs) ?></div>
                        </div>
                        <div>
                            <i class="fas fa-users fa-3x opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-3">
            <div class="card stat-card shadow-lg border-0 h-100" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                <div class="card-body text-white p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-2 opacity-75">Actifs</div>
                            <div class="display-5 fw-bold"><?= count($utilisateurs) ?></div>
                        </div>
                        <div>
                            <i class="fas fa-user-check fa-3x opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-3">
            <div class="card stat-card shadow-lg border-0 h-100" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <div class="card-body text-white p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-2 opacity-75">En ligne</div>
                            <div class="display-5 fw-bold"><?= rand(1, count($utilisateurs)) ?></div>
                        </div>
                        <div>
                            <i class="fas fa-circle fa-3x opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des utilisateurs en cartes -->
    <?php if (empty($utilisateurs)): ?>
        <div class="card shadow-lg border-0">
            <div class="card-body text-center p-5">
                <i class="fas fa-user-slash fa-5x text-muted mb-3"></i>
                <h4 class="text-muted">Aucun utilisateur trouvé</h4>
                <p class="text-muted">La liste des utilisateurs est vide pour le moment.</p>
            </div>
        </div>
    <?php else: ?>
        <div class="row">
            <?php 
            $colors = [
                'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
                'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
                'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)',
                'linear-gradient(135deg, #43e97b 0%, #38f9d7 100%)',
                'linear-gradient(135deg, #fa709a 0%, #fee140 100%)',
                'linear-gradient(135deg, #30cfd0 0%, #330867 100%)'
            ];
            $index = 0;
            foreach ($utilisateurs as $user): 
                $bgColor = $colors[$index % count($colors)];
                $index++;
            ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card user-card shadow-lg border-0 h-100 scale-in">
                        <div class="card-header text-white p-3" style="background: <?= $bgColor ?>">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-white text-dark d-flex align-items-center justify-content-center me-3" 
                                     style="width: 50px; height: 50px; font-size: 24px; font-weight: bold;">
                                    <?= strtoupper(substr($user['prenom'], 0, 1)) ?>
                                </div>
                                <div>
                                    <h5 class="mb-0"><?= htmlspecialchars($user['nom']) ?></h5>
                                    <small class="opacity-75"><?= htmlspecialchars($user['prenom']) ?></small>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-envelope text-primary me-3"></i>
                                    <div>
                                        <small class="text-muted d-block">Email</small>
                                        <strong><?= htmlspecialchars($user['email']) ?></strong>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-phone text-success me-3"></i>
                                    <div>
                                        <small class="text-muted d-block">Téléphone</small>
                                        <strong><?= htmlspecialchars($user['telephone']) ?></strong>
                                    </div>
                                </div>
                            </div>

                            <?php
                            // Compter les tâches de cet utilisateur
                            $taches = getTaches();
                            $tachesUser = array_filter($taches, function($t) use ($user) {
                                return stripos($t['responsable'], $user['nom']) !== false || 
                                       stripos($t['responsable'], $user['prenom']) !== false;
                            });
                            $nbTaches = count($tachesUser);
                            ?>

                            <div class="mt-4 pt-3 border-top">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted">
                                        <i class="fas fa-tasks me-2"></i>Tâches assignées
                                    </span>
                                    <span class="badge bg-primary fs-6"><?= $nbTaches ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-light border-0 p-3">
                            <div class="d-flex gap-2">
                                <button class="btn btn-sm btn-primary flex-fill">
                                    <i class="fas fa-eye me-2"></i>Profil
                                </button>
                                <button class="btn btn-sm btn-outline-primary flex-fill">
                                    <i class="fas fa-envelope me-2"></i>Contact
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Barre d'actions -->
    <div class="card shadow-lg border-0 mt-4 fade-in">
        <div class="card-body p-4">
            <div class="row g-3 align-items-center">
                <div class="col-md-8">
                    <h5 class="mb-0">
                        <i class="fas fa-cog me-2"></i>
                        Actions disponibles
                    </h5>
                    <p class="text-muted mb-0 small">Gérez les utilisateurs et leurs permissions</p>
                </div>
                <div class="col-md-4 text-end">
                    <button class="btn btn-primary btn-lg">
                        <i class="fas fa-user-plus me-2"></i>
                        Ajouter un utilisateur
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Retour aux autres pages -->
    <div class="row mt-4">
        <div class="col-md-6 mb-3">
            <a href="?page=accuielle" class="btn btn-lg btn-outline-primary w-100">
                <i class="fas fa-home me-2"></i>Retour à l'accueil
            </a>
        </div>
        <div class="col-md-6 mb-3">
            <a href="?page=indextache" class="btn btn-lg btn-outline-success w-100">
                <i class="fas fa-tasks me-2"></i>Voir les tâches
            </a>
        </div>
    </div>
</div>

<style>
.user-card {
    transition: all 0.4s ease;
}

.user-card:hover {
    transform: translateY(-10px) rotate(1deg);
}

.stat-card {
    animation-delay: 0.1s;
}

.stat-card:nth-child(2) {
    animation-delay: 0.2s;
}

.stat-card:nth-child(3) {
    animation-delay: 0.3s;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animation des cartes utilisateur au survol
    const userCards = document.querySelectorAll('.user-card');
    
    userCards.forEach((card, index) => {
        card.style.animationDelay = (index * 0.1) + 's';
        
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-15px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
});
</script>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>App Tâches - Version Simple</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .sidebar {
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            background: #212529;
            padding-top: 20px;
            overflow-y: auto;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,.55);
            padding: 10px 20px;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #fff;
            background: rgba(255,255,255,.1);
        }
        .main-content {
            margin-left: 250px;
            padding: 20px;
            min-height: 100vh;
        }
        .navbar-custom {
            background: #343a40;
            color: white;
            padding: 15px;
            margin-bottom: 20px;
        }
        .page-title {
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 20px;
        }
        .stat-card {
            border-radius: 10px;
            padding: 20px;
            color: white;
            margin-bottom: 20px;
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .sidebar-heading {
            color: rgba(255,255,255,.4);
            font-size: 0.75rem;
            text-transform: uppercase;
            padding: 10px 20px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="px-3 mb-3">
            <h4 class="text-white">APP TÂCHES</h4>
        </div>
        
        <div class="sidebar-heading">Admin</div>
        <nav class="nav flex-column">
            <a class="nav-link <?= (!isset($_GET['page']) || $_GET['page'] == 'accueil') ? 'active' : '' ?>" href="?page=accueil">
                <i class="fas fa-home"></i> Accueil
            </a>
            <a class="nav-link <?= (isset($_GET['page']) && $_GET['page'] == 'dashbord') ? 'active' : '' ?>" href="?page=dashbord">
                <i class="fas fa-chart-bar"></i> Dashboard
            </a>
        </nav>
        
        <div class="sidebar-heading">Gestion</div>
        <nav class="nav flex-column">
            <a class="nav-link <?= (isset($_GET['page']) && $_GET['page'] == 'taches') ? 'active' : '' ?>" href="?page=taches">
                <i class="fas fa-tasks"></i> Gestion des tâches
            </a>
            <a class="nav-link <?= (isset($_GET['page']) && $_GET['page'] == 'utilisateurs') ? 'active' : '' ?>" href="?page=utilisateurs">
                <i class="fas fa-users"></i> Gestion utilisateurs
            </a>
        </nav>
        
        <div class="sidebar-heading">Actions rapides</div>
        <nav class="nav flex-column">
            <a class="nav-link" href="?page=taches&action=ajouter">
                <i class="fas fa-plus"></i> Ajouter une tâche
            </a>
        </nav>
    </div>

    <!-- CONTENU PRINCIPAL -->
    <div class="main-content">
        <div class="navbar-custom">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-bars"></i>
                    <span class="ms-3"><?php echo date('d/m/Y'); ?></span>
                </div>
                <div>
                    <i class="fas fa-user"></i>
                    <span class="ms-2">Administrateur</span>
                </div>
            </div>
        </div>

        <?php
        // Déterminer la page à afficher
        $page = isset($_GET['page']) ? $_GET['page'] : 'accueil';
        
        // Afficher le contenu selon la page
        switch($page) {
            case 'accueil':
                ?>
                <div class="page-title"> Accueil</div>
                <div class="alert alert-info">
                    <h4>Bienvenue dans l'application de gestion de tâches !</h4>
                    <p>Utilisez le menu à gauche pour naviguer entre les différentes sections.</p>
                </div>
                
                <div class="row">
                    <div class="col-md-6 col-lg-3">
                        <div class="stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <h6>Total Tâches</h6>
                            <h2>24</h2>
                            <small>Toutes les tâches</small>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                            <h6>En cours</h6>
                            <h2>8</h2>
                            <small>Tâches actives</small>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="stat-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                            <h6>Terminées</h6>
                            <h2>12</h2>
                            <small>Cette semaine</small>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="stat-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                            <h6>Utilisateurs</h6>
                            <h2>5</h2>
                            <small>Actifs</small>
                        </div>
                    </div>
                </div>
                <?php
                break;
                
            case 'dashbord':
                ?>
                <div class="page-title"> Dashboard</div>
                <div class="alert alert-success">
                    <strong>Page Dashboard chargée avec succès !</strong>
                    <p>La navigation fonctionne correctement. Vous êtes maintenant sur la page Dashboard.</p>
                </div>
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="card border-primary mb-3">
                            <div class="card-header bg-primary text-white">
                                <i class="fas fa-clipboard-list"></i> Statistiques
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">Vue d'ensemble</h5>
                                <ul class="list-unstyled">
                                    <li>✓ 12 tâches terminées</li>
                                    <li> 8 tâches en cours</li>
                                    <li> 4 tâches à faire</li>
                                    <li> 2 tâches en retard</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-success mb-3">
                            <div class="card-header bg-success text-white">
                                <i class="fas fa-chart-line"></i> Performance
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">Productivité</h5>
                                <div class="progress mb-2">
                                    <div class="progress-bar bg-success" style="width: 75%">75%</div>
                                </div>
                                <small>Objectif: 80%</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-warning mb-3">
                            <div class="card-header bg-warning">
                                <i class="fas fa-exclamation-triangle"></i> Alertes
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">Actions requises</h5>
                                <p>2 tâches nécessitent votre attention</p>
                                <a href="?page=taches&filter=urgent" class="btn btn-warning btn-sm">Voir</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                break;
                
            case 'taches':
                ?>
                <div class="page-title"> Gestion des Tâches</div>
                <div class="mb-3">
                    <a href="?page=taches&action=ajouter" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nouvelle tâche
                    </a>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Liste des tâches</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Titre</th>
                                    <th>Statut</th>
                                    <th>Priorité</th>
                                    <th>Date limite</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>Développer le module de connexion</td>
                                    <td><span class="badge bg-info">En cours</span></td>
                                    <td><span class="badge bg-danger">Haute</span></td>
                                    <td>15/02/2024</td>
                                    <td>
                                        <button class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></button>
                                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>Créer la documentation</td>
                                    <td><span class="badge bg-secondary">À faire</span></td>
                                    <td><span class="badge bg-warning">Moyenne</span></td>
                                    <td>20/02/2024</td>
                                    <td>
                                        <button class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></button>
                                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>Tester l'application</td>
                                    <td><span class="badge bg-success">Terminée</span></td>
                                    <td><span class="badge bg-success">Basse</span></td>
                                    <td>10/02/2024</td>
                                    <td>
                                        <button class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></button>
                                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php
                break;
                
            case 'utilisateurs':
                ?>
                <div class="page-title"> Gestion des Utilisateurs</div>
                <div class="mb-3">
                    <button class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nouvel utilisateur
                    </button>
                </div>
                
                <div class="row">
                    <?php
                    $users = [
                        ['nom' => 'Jean Dupont', 'role' => 'Admin', 'email' => 'jean@example.com', 'statut' => 'Actif'],
                        ['nom' => 'Marie Martin', 'role' => 'Utilisateur', 'email' => 'marie@example.com', 'statut' => 'Actif'],
                        ['nom' => 'Pierre Durand', 'role' => 'Utilisateur', 'email' => 'pierre@example.com', 'statut' => 'Inactif'],
                    ];
                    
                    foreach($users as $user) {
                        ?>
                        <div class="col-md-4">
                            <div class="card mb-3">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-primary text-white rounded-circle p-3 me-3">
                                            <i class="fas fa-user fa-2x"></i>
                                        </div>
                                        <div>
                                            <h5 class="mb-0"><?= $user['nom'] ?></h5>
                                            <small class="text-muted"><?= $user['role'] ?></small>
                                        </div>
                                    </div>
                                    <p class="mb-1"><i class="fas fa-envelope"></i> <?= $user['email'] ?></p>
                                    <p class="mb-3">
                                        <span class="badge bg-<?= $user['statut'] == 'Actif' ? 'success' : 'secondary' ?>">
                                            <?= $user['statut'] ?>
                                        </span>
                                    </p>
                                    <div class="btn-group btn-group-sm w-100">
                                        <button class="btn btn-outline-primary">Modifier</button>
                                        <button class="btn btn-outline-danger">Supprimer</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                    ?>
                </div>
                <?php
                break;
                
            default:
                ?>
                <div class="page-title"> Page non trouvée</div>
                <div class="alert alert-danger">
                    <h4>Oups ! Page introuvable</h4>
                    <p>La page <strong><?= htmlspecialchars($page) ?></strong> n'existe pas.</p>
                    <a href="?page=accueil" class="btn btn-primary">Retour à l'accueil</a>
                </div>
                <?php
        }
        ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Animation simple au changement de page
        document.addEventListener('DOMContentLoaded', function() {
            const content = document.querySelector('.main-content');
            content.style.animation = 'fadeIn 0.5s';
        });
    </script>
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</body>
</html>

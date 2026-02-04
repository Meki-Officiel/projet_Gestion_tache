<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test de Navigation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            padding: 20px;
            font-family: Arial, sans-serif;
        }
        .test-section {
            margin: 30px 0;
            padding: 20px;
            border: 2px solid #dee2e6;
            border-radius: 10px;
        }
        .success {
            background-color: #d4edda;
            border-color: #c3e6cb;
        }
        .error {
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }
        .test-link {
            display: inline-block;
            margin: 10px;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s;
        }
        .test-link:hover {
            background: #0056b3;
            color: white;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="mb-4"> Test de Navigation - Projet Tâches</h1>
        
        <div class="test-section success">
            <h3>✅ Test 1 : Paramètre GET</h3>
            <p><strong>Page actuelle :</strong> 
                <?php 
                $currentPage = isset($_GET['page']) ? $_GET['page'] : 'accuielle';
                echo $currentPage;
                ?>
            </p>
        </div>

        <div class="test-section">
            <h3>🔗 Test 2 : Liens de Navigation</h3>
            <p>Cliquez sur ces liens pour tester la navigation :</p>
            <a href="?page=accuielle" class="test-link">Accueil</a>
            <a href="?page=dashbord" class="test-link">Dashboard</a>
            <a href="?page=indextache" class="test-link">Gestion des Tâches</a>
            <a href="?page=indexuser" class="test-link">Gestion Utilisateur</a>
        </div>

        <div class="test-section">
            <h3>📁 Test 3 : Fichiers de pages</h3>
            <?php
            $pages = ['accuielle', 'dashbord', 'indextache', 'indexuser', 'error404'];
            echo '<table class="table">';
            echo '<thead><tr><th>Page</th><th>Fichier</th><th>Status</th></tr></thead>';
            echo '<tbody>';
            foreach ($pages as $page) {
                $file = "pages/$page.php";
                $exists = file_exists($file);
                $status = $exists ? '<span class="badge bg-success">✓ Existe</span>' : '<span class="badge bg-danger">✗ Manquant</span>';
                echo "<tr><td>$page</td><td>$file</td><td>$status</td></tr>";
            }
            echo '</tbody></table>';
            ?>
        </div>

        <div class="test-section">
            <h3>🔍 Test 4 : URL Actuelle</h3>
            <p><code><?php echo $_SERVER['REQUEST_URI']; ?></code></p>
        </div>

        <div class="test-section">
            <h3>⚙️ Test 5 : Configuration PHP</h3>
            <ul>
                <li><strong>PHP Version :</strong> <?php echo phpversion(); ?></li>
                <li><strong>Répertoire actuel :</strong> <?php echo getcwd(); ?></li>
                <li><strong>$_GET :</strong> <pre><?php print_r($_GET); ?></pre></li>
            </ul>
        </div>

        <div class="test-section">
            <h3>🚀 Retour à l'application</h3>
            <a href="index.php" class="btn btn-primary btn-lg">Retour à l'application principale</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

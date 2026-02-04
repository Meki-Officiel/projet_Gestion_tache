<?php
// Configuration du dossier public
$dossierpublic = "public";

// Inclusion du traitement
require_once "traitement/requette.php";

// Récupérer les utilisateurs (pour compatibilité)
$utilisatuers = getusers();

// Déterminer la page à afficher
$page = isset($_GET['page']) ? $_GET['page'] : "accuielle";

// Vérifier que la page existe
$fichierPage = "pages/$page.php";
$pageExiste = file_exists($fichierPage);

// Inclusion des fichiers nécessaires
include_once "include/header.php";
include_once "include/navbar.php";
include_once "include/sidebar.php";
?>

<div id="layoutSidenav_content">
    <main>
        <?php 
        if ($pageExiste) {
            include_once $fichierPage;
        } else {
            include_once "pages/error404.php";
        }
        ?>
    </main>
    <?php include_once "include/footer.php"; ?>
</div>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= $dossierpublic ?>/js/scripts.js"></script>
</body>
</html>

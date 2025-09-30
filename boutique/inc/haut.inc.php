<?php if (!defined('BASE_URL') || !defined('BASE_PATH')) {
    require_once __DIR__ . '/init.inc.php';
} ?>
<!DOCTYPE html>
<html lang="en">
 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL . "/assets/css/style.css"; ?>">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <title>Document</title>
</head>
 
<body>
 
    <div class="header-img">
        <img src="<?php echo BASE_URL . "assets/img/logo_poleS.png" ?>" alt="Logo Poles">
    </div>
 
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a href="<?= BASE_URL . '/index.php'; ?>" class="navbar-brand">MA BOUTIQUE</a>
 
            <!-- Le burger -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav1" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
 
        <!-- Le menu -->
        <div class="collapse navbar-collapse" id="nav1">
            <ul class="navbar-nav ms-auto">
                <li><a href="<?= BASE_URL . "index.php" ?>" class="nav-link">Boutique</a></li>
 
 
                <?php if (internauteEstConnecte()) { ?>
                    <li><a href="<?= BASE_URL . "profil.php"; ?>" class="nav-link">Bonjour <?= $_SESSION['membres']['firstname']; ?>, votre profil</a></li>
                    <li><a href="<?= BASE_URL . "traitement.php?action=deconnexion"; ?>" class="nav-link">Se deconnecter</a></li>
                <?php } else { ?>
                    <li><a href="<?= BASE_URL . "vue/inscription.php"; ?>" class="nav-link">Inscription</a></li>
                    <li><a href="" class="nav-link">Connexion</a></li>
                <?php } ?>
                <li><a href="<?= BASE_URL . "vue/panier.php" ?>" class="nav-link">Panier</a></li>
            </ul>
        </div>
    </nav>
 
    <!-- Page content -->
    <div class="container" style="min-height: 80vh">
        <div class="row">
            <div class="col-12">
                <!-- ICI s'affichera le contenu des pages dans lesquelles haut.inc.php est incluse -->
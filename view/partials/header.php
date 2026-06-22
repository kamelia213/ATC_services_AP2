<?php
// Header commun a toutes les pages.
// La session sert ici a afficher un menu different selon le role.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: text/html; charset=UTF-8');
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>ATC Services</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>
  <header class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php?page=accueil">ATC Services</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
       <ul class="navbar-nav ms-auto">
  <li class="nav-item">
    <a class="nav-link" href="index.php?page=accueil">Accueil</a>
  </li>

  <li class="nav-item">
    <a class="nav-link" href="index.php?page=vehicules">Véhicules</a>
  </li>

  <?php if (isset($_SESSION['id_utilisateur'])): ?>

    <!-- Menu affiche quand un utilisateur est connecte -->
    <?php if ($_SESSION['role'] === 'admin'): ?>
      <li class="nav-item">
        <a class="nav-link" href="index.php?page=admin">Réservations</a>
      </li>
    <?php elseif ($_SESSION['role'] === 'chauffeur'): ?>
      <li class="nav-item">
        <a class="nav-link" href="index.php?page=chauffeur">Mes courses</a>
      </li>
    <?php else: ?>
      <li class="nav-item">
        <a class="nav-link" href="index.php?page=reservation">Réserver</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="index.php?page=user">Mes réservations</a>
      </li>
    <?php endif; ?>

    <li class="nav-item">
      <span class="nav-link">
        <?= htmlspecialchars($_SESSION['prenom']) ?> (<?= htmlspecialchars($_SESSION['role']) ?>)
      </span>
    </li>

    <li class="nav-item">
      <a class="nav-link" href="index.php?page=deconnexion">Déconnexion</a>
    </li>

  <?php else: ?>
    <!-- Menu affiche quand personne n'est connecte. -->
    <li class="nav-item">
      <a class="nav-link" href="index.php?page=reservation">Réserver</a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="index.php?page=connexion">Connexion</a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="index.php?page=inscription">Inscription</a>
    </li>
  <?php endif; ?>
</ul>
      </div>
    </div>
  </header>
  <main class="container mt-4">

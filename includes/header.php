<?php

$connected = isset($_SESSION['email']);
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Site de publications</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
 
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
  <link rel="stylesheet" href="./styles/style.css">
</head>
<body>
<nav class="navbar is-primary" role="navigation" aria-label="main navigation">
  <div class="navbar-brand">
   
    <a role="button" class="navbar-burger" aria-label="menu" aria-expanded="false" data-target="navMenu">
      <span aria-hidden="true"></span>
      <span aria-hidden="true"></span>
      <span aria-hidden="true"></span>
    </a>
  </div>

  <div id="navMenu" class="navbar-menu">
    <div class="navbar-start">
      <a class="navbar-item" href="./index.php">Accueil</a>
    </div>

    <div class="navbar-end">
      <?php if(!$connected): ?>
        <a class="navbar-item" href="./inscription.php">Inscription</a>
        <a class="navbar-item" href="./connexion.php">Connexion</a>
      <?php else: ?>
        <a class="navbar-item" href="./modif_mdp.php"><?= htmlspecialchars($_SESSION['email']) ?></a>
        <a class="navbar-item" href="./deconnexion.php" onclick="return confirm('Voulez-vous vous déconnecter ?')">Déconnexion</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<section class="section">
  <div class="container">

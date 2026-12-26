<?php
$version = getenv("APP_VERSION") ?: "1.0.0";
$hostname = gethostname();
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>TP Docker PHP</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 3rem; line-height: 1.5; background: #fff; color: #111; }
    code { background: #eee; padding: .2rem; }
    nav a { margin-right: 1rem; }
  </style>
</head>
<body>
  <nav>
    <a href="/">Accueil</a>
    <a href="/info.php">Informations</a>
    <a href="/health.php">Santé</a>
  </nav>
  <h1>Mon app PHP conteneurisée avec Apache</h1>
  <p>Version applicative : <strong><?= htmlspecialchars($version) ?></strong></p>
  <p>Conteneur : <code><?= htmlspecialchars($hostname) ?></code></p>
  <p>Date du serveur : <?= date("Y-m-d H:i:s") ?></p>
  <p>Version PHP : <?= phpversion() ?></p>
  <?php if ($version === "1.1.0"): ?>
    <p>Nouveauté 1.1.0 : page <a href="/info.php">info.php</a> avec les informations non sensibles de l’application.</p>
  <?php endif; ?>
</body>
</html>

<?php
$version = getenv("APP_VERSION") ?: "1.0.0";
$hostname = gethostname();
$serverSoftware = $_SERVER["SERVER_SOFTWARE"] ?? "Apache";
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Informations — TP Docker PHP</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 3rem; line-height: 1.5; background: #fff; color: #111; }
    code { background: #eee; padding: .2rem; }
    nav a { margin-right: 1rem; }
    dt { font-weight: bold; margin-top: .8rem; }
  </style>
</head>
<body>
  <nav>
    <a href="/">Accueil</a>
    <a href="/info.php">Informations</a>
    <a href="/health.php">Santé</a>
  </nav>
  <h1>Informations de l’application</h1>
  <p>Cette page n’affiche que des informations non sensibles.</p>
  <dl>
    <dt>Application</dt>
    <dd>TP Docker PHP / Apache</dd>
    <dt>Version applicative</dt>
    <dd><?= htmlspecialchars($version) ?></dd>
    <dt>Nom du conteneur</dt>
    <dd><code><?= htmlspecialchars($hostname) ?></code></dd>
    <dt>Serveur web</dt>
    <dd><?= htmlspecialchars($serverSoftware) ?></dd>
    <dt>Version PHP</dt>
    <dd><?= htmlspecialchars(phpversion()) ?></dd>
    <dt>Date du serveur</dt>
    <dd><?= date("Y-m-d H:i:s") ?></dd>
    <dt>Point de santé</dt>
    <dd><a href="/health.php"><code>/health.php</code></a></dd>
  </dl>
</body>
</html>

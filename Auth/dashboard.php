<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Tableau de bord</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="dashboard">
    <h2>Bienvenue, <?= htmlspecialchars($_SESSION['fullname']) ?> 👋</h2>
    <a href="logout.php" class="logout-btn">Déconnexion</a>
  </div>
</body>
</html>

<?php
session_start();
if (!isset($_SESSION['username'])) {
   header("Location: connexion.php");
   exit();
}
?>
<!DOCTYPE html>
<html>
<head>
   <title>Tableau de Bord</title>
</head>
<body>
<h1>Bienvenue, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
<a href="logout.php">D&#233;connexion</a>
</body>
</html>
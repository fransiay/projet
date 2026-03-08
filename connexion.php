<?php
require('config.php');
session_start();
if (isset($_POST['username']) && isset($_POST['password'])) {
   $username = mysqli_real_escape_string($conn, stripslashes($_POST['username']));
   $password = mysqli_real_escape_string($conn, stripslashes($_POST['password']));
   $query = "SELECT * FROM users WHERE username='$username'";
   $result = mysqli_query($conn, $query);
   $user = mysqli_fetch_assoc($result);
   if ($user) {
       $_SESSION['username'] = $username;
       header("Location: succes.php");
       exit();
   } 
}
?>
<!DOCTYPE html>
<html>
<head>
   <title>Connexion</title>
</head>
<body>
<form method="post" action="">
   <h2>Connexion</h2>
   <input type="text" name="username" placeholder="Nom d'utilisateur" required><br>
   <input type="password" name="password" placeholder="Mot de passe" required><br>
   <button type="submit">Se connecter</button>
</form>
<?php if (!empty($error_message)) echo "<p>$error_message</p>"; ?>
</body>
</html>
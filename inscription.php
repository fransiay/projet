<?php
require('config.php');
session_start();
if (isset($_POST['username']) && isset($_POST['password'])) {
   $username = mysqli_real_escape_string($conn, stripslashes($_POST['username']));
   $password = mysqli_real_escape_string($conn, stripslashes($_POST['password']));
   $query = "INSERT INTO users(username , password) VALUES('$username', '$password') " ;
  
}
?>
<!DOCTYPE html>
<html>
<head>
   <title>inscription</title>
</head>
<body>
<form method="post" action="">
   <h2>inscription</h2>
   <input type="text" name="username" placeholder="Nom d'utilisateur" required><br>
   <input type="password" name="password" placeholder="Mot de passe" required><br>
   <button type="submit">S'inscrire</button>
</form>

</body>
</html>
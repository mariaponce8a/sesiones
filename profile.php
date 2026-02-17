<?php
require 'functions.php';
redirectIfNotLogged();
?>
<link rel="stylesheet" href="css/styles.css">
<form >
  <h1>Bienvenido <?php echo $_SESSION['username']; ?></h1>

<a class="button" href="admin_sessions.php">Ver sesiones activas</a>
<br>
<a class="button error-betn" href="logout.php">Cerrar sesión</a>  
</form>

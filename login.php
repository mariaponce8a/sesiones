<?php
require 'functions.php';
checkRememberMe();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        registerSession($user['id']);

        if (isset($_POST['remember'])) {
            createRememberToken($user['id']);
        }

        header("Location: profile.php");
        exit;
    }

    echo "Credenciales incorrectas";
}
?>
<link rel="stylesheet" href="css/styles.css">
<form method="POST">
    <h2>Login/sesiones</h2>
    <input type="email" name="email" required placeholder="Email">
    <input type="password" name="password" required placeholder="Contraseña">
    <label>
        <input type="checkbox" name="remember"> Recordarme
    </label>
   
    <div style="text-align:center; margin-top:5px">
         <button class="button" type="submit">Iniciar sesión</button>
        <a class="button secondary-btn" href="register.php">Crear una cuenta</a>
    </div>
</form>
<?php
session_start();

// credenziali di accesso
$username = "admin";
$password = "3stas1a2026!";

// se l’utente ha inviato il form di login
if (isset($_POST['user']) && isset($_POST['pass'])) {
    if ($_POST['user'] === $username && $_POST['pass'] === $password) {
        $_SESSION['logged_in'] = true;
    } else {
        $error = "Credenziali non valide";
    }
}

// logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: http://estasiafest.org");
    exit;
}

// se non loggato, mostra login
if (!isset($_SESSION['logged_in'])):
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Area Riservata</title>
</head>
<body>
<h2>Login Amministratore</h2>
<?php if (!empty($error)) echo "<p style='color:red'>$error</p>"; ?>
<form method="post">
    <label>Utente: <input type="text" name="user" required></label><br><br>
    <label>Password: <input type="password" name="pass" required></label><br><br>
    <input type="submit" value="Accedi">
</form>
</body>
</html>
<?php
exit;
endif;
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Gestione Partecipanti</title>
</head>
<body>
<h2>Benvenuto Admin</h2>
<p><a href="export.php">Scarica elenco partecipanti (CSV)</a></p>
<p><a href="admin.php?logout=1">Logout</a></p>
</body>
</html>
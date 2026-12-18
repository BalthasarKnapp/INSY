<?php
// session_start() und header() müssen VOR jeder HTML-Ausgabe stehen.
session_start();

if (isset($_POST['go']) && !empty($_POST['myname'])) {
    $_SESSION['myname']   = $_POST['myname'];
    $_SESSION['username'] = $_POST['username'] ?? '';
    header('Location: answer.php');
    exit; // nach einer Weiterleitung das Skript beenden
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrierung</title>
</head>
<body>
    <?php if (isset($_POST['go'])): ?>
        <p style="color:red">Bitte einen Namen eingeben.</p>
    <?php endif; ?>
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8'); ?>" method="POST">
        Name: <input type="text" name="myname" value="">
        <br> Username: <input type="text" name="username" value="">
        <br> Password: <input type="password" name="pwd" value="">
        <br> <input type="submit" name="go" value="Register">
    </form>
</body>
</html>

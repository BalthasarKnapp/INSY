<?php
session_start();

// Session beenden (Abmelden)
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header('Location: session.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antwort</title>
</head>
<body>
    <?php if (isset($_SESSION['myname'])): ?>
        <h2>Hallo <?php echo htmlspecialchars($_SESSION['myname'], ENT_QUOTES, 'UTF-8'); ?>!</h2>
        <?php if ($_SESSION['username'] !== ''): ?>
            <p>Dein Username: <?php echo htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
        <p>Diese Daten kommen aus der Session.</p>
        <a href="answer.php?logout=1">Abmelden</a>
    <?php else: ?>
        <p>Keine Session-Daten vorhanden.</p>
        <a href="session.php">Zur Registrierung</a>
    <?php endif; ?>
</body>
</html>

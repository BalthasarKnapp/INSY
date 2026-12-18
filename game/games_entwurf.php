<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Free-to-Play Spiele</title>
</head>
<body>

<?php
$kategorien = [
        'title'        => 'Titel',
        'platform'     => 'Plattform',
        'genre'        => 'Genre',
        'publisher'    => 'Publisher',
        'release_date' => 'Erscheinungsdatum',
];

// Wert aus dem Formular holen
$filter = $_GET['kategorie'] ?? 'title';

// Nur erlaubte Werte akzeptieren
if (!isset($kategorien[$filter])) {
    $filter = 'title';
}
?>

<form method="get" action="">
    <label for="kategorie">Kategorie wählen:</label>
    <select name="kategorie" id="kategorie">
        <?php foreach ($kategorien as $wert => $text): ?>
            <option value="<?= $wert ?>" <?= $wert === $filter ? 'selected' : '' ?>><?= $text ?></option>
        <?php endforeach; ?>
    </select>
    <input type="submit" value="Anzeigen">
</form>

<?php
$json = file_get_contents("https://www.freetogame.com/api/games");

if ($json === false) {
    echo "API konnte nicht geladen werden.";
} else {
    $spiele = json_decode($json, true);

    foreach ($spiele as $spiel) {
        echo htmlspecialchars($spiel[$filter]) . '<br>';
    }
}
?>
</body>
</html>
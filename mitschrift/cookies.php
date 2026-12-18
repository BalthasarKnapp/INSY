<?php
// Cookies müssen gesetzt werden, BEVOR irgendeine Ausgabe (HTML) passiert.

// Neues Geburtsdatum aus dem Formular übernehmen und im Cookie speichern (1 Jahr gültig)
if (isset($_GET['date']) && $_GET['date'] !== '') {
    $eingabe = DateTime::createFromFormat('Y-m-d', $_GET['date']);
    if ($eingabe !== false) {
        setcookie('geburtstag', $eingabe->format('Y-m-d'), time() + 365 * 24 * 60 * 60);
        $_COOKIE['geburtstag'] = $eingabe->format('Y-m-d'); // sofort verfügbar, nicht erst beim nächsten Aufruf
    }
}

// Cookie löschen
if (isset($_GET['loeschen'])) {
    setcookie('geburtstag', '', time() - 3600);
    unset($_COOKIE['geburtstag']);
}

$istGeburtstag = false;
$tageBis = null;
$geburtstag = null;

if (isset($_COOKIE['geburtstag'])) {
    $geburtstag = DateTime::createFromFormat('Y-m-d', $_COOKIE['geburtstag']);
}

if ($geburtstag) {
    $heute = new DateTime('today');
    $monat = (int) $geburtstag->format('m');
    $tag   = (int) $geburtstag->format('d');

    // Geburtstag im aktuellen Jahr (29.02. in Nicht-Schaltjahren -> 28.02.)
    $jahr = (int) $heute->format('Y');
    if ($monat === 2 && $tag === 29 && !checkdate(2, 29, $jahr)) {
        $naechster = new DateTime("$jahr-02-28");
    } else {
        $naechster = new DateTime(sprintf('%04d-%02d-%02d', $jahr, $monat, $tag));
    }

    if ($naechster == $heute) {
        $istGeburtstag = true;
    } else {
        // Schon vorbei? Dann nächstes Jahr
        if ($naechster < $heute) {
            $jahr++;
            if ($monat === 2 && $tag === 29 && !checkdate(2, 29, $jahr)) {
                $naechster = new DateTime("$jahr-02-28");
            } else {
                $naechster = new DateTime(sprintf('%04d-%02d-%02d', $jahr, $monat, $tag));
            }
        }
        $tageBis = $heute->diff($naechster)->days;
    }
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Geburtstag</title>
</head>
<body>
    <form name="geburtstag" method="GET" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8'); ?>">
        <label for="date">Geburtstag</label>
        <input type="date" name="date" id="date"
               value="<?php echo $geburtstag ? $geburtstag->format('Y-m-d') : ''; ?>">
        <input type="submit" value="Speichern">
        <?php if ($geburtstag): ?>
            <input type="submit" name="loeschen" value="Geburtstag Vergessen">
        <?php endif; ?>
    </form>

    <?php if ($istGeburtstag): ?>
        <h2>Alles Gute zum Geburtstag!</h2>
        <p>
            Happy birthday to you<br>
            Happy birthday to you<br>
            Happy birthday, happy birthday<br>
            Happy birthday to you
        </p>
        <p>
            Zum Geburtstag viel Glück<br>
            Zum Geburtstag viel Glück<br>
            Zum Geburtstag alles Gute<br>
            Zum Geburtstag viel Glück
        </p>
        <p>
            Heute kann es regnen, stürmen oder schneien<br>
            Denn du strahlst ja selber wie der Sonnenschein<br>
            Heut' ist dein Geburtstag, darum feiern wir<br>
            Alle deine Freunde freuen sich mit dir<br>
            Alle deine Freunde freuen sich mit dir
        </p>
        <p>
            Wie schön, dass du geboren bist<br>
            Wir hätten dich sonst sehr vermisst<br>
            Wie schön, dass wir beisammen sind<br>
            Wir gratulieren dir, Geburtstagskind
        </p>
        <p>
            Unsere guten Wünsche haben ihren Grund<br>
            Bitte bleib' noch lange glücklich und gesund<br>
            Dich so froh zu sehen, ist, was uns gefällt<br>
            Tränen gibt es schon genug auf dieser Welt<br>
            Tränen gibt es schon genug auf dieser Welt
        </p>
        <p>
            Montag, Dienstag, Mittwoch, das ist ganz egal<br>
            Dein Geburtstag kommt im Jahr doch nur einmal<br>
            Darum lasst uns feiern, dass die Schwarte kracht<br>
            Heute wird getanzt, gesungen und gelacht<br>
            Heute wird getanzt, gesungen und gelacht
        </p>
    <?php elseif ($tageBis !== null): ?>
        <p>Noch <strong><?php echo $tageBis; ?></strong> <?php echo $tageBis === 1 ? 'Tag' : 'Tage'; ?> bis zu deinem Geburtstag.</p>
    <?php else: ?>
        <p>Bitte gib dein Geburtsdatum ein.</p>
    <?php endif; ?>
</body>
</html>

<?php
// =====================================================================
// 1. Abruf der API
// =====================================================================
$apiUrl    = "https://www.freetogame.com/api/games";
$cacheDatei = __DIR__ . "/spiele.json";   // Sicherungskopie, falls die API nicht erreichbar ist
$fehler    = "";
$hinweis   = "";

// Manche Server lehnen Anfragen ohne User-Agent ab, daher geben wir einen mit.
// Zusätzlich ein Timeout, damit die Seite nicht ewig lädt.
$kontext = stream_context_create([
    "http" => [
        "header"  => "User-Agent: Schulprojekt-PHP\r\n",
        "timeout" => 10,
    ],
]);

// Das @ unterdrückt die PHP-Warnung, wir prüfen das Ergebnis selbst.
$json = @file_get_contents($apiUrl, false, $kontext);

if ($json === false) {
    // API fehlgeschlagen -> gespeicherte Kopie versuchen
    if (file_exists($cacheDatei) && filesize($cacheDatei) > 0) {
        $json = file_get_contents($cacheDatei);
        $hinweis = "Die API war nicht erreichbar. Es werden gespeicherte Daten angezeigt.";
    } else {
        $fehler = "Die API konnte nicht geladen werden und es gibt keine gespeicherten Daten.";
    }
} else {
    // Erfolgreich geladen -> als Sicherung speichern
    @file_put_contents($cacheDatei, $json);
}

// =====================================================================
// 2. Verarbeitung der Daten
// =====================================================================
$spiele = [];   // eigenes Array mit den ausgewählten Informationen

if ($fehler === "") {
    $daten = json_decode($json, true);

    if (!is_array($daten)) {
        $fehler = "Die Antwort der API ist kein gültiges JSON.";
    } else {
        foreach ($daten as $eintrag) {
            $spiele[] = [
                "titel"     => $eintrag["title"]        ?? "unbekannt",
                "genre"     => trim($eintrag["genre"]   ?? "unbekannt"),
                "plattform" => $eintrag["platform"]     ?? "unbekannt",
                "publisher" => $eintrag["publisher"]    ?? "unbekannt",
                "datum"     => $eintrag["release_date"] ?? "unbekannt",
            ];
        }
    }
}

// =====================================================================
// 4. Auswertung (vor dem Formular, weil wir die Genre-Liste brauchen)
// =====================================================================

// a) Anzahl Spiele pro Genre
$proGenre = [];
foreach ($spiele as $spiel) {
    $genre = $spiel["genre"];
    if (isset($proGenre[$genre])) {
        $proGenre[$genre]++;
    } else {
        $proGenre[$genre] = 1;
    }
}
arsort($proGenre);   // Rangliste: meiste Spiele zuerst

// b) Häufigstes Genre
$topGenre = "";
$topAnzahl = 0;
foreach ($proGenre as $genre => $anzahl) {
    if ($anzahl > $topAnzahl) {
        $topGenre = $genre;
        $topAnzahl = $anzahl;
    }
}

// c) Anzahl Spiele pro Plattform
// Manche Spiele haben "PC (Windows), Web Browser" -> beide Plattformen zählen
$proPlattform = [];
foreach ($spiele as $spiel) {
    $plattformen = explode(",", $spiel["plattform"]);
    foreach ($plattformen as $p) {
        $p = trim($p);
        if ($p === "") {
            continue;
        }
        if (isset($proPlattform[$p])) {
            $proPlattform[$p]++;
        } else {
            $proPlattform[$p] = 1;
        }
    }
}
arsort($proPlattform);

// =====================================================================
// 3. Formular auswerten und filtern
// =====================================================================
$gewaehltesGenre = $_GET["genre"] ?? "";
$gefiltert = [];

if ($gewaehltesGenre !== "") {
    // Ungültige Eingabe abfangen: nur Genres erlauben, die es wirklich gibt
    if (!array_key_exists($gewaehltesGenre, $proGenre)) {
        $fehler = "Ungültiges Genre ausgewählt.";
        $gewaehltesGenre = "";
    } else {
        foreach ($spiele as $spiel) {
            if ($spiel["genre"] === $gewaehltesGenre) {
                $gefiltert[] = $spiel;
            }
        }
    }
}

// Hilfsfunktion gegen XSS bei der Ausgabe
function h($text)
{
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
}

// Genre-Liste alphabetisch für das Dropdown
$genreListe = array_keys($proGenre);
sort($genreListe);
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Free-to-Play Spiele – Analyse</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1100px; margin: 20px auto; padding: 0 15px; color: #222; }
        h1 { margin-bottom: 5px; }
        .fehler  { background: #fde2e2; border: 1px solid #e08080; padding: 10px; margin: 10px 0; }
        .hinweis { background: #fff4d6; border: 1px solid #e0c060; padding: 10px; margin: 10px 0; }
        .box { border: 1px solid #ccc; border-radius: 6px; padding: 15px; margin: 15px 0; }
        .diagramme { display: flex; flex-wrap: wrap; gap: 20px; }
        .diagramme .box { flex: 1 1 450px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        th { background: #f0f0f0; }
        tr:nth-child(even) { background: #fafafa; }
    </style>
</head>
<body>

<h1>Free-to-Play Spiele</h1>
<p>Daten von der <a href="https://www.freetogame.com" target="_blank">FreeToGame API</a></p>

<?php if ($hinweis !== ""): ?>
    <div class="hinweis"><?= h($hinweis) ?></div>
<?php endif; ?>

<?php if ($fehler !== ""): ?>
    <div class="fehler"><?= h($fehler) ?></div>
<?php endif; ?>

<?php if (count($spiele) > 0): ?>

    <!-- 3. Formular zur Genre-Auswahl -->
    <div class="box">
        <form method="get" action="">
            <label for="genre">Genre wählen:</label>
            <select name="genre" id="genre">
                <option value="">-- bitte wählen --</option>
                <?php foreach ($genreListe as $genre): ?>
                    <option value="<?= h($genre) ?>" <?= $genre === $gewaehltesGenre ? "selected" : "" ?>>
                        <?= h($genre) ?> (<?= $proGenre[$genre] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <input type="submit" value="Anzeigen">
        </form>
    </div>

    <!-- 4. Auswertung -->
    <div class="box">
        <h2>Auswertung</h2>
        <p>Spiele insgesamt: <strong><?= count($spiele) ?></strong></p>
        <p>Häufigstes Genre: <strong><?= h($topGenre) ?></strong> mit <?= $topAnzahl ?> Spielen</p>

        <h3>Rangliste der Genres</h3>
        <table>
            <tr><th>Platz</th><th>Genre</th><th>Anzahl Spiele</th></tr>
            <?php $platz = 1; ?>
            <?php foreach ($proGenre as $genre => $anzahl): ?>
                <tr>
                    <td><?= $platz ?></td>
                    <td><?= h($genre) ?></td>
                    <td><?= $anzahl ?></td>
                </tr>
                <?php $platz++; ?>
            <?php endforeach; ?>
        </table>
    </div>

    <!-- 5. Diagramme -->
    <div class="diagramme">
        <div class="box">
            <h2>Spiele pro Genre</h2>
            <canvas id="genreChart"></canvas>
        </div>
        <div class="box">
            <h2>Verteilung auf Plattformen</h2>
            <canvas id="plattformChart"></canvas>
        </div>
    </div>

    <!-- Gefilterte Spiele -->
    <?php if ($gewaehltesGenre !== ""): ?>
        <div class="box">
            <h2>Spiele im Genre „<?= h($gewaehltesGenre) ?>" (<?= count($gefiltert) ?>)</h2>
            <table>
                <tr><th>Titel</th><th>Genre</th><th>Plattform</th><th>Publisher</th><th>Erscheinungsdatum</th></tr>
                <?php foreach ($gefiltert as $spiel): ?>
                    <tr>
                        <td><?= h($spiel["titel"]) ?></td>
                        <td><?= h($spiel["genre"]) ?></td>
                        <td><?= h($spiel["plattform"]) ?></td>
                        <td><?= h($spiel["publisher"]) ?></td>
                        <td><?= h($spiel["datum"]) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    <?php endif; ?>

    <script>
        // Daten aus PHP mit json_encode() an JavaScript übergeben
        const genreLabels     = <?= json_encode(array_keys($proGenre)) ?>;
        const genreWerte      = <?= json_encode(array_values($proGenre)) ?>;
        const plattformLabels = <?= json_encode(array_keys($proPlattform)) ?>;
        const plattformWerte  = <?= json_encode(array_values($proPlattform)) ?>;

        // Balkendiagramm: Anzahl der Spiele pro Genre
        new Chart(document.getElementById("genreChart"), {
            type: "bar",
            data: {
                labels: genreLabels,
                datasets: [{
                    label: "Anzahl Spiele",
                    data: genreWerte,
                    backgroundColor: "#4e79a7"
                }]
            },
            options: {
                indexAxis: "y",   // waagerechte Balken, damit die Genre-Namen lesbar sind
                plugins: { legend: { display: false } }
            }
        });

        // Kreisdiagramm: Verteilung auf Plattformen
        new Chart(document.getElementById("plattformChart"), {
            type: "pie",
            data: {
                labels: plattformLabels,
                datasets: [{
                    data: plattformWerte,
                    backgroundColor: ["#4e79a7", "#f28e2b", "#59a14f", "#e15759"]
                }]
            }
        });
    </script>

<?php endif; ?>

</body>
</html>

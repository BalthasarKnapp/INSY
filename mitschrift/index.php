<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    //  include_once("inc/header.php");

    $unixtimestamp = time();
    echo "Unix-Timestamp jetzt: " . $unixtimestamp . "<br>";

    $hohoho = mktime(18, 0, 0, 12, 24, 2026);
    echo "Unix-Timestamp X-Mas: " . $hohoho . "<br>";

    echo "X-Mas (Datum):        " . date('Y-m-d H:i:s', $hohoho) . "<br><br>";

    $today  = new DateTime();
    $xmas   = new DateTime('2026-12-24 18:00:00');
    $daysto = $today->diff($xmas);

    echo "Today:    " . $today->format("Y-m-d") . "<br>";
    echo "X-Mas:    " . $xmas->format("Y-m-d") . "<br>";
    echo "will be:  " . $daysto->format("%y years %m months %d days") . "<br>";
    echo "(insgesamt noch " . $daysto->format("%a") . " Tage)";

    //superglobel &_REQUEST $_GET T$_POS

    //Formular - Datum auswählbar (datepicker)
    // -> unix Timestamp davon ausgeben
    if(isset($_GET['date']) && !empty($_GET['date'])) {
        $date = $_GET['date'];
        function dateToUnixTimestamp($date) {
            $timestamp = mktime(0, 0, 0, substr($date, 5, 2), substr($date, 8, 2), substr($date, 0, 4));
            //$timestamp = strtotime($date);
            return $timestamp;
        }
    }
?>
 <!--XSS angriffe wie: 
    http://127.0.0.1/balthasar.knapp/mitschrift/index.php/%22%3E%3Cscript%3Edocument.write(%22Hallo%22)%3C/script%3E
     kann man mit htmlspecialchars umgehen  -->
<form name="datecalc" method="GET" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8'); ?>">
    <input type="date" name="date">
    <input type="submit" value="berechnen" name="submit" id="submit">

</body>
</html>



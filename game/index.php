<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <?php

        $_3ahit = array(
            array("Firstname => ","Lion", " Lastname => ",  "Paier", " Age => ", 16),
            array("Firstname => ","Janik", " Lastname => ",  "Immler", " Age => ", 17),
            array("Firstname => ","Maximilian", " Lastname => ",  "Hosa", " Age => ", 16),
            array("Firstname => ","Niklas", " Lastname => ",  "Sengstbratl", " Age => ", 16),
        );

        $_3ahit_JSON = json_encode($_3ahit);
        echo $_3ahit_JSON;

        foreach($_3ahit as $student){
            $_3ahit_JSON[] = json_encode($_3ahit,JSON_Force_OBJECT);
        }

        echo "<br><br>";

        $array = [];

        for ($i = 0; $i < 10; $i++) {
            $array[] = rand(1, 100);
        }

        print_r($array);
        echo "<br>";

        sort($array);
        print_r($array);
        echo "<br>";

        rsort($array);
        print_r($array);
        echo "<br>";

        asort($array);
        print_r($array);
        echo "<br>";

        arsort($array);
        print_r($array);
        echo "<br>";

        ksort($array);
        print_r($array);
        echo "<br>";

        krsort($array);
        print_r($array);
        echo "<br>";

    ?>


</body>
</html>
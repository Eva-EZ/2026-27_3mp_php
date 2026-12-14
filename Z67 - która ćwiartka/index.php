<!doctype html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Z67 - która ćwiartka</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<section>
    <h1>Z67 - która ćwiartka</h1>
    <p>Napisz program, który dla danych parametrów a i b równania liniowego y=ax+b określi, przez które ćwiartki układu współrzędnych przebiega wykres tej prostej. Program powinien przyjmować dane z formularza, weryfikować, czy są to liczby, i wyświetlać równanie prostej oraz wynik analizy w czytelny sposób. Zakładamy, że a i b mogą być dowolnymi liczbami rzeczywistymi, a prosta nie jest równoległa do osi Y.
    </p>
    <br>
    <form action="" method="post">
        <label>Parametry równania y = ax + b:</label><br>
        <label for="a"><input type="number" name="a" id="a">a: </label><br>
        <label for="b"><input type="number" name="b" id="b">b: </label><br>
        <input type="submit" value="Wyślij">
    </form>
    <?php
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        if(isset($_POST['a']) && isset($_POST['b'])){
            $a = $_POST['a'];
            $b = $_POST['b'];
            if(!is_numeric($a) || !is_numeric($b)){
                echo "Wartosci muszą byc liczbami!";
            }else{
                $a = floatval($a);
                $b = floatval($b);

                $rownanie = "Y = ". htmlspecialchars($a). "x + b = ". htmlspecialchars($b);

                if ($a == 0) {
                    if ($b > 0)      $cwiartka = "I i II";
                    elseif ($b < 0)  $cwiartka = "III i IV";
                    else             $cwiartka = "żadnej (prosta pokrywa się z osią X)";
                } elseif ($a > 0) {
                    if ($b > 0)      $cwiartka = "I, II i III";
                    elseif ($b < 0)  $cwiartka = "I, III i IV";
                    else             $cwiartka = "I i III (przechodzi przez początek układu)";
                } else {
                    if ($b > 0)      $cwiartka = "I, II i IV";
                    elseif ($b < 0)  $cwiartka = "II, III i IV";
                    else             $cwiartka = "II i IV (przechodzi przez początek układu)";
                }

                $przeciecieY = "punkt (0, " . htmlspecialchars($b) . ")";
                $przeciecieX = ($a != 0) ? "punkt (" . htmlspecialchars(-$b / $a) . ", 0)" : "brak (prosta pozioma)";

            echo "<h3>Równanie prostej:</h3>";
            echo "<p>$rownanie</p>";
            echo "<p>Przecięcie z osią Y: $przeciecieY<br>";
            echo "Przecięcie z osią X: $przeciecieX</p>";
            echo "<h3>Prosta przebiega przez ćwiartki: <strong>$cwiartka</strong></h3>";

            }


        }
    }
    ?>
</section>

</body>
</html>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $imie  = trim($_POST['imie'] ?? '');
    $nazwisko = trim($_POST['nazwisko'] ?? '');

    if ($imie !== '' && $nazwisko !== '') {
        setcookie('imie_nazwisko', "$imie $nazwisko", time() + 30*24*3600, '/');

        $komunikat = "Zapisano do cookie: $imie $nazwisko";
    } else {
        $komunikat = "Uzupełnij oba pola!";
    }
}

$zCookie = $_COOKIE['imie_nazwisko'] ?? '';
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <title>T84b - Przesyłanie danych do uzytkownika</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>T84b - Przesyłanie danych do uzytkownika</h1>
<h2>Autor: Eva Zaczkiewicz 3mp</h2>
<div>
<h3>Formularz – imię i nazwisko</h3>
    <br>

<?php if (!empty($komunikat)): ?>
    <p><b><?= htmlspecialchars($komunikat) ?></b></p>
<?php endif; ?>

<form method="POST" action="">
    <label>Imię: <input type="text" name="imie"></label><br><br>
    <label>Nazwisko: <input type="text" name="nazwisko"></label><br><br>
    <button type="submit">Wyślij</button>
</form>
</div>
<hr>

<h3>Dane z pliku cookie:</h3>
<?php if ($zCookie): ?>
    <p>Imię i nazwisko: <b><?= htmlspecialchars($zCookie) ?></b></p>
<?php else: ?>
    <p><i>Brak danych w cookie (wypełnij formularz).</i></p>
<?php endif; ?>

</body>
</html>
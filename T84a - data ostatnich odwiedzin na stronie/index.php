<?php
$nazwa = 'wizyta';

if (isset($_COOKIE[$nazwa])) {
    echo "Poprzednia wizyta: " . $_COOKIE[$nazwa] . "<br>\n";
} else {
    echo "To Twoja pierwsza wizyta.<br>\n";
}

setcookie($nazwa, date('Y-m-d H:i:s'), time() + 30 * 24 * 3600, '/');

echo "Nowa data zapisana: " . date('Y-m-d H:i:s') . "<br>\n";
?>
<?php
// CORS-Header erlauben (wichtig, falls dein Spiel im Browser / HTML5 läuft)
header("Access-Control-Allow-Origin: *");
header("Content-Type: text/plain");

$datei = 'score.txt';

// Falls die Datei noch nicht existiert, mit 0 anlegen
if (!file_exists($datei)) {
    file_put_contents($datei, '0');
}

// Neuen Wert speichern, wenn ?score=123 übergeben wurde
if (isset($_GET['score'])) {
    $neuerScore = (int)$_GET['score'];
    file_put_contents($datei, $neuerScore, LOCK_EX);
}

// Aktuellen Wert immer zurückgeben
echo file_get_contents($datei);
?>

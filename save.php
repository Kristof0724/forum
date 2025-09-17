<?php
$filename = "data.json";

// Ha nincs fájl, hozzuk létre
if (!file_exists($filename)) {
    file_put_contents($filename, json_encode([]));
}

// JSON beolvasás
$json = file_get_contents($filename);
$data = json_decode($json, true);

// Ha hibás a JSON, induljon üres tömbbel
if (!is_array($data)) {
    $data = [];
}

// Új adat
if (isset($_POST['text'])) {
    $text = trim($_POST['text']);
    if ($text !== "") {
        $data[] = $text;
    }
}

// Mentés JSON-be
file_put_contents($filename, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

// Vissza az indexre
header("Location: index.php");
exit;

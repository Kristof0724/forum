<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    
    <title>JSON Mentés</title>
</head>
<body>
    <h1>Adj meg egy szöveget</h1>
    <form action="save.php" method="post">
        <input type="text" name="text" required>
        <button type="submit">Mentés</button>
    </form>

    <h2>Mentett szövegek</h2>
    <ul>
        <?php
        $filename = "data.json";

        if (file_exists($filename)) {
            $json = file_get_contents($filename);
            $data = json_decode($json, true);

            // Ha a JSON nem tömb, akkor csináljunk üreset
            if (!is_array($data)) {
                $data = [];
            }

            foreach ($data as $item) {
                echo "<li>" . htmlspecialchars($item) . "</li>";
            }
        }
        ?>
    </ul>
</body>
</html>


<?php
if (isset($_POST['import'])) {
    $dbHost = "localhost";
    $dbUser = "root";
    $dbPass = ""; // vide si pas de mot de passe
    $dbName = "datastock"; // change ça !

    $mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);

    if ($mysqli->connect_error) {
        die("❌ Connexion échouée : " . $mysqli->connect_error);
    }

    $fileTmpPath = $_FILES['sql_file']['tmp_name'];

    if ($_FILES['sql_file']['type'] !== 'application/octet-stream' && pathinfo($_FILES['sql_file']['name'], PATHINFO_EXTENSION) !== 'sql') {
        die("❌ Format de fichier non valide. Veuillez choisir un fichier .sql");
    }

    $templine = '';
    $lines = file($fileTmpPath);

    foreach ($lines as $line) {
        if (substr($line, 0, 2) == '--' || trim($line) == '') continue;
        $templine .= $line;
        if (substr(trim($line), -1, 1) == ';') {
            if (!$mysqli->query($templine)) {
                echo "❌ Erreur : " . $mysqli->error . "<br>";
            }
            $templine = '';
        }
    }

    echo "✅ Base de données restaurée avec succès.";
}
?>

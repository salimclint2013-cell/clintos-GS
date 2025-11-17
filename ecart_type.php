<?php
// Connexion à MySQL
$pdo = new PDO('mysql:host=localhost;dbname=datastock', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Fonction pour calculer l’écart-type standard
function ecartTypeStandard(array $valeurs) {
    $n = count($valeurs);
    if ($n < 2) {
        return null;
    }
    $moyenne = array_sum($valeurs) / $n;
    $sommeCarres = 0;
    foreach ($valeurs as $val) {
        $sommeCarres += pow($val - $moyenne, 2);
    }
    return sqrt($sommeCarres / ($n - 1));
}

// Initialiser un tableau de résultats
$ecarts = [];

// Récupérer toutes les références distinctes
$refs = $pdo->query("SELECT DISTINCT ref2 FROM consommation")->fetchAll(PDO::FETCH_COLUMN);

// Pour chaque référence, calculer l'écart-type
foreach ($refs as $ref) {
    $stmt = $pdo->prepare("
        SELECT Janvier, Fevrier, Mars, Avril, Mai, Juin, Juillet, Aout, Septembre, Octobre, Novembre, Decembre
        FROM consommation
        WHERE ref2 = ?
    ");
    $stmt->execute([$ref]);

    $valeurs = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        foreach ($row as $mois => $val) {
            if (is_numeric($val)) {
                $valeurs[] = $val;
            }
        }
    }

    $ecartType = ecartTypeStandard($valeurs);

    if (!is_null($ecartType)) {
        $ecarts[$ref] = $ecartType;
    }
}

// Retourner les résultats au script appelant
return $ecarts;

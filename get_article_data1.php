<?php
// Inclure votre fichier de connexion à la base de données
include('cnx_stock.php');

// Vérifier si la référence est définie dans les paramètres de requête GET
if (isset($_GET['references'])) {
    // Récupérer la référence de la requête
    $reference = $_GET['references'];

    // Effectuer une requête pour récupérer les données de l'article en fonction de la référence
    $sql = "SELECT designation, casier FROM article WHERE ref = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $reference);
    $stmt->execute();
    $result = $stmt->get_result();

    // Vérifier s'il y a des résultats
    if ($result->num_rows > 0) {
        // Récupérer les données de l'article et les envoyer en tant que réponse JSON
        $row = $result->fetch_assoc();
        $msg=array("Cette reference existe deja");
        echo json_encode($row);
     
       
    } else {
        // Si aucune donnée n'est trouvée pour la référence donnée, renvoyer une réponse vide
        echo json_encode([]);
    }
}


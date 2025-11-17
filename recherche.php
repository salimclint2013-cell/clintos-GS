<?php
// Vérifier si la référence est définie dans les paramètres de requête GET
if (isset($_GET['ref'])) {
    // Récupérer la référence et effectuer la recherche (remplacer cela par votre logique de recherche)
    $reference = $_GET['ref'];
    // Effectuer la recherche dans la base de données ou autre source de données
    // Supposons que vous avez une fonction search_reference() qui effectue la recherche
    $resultats = search_reference($reference);

    // Afficher les résultats de la recherche (vous pouvez formater cela comme vous le souhaitez)
    foreach ($resultats as $resultat) {
        echo $resultat['designation'] . '<br>';
        echo $resultat['casier'] . '<br>';
        // Afficher d'autres informations de résultat si nécessaire
    }
}
?>

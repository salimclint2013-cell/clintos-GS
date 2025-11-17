<?php

// Informations de connexion à la base de données
$serverName = "localhost"; // Nom du serveur SQL Server
$connectionOptions = array(
    "Database" => "datastock", // Nom de la base de données
    "Uid" => "", // Nom d'utilisateur SQL Server
    "PWD" => "" // Mot de passe SQL Server
);

// Établir la connexion
$con = sqlsrv_connect($serverName, $connectionOptions);

// Vérifier la connexion
if ($con === false) {
    die(print_r(sqlsrv_errors(), true));
}else{

    echo "connection a la base donnee sql server reussie";
}



// Fermer la connexion



<?php
$mysqlDumpPath = 'C:\\xampp\\mysql\\bin\\mysqldump.exe'; // Double antislashes
$host = 'localhost';
$user = 'root';
$database = 'datastock';
$date = date('Y-m-d_H-i-s');
$backupFile = "C:\\xampp\\htdocs\\datastock_$date.sql";
// Commande mysqldump sans mot de passe
#$command = "mysqldump -u $user $database > $backup_file";

$command = "\"$mysqlDumpPath\" -u $user $database > \"$backupFile\" 2>&1";

// Exécuter la commande
$output = null;
$return_var = null;
exec($command, $output, $return_var);

if ($return_var === 0) {
    echo "✅ Sauvegarde réussie : $backupFile\n";
} else {
    echo "❌ Erreur lors de la sauvegarde.\n";
}
?>

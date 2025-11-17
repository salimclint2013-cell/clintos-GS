<?php
exec("whoami", $output, $return_var);
echo "<pre>";
print_r($output);
echo "</pre>";
echo "Code de retour : $return_var";
?>

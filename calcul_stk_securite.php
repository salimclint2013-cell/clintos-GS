<?php
include('cnx_stock.php');
include('zp.php');

$ecarts = include('ecart_type.php');

foreach ($ecarts as $ref => $ecartType) {
    //$result = normInv(0.98); // tu peux personnaliser mu et sigma si nécessaire

    $sql = "UPDATE consommation
            SET coef_z = ROUND($result, 4),
                ecart_p = ROUND($ecartType, 4),
                stk_mini=Cmoy_max*DmL,
                stk_securite=ROUND((coef_z*ecart_p*sqrt(DmL)),2),
                stk_alerte=ROUND((stk_mini+stk_securite),0)
            WHERE ref2 = '$ref'";

    $req = mysqli_query($con, $sql);

    if ($req) {
        echo "Mise à jour réussie pour $ref<br>";
    } else {
        echo "Échec de mise à jour pour $ref<br>";
    }
}

<?PHP
session_start();
include 'cnx_stock.php';

if(isset($_POST["nom"]) && isset($_POST["mdp"])&& isset($_POST["cle"]))
{

    $nom=$_POST["nom"];
    $mdp=$_POST["mdp"];
    $cle_activation=$_POST["cle"];
    
    if($cle_activation==='xox2024sos4833'){

        $sql1="update user set actif=1, cle_activation='$cle_activation' where Nom='$nom' and Motpasse='$mdp'";
        $user1=mysqli_query($con,$sql1);     
        
    }else{
        
        echo "votre cle est incorrect cliquer sur ce lien ci-dessous pour corriger votre cle "; 
        echo'<br>';
        echo '<a href="activation.html" class="btn btn-primary" target="_blank">Retour activation</a>';
        echo'<br>';
    }

   $sql2="select * from user where Nom='$nom' and actif=1 and cle_activation='$cle_activation' and Motpasse='$mdp' ";
  $user2=mysqli_query($con,$sql2);
  $rowcount=mysqli_num_rows($user2);

 if($rowcount)
 {
    echo "Votre compte est active.cliquer sur ce lien ci-dessous pour vous connectez";
    echo'<br>';
    echo '<a href="index.html" class="btn btn-primary" target="_blank">connectez-vous</a>';
 }else{
echo"votre compte est non activer veriffier votre nom ou votre mot de passe ou votre cle";
echo'<br>';
echo '<a href="activation.html" class="btn btn-primary" target="_blank">Retour activation</a>';
 }
}


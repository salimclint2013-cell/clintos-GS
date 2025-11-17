<?PHP

session_start();



include ('cnx_stock.php');
$sql0="CREATE TABLE if not exists`user` (
	`id` INT(11) NOT NULL AUTO_INCREMENT,
	`Nom` VARCHAR(50) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
	`Prenom` VARCHAR(50) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
	`Motpasse` VARCHAR(20) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
	`Email` VARCHAR(100) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
	`date_inscription` DATE NULL DEFAULT NULL,
	`actif` TINYINT(1)  NULL DEFAULT '0',
	`cle_activation` VARCHAR(255) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
	PRIMARY KEY (`id`) USING BTREE
)
COLLATE='latin1_swedish_ci'
ENGINE=InnoDB
AUTO_INCREMENT=9
;";

$req0=mysqli_query($con,$sql0);

if(isset($_POST["nom"]) && isset($_POST["mdp"]))
	
    {


		$nom=$_POST["nom"];
		$mdp=$_POST["mdp"];
		
		$_SESSION['Nom']=$nom;
		

		
	//mysqli_query($con,"select* from user");
	
		$sql="select * from user where Nom ='$nom'   AND Motpasse ='$mdp'";
		//$reqs=$con->prepare($sql);
		//$reqs->execute();
	
		$req=mysqli_query($con,$sql);
		$rowcount=mysqli_num_rows($req);
		
		if($rowcount===0) {
			echo "votre nom ou votre mot de passe est incorrect,cliquer sur ce lien ci-dessous pour s'inscrire ou repetter l'operation";
			echo'<br>';
			echo '<a href="index.html" class="btn btn-primary" target="_blank">connection votre commpte</a>';
		}
	
      
	  //nouveau code
	  $user=mysqli_fetch_assoc($req);
	  if($user){
	$date_inscription = new DateTime($user['date_inscription']);
    $date_actuelle = new DateTime();
    $interval = $date_inscription->diff($date_actuelle);
	$actif=$user['actif'];
	$cle_activation=$user['cle_activation'];
	
	
    if($actif==0 & $interval-> m>=6){
		echo "votre periode d'essai est terminee veuillez cliquer sur ce lien ci-dessous pour activer votre compte";
		echo'<br>';
		echo '<a href="activation.html" class="btn btn-primary" target="_blank">activer votre compte</a>';	
		echo'<br>';
	}elseif($actif==1){
		echo "votre compte est activé cliquer sur ce lien ci-dessous pour commencer";
		echo '<br>';
		echo '<a href="stock_test4.php" class="btn btn-primary" target="_blank">Menu de gestion stock votre compte est activé</a>';
	}
    else
	{
	echo "vous etes encours de periode d'essai cliquer sur ce lien ci-dessous pour continuer";	
    echo '<br>';
	echo '<a href="stock_test4.php" class="btn btn-primary" target="_blank">Menu de gestion stock votre compte est non activer</a>';
	}
	
	  }
	  //fin nouveau code
		}
		
	
    

	
	mysqli_close($con);



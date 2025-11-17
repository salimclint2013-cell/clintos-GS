<?PHP
//session_start();

include ('cnx_stock.php');
$sql10="CREATE DATABASE IF NOT EXISTS `datastock` /*!40100 COLLATE 'latin1_swedish_ci' */";
$req10=mysqli_query($con,$sql10);


$sql0="CREATE TABLE if not exists `user` (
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

if(isset($_POST["Nom1"]) && isset($_POST["Prenom1"]) && isset($_POST["Email1"]) && isset($_POST["Motpasse"])&& isset($_POST["Valider"]))
	
    {
	
		$nom= $_POST["Nom1"];
		$prenom= $_POST["Prenom1"];
		$mail= $_POST["Email1"];
		$motpasse= $_POST["Motpasse"];
		$date_inscription = date('Y-m-d');
		
	
		$sql="INSERT INTO user(Nom,Prenom,Email,Motpasse,date_inscription) values('$nom','$prenom','$mail','$motpasse','$date_inscription')";
	
		
		
		//$options=array();
		
		$req=mysqli_query($con,$sql);
		
		if($req)
		{
			echo'<br>';
			echo "insertion éffectuée avec succés vous pouvez vous connectez";
			//echo $req['nom'];
			//echo $req['prenom'];
			//header("Location: connect.php");
		}
		else
		{
			echo'<br>';
			echo "insertion non effectuée";
		}	
		
    }

    //mysqli_refresh($con);
mysqli_close($con);



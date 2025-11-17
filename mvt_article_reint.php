<?PHP
session_start();

// Vérifiez si l'utilisateur est connecté
if (!isset($_SESSION['Nom'])) {
   
}



include('cnx_stock.php');


//creation table sorties

//include ('cnx.php');



$sql3="CREATE TABLE IF NOT EXISTS Mvt_Article(
numbsm varchar(50) ,
ref varchar(30),
Mouvement varchar(50),
Responsable varchar(50),
Date_mvt date ,
prix_achat float,
cosom float,
taux float,
taux_c float,
qte_mvt float)";
$req3=mysqli_query($con,$sql3);


if($req3)
{

}else
{

}




if(isset($_POST["ref"])  && isset($_POST["qte"])  && isset($_POST["numbsm"]) && isset($_POST["date_mvt"])&& isset($_POST["mouvement"]))

    {
   // $tablo[]=$data;
    //$nb=count(table1);
    //for($i=1;$i<3;$i++)
    

        $numbsm= $_POST['numbsm'];
        $datemvts=$_POST['date_mvt'];
		$references= $_POST['ref'];
		$quantites=$_POST['qte'];
        $mouvements=$_POST['mouvement'];
	
        $nom = $_SESSION['Nom'];
	    

	   
       
foreach($numbsm as $index => $numbsms)
{
		//mysqli_query($con,"select* from clients");
         $s_numbsm=$numbsms;

        $s_references = $references[$index];
        $s_quantites= $quantites[$index];
        $s_datemvts= $datemvts[$index];
      //  $s_responsables= $responsables[$index];
        $s_mouvements= $mouvements[$index];


		$sql2="INSERT INTO Mvt_Article(numbsm,ref,qte_mvt,Date_mvt,Mouvement,Responsable) values ('$s_numbsm','$s_references','$s_quantites','$datemvts','$s_mouvements','$nom')";

    $requete=mysqli_query($con,$sql2);
    
    $sql1="CREATE DEFINER=`root`@`localhost` PROCEDURE if not exists`mise_a_jour_reint`(
      IN `Param1` VARCHAR (30),
      IN `Param2` VARCHAR(50),
      IN `Param3` float
    )
    LANGUAGE SQL
    NOT DETERMINISTIC
    CONTAINS SQL
    SQL SECURITY DEFINER
    COMMENT ''
    UPDATE article,mvt_article
    SET article.stock=article.stock+mvt_article.qte_mvt
    
    WHERE article.ref=Param1 AND mvt_article.numbsm=Param2 AND mvt_article.qte_mvt=Param3";
    $req1=mysqli_query($con,$sql1);

    $sql4="call mise_a_jour_reint('$s_references','$s_numbsm','$s_quantites')";
    $req4=mysqli_query($con,$sql4);
    
    
}


		if($requete)
		{
			echo "insertion effectuée avec succé";


		}

		else
		{
			echo "insertion non effectuer";
		}
		// appel procedure mise à jour qte stock de chaque bon sortie
//$sql2="call miseajour('$s_references')";
//$req2= mysqli_query($con,$sql2);



  
}
//fin php
mysqli_close($con);

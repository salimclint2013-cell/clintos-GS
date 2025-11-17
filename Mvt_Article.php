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
    
    $sql1="CREATE DEFINER=`root`@`localhost` PROCEDURE if not exists`mise_a_jour`(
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
    SET article.stock=article.stock-mvt_article.qte_mvt
    
    WHERE article.ref=Param1 AND mvt_article.numbsm=Param2 AND mvt_article.qte_mvt=Param3";
    $req1=mysqli_query($con,$sql1);

    $sql4="call mise_a_jour('$s_references','$s_numbsm','$s_quantites')";
    $req4=mysqli_query($con,$sql4);
    
    
}
$sql27="DROP TABLE if EXISTS consommation";
$req27=mysqli_query($con,$sql27);

$sql15="CREATE DEFINER=`root`@`localhost` PROCEDURE if not exists  `AJOUT_TABLE`(
	IN `Param1` VARCHAR(50)
)
LANGUAGE SQL
NOT DETERMINISTIC
CONTAINS SQL
SQL SECURITY DEFINER
COMMENT ''
CREATE TABLE if not exists consommation
SELECT 
  a.ref2,
  SUM(CASE WHEN MONTH(m.date_mvt) = 1 THEN m.qte_mvt ELSE 0 END) AS Janvier,
  SUM(CASE WHEN MONTH(m.date_mvt) = 2 THEN m.qte_mvt ELSE 0 END) AS Fevrier,
  SUM(CASE WHEN MONTH(m.date_mvt) = 3 THEN m.qte_mvt ELSE 0 END) AS Mars,
  SUM(CASE WHEN MONTH(m.date_mvt) = 4 THEN m.qte_mvt ELSE 0 END) AS Avril,
  SUM(CASE WHEN MONTH(m.date_mvt) = 5 THEN m.qte_mvt ELSE 0 END) AS Mai,
  SUM(CASE WHEN MONTH(m.date_mvt) = 6 THEN m.qte_mvt ELSE 0 END) AS Juin,
  SUM(CASE WHEN MONTH(m.date_mvt) = 7 THEN m.qte_mvt ELSE 0 END) AS Juillet,
  SUM(CASE WHEN MONTH(m.date_mvt) = 8 THEN m.qte_mvt ELSE 0 END) AS Aout,
  SUM(CASE WHEN MONTH(m.date_mvt) = 9 THEN m.qte_mvt ELSE 0 END) AS Septembre,
  SUM(CASE WHEN MONTH(m.date_mvt) = 10 THEN m.qte_mvt ELSE 0 END) AS Octobre,
  SUM(CASE WHEN MONTH(m.date_mvt) = 11 THEN m.qte_mvt ELSE 0 END) AS Novembre,
  SUM(CASE WHEN MONTH(m.date_mvt) = 12 THEN m.qte_mvt ELSE 0 END) AS Decembre,
  stock_initiale,stock,pump,taux,taux_c,Mouvement,DATE_FORMAT(date_mvt,'%Y') AS annee,
  ROUND((
  SUM(CASE WHEN MONTH(m.date_mvt) = 1 THEN m.qte_mvt ELSE 0 END)+
  SUM(CASE WHEN MONTH(m.date_mvt) = 2 THEN m.qte_mvt ELSE 0 END)+
  SUM(CASE WHEN MONTH(m.date_mvt) = 3 THEN m.qte_mvt ELSE 0 END)+
  SUM(CASE WHEN MONTH(m.date_mvt) = 4 THEN m.qte_mvt ELSE 0 END)+
  SUM(CASE WHEN MONTH(m.date_mvt) = 5 THEN m.qte_mvt ELSE 0 END)+ 
  SUM(CASE WHEN MONTH(m.date_mvt) = 6 THEN m.qte_mvt ELSE 0 END)+
  SUM(CASE WHEN MONTH(m.date_mvt) = 7 THEN m.qte_mvt ELSE 0 END)+
  SUM(CASE WHEN MONTH(m.date_mvt) = 8 THEN m.qte_mvt ELSE 0 END)+
  SUM(CASE WHEN MONTH(m.date_mvt) = 9 THEN m.qte_mvt ELSE 0 END)+ 
  SUM(CASE WHEN MONTH(m.date_mvt) = 10 THEN m.qte_mvt ELSE 0 END)+ 
  SUM(CASE WHEN MONTH(m.date_mvt) = 11 THEN m.qte_mvt ELSE 0 END)+
  SUM(CASE WHEN MONTH(m.date_mvt) = 12 THEN m.qte_mvt ELSE 0 END) 
)/12,0) AS Cmoy_max,DmL




  
  
  
FROM 
  mvt_article m
JOIN 
  article a ON m.ref = a.ref
  WHERE Mouvement LIKE Param1
GROUP BY 
  a.ref2
ORDER BY 
  a.ref2";
  $req15=mysqli_query($con,$sql15);
  $sql16="CALL AJOUT_TABLE('SORTIE')";
  $req16=mysqli_query($con,$sql16);

  $sql25="CREATE DEFINER=`root`@`localhost` PROCEDURE if not exists`CALCUL_TAUX`(
	IN `Param1` VARCHAR(50)
    
)
LANGUAGE SQL
NOT DETERMINISTIC
CONTAINS SQL
SQL SECURITY DEFINER
COMMENT ''
UPDATE consommation


SET taux = ROUND((Cmoy_max/((stock_initiale + stock)/2))*100,2), taux_c=ROUND(stock/Cmoy_max,0)

WHERE Mouvement=Param1";

$req25=mysqli_query($con,$sql25);
$sql26="CALL CALCUL_TAUX('SORTIE')";
$rq26=mysqli_query($con,$sql26);

$sql30="ALTER TABLE consommation ADD coef_z DOUBLE ";
$req30=mysqli_query($con,$sql30);
$sql31="ALTER TABLE consommation ADD ecart_p DOUBLE";
$req31=mysqli_query($con,$sql31);
$sql32="ALTER TABLE consommation ADD stk_securite DOUBLE";
$req32=mysqli_query($con,$sql32);

$sql34="ALTER TABLE consommation ADD stk_mini DOUBLE";
$req34=mysqli_query($con,$sql34);
$sql35="ALTER TABLE consommation ADD stk_alerte DOUBLE";
$req35=mysqli_query($con,$sql35);
include('calcul_stk_securite.php');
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

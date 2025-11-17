<?PHP
//session_start();
//$name=$_SESSION['nom'];
include ("cnx_stock.php");
if(isset($_POST["nom"]) && isset($_POST["mdp"]))
	
    {


		$nom=$_POST["nom"];
		$password=$_POST["mdp"];
		
		

		
	//mysqli_query($con,"select* from user");
	
		$sql="select * from user where Nom ='$nom' AND Motpasse='$password'";
		//$reqs=$con->prepare($sql);
		//$reqs->execute();
	
		$req=mysqli_query($con,$sql);
		 $rowcount=mysqli_num_rows($req);
        
     if($rowcount<>1){
        echo '<script>';
        echo 'alert("votre nom et mot de passe est incorrect,veuillez créer votre compte")';
        echo '<br>';
        echo '</script>';
        
     



       
      
        }else{
		
	header("Location: stock_test2.php");
	echo $rowcount;
      }
		}
		
	
    

	
	mysqli_close($con);



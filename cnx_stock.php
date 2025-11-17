<?PHP


$user="root";
$mdp="";
$db="datastock";
$server="localhost";

            
              

$con=mysqli_connect($server,$user,$mdp,$db);



if($con)
{
	
//echo "connexion etablie avec succés";	
	
	
}else 
{
die(mysqli_connect_error());
	
}






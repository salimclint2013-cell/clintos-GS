<?PHP
include ('cnx_stock.php');
$sql="SELECT* from Article";
$req=mysqli_query($con,$sql);
//$rowcount=mysqli_num_rows($req);

if($req)
while($data=mysqli_fetch_array($req))

{
$valeur1=$data["ref"];
$valeur2=$data["designation"];

}

?>

<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<doctype html/>
<html>
<head>
<title>Mouvement_Article</title>
<meta charset="utf-8">
<body>



<div id="myModal2" class="modal">
  <div class="modal-content">
    <span onclick="closeModal3()" style="float:right;cursor:pointer;">&times;</span>

<form action="Mvt_Article.php" method="POST" id="form1">
<fieldset>
<legend> Bon Sortie</legend>
<label>numBSM</label><input type= "text1" name="numbsm" placeholder="numero Bon sortie" required /><br>
<label>Date</label><input type="date" name="date_mvt"  id="date_mvt" required/><br>
</fieldset>
</body>
</head>



<table class="responsive-table" method="post" name="table1" id="table1" >

<tr>
<th>Bon_sortie</th>
<th>Reference</th>
<th>Quantite</th>
<th>Mouvement</th>
</tr>

<tbody  id="tbody1">
<tr id="tr1">
<td id="td1"><input type= "text" name="numbsm[]" id="numbsm"/></td>
<td id="td1"><?PHP echo'<select name="ref[]"  id="ref"><option> '.$valeur1.'</option></select>';?></td>
<td id="td1"><input type= "text" name="qte[]" id="qte"/></td>
<td id="td1"><input type= "text" name="mouvement[]" id="mouvement"/></td>
</tr>
</tbody>
<tfoot >
</tfoot>
</table>
</form>
</div>
</div>
</html>



 <script>
  // Fonction pour ouvrir la fenêtre modale
  function openModal3() {
        document.getElementById('myModal2').style.display = 'block';
    }

    // Fonction pour fermer la fenêtre modale
    function closeModal2() {
        document.getElementById('myModal2').style.display = 'none';
        window.location.reload();
    }  
 </script>  
  
</body>
</html>

<input class="btn btn-primary pull-left" style=" background-color: 086b24; color: white; padding: 3px 8px; text-align: center;display: inline-block; font-size: 16px;cursor: pointer;" button type="button" value="Detail Facture"onclick="window.location.href='selectfacturenew.php'";/>
<button class="btn btn-primary pull-left" style=" background-color: #0d469b; color: white; padding: 3px 8px; text-align: center;display: inline-block; font-size: 16px;cursor: pointer;" onclick="AJOUTER()">Ajouter une ligne</button>


<script>

function AJOUTER() {
    var table = document.getElementById("tbody1");
	var textBox=document.createElement('input');


	var row=table.insertRow(-1);

    var cell1 = row.insertCell(0);
    var cell2 = row.insertCell(1);
    var cell3 = row.insertCell(2);
    var cell4 = row.insertCell(3);
	

   


    cell1.innerHTML='<td id="td1"><input type= "text" name="numbsm[]" id="numbsm"/></td>';
	cell2.innerHTML='<td id="td1"><?PHP echo'<select name="ref[]"  id="ref"><option> '.$valeur1.'</option></select>';?></td>';
	cell3.innerHTML='<td id="td1"><input type= "text" name="qte[]" id="quantite"/></td>';
  cell4.innerHTML='<td id="td1"><input type= "text" name="mouvement[]" id="mouvement"/></td>';
	



}


</script>
<STYLE>
table
{border:1px solid blue;
border-collapse:collapse;
cellpadding="10";
widht="70%";
}
th
{


border:1px solid black;
padding:10px;
background-color:1c227c;
color:ffffff;
}
td
{

border:1px solid black;
padding:12px;
}
input text
{
border-collapse:collapse;
}

input[type="text1"]
{
border-radius :2px;
padding:1px;
width:30%;
background-color:#ffff;
margin:3px;
}

div.c {
  
  float:left: 40;
 font-size:14px;
 font-weight: bold;
 border: 2px solid black;
   padding: 10px;
  
  
}
.container {
            width: 100%;
            overflow: hidden;
}
.form-container {
            width: 48%; /* Réserve 48% de la largeur du conteneur pour chaque formulaire */
            float: left; /* Aligner à gauche */
            margin-right: 2%; /* Marge de 2% entre les formulaires */
        }
div.b {
 float:right:50;
font-size:14px;
  right: 100;
 
 
  font-weight: bold;
  padding: 10px;
  

}  
.curseur-main {
  cursor: pointer;
}

label {
width :5%;
display: inline-block;
text-align:left;


}
div.a {
  position: absolute;
  left: 40;
  width: 500px;
  height: 120px;
}

</style>

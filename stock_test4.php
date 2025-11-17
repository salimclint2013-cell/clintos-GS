<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/izimodal/1.5.1/js/iziModal.min.js"></script>

    <title>Ma Page avec Barre de Menu</title>
    <style>
        /* Style CSS pour la barre de menu */
        nav ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

nav ul li {
    display: inline-block;
    position: relative;
}
nav {
            background-color: #3e22bb;
            color: #fff;
            padding: 10px;
        }

nav ul li a {
    display: block;
    padding: 10px 20px;
    text-decoration: none;
    color: #ffffff;
    background-color: #3e22bb;
}

nav ul li ul {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    background-color: #fff;
    border: 1px solid #ccc;
}

nav ul li:hover ul {
    display: block;
}

nav ul li ul li {
    display: block;
}
.modal {
        display: none;
        position: fixed;
        z-index: 1;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0,0,0,0.4);
    }
    .modal-content {
        background-color: #fefefe;
        margin: 15% auto;
        padding: 20px;
        border: 2px solid #888;
        width: 80%;
    }
    input[type="text"]
{
border-radius :5px;
padding:5px;
width:60%;
background-color:#ffff;
margin:5px;
}
input[type="double"]
{
border-radius :5px;
padding:5px;
width:60%;
background-color:#ffff;
margin:5px;
}
label {
width :10%;
display: inline-block;
text-align:left;


}
legend{
font-size:0.8cm;
margin-bottom:10px;
}
input[type="submit"]
{

padding:10px;
font-size:18px
border=1px solid #16a085;
border-radius:2px;
margin-top:8px;
width:100%;
font-size:20px;
font-style:bold


}
.curseur-main {
  cursor: pointer;
}
table
{border:1px solid blue;
border-collapse:collapse;
cellpadding="10";
widht="70%";
}
th
{
    background-color: #04AA6D;
  color: white;

border:1px solid black;
padding:5px;
width: 50px;

}

td
{

border:1px solid black;
padding-top:5px;
}
input text
{
border-collapse:collapse;
width:30%;
}

input[type="text1"]
{
border-collapse:collapse;
border-radius :2px;
padding:1px;
width:95%;
background-color:#ffff;
margin:3px;
}
input[type="double"]
{
border-collapse:collapse;
border-radius :2px;
padding:1px;
width:95%;
background-color:#ffff;
margin:3px;
}
label {
width :5%;
display: inline-block;
text-align:left;


}
</style>
</head>
<body>
<nav>
    <ul>
        <li><a href="#">Sauvegarde</a>
        <ul>
        <li><a href="sauvegarde.php">Sauvegarde_Donnees</a></li>
        <li><a href="restaure.html">Restaurer_Donnees</a></li>
       
        
        </ul>
    </li>
        <li>
            <a href="#">Articles</a>
            <ul>
            <li><a href="cart.html">Création Article</a></li>
                <li><a href="consultation.html">Consultation Article</a></li>
                <li><a href="fiche_mvt.html">Fiche Mouvement Article</a></li>
                <li><a href="importer_article.php">Importation Articles</a></li>
            </ul>
        </li>
        <li>
            <a href="#">Mouvement Stock</a>
            <ul>
                <li><a href="sortie.html">Les Sorties</a></li>
                <li><a href="entree.html">Les Entrées</a></li>
                <li><a href="reint.html">Reintegrations</a></li>
                <li><a href="etat_mouvement_download.php">Etat Mouvement Export Excel</a></li>
                <li><a href="Etat_article_rotation.php">Etat Articles en Rotation Stock</a></li>
                <li><a href="risque_stock.php">Etat Articles Risque_Repture_Stock</a></li>
                <li><a href="Etat_article_couverture.php">Etat Articles Excedentaire</a></li>
                <li><a href="article_sans_mvt.php">Etat Articles Sans Mouvement</a></li>
                <li><a href="consom_mois.php">Consommation_Mensuelle</a></li>
                
            </ul>
        </li>
        <li>
            <a href="#">Besoins-Appros</a>
            <ul>
            <li><a href="calcul_stk_securite.php">Calcul_stock_securite</a></li>
            <li><a href="etat_des_stocks.php">Etat_Des_Stocks</a></li>
            <li><a href="etat_des_besoins.php"> Etat_Des_Besoins </a></li>
            
            </ul>
        </li>    

        <li>
            <a href="#">Inventaire</a>
            <ul>
            <li><a href="inventaire.html">Inventaire_Article</a></li>
            <li><a href="etat_inventaire.php">Etat_Inventaire_Article</a></li>
            <li><a href="importer_inventaire.php">Basculer l'inventaire</a></li>
            
            </ul>
        </li>    
    </ul>
</nav>



  


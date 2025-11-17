<!DOCTYPE html>
<html>
<head>
<title>Bootstrap Example</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.0/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js"></script>
</head>
<body>
<div  style="text-align: center;border-radius: 2px;" >
<legend style="border-radius: 1px;background-color: rgb(65, 65, 230);color: azure;">Telechargement</legend>
<form id="form1"action="pdftest.php"method="POST">
        <fieldset>
        
        
        <label>Bon Reception </label><input type= "text" name="numbr" autocomplete="off"  placeholder="Numero Bon"required/></br>
        
        <input type="submit"  class="curseur-main" name="download"style="background-color: #0b6123; color:white" value="download"/><br>

</fieldset>
</form>
</div>
    
</body>
</html>

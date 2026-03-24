<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario</title>
</head>
 
<body>
 
<h3>EJEMPLO DE RECOGIDA DE DATOS SIN COMPROBACIÓN (FORMULARIO)</h3>
 
<!--permite ingresar y enviar los datos-->
<form method="post" action="">
    <label>Escriba su nombre: </label>
    <input type="text" name="nombre"><br><br>
 
    <label>Escriba su edad: </label>
    <input type="number" name="edad"> años<br><br>
 
    <input type="submit" value="Enviar">
    <input type="reset" value="Restablecer">
</form>
 
<hr>
 
<?php
// Confirma de que se haya enviado datos
if ($_SERVER["REQUEST_METHOD"] == "POST") {
 
    //Recoge aquellos datos
    $nombre = $_POST["nombre"];
    $edad = $_POST["edad"];
 
    // Visualiza lo digitado por el usuario
    echo "<h4>Datos recibidos:</h4>";
    echo "Nombre: " . $nombre . "<br>";
    echo "Edad: " . $edad . " años";
}
?>
 
</body>
</html>
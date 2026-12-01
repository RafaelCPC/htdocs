<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validación Regex</title>
    <?php
        ini_set("display errors", 1);
        error_reporting(E_ALL);

        include "/opt/lampp/htdocs/4_ArraysForm/validacion/Validacion_Regex/recursos/depurar.php";
    ?>
</head>
<body>
    
    <?php 
       /*  if($_SERVER["REQUEST_METHOD"] == "POST") {
            if(isset($_POST["validaciones"]) && ($_POST["validaciones"] == "ej1")) {
                
            }
        } */
    ?>

    <h2>Ejercicio 2</h2>
    <form action="" method="post">
        <input type="hidden" name="validaciones" value="ej2">
        <label for="telefono">Teléfono</label>
        <input type="text" name="telefono" id="telefono"> <br> <br>
        <label for="telefono">DNI</label>
        <input type="text" name="dni" id="dni"> <br> <br>
        <input type="submit" value="Enviar">
    </form>
    <?php 
        if($_SERVER["REQUEST_METHOD"] == "POST") {
            if(isset($_POST["validaciones"]) && ($_POST["validaciones"] == "ej2")) {
                $tempTel = (depurar($_POST["telefono"]) ?? "");
                $tempDni = (depurar($_POST["dni"]) ?? "");

                $tel = ""; $dni = "";
                $tel_error = ""; $dni_error = "";
                
                if ($tempTel  == ""){
                    $tel_error = "No se ha introducido un número de telefono";
                } else {
                    $tempTel = preg_replace("/(\+34)?\W/"," ", $tempTel); 
                    $val = (preg_match("/[6789]/", $tempTel) ? "<p> Telefono: $tel </p>" : "<p> $tel_error </p>");
                    
                    if(!$val) $tel_error = "No se ha introducido un número correcto";          
                    else $tel = $tempTel; 
                }

                $cadena = "TRWAGMYFPDXBNJZSQVHLCKE"; $res = "";
                if($tempDni == "") {
                    $dni_error = "No se ha introducido un DNI";
                } else {
                    $numCor = intval($tempDni);
                    $numCor = $numCor % 23;
                    
                    $res = substr($cadena, $numCor, 1);
                    echo (preg_match("/\d{8}[". strtolower($res) . $res . "]/", $tempDni)) ? "<p> DNI: $tempDni </p>" : "<p> No se ha introducido un DNI correcto </p>";
                }
                echo ($tel != "") ? "<p> Telefono: $tel </p>" : "<p> $tel_error </p>";
            }
        }
    ?>

    <h2>Ejercicio 3</h2>
    <form action="" method="post">
        <input type="hidden" name="validaciones" value="ej3">
        <label for="telefono">Nombre: </label>
        <input type="text" name="nombre" id="nombre"> <br> <br>
        <label for="telefono">IBAN: </label>
        <input type="text" name="iban" id="iban"> <br> <br>
        <input type="submit" value="Enviar">
    </form>

        <?php 
        if($_SERVER["REQUEST_METHOD"] == "POST") {
            if(isset($_POST["validaciones"]) && ($_POST["validaciones"] == "ej3")) {
                $tempNombre = (depurar($_POST["nombre"]) ?? "");
                $tempIban = (depurar($_POST["iban"]) ?? "");

                $nombre = ""; $iban = "";
                $nombre_error = ""; $iban_error = "";
                
                if ($tempNombre  == ""){
                    $nombre_error= "No se ha introducido un nombre";
                } else {
                    echo $tempNombre;
                   echo (preg_match("/[a-zA-Z]{2,60}/", $tempNombre)) ? "<p> Nombre: $tempNombre </p>" : "<p> No es un nombre válido </p>";
                }
            }
        }
    ?>
</body>
</html>
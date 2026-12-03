<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validación Regex</title>
    <?php
        ini_set("display errors", 1);
        error_reporting(E_ALL);
        include "./recursos/depurar.php"
    ?>
</head>
<body>

    <?php 
        $tempTel = ""; $tempDni = "";

        $tel = ""; $dni = ""; $resTel = false; $resDni = false;
        $tel_error = ""; $dni_error = "";

        if($_SERVER["REQUEST_METHOD"] == "POST") {
            if(isset($_POST["validaciones"]) && ($_POST["validaciones"] == "ej2")) {
                $tempTel = (depurar($_POST["telefono"]) ?? "");
                $tempDni = (depurar($_POST["dni"]) ?? "");
                
                if ($tempTel  == ""){
                    $tel_error = "No se ha introducido un número de telefono";
                } else {
                    $tel_error = "No se ha introducido un número de telefono correcto";

                    $tempTel = preg_replace("/(\+34)?\W/"," ", $tempTel); 
                    $tempTel = trim($tempTel);
                    
                    $resTel = (preg_match("/^[6789]\d{2}\s?\d{3}\s?\d{3}$/", $tempTel));
                }

                $cadena = "TRWAGMYFPDXBNJZSQVHLCKE"; $res = "";
                if($tempDni == "") {
                    $dni_error = "No se ha introducido un DNI";
                } else {
                    $dni_error = "No se ha introducido un DNI correcto";

                    $numCor = intval($tempDni);
                    $numCor = $numCor % 23;
                    
                    $res = substr($cadena, $numCor, 1);
                    $resDni = (preg_match("/^\d{8}[". strtolower($res) . $res . "]$/", $tempDni));
                }

                $tel = $tempTel; $dni = $tempDni;
        }
    }
    ?>

    <h2>Ejercicio 2</h2>
    <form action="" method="post">
        <input type="hidden" name="validaciones" value="ej2">
        <label for="telefono">Teléfono</label>
        <input type="text" name="telefono" id="telefono" value="<?= htmlspecialchars($tel) ?>"> <br> <br>
        <label for="dni">DNI</label>
        <input type="text" name="dni" id="dni" value="<?= htmlspecialchars($dni) ?>"> <br> <br>
        <input type="submit" value="Enviar">
    </form>

    <?php 
    if($_SERVER["REQUEST_METHOD"] == "POST") {
        if(isset($_POST["validaciones"]) && ($_POST["validaciones"] == "ej2")) {

            echo ($resTel) ? "<p> Telefono: $tel </p>" : "<p> $tel_error </p>";    
            echo ($resDni) ? "<p> DNI: $dni </p>" : "<p> $dni_error </p>";
        }
    }

    $tempNombre = "";$tempIban = "";
    $nombre = ""; $iban = ""; $resNom = false; $resIban = false;
    $nombre_error = ""; $iban_error = "";

    if($_SERVER["REQUEST_METHOD"] == "POST") {
        if(isset($_POST["validaciones"]) && ($_POST["validaciones"] == "ej3")) {
            $tempNombre = (depurar($_POST["nombre"]) ?? "");
            $tempIban = (depurar($_POST["iban"]) ?? "");
                
            if ($tempNombre  == ""){
                $nombre_error= "No se ha introducido un nombre";
            } else {
                $nombre_error= "No se ha introducido un nombre válido";
                $resNom = (preg_match("/^[a-zA-Z ]{2,60}$/", $tempNombre));
            }

            if ($tempIban  == ""){
                $iban_error= "No se ha introducido un IBAN";
            } else {
                $iban_error= "No se ha introducido un IBAN válido";
                $tempIban =  strtoupper(preg_replace("/(^ES\d{2})\s?(\d{4})\s?(\d{4})\s?(\d{4})\s?(\d{4})\s?(\d{4}$)/", "$1 $2 $3 $4 $5 $6 ",$tempIban));
                $resIban= (preg_match("/^ES\d{2}\s\d{4}\s\d{4}\s\d{4}\s\d{4}\s\d{4}$/", $tempIban));
            }

            $nombre = $tempNombre; $iban = $tempIban;
        }
    }
    ?>

    <h2>Ejercicio 3</h2>
    <form action="" method="post">
        <input type="hidden" name="validaciones" value="ej3">
        <label for="nombre">Nombre: </label>
        <input type="text" name="nombre" id="nombre" value="<?= htmlspecialchars($nombre) ?>"> <br> <br>
        <label for="iban">IBAN: </label>
        <input type="text" name="iban" id="iban" value="<?= htmlspecialchars($iban) ?>"> <br> <br>
        <input type="submit" value="Enviar">
    </form>

    <?php
    if($_SERVER["REQUEST_METHOD"] == "POST") {
        if(isset($_POST["validaciones"]) && ($_POST["validaciones"] == "ej3")) {
            echo ($resNom) ? "<p> Nombre: $nombre </p>" : "<p> $nombre_error </p>";
            echo ($resIban) ? "<p> Nombre: $iban </p>" : "<p> $iban_error </p>";
        }
    }
            
    $fecha = ""; $fechaBol = false; $error5 = []; 
    $tempEdad = ""; $edad = ""; $edadBol = false;
    $ano = ""; $anoAct = ""; $mes = ""; $dia = "";

    if($_SERVER["REQUEST_METHOD"] == "POST") {
        if(isset($_POST["validaciones"]) && ($_POST["validaciones"] == "ej5")) {
            $fecha = (depurar($_POST["fecha"]) ?? "");

            if($fecha == "") $error5 [] = "No se ha introducido una fecha";
            else {

                $fechaCor = preg_match("/^\d{2}\/\d{2}\/\d{4}$/", $fecha);

                if ($fechaCor) {
                    $fechaAct = date("d/m/Y");
                    
                    $arrFecha = explode("/",$fecha);
                    $arrFechaAct = explode("/",$fechaAct);

                    list($dia, $mes, $ano) = $arrFecha;
                    list($diaAct, $mesAct, $anoAct) = $arrFechaAct;
                    if(checkdate($mes, $dia, $ano) && $ano <= $anoAct) $fechaBol = true;
                    else $error5 [] = "No se ha introducido una fecha correcta";
                    
                } else $error5 [] = "No se ha introducido un formato válido";
            }

            if(isset($_POST["edad"])) $tempEdad = $_POST["edad"];
            else $tempEdad = "";

            $whitelist = ["14", "16", "18"]; 
            if($tempEdad == "") $error5 [] = "No se ha introducido una edad mínima";
            else {
                if(!in_array($tempEdad, $whitelist)) $error5 [] = "No se ha introducido una edad correcta";
                else {
                    if(intval($tempEdad) <= ($anoAct - $ano)) {
                        $edad = $tempEdad;
                        $edadBol = true;
                    }
                    else $error5 [] = "La edad es menor que la edad mínima";
                }
            }
        }
    }
    ?>

    <h2>Ejercicio 5</h2>
    <form action="" method="post">
        <input type="hidden" name="validaciones" value="ej5">
        <label for="fecha">Fecha: </label>
        <input type="text" name="fecha" id="fecha" value="<?= htmlspecialchars($fecha) ?>"> <br> <br>
        <label for="edad">Edad Mínima: </label>
        <select name="edad" id="edad">
            <option value="" disabled selected> -- Selecciona una edad --</option>
            <option value="14">14</option>
            <option value="16">16</option>
            <option value="18">18</option>
        </select>
        <br> <br>
        <input type="submit" value="Enviar">
    </form>

        <?php 
        if($_SERVER["REQUEST_METHOD"] == "POST") {
            if(isset($_POST["validaciones"]) && ($_POST["validaciones"] == "ej5")) {

                if($fechaBol && $edadBol){
                    echo "<p> Fecha:  $fecha </p>";
                    echo "<p> Fecha con otro formato:  $ano-$mes-$dia </p>";
                    echo "<p> Sí cumple la edad mínima </p>";
                }
                else {
                    foreach ($error5 as $error) {
                        echo "<p> $error </p>";
                    }
                }
            }
        }

    $autor = ""; $comen = ""; $errores6 = []; $autorBool = false; $comenBool = false;
    $prohibidas = ["misogino", "heterofragil", "xenofobo"];
    if($_SERVER["REQUEST_METHOD"] == "POST") {
        if(isset($_POST["validaciones"]) && ($_POST["validaciones"] == "ej6")) {
            $autor = (depurar($_POST["autor"]) ?? "");
            $comen = (depurar($_POST["comen"]) ?? "");

            if($autor == "") $errores6 [] = "No se ha introducido un autor";
            else {
                $autorBool = preg_match("/^[a-zA-Z0-9 _]{3,30}$/", $autor);
                if(!$autorBool) $errores6 [] = "No se ha introducido un autor correcto";
            }

            if($comen == "") $errores6 [] = "No se ha introducido un comentario";
            else {
                foreach ($prohibidas as $palabro) {
                    $comen = preg_replace("/(" . strtoupper($palabro). "|". $palabro .")/", "*****", $comen);
                }
                $comen = preg_replace('/<[^>]*>/', '', $comen);
                $comenBool = preg_match("/^[a-zA-Z0-9_.* ]{10,200}$/", $comen);
                echo $comen;
                echo $comenBool;
                if(!$comenBool) $errores6 [] = "No se ha introducido un comentario válido";
            }
        }
    }
        ?>

    <h2>Ejercicio 6</h2>
    <form action="" method="post">
        <input type="hidden" name="validaciones" value="ej6">
        <label for="autor">Autor: </label>
        <input type="text" name="autor" id="autor" value="<?= htmlspecialchars($autor) ?>"> <br> <br>
        <label for="comen">Comentario: </label> <br>
        <textarea name="comen" id="comen"><?= htmlspecialchars($comen) ?></textarea>
        <br> <br>
        <input type="submit" value="Enviar">
    </form>

    <?php  
        if($_SERVER["REQUEST_METHOD"] == "POST") {
            if(isset($_POST["validaciones"]) && ($_POST["validaciones"] == "ej6")) {
                if($autorBool && $comenBool) echo "<p> Autor: $autor </p> <p> Comentario: $comen </p>";
                else {
                    foreach ($errores6 as $error) {
                        echo "<p> $error </p>";
                    }
                }
            }
        }
    ?>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Regex</title>
</head>
<body>
    <?php 
        echo preg_match('/(a)(b)*(c) (d)+/', 'dabbbbbbbcd',$matches) . "<br>";
        // tiene que haber 1 a y b. Puede haber 0 muchas b. Tiene que haber 1 o más d 
        var_dump($matches);
        preg_match('/(a)(b)*(c)/', 'ac',$matches,PREG_UNMATCHED_AS_NULL) . "<br>"; 
        var_dump($matches);
        /*
            Devuelve un array con todas las coincidencias. Primero te devuelve el array completo
            Y las siguientes posiciones son las coincidencias. 
        */
            $cadena = "julai123";

            if(preg_match('/\w{5}\d{3,}/', $cadena)) echo "dentro";
            else echo "fuera";
            /*
                El patrón representa que tiene que tener 5 caracteres alfanuméricos y 3 dígitos como mínimo
            */
            

            echo "<pre>". preg_replace("/\s+/", " ", "             holiiii              hili     ");
            // Nos reemplaza todos los espacios en blanco por uno solo

    /*
        Resumen de Ale:

        \d => un dígito (0-9)
        \D => no digito
        \w => carácter alfanumérico
        \W => no caracter alfanumérico (-)
        \s => espacio en blanco
        \S => no espacio en blanco

        . => lo que sea menos salto de línea
        + => uno o más
        * => cero o más
        ? => cero o uno
        ^ => empieza por
        $ => termina por
        [] => conjuntos de caracteres que puede coincidir con uno cualquiera de los caracteres dentro del conjunto
        (?=...) => búsqueda anticipada; verifica que la condición de dentro de los paréntesis esté presente en algún lugar de la cadena
        (... | ... | ...) => define un grupo de opciones (19|20)
    */
    ?>     
    <h3>Ejercicio 1</h3>
    <p>Detectar si contiene uno o más números</p> 
    <?php 
        $cadena = "Hola123";
        if(preg_match("/\d+/", $cadena)) echo "$cadena contiene números <br>";
        else echo "$cadena no contiene números <br>";

        // podemos añadir matches y hacer un print_r($matches)
        /*
            En regex, cuando se encuentra lo que se especifica deja de buscar la cadena. Es decir, que deja de mirar el resto de la cadena
            en cuanto encuentra un número. 
        */
    ?>
    <h3>Ejercicio 2</h3>
    <p>Detectar si contiene 5 dígitos (en el echo tiene o no formato de código postal)</p> 
        
        <?php  
            echo (preg_match("/\d{5}/", "12345")) ? "Tiene formato de código postal": "No tiene formato de código postal";
        ?>

    <h3>Ejercicio 3</h3>
    <p>Cadena que empieza por 8 dígitos y  termina por una sola letra mayúscula</p> 

        <?php  
            echo (preg_match("/^\d{8}[A-Z]$/", "12345678A")) ? "Tiene formato DNI": "No tiene formato DNI";
        ?>

    <h3>Ejercicio 4</h3>
    <p>Termina por letra</p> 

        <?php  
            echo (preg_match("/[a-zA-Z]/", "12131334a")) ? "Termina por letra": "No termina por letra" ;
        ?>

    <h3>Ejercicio 5</h3>
    <p>Sólo números de principio a fin</p> 

        <?php  
            echo(preg_match("/^\d+$/", "123141")) ? "Solo números de principio a fin": "No tiene números únicamente";
            // O "/^[0-9]+$/"
        ?>

    <h3>Ejercicio 6</h3>
    <p>Solo vocales</p> 

        <?php  
            echo(preg_match("/^[aeiou]+$/", "aeaa")) ? "Solo vocales": "No son solo vocales";
    
        ?>
    
    <h3>Ejercicio 7</h3>
    <p>Cadena que valide un número de telefono</p> 
    <p>El teléfono debe empezar por el dígito 9, 6 o 7</p> 
    <p>Añadir, el prefijo del número español (+34)</p> 

        <?php  
        // ver 1
            echo(preg_match("/^[0-9]{9}$/", "333333333")) ? "Es un número de teléfono <br>": "No es u número de teléfono <br>";
            // Otra forma /^\d{9}$/
        // ver 2
            echo "ver 2 <br>";
            echo(preg_match("/^[967][0-9]{8}$/", "733333333")) ? "Es un número de teléfono <br>": "No es un número de teléfono <br>";
            // Otro "/^(9|6|7)\ð{8}$/"
        // ver 3
            echo "ver 3 <br>";
            $num1 = " 733333333";
            echo preg_replace("/^\s+/", "+34", $num1)."\n";
          
            echo(preg_match("/^\+34[967][0-9]{8}$/", "+34733333333")) ? "Es un número de teléfono español <br>": "No es un número de teléfono español <br>";
            
        ?>
</body>
</html>
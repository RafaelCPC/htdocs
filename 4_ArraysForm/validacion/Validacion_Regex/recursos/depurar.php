<?php
function depurar (string $entrada) : string {
    $entrada = trim($entrada);
    $entrada = preg_replace("/\s+/", " ",$entrada);

    return $entrada;
}
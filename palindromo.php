<?php
// Función para determinar si una cadena es un palíndromo
function esPalindromo($cadena) {
    // Normalizamos la cadena: quitamos espacios y convertimos a minúsculas
    $cadena = strtolower(str_replace(' ', '', $cadena));
    $invertida = strrev($cadena);
    
    return $cadena === $invertida;
}

// Ejemplo de uso
$texto = "Anita lava la tina";
if (esPalindromo($texto)) {
    echo "\"$texto\" es un palíndromo.";
} else {
    echo "\"$texto\" no es un palíndromo.";
}
?>
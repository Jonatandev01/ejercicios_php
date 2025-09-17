<?php
// Función para generar los primeros n términos de la serie Fibonacci
function generarFibonacci($n) {
    $serie = [0, 1]; // La serie comienza con 0 y 1
    
    // Generamos la serie hasta el término n
    for ($i = 2; $i < $n; $i++) {
        $serie[] = $serie[$i - 1] + $serie[$i - 2];
    }
    
    return array_slice($serie, 0, $n);
}

// Ejemplo de uso
$n = 10;
echo "Los primeros $n términos de la serie Fibonacci son: \n";
print_r(generarFibonacci($n));
?>
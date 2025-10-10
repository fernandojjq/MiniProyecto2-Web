<?php
// Definición de variables para el título de la página y el problema
$titulo_pagina = 'Problema 4 - Suma Pares e Impares';
$titulo_problema = 'Suma de Pares e Impares del 1 al 200';
// Inclusión del encabezado común
include '../includes/header.php';

// Inicialización de las variables para almacenar las sumas
$suma_pares = 0;
$suma_impares = 0;

// Bucle que recorre los números del 1 al 200
for ($i = 1; $i <= 200; $i++) {
    // Verifica si el número es par usando el operador módulo (%)
    if ($i % 2 == 0) {
        // Si es par, se suma a suma_pares
        $suma_pares += $i;
    } else {
        // Si es impar, se suma a suma_impares
        $suma_impares += $i;
    }
}
?>

<!-- Sección para mostrar los resultados -->
<div class="resultado">
    <h2>Resultados de las sumas:</h2>
    <ul>
        <!-- Muestra la suma de números pares usando number_format para mejor legibilidad -->
        <li>La suma de todos los números <strong>pares</strong> entre 1 y 200 es: <strong><?php echo number_format($suma_pares); ?></strong></li>
        <!-- Muestra la suma de números impares usando number_format para mejor legibilidad -->
        <li>La suma de todos los números <strong>impares</strong> entre 1 y 200 es: <strong><?php echo number_format($suma_impares); ?></strong></li>
    </ul>
</div>

<?php 
// Inclusión del pie de página común
include '../includes/footer.php'; 
?>
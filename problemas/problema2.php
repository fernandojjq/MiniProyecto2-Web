<?php
// Definición de variables para el título de la página y el problema
$titulo_pagina = 'Problema 2 - Suma 1-1000';
$titulo_problema = 'Suma de los Números del 1 al 1,000';
// Inclusión del encabezado común
include '../includes/header.php';

// Usando la fórmula de Gauss para eficiencia
// n es el número máximo hasta donde queremos sumar (1000 en este caso)
$n = 1000;
// La fórmula de Gauss: S = n(n+1)/2 permite calcular la suma de números consecutivos
// Esta fórmula es mucho más eficiente que usar un bucle para sumar los números
$suma = $n * ($n + 1) / 2;
?>

<!-- Sección para mostrar el resultado del cálculo -->
<div class="resultado">
    <h2>El resultado del cálculo es:</h2>
    <!-- Uso de number_format para dar formato al número y hacerlo más legible -->
    <p>La suma de todos los números enteros desde el 1 hasta el 1,000 es <strong><?php echo number_format($suma); ?></strong>.</p>
    <!-- Explicación de la fórmula utilizada -->
    <p>(Calculado usando la fórmula: n * (n + 1) / 2)</p>
</div>

<?php 
// Inclusión del pie de página común
include '../includes/footer.php'; 
?>
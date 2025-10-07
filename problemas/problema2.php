<?php
$titulo_pagina = 'Problema 2 - Suma 1-1000';
$titulo_problema = 'Suma de los Números del 1 al 1,000';
include '../includes/header.php';

// Usando la fórmula de Gauss para eficiencia
$n = 1000;
$suma = $n * ($n + 1) / 2;
?>

<div class="resultado">
    <h2>El resultado del cálculo es:</h2>
    <p>La suma de todos los números enteros desde el 1 hasta el 1,000 es <strong><?php echo number_format($suma); ?></strong>.</p>
    <p>(Calculado usando la fórmula: n * (n + 1) / 2)</p>
</div>

<?php include '../includes/footer.php'; ?>
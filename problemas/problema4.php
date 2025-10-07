<?php
$titulo_pagina = 'Problema 4 - Suma Pares e Impares';
$titulo_problema = 'Suma de Pares e Impares del 1 al 200';
include '../includes/header.php';

$suma_pares = 0;
$suma_impares = 0;

for ($i = 1; $i <= 200; $i++) {
    if ($i % 2 == 0) {
        $suma_pares += $i;
    } else {
        $suma_impares += $i;
    }
}
?>

<div class="resultado">
    <h2>Resultados de las sumas:</h2>
    <ul>
        <li>La suma de todos los números <strong>pares</strong> entre 1 y 200 es: <strong><?php echo number_format($suma_pares); ?></strong></li>
        <li>La suma de todos los números <strong>impares</strong> entre 1 y 200 es: <strong><?php echo number_format($suma_impares); ?></strong></li>
    </ul>
</div>

<?php include '../includes/footer.php'; ?>
<?php
// Definimos los títulos para que el header.php los pueda usar
$titulo_pagina = 'Menú Principal';
$titulo_problema = 'Mini Proyecto #2: Resolviendo Problemas con PHP';

// Incluimos la cabecera
include 'includes/header.php';
?>

<h2>Selecciona un problema para ver la solución:</h2>

<ul class="problema-grid">
    <li>
        <a href="problemas/problema1.php">
            <h3>Problema 1</h3>
            <p>Calcula la media, desviación estándar, mínimo y máximo de 5 números.</p>
        </a>
    </li>
    <li>
        <a href="problemas/problema2.php">
            <h3>Problema 2</h3>
            <p>Calcula la suma de los números enteros del 1 al 1,000.</p>
        </a>
    </li>
    <li>
        <a href="problemas/problema3.php">
            <h3>Problema 3</h3>
            <p>Imprime los N primeros múltiplos de 4 introducidos por el usuario.</p>
        </a>
    </li>
    <li>
        <a href="problemas/problema4.php">
            <h3>Problema 4</h3>
            <p>Calcula la suma de los números pares e impares entre 1 y 200.</p>
        </a>
    </li>
    <li>
        <a href="problemas/problema5.php">
            <h3>Problema 5</h3>
            <p>Clasifica 5 personas en categorías según su edad.</p>
        </a>
    </li>
    <li>
        <a href="problemas/problema6.php">
            <h3>Problema 6</h3>
            <p>Distribuye el presupuesto anual de un hospital por áreas.</p>
        </a>
    </li>
    <li>
        <a href="problemas/problema7.php">
            <h3>Problema 7</h3>
            <p>Calculadora de datos estadísticos para un conjunto de notas.</p>
        </a>
    </li>
    <li>
        <a href="problemas/problema8.php">
            <h3>Problema 8</h3>
            <p>Determina la estación del año correspondiente a una fecha.</p>
        </a>
    </li>
    <li>
        <a href="problemas/problema9.php">
            <h3>Problema 9</h3>
            <p>Genera las primeras 15 potencias de un número (1-9).</p>
        </a>
    </li>
    <li>
        <a href="problemas/problema10.php">
            <h3>Problema 10</h3>
            <p>Crea un reporte de ventas con un arreglo bidimensional.</p>
        </a>
    </li>
</ul>

<?php
// Incluimos el pie de página
include 'includes/footer.php';
?>
<?php
// Definición de variables para el título de la página y el problema
$titulo_pagina = 'Problema 6 - Presupuesto Hospital';
$titulo_problema = 'Distribución del Presupuesto Anual de un Hospital';
// Inclusión del encabezado común
include '../includes/header.php';

// Inicializar variables para almacenar el presupuesto y los resultados
$presupuesto_total = 0;
$resultados = [];

// Verificar si se ha enviado el formulario mediante POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validar y sanitizar la entrada del presupuesto usando filter_input
    $presupuesto_total = filter_input(INPUT_POST, 'presupuesto', FILTER_VALIDATE_FLOAT);
    
    // Verificar que el presupuesto sea un número válido y positivo
    if ($presupuesto_total && $presupuesto_total > 0) {
        // Definir los porcentajes de distribución para cada área
        $presupuestos = [
            'Ginecología' => 0.40,    // 40% del presupuesto
            'Traumatología' => 0.35,   // 35% del presupuesto
            'Pediatría' => 0.25        // 25% del presupuesto
        ];

        // Calcular el monto correspondiente a cada área
        foreach ($presupuestos as $area => $porcentaje) {
            $resultados[$area] = $presupuesto_total * $porcentaje;
        }
    } else {
        // Mensaje de error si el presupuesto no es válido
        $error = "Por favor, ingrese un monto de presupuesto válido.";
    }
}
?>

<!-- Formulario para ingresar el presupuesto total -->
<h2>Calcular Presupuesto por Área</h2>
<form action="" method="post">
    <label for="presupuesto">Ingrese el presupuesto anual total:</label>
    <input type="number" id="presupuesto" name="presupuesto" step="0.01" required>
    <input type="submit" value="Calcular">
</form>

<!-- Mostrar mensaje de error si existe -->
<?php if (!empty($error)): ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<!-- Mostrar los resultados de la distribución del presupuesto -->
<?php if (!empty($resultados)): ?>
    <div class="resultado">
        <h3>Resultados para un presupuesto de $<?php echo number_format($presupuesto_total, 2); ?></h3>
        <ul>
            <?php foreach ($resultados as $area => $monto): ?>
                <!-- Mostrar el monto asignado a cada área con formato de moneda -->
                <li><strong><?php echo htmlspecialchars($area); ?>:</strong> $<?php echo number_format($monto, 2); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php 
// Inclusión del pie de página común
include '../includes/footer.php'; 
?>
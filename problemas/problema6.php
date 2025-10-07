<?php
$titulo_pagina = 'Problema 6 - Presupuesto Hospital';
$titulo_problema = 'Distribución del Presupuesto Anual de un Hospital';
include '../includes/header.php';

// Inicializar variables
$presupuesto_total = 0;
$resultados = [];

// Procesar el formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validar y sanitizar la entrada
    $presupuesto_total = filter_input(INPUT_POST, 'presupuesto', FILTER_VALIDATE_FLOAT);
    
    if ($presupuesto_total && $presupuesto_total > 0) {
        $presupuestos = [
            'Ginecología' => 0.40,
            'Traumatología' => 0.35,
            'Pediatría' => 0.25
        ];

        foreach ($presupuestos as $area => $porcentaje) {
            $resultados[$area] = $presupuesto_total * $porcentaje;
        }
    } else {
        $error = "Por favor, ingrese un monto de presupuesto válido.";
    }
}
?>

<h2>Calcular Presupuesto por Área</h2>
<form action="" method="post">
    <label for="presupuesto">Ingrese el presupuesto anual total:</label>
    <input type="number" id="presupuesto" name="presupuesto" step="0.01" required>
    <input type="submit" value="Calcular">
</form>

<?php if (!empty($error)): ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<?php if (!empty($resultados)): ?>
    <div class="resultado">
        <h3>Resultados para un presupuesto de $<?php echo number_format($presupuesto_total, 2); ?></h3>
        <ul>
            <?php foreach ($resultados as $area => $monto): ?>
                <li><strong><?php echo htmlspecialchars($area); ?>:</strong> $<?php echo number_format($monto, 2); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
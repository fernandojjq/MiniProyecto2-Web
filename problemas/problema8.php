<?php
$titulo_pagina = 'Problema 8 - Estación del Año';
$titulo_problema = 'Determinar la Estación del Año';
include '../includes/header.php';

$estacion = '';
$fecha_ingresada = '';

function determinarEstacion($fecha) {
    // Extraer mes y día
    $mes = (int)date('m', strtotime($fecha));
    $dia = (int)date('d', strtotime($fecha));

    if (($mes == 3 && $dia >= 21) || ($mes > 3 && $mes < 6) || ($mes == 6 && $dia <= 21)) {
        return 'Otoño';
    } elseif (($mes == 6 && $dia >= 22) || ($mes > 6 && $mes < 9) || ($mes == 9 && $dia <= 22)) {
        return 'Invierno';
    } elseif (($mes == 9 && $dia >= 23) || ($mes > 9 && $mes < 12) || ($mes == 12 && $dia <= 20)) {
        return 'Primavera';
    } else {
        return 'Verano';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fecha_ingresada = filter_input(INPUT_POST, 'fecha', FILTER_SANITIZE_STRING);
    // Simple validación del formato YYYY-MM-DD
    if (preg_match("/^[0-9]{4}-(0[1-9]|1[0-2])-(0[1-9]|[1-2][0-9]|3[0-1])$/", $fecha_ingresada)) {
        $estacion = determinarEstacion($fecha_ingresada);
    } else {
        $error = "Formato de fecha no válido. Use AAAA-MM-DD.";
    }
}
?>

<h2>Ingrese una fecha para saber la estación</h2>
<form action="" method="post">
    <label for="fecha">Fecha:</label>
    <input type="date" id="fecha" name="fecha" required>
    <input type="submit" value="Determinar Estación">
</form>

<?php if (!empty($error)): ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<?php if ($estacion): ?>
    <div class="resultado">
        <h3>La estación para la fecha <?php echo htmlspecialchars($fecha_ingresada); ?> es:</h3>
        <p style="font-size: 1.5em; text-align: center;"><strong><?php echo htmlspecialchars($estacion); ?></strong></p>
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
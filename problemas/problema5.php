<?php
$titulo_pagina = 'Problema 5 - Clasificación por Edad';
$titulo_problema = 'Clasificar 5 Personas por Categoría de Edad';
include '../includes/header.php';

$resultados = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $edades_input = $_POST['edades'];
    $edades = [];
    foreach ($edades_input as $edad) {
        $edad_filtrada = filter_var($edad, FILTER_VALIDATE_INT);
        if ($edad_filtrada !== false && $edad_filtrada >= 0) {
            $edades[] = $edad_filtrada;
        }
    }

    if (count($edades) === 5) {
        $categorias = [
            'Niño (0-12)' => 0,
            'Adolescente (13-17)' => 0,
            'Adulto (18-64)' => 0,
            'Adulto Mayor (65+)' => 0,
        ];

        foreach ($edades as $edad) {
            if ($edad <= 12) {
                $categorias['Niño (0-12)']++;
            } elseif ($edad <= 17) {
                $categorias['Adolescente (13-17)']++;
            } elseif ($edad <= 64) {
                $categorias['Adulto (18-64)']++;
            } else {
                $categorias['Adulto Mayor (65+)']++;
            }
        }
        $resultados = $categorias;
    } else {
        $error = "Por favor, ingrese 5 edades válidas.";
    }
}
?>

<h2>Ingrese la edad de 5 personas</h2>
<form action="" method="post">
    <?php for ($i = 0; $i < 5; $i++): ?>
        <label for="edad_<?php echo $i; ?>">Edad Persona #<?php echo $i + 1; ?>:</label>
        <input type="number" id="edad_<?php echo $i; ?>" name="edades[]" min="0" required>
    <?php endfor; ?>
    <input type="submit" value="Clasificar">
</form>

<?php if (!empty($error)): ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<?php if (!empty($resultados)): ?>
    <div class="resultado">
        <h3>Estadísticas de Edades:</h3>
        <ul>
            <?php foreach ($resultados as $categoria => $cantidad): ?>
                <li><strong><?php echo htmlspecialchars($categoria); ?>:</strong> <?php echo $cantidad; ?> persona(s)</li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
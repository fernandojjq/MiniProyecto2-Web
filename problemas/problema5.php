<?php
// Definición de variables para el título de la página y el problema
$titulo_pagina = 'Problema 5 - Clasificación por Edad';
$titulo_problema = 'Clasificar 5 Personas por Categoría de Edad';
// Inclusión del encabezado común
include '../includes/header.php';

// Array para almacenar los resultados de la clasificación
$resultados = [];

// Verificar si el formulario ha sido enviado mediante POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recolectar y validar las edades ingresadas
    $edades_input = $_POST['edades'];
    $edades = [];
    // Iterar sobre cada edad ingresada para validarla
    foreach ($edades_input as $edad) {
        // Validar que sea un número entero positivo
        $edad_filtrada = filter_var($edad, FILTER_VALIDATE_INT);
        if ($edad_filtrada !== false && $edad_filtrada >= 0) {
            $edades[] = $edad_filtrada;
        }
    }

    // Verificar que se hayan ingresado exactamente 5 edades válidas
    if (count($edades) === 5) {
        // Definir las categorías de edad y sus contadores
        $categorias = [
            'Niño (0-12)' => 0,
            'Adolescente (13-17)' => 0,
            'Adulto (18-64)' => 0,
            'Adulto Mayor (65+)' => 0,
        ];

        // Clasificar cada edad en su categoría correspondiente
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
        // Mensaje de error si no se proporcionaron 5 edades válidas
        $error = "Por favor, ingrese 5 edades válidas.";
    }
}
?>

<!-- Formulario para ingresar las 5 edades -->
<h2>Ingrese la edad de 5 personas</h2>
<form action="" method="post">
    <?php for ($i = 0; $i < 5; $i++): ?>
        <!-- Generar 5 campos de entrada para las edades -->
        <label for="edad_<?php echo $i; ?>">Edad Persona #<?php echo $i + 1; ?>:</label>
        <input type="number" id="edad_<?php echo $i; ?>" name="edades[]" min="0" required>
    <?php endfor; ?>
    <input type="submit" value="Clasificar">
</form>

<!-- Mostrar mensaje de error si existe -->
<?php if (!empty($error)): ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<!-- Mostrar los resultados de la clasificación si existen -->
<?php if (!empty($resultados)): ?>
    <div class="resultado">
        <h3>Estadísticas de Edades:</h3>
        <ul>
            <?php foreach ($resultados as $categoria => $cantidad): ?>
                <!-- Mostrar el conteo para cada categoría de edad -->
                <li><strong><?php echo htmlspecialchars($categoria); ?>:</strong> <?php echo $cantidad; ?> persona(s)</li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php 
// Inclusión del pie de página común
include '../includes/footer.php'; 
?>
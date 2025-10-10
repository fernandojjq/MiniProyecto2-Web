<?php
// Definición de variables para el título de la página y el problema
$titulo_pagina = 'Problema 1 - Estadísticas';
$titulo_problema = 'Estadísticas de 5 Números Positivos';
// Inclusión del encabezado común
include '../includes/header.php';

// Array para almacenar los resultados de los cálculos estadísticos
$resultados = [];

// Verificar si el formulario ha sido enviado mediante POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recolectar y sanitizar los números ingresados por el usuario
    $numeros_input = $_POST['numeros'];
    $numeros = [];
    // Iterar sobre cada número ingresado para validarlo
    foreach ($numeros_input as $num) {
        // Validar que sea un número flotante y sea positivo
        $num_filtrado = filter_var($num, FILTER_VALIDATE_FLOAT);
        if ($num_filtrado !== false && $num_filtrado >= 0) {
            $numeros[] = $num_filtrado;
        }
    }

    // Verificar que se hayan ingresado exactamente 5 números válidos
    if (count($numeros) === 5) {
        // Realizar cálculos estadísticos básicos
        $suma = array_sum($numeros);
        $cantidad = count($numeros);
        $media = $suma / $cantidad;
        $min = min($numeros);
        $max = max($numeros);

        // Cálculo de la desviación estándar
        $sumatoria_diferencias = 0;
        foreach ($numeros as $numero) {
            // Sumar los cuadrados de las diferencias respecto a la media
            $sumatoria_diferencias += pow($numero - $media, 2);
        }
        // Calcular la desviación estándar usando la fórmula σ = √(Σ(x-μ)²/(n-1))
        $desviacion_estandar = sqrt($sumatoria_diferencias / ($cantidad - 1));

        // Almacenar todos los resultados en un array asociativo
        $resultados = [
            'Media' => $media,
            'Desviación Estándar' => $desviacion_estandar,
            'Número Mínimo' => $min,
            'Número Máximo' => $max,
        ];
    } else {
        // Mensaje de error si no se proporcionaron 5 números válidos
        $error = "Por favor, ingrese 5 números positivos válidos.";
    }
}
?>

<!-- Formulario para ingresar los 5 números -->
<h2>Ingrese 5 números positivos</h2>
<form action="" method="post">
    <?php for ($i = 0; $i < 5; $i++): ?>
        <!-- Generar 5 campos de entrada para los números -->
        <label for="num_<?php echo $i; ?>">Número #<?php echo $i + 1; ?>:</label>
        <input type="number" step="any" id="num_<?php echo $i; ?>" name="numeros[]" required>
    <?php endfor; ?>
    <input type="submit" value="Calcular Estadísticas">
</form>

<!-- Mostrar mensaje de error si existe -->
<?php if (!empty($error)): ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<!-- Mostrar los resultados si existen -->
<?php if (!empty($resultados)): ?>
    <div class="resultado">
        <h3>Resultados:</h3>
        <ul>
            <?php foreach ($resultados as $clave => $valor): ?>
                <!-- Mostrar cada resultado con 2 decimales usando number_format -->
                <li><strong><?php echo htmlspecialchars($clave); ?>:</strong> <?php echo number_format($valor, 2); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php 
// Inclusión del pie de página común
include '../includes/footer.php'; 
?>
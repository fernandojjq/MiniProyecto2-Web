<?php
// Definición de variables para el título de la página y el problema
$titulo_pagina = 'Problema 1 - Estadísticas';
$titulo_problema = 'Estadísticas de 5 Números Positivos';
include '../includes/header.php';

// Importar la clase Utilidades que contiene la lógica de cálculo estadístico
require_once '../clases/Utilidades.php';

// Inicialización de variables
$resultados = [];    // Array para almacenar los resultados estadísticos
$error = '';        // Variable para almacenar mensajes de error

// Verificar si el formulario ha sido enviado mediante POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numeros_input = $_POST['numeros'];    // Obtener array de números del formulario
    $numeros = [];                         // Array para números validados
    
    // Validar cada número ingresado
    foreach ($numeros_input as $num) {
        // Filtrar y validar que sea un número flotante positivo
        $num_filtrado = filter_var($num, FILTER_VALIDATE_FLOAT);
        if ($num_filtrado !== false && $num_filtrado >= 0) {
            $numeros[] = $num_filtrado;    // Agregar número válido al array
        }
    }

    // Verificar que se hayan ingresado exactamente 5 números válidos
    if (count($numeros) === 5) {
        // Llamar al método estático de la clase Utilidades para calcular estadísticas
        // Este método centraliza la lógica de cálculo para su reutilización
        $resultados = Utilidades::calcularEstadisticas($numeros);
    } else {
        // Mostrar error si no se proporcionaron 5 números válidos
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
                <!-- Mostrar cada resultado estadístico con 2 decimales -->
                <li><strong><?php echo htmlspecialchars($clave); ?>:</strong> <?php echo number_format($valor, 2); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
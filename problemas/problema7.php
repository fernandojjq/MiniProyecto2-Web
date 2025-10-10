<?php
// Definición de variables para el título de la página
$titulo_pagina = 'Problema 7 - Datos Estadísticos';
$titulo_problema = 'Calculadora de Datos Estadísticos';
include '../includes/header.php';

// Inicialización de variables principales
$paso = 1;                // Control del paso actual del formulario
$cantidad_notas = 0;      // Almacena cantidad de notas a procesar
$notas = [];             // Array para almacenar las notas
$resultados = [];        // Array para almacenar los resultados estadísticos

// Procesamiento del formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Paso 1: Procesar la cantidad de notas
    if (isset($_POST['cantidad_notas'])) {
        $cantidad_notas = filter_input(INPUT_POST, 'cantidad_notas', FILTER_VALIDATE_INT);
        if ($cantidad_notas > 0) {
            $paso = 2;  // Avanzar al siguiente paso
        }
    } 
    // Paso 2: Procesar las notas ingresadas
    elseif (isset($_POST['notas'])) {
        $paso = 3;
        $notas_input = $_POST['notas'];
        // Sanitizar y validar cada nota ingresada
        foreach ($notas_input as $nota) {
            $nota_filtrada = filter_var($nota, FILTER_VALIDATE_FLOAT);
            if ($nota_filtrada !== false) {
                $notas[] = $nota_filtrada;
            }
        }

        if (count($notas) > 0) {
            // Realizar cálculos estadísticos básicos
            $suma = array_sum($notas);
            $cantidad = count($notas);
            $promedio = $suma / $cantidad;
            $minima = min($notas);
            $maxima = max($notas);

            // Cálculo de la desviación estándar
            $sumatoria_diferencias = 0;
            foreach ($notas as $nota) {
                $sumatoria_diferencias += pow($nota - $promedio, 2);
            }
            // Si hay más de una nota, calcular desviación estándar, sino devolver 0
            $desviacion_estandar = ($cantidad > 1) ? sqrt($sumatoria_diferencias / ($cantidad - 1)) : 0;
            
            // Almacenar todos los resultados calculados
            $resultados = [
                'Promedio' => $promedio,
                'Desviación Estándar' => $desviacion_estandar,
                'Nota Mínima' => $minima,
                'Nota Máxima' => $maxima,
            ];
        }
    }
}
?>

<!-- Formulario Paso 1: Solicitar cantidad de notas -->
<?php if ($paso === 1): ?>
    <h2>Paso 1: Definir cantidad de notas</h2>
    <form action="" method="post">
        <label for="cantidad_notas">¿Cuántas notas desea ingresar?</label>
        <input type="number" id="cantidad_notas" name="cantidad_notas" min="1" required>
        <input type="submit" value="Siguiente">
    </form>

<!-- Formulario Paso 2: Ingresar las notas -->
<?php elseif ($paso === 2): ?>
    <h2>Paso 2: Ingresar las notas</h2>
    <form action="" method="post">
        <?php for ($i = 0; $i < $cantidad_notas; $i++): ?>
            <label for="nota_<?php echo $i; ?>">Nota #<?php echo $i + 1; ?>:</label>
            <input type="number" step="0.01" id="nota_<?php echo $i; ?>" name="notas[]" required>
        <?php endfor; ?>
        <input type="submit" value="Calcular Estadísticas">
    </form>

<!-- Paso 3: Mostrar resultados -->
<?php elseif ($paso === 3 && !empty($resultados)): ?>
    <div class="resultado">
        <h3>Resultados Estadísticos</h3>
        <ul>
            <?php foreach ($resultados as $clave => $valor): ?>
                <!-- Mostrar cada resultado con 2 decimales -->
                <li><strong><?php echo htmlspecialchars($clave); ?>:</strong> <?php echo number_format($valor, 2); ?></li>
            <?php endforeach; ?>
        </ul>
        <!-- Mostrar todas las notas ingresadas -->
        <p><strong>Notas ingresadas:</strong> <?php echo implode(', ', array_map('htmlspecialchars', $notas)); ?></p>
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
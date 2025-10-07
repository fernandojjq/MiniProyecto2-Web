<?php
$titulo_pagina = 'Problema 7 - Datos Estadísticos';
$titulo_problema = 'Calculadora de Datos Estadísticos';
include '../includes/header.php';

$paso = 1;
$cantidad_notas = 0;
$notas = [];
$resultados = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['cantidad_notas'])) {
        $cantidad_notas = filter_input(INPUT_POST, 'cantidad_notas', FILTER_VALIDATE_INT);
        if ($cantidad_notas > 0) {
            $paso = 2;
        }
    } elseif (isset($_POST['notas'])) {
        $paso = 3;
        $notas_input = $_POST['notas'];
        // Sanitizar y validar cada nota
        foreach ($notas_input as $nota) {
            $nota_filtrada = filter_var($nota, FILTER_VALIDATE_FLOAT);
            if ($nota_filtrada !== false) {
                $notas[] = $nota_filtrada;
            }
        }

        if (count($notas) > 0) {
            // Cálculos
            $suma = array_sum($notas);
            $cantidad = count($notas);
            $promedio = $suma / $cantidad;
            $minima = min($notas);
            $maxima = max($notas);

            // Desviación estándar
            $sumatoria_diferencias = 0;
            foreach ($notas as $nota) {
                $sumatoria_diferencias += pow($nota - $promedio, 2);
            }
            $desviacion_estandar = ($cantidad > 1) ? sqrt($sumatoria_diferencias / ($cantidad - 1)) : 0;
            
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

<?php if ($paso === 1): ?>
    <h2>Paso 1: Definir cantidad de notas</h2>
    <form action="" method="post">
        <label for="cantidad_notas">¿Cuántas notas desea ingresar?</label>
        <input type="number" id="cantidad_notas" name="cantidad_notas" min="1" required>
        <input type="submit" value="Siguiente">
    </form>
<?php elseif ($paso === 2): ?>
    <h2>Paso 2: Ingresar las notas</h2>
    <form action="" method="post">
        <?php for ($i = 0; $i < $cantidad_notas; $i++): ?>
            <label for="nota_<?php echo $i; ?>">Nota #<?php echo $i + 1; ?>:</label>
            <input type="number" step="0.01" id="nota_<?php echo $i; ?>" name="notas[]" required>
        <?php endfor; ?>
        <input type="submit" value="Calcular Estadísticas">
    </form>
<?php elseif ($paso === 3 && !empty($resultados)): ?>
    <div class="resultado">
        <h3>Resultados Estadísticos</h3>
        <ul>
            <?php foreach ($resultados as $clave => $valor): ?>
                <li><strong><?php echo htmlspecialchars($clave); ?>:</strong> <?php echo number_format($valor, 2); ?></li>
            <?php endforeach; ?>
        </ul>
        <p><strong>Notas ingresadas:</strong> <?php echo implode(', ', array_map('htmlspecialchars', $notas)); ?></p>
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
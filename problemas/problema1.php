<?php
$titulo_pagina = 'Problema 1 - Estadísticas';
$titulo_problema = 'Estadísticas de 5 Números Positivos';
include '../includes/header.php';

$resultados = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recolectar y sanitizar los números
    $numeros_input = $_POST['numeros'];
    $numeros = [];
    foreach ($numeros_input as $num) {
        $num_filtrado = filter_var($num, FILTER_VALIDATE_FLOAT);
        if ($num_filtrado !== false && $num_filtrado >= 0) {
            $numeros[] = $num_filtrado;
        }
    }

    if (count($numeros) === 5) {
        // Cálculos
        $suma = array_sum($numeros);
        $cantidad = count($numeros);
        $media = $suma / $cantidad;
        $min = min($numeros);
        $max = max($numeros);

        // Desviación estándar
        $sumatoria_diferencias = 0;
        foreach ($numeros as $numero) {
            $sumatoria_diferencias += pow($numero - $media, 2);
        }
        $desviacion_estandar = sqrt($sumatoria_diferencias / ($cantidad - 1));

        $resultados = [
            'Media' => $media,
            'Desviación Estándar' => $desviacion_estandar,
            'Número Mínimo' => $min,
            'Número Máximo' => $max,
        ];
    } else {
        $error = "Por favor, ingrese 5 números positivos válidos.";
    }
}
?>

<h2>Ingrese 5 números positivos</h2>
<form action="" method="post">
    <?php for ($i = 0; $i < 5; $i++): ?>
        <label for="num_<?php echo $i; ?>">Número #<?php echo $i + 1; ?>:</label>
        <input type="number" step="any" id="num_<?php echo $i; ?>" name="numeros[]" required>
    <?php endfor; ?>
    <input type="submit" value="Calcular Estadísticas">
</form>

<?php if (!empty($error)): ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<?php if (!empty($resultados)): ?>
    <div class="resultado">
        <h3>Resultados:</h3>
        <ul>
            <?php foreach ($resultados as $clave => $valor): ?>
                <li><strong><?php echo htmlspecialchars($clave); ?>:</strong> <?php echo number_format($valor, 2); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
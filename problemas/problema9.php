<?php
$titulo_pagina = 'Problema 9 - Potencias';
$titulo_problema = 'Generar las Primeras 15 Potencias de un Número';
include '../includes/header.php';

$potencias = [];
$numero_base = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numero_base = filter_input(INPUT_POST, 'numero', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 9]
    ]);
    
    if ($numero_base) {
        for ($i = 1; $i <= 15; $i++) {
            $potencias[] = [
                'base' => $numero_base,
                'exponente' => $i,
                'resultado' => pow($numero_base, $i)
            ];
        }
    } else {
        $error = "Por favor, ingrese un número válido entre 1 y 9.";
    }
}
?>

<h2>Calcular potencias</h2>
<form action="" method="post">
    <label for="numero">Ingrese un número (del 1 al 9):</label>
    <input type="number" id="numero" name="numero" min="1" max="9" required>
    <input type="submit" value="Generar Potencias">
</form>

<?php if (!empty($error)): ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<?php if (!empty($potencias)): ?>
    <div class="resultado">
        <h3>Las primeras 15 potencias de <?php echo htmlspecialchars($numero_base); ?> son:</h3>
        <table>
            <thead>
                <tr>
                    <th>Operación</th>
                    <th>Resultado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($potencias as $potencia): ?>
                    <tr>
                        <td><?php echo $potencia['base']; ?><sup><?php echo $potencia['exponente']; ?></sup></td>
                        <td><?php echo number_format($potencia['resultado']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
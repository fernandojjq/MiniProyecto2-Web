<?php
$titulo_pagina = 'Problema 3 - Múltiplos de 4';
$titulo_problema = 'Generador de Múltiplos de 4';
include '../includes/header.php';

$multiplos = [];
$n_valor = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $n = filter_input(INPUT_POST, 'n_valor', FILTER_VALIDATE_INT);
    $n_valor = htmlspecialchars($_POST['n_valor']);

    if ($n && $n > 0) {
        for ($i = 1; $i <= $n; $i++) {
            $multiplos[] = 4 * $i;
        }
    } else {
        $error = "Por favor, ingrese un número entero positivo.";
    }
}
?>

<form action="" method="post">
    <label for="n_valor">¿Cuántos múltiplos de 4 desea generar?</label>
    <input type="number" id="n_valor" name="n_valor" value="<?php echo $n_valor; ?>" required>
    <input type="submit" value="Generar">
</form>

<?php if (!empty($error)): ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<?php if (!empty($multiplos)): ?>
    <div class="resultado">
        <h3>Los primeros <?php echo count($multiplos); ?> múltiplos de 4 son:</h3>
        <p><?php echo implode(', ', $multiplos); ?></p>
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
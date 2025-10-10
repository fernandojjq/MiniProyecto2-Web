<?php
// Definición de variables para el título de la página y el encabezado
$titulo_pagina = 'Problema 3 - Múltiplos de 4';
$titulo_problema = 'Generador de Múltiplos de 4';
include '../includes/header.php';

// Inicialización de variables
$multiplos = [];  // Array para almacenar los múltiplos de 4
$n_valor = '';    // Variable para mantener el valor ingresado por el usuario

// Verificar si se ha enviado el formulario mediante POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validar y filtrar el input del usuario para asegurar que sea un entero
    $n = filter_input(INPUT_POST, 'n_valor', FILTER_VALIDATE_INT);
    // Escapar caracteres especiales para prevenir XSS
    $n_valor = htmlspecialchars($_POST['n_valor']);

    // Verificar que el número sea válido y positivo
    if ($n && $n > 0) {
        // Generar los múltiplos de 4 hasta el número especificado
        for ($i = 1; $i <= $n; $i++) {
            $multiplos[] = 4 * $i;  // Cada múltiplo es 4 * i
        }
    } else {
        // Mensaje de error si el número no es válido
        $error = "Por favor, ingrese un número entero positivo.";
    }
}
?>

<!-- Formulario para ingresar la cantidad de múltiplos deseada -->
<form action="" method="post">
    <label for="n_valor">¿Cuántos múltiplos de 4 desea generar?</label>
    <input type="number" id="n_valor" name="n_valor" value="<?php echo $n_valor; ?>" required>
    <input type="submit" value="Generar">
</form>

<!-- Mostrar mensaje de error si existe -->
<?php if (!empty($error)): ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<!-- Mostrar los resultados si hay múltiplos generados -->
<?php if (!empty($multiplos)): ?>
    <div class="resultado">
        <h3>Los primeros <?php echo count($multiplos); ?> múltiplos de 4 son:</h3>
        <p><?php echo implode(', ', $multiplos); ?></p>
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
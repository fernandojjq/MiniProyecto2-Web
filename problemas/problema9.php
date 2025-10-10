<?php
// Definición de variables para el título de la página
$titulo_pagina = 'Problema 9 - Potencias';
$titulo_problema = 'Generar las Primeras 15 Potencias de un Número';
// Incluir el encabezado común de la página
include '../includes/header.php';

// Inicialización de variables
$potencias = [];        // Array para almacenar los resultados de las potencias
$numero_base = 0;       // Número base para calcular las potencias

// Verificar si se ha enviado el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validar y filtrar el input del usuario
    // Asegurarse de que el número esté entre 1 y 9
    $numero_base = filter_input(INPUT_POST, 'numero', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 9]
    ]);
    
    // Si el número es válido, calcular las potencias
    if ($numero_base) {
        // Calcular las primeras 15 potencias del número
        for ($i = 1; $i <= 15; $i++) {
            // Almacenar cada potencia como un array asociativo
            $potencias[] = [
                'base' => $numero_base,      // El número base
                'exponente' => $i,           // El exponente actual
                'resultado' => pow($numero_base, $i)  // El resultado de la potencia
            ];
        }
    } else {
        // Mensaje de error si el número no es válido
        $error = "Por favor, ingrese un número válido entre 1 y 9.";
    }
}
?>

<!-- Formulario para ingresar el número base -->
<h2>Calcular potencias</h2>
<form action="" method="post">
    <label for="numero">Ingrese un número (del 1 al 9):</label>
    <input type="number" id="numero" name="numero" min="1" max="9" required>
    <input type="submit" value="Generar Potencias">
</form>

<!-- Mostrar mensaje de error si existe -->
<?php if (!empty($error)): ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<!-- Mostrar tabla de resultados si hay potencias calculadas -->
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
                        <!-- Mostrar la operación con formato exponencial -->
                        <td><?php echo $potencia['base']; ?><sup><?php echo $potencia['exponente']; ?></sup></td>
                        <!-- Mostrar el resultado con formato de números -->
                        <td><?php echo number_format($potencia['resultado']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php 
// Incluir el pie de página común
include '../includes/footer.php'; 
?>
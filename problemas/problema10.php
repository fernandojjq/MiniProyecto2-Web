<?php
$titulo_pagina = 'Problema 10 - Reporte de Ventas';
$titulo_problema = 'Resumen de Ventas por Vendedor y Producto';
include '../includes/header.php';
require_once '../clases/Utilidades.php'; // Incluimos por si queremos usar alguna utilidad

// --- CONFIGURACIÓN INICIAL ---
// Definimos los vendedores y productos. Esto podría venir de una base de datos en un futuro.
$vendedores = ['Vendedor 1', 'Vendedor 2', 'Vendedor 3', 'Vendedor 4'];
$productos = ['Producto A', 'Producto B', 'Producto C', 'Producto D', 'Producto E'];
$num_vendedores = count($vendedores);
$num_productos = count($productos);

// Esta variable controlará si mostramos el formulario o los resultados
$mostrar_resultados = false;
$ventas = []; // Aquí guardaremos los datos limpios

// --- PROCESAMIENTO DEL FORMULARIO ---
// Este bloque de código solo se ejecuta si el usuario ha enviado el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mostrar_resultados = true; // Activamos la vista de resultados
    
    $ventas_input = $_POST['ventas'] ?? [];
    
    // Validamos y limpiamos los datos recibidos del formulario
    for ($p = 0; $p < $num_productos; $p++) {
        for ($v = 0; $v < $num_vendedores; $v++) {
            // Obtenemos el valor, si no existe o es inválido, lo tratamos como 0
            $valor = filter_var($ventas_input[$p][$v] ?? 0, FILTER_VALIDATE_FLOAT);
            $ventas[$p][$v] = ($valor !== false) ? $valor : 0;
        }
    }

    // --- CÁLCULO DE TOTALES (Esta lógica es la misma que antes) ---
    $totales_por_producto = array_fill(0, $num_productos, 0);
    $totales_por_vendedor = array_fill(0, $num_vendedores, 0);
    $gran_total = 0;

    for ($p = 0; $p < $num_productos; $p++) {
        for ($v = 0; $v < $num_vendedores; $v++) {
            $totales_por_producto[$p] += $ventas[$p][$v];
            $totales_por_vendedor[$v] += $ventas[$p][$v];
            $gran_total += $ventas[$p][$v];
        }
    }
}
?>

<!-- Usamos un bloque if/else de PHP para decidir qué mostrar en la página -->
<?php if ($mostrar_resultados): ?>
    
    <!-- === VISTA DE RESULTADOS === -->
    <h2>Reporte de Ventas Ingresadas</h2>
    <div class="resultado">
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <?php foreach ($vendedores as $vendedor): ?>
                        <th><?php echo htmlspecialchars($vendedor); ?></th>
                    <?php endforeach; ?>
                    <th>Total por Producto</th>
                </tr>
            </thead>
            <tbody>
                <?php for ($p = 0; $p < $num_productos; $p++): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($productos[$p]); ?></strong></td>
                        <?php for ($v = 0; $v < $num_vendedores; $v++): ?>
                            <td><?php echo Utilidades::formatearMoneda($ventas[$p][$v]); ?></td>
                        <?php endfor; ?>
                        <td><strong><?php echo Utilidades::formatearMoneda($totales_por_producto[$p]); ?></strong></td>
                    </tr>
                <?php endfor; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td><strong>Total por Vendedor</strong></td>
                    <?php foreach ($totales_por_vendedor as $total): ?>
                        <td><strong><?php echo Utilidades::formatearMoneda($total); ?></strong></td>
                    <?php endforeach; ?>
                    <td><strong><?php echo Utilidades::formatearMoneda($gran_total); ?></strong></td>
                </tr>
            </tfoot>
        </table>
    </div>
    <br>
    <a href="problema10.php" class="button">Ingresar Nuevos Datos</a>

<?php else: ?>

    <!-- === VISTA DE FORMULARIO DE ENTRADA === -->
    <h2>Ingrese los Datos de Venta del Mes</h2>
    <p>Por favor, complete la siguiente tabla con los montos de venta para cada producto y vendedor.</p>
    <form action="problema10.php" method="post">
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <?php foreach ($vendedores as $vendedor): ?>
                        <th><?php echo htmlspecialchars($vendedor); ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php for ($p = 0; $p < $num_productos; $p++): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($productos[$p]); ?></strong></td>
                        <?php for ($v = 0; $v < $num_vendedores; $v++): ?>
                            <td>
                                <!-- La magia está en el 'name'. PHP lo convertirá en un arreglo 2D -->
                                <input type="number" name="ventas[<?php echo $p; ?>][<?php echo $v; ?>]" step="0.01" min="0" required placeholder="0.00">
                            </td>
                        <?php endfor; ?>
                    </tr>
                <?php endfor; ?>
            </tbody>
        </table>
        <br>
        <input type="submit" value="Generar Reporte de Ventas">
    </form>

<?php endif; ?>

<?php include '../includes/footer.php'; ?>
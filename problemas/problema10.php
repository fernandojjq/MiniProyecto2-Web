<?php
$titulo_pagina = 'Problema 10 - Reporte de Ventas';
$titulo_problema = 'Resumen de Ventas por Vendedor y Producto';
include '../includes/header.php';

// Datos de ejemplo: 4 vendedores, 5 productos
$vendedores = ['Vendedor 1', 'Vendedor 2', 'Vendedor 3', 'Vendedor 4'];
$productos = ['Producto 1', 'Producto 2', 'Producto 3', 'Producto 4', 'Producto 5'];
$num_vendedores = count($vendedores);
$num_productos = count($productos);

// Inicializar la matriz de ventas con ceros
$ventas = array_fill(0, $num_productos, array_fill(0, $num_vendedores, 0));

// Simular la entrada de datos del mes (generar ventas aleatorias)
for ($p = 0; $p < $num_productos; $p++) {
    for ($v = 0; $v < $num_vendedores; $v++) {
        $ventas[$p][$v] = rand(100, 5000); // Ventas aleatorias entre $100 y $5000
    }
}

// Calcular totales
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
?>

<h2>Reporte de Ventas del Último Mes</h2>
<p>Este es un reporte tabular que muestra las ventas cruzadas por vendedor y producto.</p>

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
                        <td>$<?php echo number_format($ventas[$p][$v], 2); ?></td>
                    <?php endfor; ?>
                    <td><strong>$<?php echo number_format($totales_por_producto[$p], 2); ?></strong></td>
                </tr>
            <?php endfor; ?>
        </tbody>
        <tfoot>
            <tr>
                <td><strong>Total por Vendedor</strong></td>
                <?php foreach ($totales_por_vendedor as $total): ?>
                    <td><strong>$<?php echo number_format($total, 2); ?></strong></td>
                <?php endforeach; ?>
                <td><strong>$<?php echo number_format($gran_total, 2); ?></strong></td>
            </tr>
        </tfoot>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
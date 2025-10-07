<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo_pagina ?? 'Mini Proyecto #2'; ?></title>
    <!-- RUTA CORREGIDA CON MAYÚSCULAS -->
    <link rel="stylesheet" href="/MINIPROYECTO2/css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><?php echo $titulo_problema ?? 'Resolviendo Problemas con PHP'; ?></h1>
            
            <!-- NAVEGACIÓN MEJORADA -->
            <nav>
                <?php
                if (basename($_SERVER['PHP_SELF']) != 'index.php') {
                    echo '<a href="/MINIPROYECTO2/">Volver al Menú Principal</a>';
                }
                ?>
            </nav>

        </header>
        <main>
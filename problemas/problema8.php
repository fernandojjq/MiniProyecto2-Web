<?php
// Definición de las variables de título para la página
$titulo_pagina = 'Problema 8 - Estación del Año';
$titulo_problema = 'Determinar la Estación del Año';

// Incluimos la cabecera HTML común a todas las páginas
include '../includes/header.php';

// Paso 1: Cargar nuestra "caja de herramientas" para poder usarla
// La clase Utilidades contiene métodos estáticos para funciones comunes
require_once '../clases/Utilidades.php';

// Inicializamos las variables que usaremos en el script
$estacion = '';          // Almacenará el resultado de la estación
$fecha_ingresada = '';   // Almacenará la fecha ingresada por el usuario
$error = '';            // Almacenará mensajes de error si los hay

// Verificamos si el formulario fue enviado mediante método POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitizamos la fecha recibida para evitar problemas de seguridad
    // FILTER_SANITIZE_STRING limpia la entrada de caracteres peligrosos
    $fecha_ingresada = $_POST['fecha'] ?? '';
    
    // Validamos que el formato de la fecha sea el esperado (AAAA-MM-DD)
    // Usando una expresión regular para verificar el formato correcto
    if ($fecha_ingresada && preg_match("/^[0-9]{4}-(0[1-9]|1[0-2])-(0[1-9]|[1-2][0-9]|3[0-1])$/", $fecha_ingresada)) {
        
        // Paso 2: Llamamos al método estático de nuestra clase para hacer el cálculo
        // La lógica del cálculo está encapsulada en la clase Utilidades
        $estacion = Utilidades::determinarEstacion($fecha_ingresada);
        
    } else {
        // Si la fecha no cumple con el formato, mostramos un mensaje de error
        $error = "Formato de fecha no válido. Por favor, use el formato AAAA-MM-DD.";
    }
}
?>

<!-- Formulario para ingresar la fecha -->
<h2>Ingrese una fecha para saber la estación</h2>
<form action="" method="post">
    <label for="fecha">Fecha:</label>
    <input type="date" id="fecha" name="fecha" value="<?php echo htmlspecialchars($fecha_ingresada); ?>" required>
    <input type="submit" value="Determinar Estación">
</form>

<!-- Sección para mostrar mensajes de error si existen -->
<?php if (!empty($error)): ?>
    <div class="error">
        <p><?php echo $error; ?></p>
    </div>
<?php endif; ?>

<!-- Sección para mostrar el resultado si existe -->
<?php if ($estacion): ?>
    <div class="resultado">
        <h3>La estación para la fecha <?php echo htmlspecialchars($fecha_ingresada); ?> es:</h3>
        <p style="font-size: 1.5em; text-align: center; color: #A5D6A7;"><strong><?php echo htmlspecialchars($estacion); ?></strong></p>
    </div>
<?php endif; ?>

<?php
// Incluimos el pie de página común
include '../includes/footer.php'; 
?>
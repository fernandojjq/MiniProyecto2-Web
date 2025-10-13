<?php

/**
 * Clase Utilidades
 * 
 * Esta clase funciona como una "caja de herramientas" con funciones
 * estáticas que se pueden usar en cualquier parte del proyecto.
 * Centraliza la lógica reutilizable para mantener el código limpio y mantenible.
 */
class Utilidades {

    /**
     * Determina la estación del año para una fecha dada.
     * Es un método estático porque no necesita ningún dato interno de un objeto,
     * solo la fecha que se le pasa como argumento.
     *
     * @param string $fecha La fecha en formato 'YYYY-MM-DD'.
     * @return string El nombre de la estación del año.
     */
    public static function determinarEstacion($fecha) {
        // Extraer mes y día usando la función strtotime para convertir el string a tiempo
        $mes = (int)date('m', strtotime($fecha));
        $dia = (int)date('d', strtotime($fecha));

        // Lógica para determinar la estación
        if (($mes == 3 && $dia >= 21) || ($mes > 3 && $mes < 6) || ($mes == 6 && $dia <= 21)) {
            return 'Otoño';
        } elseif (($mes == 6 && $dia >= 22) || ($mes > 6 && $mes < 9) || ($mes == 9 && $dia <= 22)) {
            return 'Invierno';
        } elseif (($mes == 9 && $dia >= 23) || ($mes > 9 && $mes < 12) || ($mes == 12 && $dia <= 20)) {
            return 'Primavera';
        } else {
            return 'Verano';
        }
    }

    /**
     * Formatea un número como moneda (ej: 1500.5 -> $1,500.50)
     * Otro ejemplo perfecto de un método estático de utilidad.
     *
     * @param float $monto El número a formatear.
     * @return string El monto formateado como moneda.
     */
    public static function formatearMoneda($monto) {
        return '$' . number_format($monto, 2);
    }

    /**
     * Calcula un conjunto de estadísticas básicas para un arreglo de números.
     * Este método centraliza la lógica que antes estaba duplicada
     * en los problemas 1 y 7, promoviendo la reutilización de código.
     *
     * @param array $numeros Un arreglo de números (enteros o flotantes).
     * @return array Un arreglo asociativo con la media, desviación estándar, min y max.
     */
    public static function calcularEstadisticas(array $numeros) {
        // Verificación de seguridad: si el arreglo está vacío, no se puede calcular nada.
        if (empty($numeros)) {
            return [];
        }

        $cantidad = count($numeros);
        $suma = array_sum($numeros);
        $media = $suma / $cantidad;
        
        $min = min($numeros);
        $max = max($numeros);

        // Cálculo de la desviación estándar
        $sumatoria_diferencias = 0;
        foreach ($numeros as $numero) {
            $sumatoria_diferencias += pow($numero - $media, 2);
        }
        
        // Se evita la división por cero si solo hay un número
        $desviacion_estandar = ($cantidad > 1) ? sqrt($sumatoria_diferencias / ($cantidad - 1)) : 0;

        // Devolvemos todos los resultados en un único arreglo asociativo
        return [
            'Media' => $media,
            'Desviación Estándar' => $desviacion_estandar,
            'Mínimo' => $min,
            'Máximo' => $max,
        ];
    }
}
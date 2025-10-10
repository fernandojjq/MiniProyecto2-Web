<?php

/**
 * Clase Utilidades
 * 
 * Esta clase funciona como una "caja de herramientas" con funciones
 * estáticas que se pueden usar en cualquier parte del proyecto.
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
}
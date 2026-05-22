<?php

/**
 * Script de práctica phpDocumentor
 *
 * @author Alicia Romero
 * @version 1.0
 */

/**
 * Suma dos números enteros.
 *
 * Esta función recibe dos números
 * y devuelve el resultado.
 *
 * @param int $num1 Primer número
 * @param int $num2 Segundo número
 *
 * @return int Resultado de la suma
 */
function sumar($num1, $num2)
{
    return $num1 + $num2;
}

/**
 * Calcula el área de un rectángulo.
 *
 * @param float $base Base del rectángulo
 * @param float $altura Altura del rectángulo
 *
 * @return float Área calculada
 *
 * @internal Función solo para desarrolladores
 */
function calcularArea($base, $altura)
{
    return $base * $altura;
}

// Pruebas
echo sumar(5, 3);
echo "<br>";
echo calcularArea(4, 6);

?>

<?php
require_once '../clases/CalculadoraIMC.php';

$resultado_imc = null;
$categoria_imc = null;
$clase_color = null;
$error_imc = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validaciones backend
    if (isset($_POST['peso']) && isset($_POST['altura'])) {
        $peso = filter_var($_POST['peso'], FILTER_VALIDATE_FLOAT);
        $altura = filter_var($_POST['altura'], FILTER_VALIDATE_FLOAT);

        if ($peso !== false && $altura !== false && $peso > 0 && $altura > 0) {
            $calculadora = new CalculadoraIMC($peso, $altura);
            $resultado_imc = $calculadora->calcular();
            $categoria_imc = $calculadora->obtenerCategoria();
            $clase_color = $calculadora->obtenerClaseColor();
        } else {
            $error_imc = "Por favor, ingrese valores numéricos válidos y mayores a cero.";
        }
    } else {
        $error_imc = "Todos los campos son obligatorios.";
    }
}

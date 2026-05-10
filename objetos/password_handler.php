<?php
require_once '../clases/GeneradorPassword.php';

$resultado_password = null;
$fuerza_password = null;
$error_password = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['longitud'])) {
        $longitud = filter_var($_POST['longitud'], FILTER_VALIDATE_INT);
        $incluirMayusculas = isset($_POST['mayusculas']);
        $incluirNumeros = isset($_POST['numeros']);
        $incluirSimbolos = isset($_POST['simbolos']);

        if ($longitud !== false && $longitud >= 8 && $longitud <= 64) {
            $generador = new GeneradorPassword($longitud, $incluirMayusculas, $incluirNumeros, $incluirSimbolos);
            $resultado_password = $generador->generar();
            $fuerza_password = $generador->evaluarFuerza($resultado_password);
        } else {
            $error_password = "La longitud debe ser un número entero entre 8 y 64.";
        }
    } else {
        $error_password = "Debe especificar la longitud de la contraseña.";
    }
}

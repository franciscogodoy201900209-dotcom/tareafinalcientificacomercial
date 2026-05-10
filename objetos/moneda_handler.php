<?php
require_once '../clases/ConversorMoneda.php';

$resultado_moneda = null;
$error_moneda = null;
$conversor_info = new ConversorMoneda(0, 'USD', 'USD'); // Para acceder a métodos helpers
$monedas_soportadas = $conversor_info->getMonedasSoportadas();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['cantidad'], $_POST['moneda_origen'], $_POST['moneda_destino'])) {
        $cantidad = filter_var($_POST['cantidad'], FILTER_VALIDATE_FLOAT);
        $monedaOrigen = htmlspecialchars($_POST['moneda_origen']);
        $monedaDestino = htmlspecialchars($_POST['moneda_destino']);

        if ($cantidad !== false && $cantidad >= 0) {
            $conversor = new ConversorMoneda($cantidad, $monedaOrigen, $monedaDestino);
            $conversion = $conversor->calcularConversion();
            
            if ($conversion !== null) {
                $nombreOrigen = $conversor->getNombreMoneda($monedaOrigen);
                $nombreDestino = $conversor->getNombreMoneda($monedaDestino);
                $resultado_moneda = [
                    'original' => number_format($cantidad, 2) . " $monedaOrigen ($nombreOrigen)",
                    'convertido' => number_format($conversion, 2) . " $monedaDestino ($nombreDestino)"
                ];
            } else {
                $error_moneda = "Error en la conversión. Verifique las monedas seleccionadas.";
            }
        } else {
            $error_moneda = "Por favor, ingrese una cantidad numérica válida mayor o igual a cero.";
        }
    } else {
        $error_moneda = "Todos los campos son obligatorios.";
    }
}

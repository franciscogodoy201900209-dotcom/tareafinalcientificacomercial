<?php
require_once '../clases/CalculadoraPromedio.php';

$resultado_promedio = null;
$estado_promedio = null;
$clase_promedio = null;
$error_promedio = null;
$materias_ingresadas = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['notas']) && isset($_POST['creditos']) && is_array($_POST['notas']) && is_array($_POST['creditos'])) {
        $notas = $_POST['notas'];
        $creditos = $_POST['creditos'];
        $nombres = $_POST['nombres'] ?? [];

        $calculadora = new CalculadoraPromedio();
        $hayError = false;

        for ($i = 0; $i < count($notas); $i++) {
            $nota = filter_var($notas[$i], FILTER_VALIDATE_FLOAT);
            $credito = filter_var($creditos[$i], FILTER_VALIDATE_INT);
            $nombre = htmlspecialchars($nombres[$i] ?? "Materia " . ($i + 1));

            if ($nota !== false && $credito !== false && $nota >= 0 && $nota <= 100 && $credito > 0) {
                $calculadora->agregarNota($nota, $credito);
                $materias_ingresadas[] = [
                    'nombre' => $nombre,
                    'nota' => $nota,
                    'creditos' => $credito
                ];
            } else {
                $hayError = true;
                break;
            }
        }

        if (!$hayError && !empty($materias_ingresadas)) {
            $resultado_promedio = $calculadora->calcularPromedioPonderado();
            $estado_promedio = $calculadora->obtenerEstado(); // Por defecto 60 es aprobatorio
            $clase_promedio = $calculadora->obtenerClaseColor();
        } else {
            $error_promedio = "Error en los datos. Asegúrese de ingresar notas entre 0-100 y créditos mayores a 0 para todas las materias.";
        }
    } else {
        $error_promedio = "Debe enviar al menos una materia válida.";
    }
}

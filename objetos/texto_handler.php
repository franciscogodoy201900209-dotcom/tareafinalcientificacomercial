<?php
require_once '../clases/AnalizadorTexto.php';

$resultado_texto = null;
$error_texto = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['texto'])) {
        $texto_input = $_POST['texto']; // No usamos htmlspecialchars aquí para no alterar longitudes, se usa en la vista
        
        $analizador = new AnalizadorTexto($texto_input);
        
        if (!$analizador->estaVacio()) {
            $resultado_texto = $analizador->analizarTodo();
        } else {
            $error_texto = "El texto proporcionado está vacío o solo contiene espacios.";
        }
    } else {
        $error_texto = "Debe enviar un texto para analizar.";
    }
}

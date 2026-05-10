<?php
require_once '../objetos/imc_handler.php';
$current_page = 'imc';
$page_title = 'Calculadora de IMC';
require_once 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="solution-container">
            <div class="solution-header">
                <h2>Calculadora de IMC</h2>
                <p class="text-muted">Ingrese sus datos para conocer su Índice de Masa Corporal y categoría de salud.</p>
            </div>

            <?php if ($error_imc): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($error_imc) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form action="imc.php" method="POST" class="needs-validation" novalidate>
                <div class="mb-3">
                    <label for="peso" class="form-label fw-semibold">Peso (kg):</label>
                    <div class="input-group has-validation">
                        <span class="input-group-text"><i class="bi bi-speedometer2"></i></span>
                        <input type="number" step="0.1" min="1" class="form-control" id="peso" name="peso" 
                               value="<?= isset($_POST['peso']) ? htmlspecialchars($_POST['peso']) : '' ?>" required>
                        <div class="invalid-feedback">Por favor ingrese un peso válido mayor a 0.</div>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="altura" class="form-label fw-semibold">Altura (metros):</label>
                    <div class="input-group has-validation">
                        <span class="input-group-text"><i class="bi bi-person-standing"></i></span>
                        <input type="number" step="0.01" min="0.5" class="form-control" id="altura" name="altura" 
                               placeholder="Ej: 1.75" value="<?= isset($_POST['altura']) ? htmlspecialchars($_POST['altura']) : '' ?>" required>
                        <div class="invalid-feedback">Por favor ingrese una altura válida en metros (ej. 1.75).</div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-calculator me-2"></i>Calcular IMC
                </button>
            </form>

            <?php if ($resultado_imc !== null && !$error_imc): ?>
                <div class="result-box text-center border-<?= $clase_color ?>">
                    <h4 class="mb-3">Resultados del Análisis</h4>
                    <div class="display-4 fw-bold text-<?= $clase_color ?> mb-2"><?= $resultado_imc ?></div>
                    <p class="fs-5 mb-0">Categoría: <span class="badge bg-<?= $clase_color ?> p-2 fs-6"><?= $categoria_imc ?></span></p>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="prompts-section">
            <h5 class="mb-3"><i class="bi bi-robot me-2"></i>Prompts utilizados</h5>
            <textarea class="form-control prompts-textarea" rows="4" readonly>
Prompt 1: "Crea una clase PHP 8 CalculadoraIMC con atributos peso y altura. Incluye métodos para calcular el IMC y determinar la categoría de salud basada en estándares de la OMS. Asegura buenas prácticas POO."
Prompt 2: "Crea un archivo handler en PHP que reciba peticiones POST, instancie CalculadoraIMC, aplique validaciones de backend seguras y retorne variables para la vista."
Prompt 3: "Crea una vista en PHP con Bootstrap 5 para el formulario de IMC. Incluye validaciones de cliente con needs-validation y muestra los resultados de forma elegante."</textarea>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

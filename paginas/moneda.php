<?php
require_once '../objetos/moneda_handler.php';
$current_page = 'moneda';
$page_title = 'Conversor de Divisas';
require_once 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="solution-container">
            <div class="solution-header">
                <h2>Conversor de Divisas</h2>
                <p class="text-muted">Convierta montos entre diferentes monedas con tasas de cambio predefinidas.</p>
            </div>

            <?php if ($error_moneda): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($error_moneda) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form action="moneda.php" method="POST" class="needs-validation" novalidate>
                <div class="mb-3">
                    <label for="cantidad" class="form-label fw-semibold">Cantidad a convertir:</label>
                    <div class="input-group has-validation">
                        <span class="input-group-text"><i class="bi bi-cash-stack"></i></span>
                        <input type="number" step="0.01" min="0" class="form-control" id="cantidad" name="cantidad" 
                               value="<?= isset($_POST['cantidad']) ? htmlspecialchars($_POST['cantidad']) : '' ?>" required>
                        <div class="invalid-feedback">Por favor ingrese una cantidad válida mayor o igual a 0.</div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label for="moneda_origen" class="form-label fw-semibold">De:</label>
                        <select class="form-select" id="moneda_origen" name="moneda_origen" required>
                            <option value="" disabled <?= !isset($_POST['moneda_origen']) ? 'selected' : '' ?>>Seleccione moneda...</option>
                            <?php foreach ($monedas_soportadas as $moneda): ?>
                                <option value="<?= $moneda ?>" <?= (isset($_POST['moneda_origen']) && $_POST['moneda_origen'] === $moneda) ? 'selected' : '' ?>>
                                    <?= $moneda ?> - <?= $conversor_info->getNombreMoneda($moneda) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback">Seleccione una moneda de origen.</div>
                    </div>
                    <div class="col-md-6">
                        <label for="moneda_destino" class="form-label fw-semibold">A:</label>
                        <select class="form-select" id="moneda_destino" name="moneda_destino" required>
                            <option value="" disabled <?= !isset($_POST['moneda_destino']) ? 'selected' : '' ?>>Seleccione moneda...</option>
                            <?php foreach ($monedas_soportadas as $moneda): ?>
                                <option value="<?= $moneda ?>" <?= (isset($_POST['moneda_destino']) && $_POST['moneda_destino'] === $moneda) ? 'selected' : '' ?>>
                                    <?= $moneda ?> - <?= $conversor_info->getNombreMoneda($moneda) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback">Seleccione una moneda de destino.</div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-arrow-left-right me-2"></i>Convertir
                </button>
            </form>

            <?php if ($resultado_moneda !== null): ?>
                <div class="result-box text-center border-success mt-4">
                    <h5 class="text-muted mb-2">Resultado de la Conversión</h5>
                    <div class="d-flex flex-column align-items-center justify-content-center">
                        <div class="fs-4 text-secondary mb-1"><?= $resultado_moneda['original'] ?></div>
                        <i class="bi bi-arrow-down text-primary fs-3 my-2"></i>
                        <div class="display-6 fw-bold text-success"><?= $resultado_moneda['convertido'] ?></div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="prompts-section">
            <h5 class="mb-3"><i class="bi bi-robot me-2"></i>Prompts utilizados</h5>
            <textarea class="form-control prompts-textarea" rows="4" readonly>
Prompt 1: "Desarrolla una clase PHP ConversorMoneda que maneje tasas de cambio base. Implementa métodos para calcular conversiones y obtener nombres de monedas con buena encapsulación."
Prompt 2: "Escribe el archivo controlador moneda_handler.php para procesar los datos de entrada, instanciar la clase ConversorMoneda y preparar los resultados y errores."
Prompt 3: "Construye la vista moneda.php con HTML y Bootstrap 5, usando selects poblados dinámicamente, validaciones JS nativas de Bootstrap y mostrando el resultado de forma clara e interactiva."</textarea>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

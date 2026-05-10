<?php
require_once '../objetos/password_handler.php';
$current_page = 'password';
$page_title = 'Generador de Contraseñas';
require_once 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="solution-container">
            <div class="solution-header">
                <h2>Generador de Contraseñas</h2>
                <p class="text-muted">Cree contraseñas seguras y aleatorias personalizando sus parámetros.</p>
            </div>

            <?php if ($error_password): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($error_password) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form action="password.php" method="POST" class="needs-validation" novalidate>
                <div class="mb-4">
                    <label for="longitud" class="form-label fw-semibold">Longitud de la contraseña (8-64):</label>
                    <div class="d-flex align-items-center gap-3">
                        <input type="range" class="form-range flex-grow-1" id="longitud_range" min="8" max="64" 
                               value="<?= isset($_POST['longitud']) ? htmlspecialchars($_POST['longitud']) : '16' ?>"
                               oninput="document.getElementById('longitud').value = this.value">
                        <input type="number" class="form-control" id="longitud" name="longitud" min="8" max="64" style="width: 80px;"
                               value="<?= isset($_POST['longitud']) ? htmlspecialchars($_POST['longitud']) : '16' ?>"
                               oninput="document.getElementById('longitud_range').value = this.value" required>
                    </div>
                    <div class="invalid-feedback">La longitud debe estar entre 8 y 64 caracteres.</div>
                </div>

                <div class="card mb-4 bg-light">
                    <div class="card-body">
                        <h6 class="card-subtitle mb-3 text-muted">Opciones de Seguridad</h6>
                        
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" role="switch" id="mayusculas" name="mayusculas" 
                                   <?= (!isset($_POST['longitud']) || isset($_POST['mayusculas'])) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="mayusculas">Incluir Mayúsculas (A-Z)</label>
                        </div>
                        
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" role="switch" id="numeros" name="numeros" 
                                   <?= (!isset($_POST['longitud']) || isset($_POST['numeros'])) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="numeros">Incluir Números (0-9)</label>
                        </div>
                        
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="simbolos" name="simbolos" 
                                   <?= (!isset($_POST['longitud']) || isset($_POST['simbolos'])) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="simbolos">Incluir Símbolos (!@#$%)</label>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-magic me-2"></i>Generar Contraseña
                </button>
            </form>

            <?php if ($resultado_password !== null): ?>
                <?php 
                    $fuerzaColor = 'danger';
                    if ($fuerza_password === 'Buena') $fuerzaColor = 'warning';
                    if ($fuerza_password === 'Fuerte') $fuerzaColor = 'success';
                ?>
                <div class="result-box mt-4 border-<?= $fuerzaColor ?>">
                    <h5 class="text-center mb-3">Su Contraseña Segura</h5>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control fs-5 text-center font-monospace bg-white" 
                               value="<?= htmlspecialchars($resultado_password) ?>" id="passwordResult" readonly>
                        <button class="btn btn-outline-secondary" type="button" onclick="copiarPassword()">
                            <i class="bi bi-clipboard"></i> Copiar
                        </button>
                    </div>
                    <div class="text-center">
                        <span class="badge bg-<?= $fuerzaColor ?> p-2 fs-6">
                            Fuerza: <?= $fuerza_password ?>
                        </span>
                    </div>
                </div>
                
                <script>
                function copiarPassword() {
                    var copyText = document.getElementById("passwordResult");
                    copyText.select();
                    copyText.setSelectionRange(0, 99999);
                    navigator.clipboard.writeText(copyText.value);
                    alert("Contraseña copiada al portapapeles");
                }
                </script>
            <?php endif; ?>
        </div>
        
        <div class="prompts-section">
            <h5 class="mb-3"><i class="bi bi-robot me-2"></i>Prompts utilizados</h5>
            <textarea class="form-control prompts-textarea" rows="4" readonly>
Prompt 1: "Desarrolla una clase GeneradorPassword en PHP 8. El constructor debe recibir parámetros de longitud y booleanos para tipos de caracteres. Asegúrate de usar random_int para criptografía segura."
Prompt 2: "Crea el archivo controlador de objetos que valide los rangos, controle el estado de los checkboxes y devuelva la contraseña y su nivel de fuerza evaluado."
Prompt 3: "Construye una vista interactiva usando Bootstrap 5 con input type=range sincronizado, switches toggles, inputs monospace y un botón JavaScript para copiar el resultado al portapapeles."</textarea>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

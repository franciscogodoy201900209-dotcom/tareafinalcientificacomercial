<?php
require_once '../objetos/texto_handler.php';
$current_page = 'texto';
$page_title = 'Analizador de Texto';
require_once 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="solution-container">
            <div class="solution-header">
                <h2>Analizador de Texto Inteligente</h2>
                <p class="text-muted">Obtenga estadísticas detalladas de sus textos, como cantidad de palabras, caracteres, vocales y consonantes.</p>
            </div>

            <?php if ($error_texto): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($error_texto) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form action="texto.php" method="POST" class="needs-validation" novalidate>
                <div class="mb-4">
                    <label for="texto" class="form-label fw-semibold">Ingrese el texto a analizar:</label>
                    <textarea class="form-control" id="texto" name="texto" rows="6" 
                              placeholder="Escriba o pegue su texto aquí..." required><?= isset($_POST['texto']) ? htmlspecialchars($_POST['texto']) : '' ?></textarea>
                    <div class="invalid-feedback">Por favor ingrese un texto válido para analizar.</div>
                    <div class="form-text text-muted text-end mt-1" id="charCount">0 caracteres ingresados</div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-search me-2"></i>Analizar Texto
                    </button>
                    <button type="button" class="btn btn-outline-secondary" onclick="limpiarTexto()">
                        <i class="bi bi-eraser"></i> Limpiar
                    </button>
                </div>
            </form>

            <?php if ($resultado_texto !== null && !$error_texto): ?>
                <div class="result-box mt-5">
                    <h5 class="mb-4 text-center text-primary"><i class="bi bi-bar-chart-fill me-2"></i>Resultados del Análisis</h5>
                    
                    <div class="row g-3">
                        <div class="col-md-4 col-sm-6">
                            <div class="card text-center h-100 border-info shadow-sm">
                                <div class="card-body">
                                    <h6 class="text-muted mb-2">Palabras</h6>
                                    <h2 class="text-info fw-bold mb-0"><?= $resultado_texto['palabras'] ?></h2>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4 col-sm-6">
                            <div class="card text-center h-100 border-primary shadow-sm">
                                <div class="card-body">
                                    <h6 class="text-muted mb-2">Caracteres (Totales)</h6>
                                    <h2 class="text-primary fw-bold mb-0"><?= $resultado_texto['caracteres_total'] ?></h2>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-6">
                            <div class="card text-center h-100 border-secondary shadow-sm">
                                <div class="card-body">
                                    <h6 class="text-muted mb-2">Caracteres (Sin Espacios)</h6>
                                    <h2 class="text-secondary fw-bold mb-0"><?= $resultado_texto['caracteres_sin_espacios'] ?></h2>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card text-center h-100 border-success shadow-sm">
                                <div class="card-body">
                                    <h6 class="text-muted mb-2">Vocales</h6>
                                    <h2 class="text-success fw-bold mb-0"><?= $resultado_texto['vocales'] ?></h2>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card text-center h-100 border-warning shadow-sm">
                                <div class="card-body">
                                    <h6 class="text-muted mb-2">Consonantes</h6>
                                    <h2 class="text-warning fw-bold mb-0"><?= $resultado_texto['consonantes'] ?></h2>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="prompts-section">
            <h5 class="mb-3"><i class="bi bi-robot me-2"></i>Prompts utilizados</h5>
            <textarea class="form-control prompts-textarea" rows="4" readonly>
Prompt 1: "Desarrolla una clase AnalizadorTexto en PHP usando POO estricta. Implementa métodos con expresiones regulares (preg_match_all) para contar palabras, caracteres con y sin espacios, vocales (con acentos) y consonantes."
Prompt 2: "Crea el archivo controlador texto_handler.php que reciba el POST, valide que el texto no esté vacío y devuelva un arreglo asociativo con todos los resultados métricos."
Prompt 3: "Construye la vista texto.php en Bootstrap 5 con un textarea amplio. Agrega un contador en tiempo real de JS, un botón para limpiar el texto y muestra las métricas resultantes en cards responsivas de estilo dashboard."</textarea>
        </div>
    </div>
</div>

<script>
    const textarea = document.getElementById('texto');
    const charCount = document.getElementById('charCount');

    // Contador en tiempo real
    textarea.addEventListener('input', function() {
        const count = this.value.length;
        charCount.textContent = `${count} caracteres ingresados`;
    });

    // Disparar evento al cargar para contar texto previamente enviado
    if(textarea.value.length > 0) {
        textarea.dispatchEvent(new Event('input'));
    }

    function limpiarTexto() {
        textarea.value = '';
        charCount.textContent = '0 caracteres ingresados';
        textarea.focus();
    }
</script>

<?php require_once 'includes/footer.php'; ?>

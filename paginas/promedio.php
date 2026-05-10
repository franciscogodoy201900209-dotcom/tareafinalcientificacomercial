<?php
require_once '../objetos/promedio_handler.php';
$current_page = 'promedio';
$page_title = 'Calculadora de Promedio';
require_once 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="solution-container">
            <div class="solution-header">
                <h2>Calculadora de Promedio Ponderado</h2>
                <p class="text-muted">Calcule su promedio académico basado en las notas (0-100) y los créditos de cada materia.</p>
            </div>

            <?php if ($error_promedio): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($error_promedio) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form action="promedio.php" method="POST" id="formPromedio" class="needs-validation" novalidate>
                <div class="table-responsive mb-3">
                    <table class="table table-bordered align-middle" id="tablaMaterias">
                        <thead class="table-light">
                            <tr>
                                <th>Nombre de la Materia</th>
                                <th>Nota (0-100)</th>
                                <th>Créditos Universitarios</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody id="tbodyMaterias">
                            <?php 
                            // Restaurar datos si hubo envío (con o sin error), o mostrar una fila por defecto
                            $filas = !empty($materias_ingresadas) ? $materias_ingresadas : [['nombre' => '', 'nota' => '', 'creditos' => '']];
                            foreach ($filas as $index => $materia): 
                            ?>
                            <tr>
                                <td>
                                    <input type="text" class="form-control" name="nombres[]" placeholder="Ej: Matemáticas" 
                                           value="<?= htmlspecialchars($materia['nombre']) ?>">
                                </td>
                                <td>
                                    <input type="number" class="form-control" name="notas[]" min="0" max="100" step="0.1" required
                                           value="<?= htmlspecialchars($materia['nota']) ?>">
                                    <div class="invalid-feedback">Nota inválida.</div>
                                </td>
                                <td>
                                    <input type="number" class="form-control" name="creditos[]" min="1" step="1" required
                                           value="<?= htmlspecialchars($materia['creditos']) ?>">
                                    <div class="invalid-feedback">Créditos inválidos.</div>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="eliminarFila(this)" <?= count($filas) === 1 ? 'disabled' : '' ?>>
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between mb-4">
                    <button type="button" class="btn btn-secondary" onclick="agregarFila()">
                        <i class="bi bi-plus-circle me-1"></i> Agregar Materia
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-calculator me-1"></i> Calcular Promedio
                    </button>
                </div>
            </form>

            <?php if ($resultado_promedio !== null && !$error_promedio): ?>
                <div class="result-box mt-4 border-<?= $clase_promedio ?>">
                    <div class="row align-items-center text-center">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <h5 class="text-muted mb-1">Promedio Ponderado</h5>
                            <div class="display-4 fw-bold text-<?= $clase_promedio ?>"><?= number_format($resultado_promedio, 2) ?></div>
                        </div>
                        <div class="col-md-6 border-start-md">
                            <h5 class="text-muted mb-2">Estado Final</h5>
                            <span class="badge bg-<?= $clase_promedio ?> fs-5 p-3 rounded-pill shadow-sm">
                                <i class="bi <?= $estado_promedio === 'Aprobado' ? 'bi-check-circle' : 'bi-x-circle' ?> me-2"></i><?= $estado_promedio ?>
                            </span>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="prompts-section">
            <h5 class="mb-3"><i class="bi bi-robot me-2"></i>Prompts utilizados</h5>
            <textarea class="form-control prompts-textarea" rows="4" readonly>
Prompt 1: "Crea una clase en PHP CalculadoraPromedio que reciba arrays de notas y créditos. Implementa un método para calcular el promedio ponderado y otro para determinar si el estado es Aprobado (>= 60) o Reprobado."
Prompt 2: "Crea el archivo handler que procese las arrays que llegan por POST (nombres[], notas[], creditos[]), las valide sanitizándolas, instancie la clase e intercepte errores si los datos son incorrectos."
Prompt 3: "Construye la vista promedio.php con un formulario tabular dinámico usando Bootstrap 5. Usa JavaScript para permitir agregar o eliminar filas de materias. Conserva los datos en los inputs si ocurre un error de validación."</textarea>
        </div>
    </div>
</div>

<script>
function agregarFila() {
    const tbody = document.getElementById('tbodyMaterias');
    const newRow = document.createElement('tr');
    
    newRow.innerHTML = `
        <td>
            <input type="text" class="form-control" name="nombres[]" placeholder="Ej: Nueva Materia">
        </td>
        <td>
            <input type="number" class="form-control" name="notas[]" min="0" max="100" step="0.1" required>
            <div class="invalid-feedback">Nota inválida.</div>
        </td>
        <td>
            <input type="number" class="form-control" name="creditos[]" min="1" step="1" required>
            <div class="invalid-feedback">Créditos inválidos.</div>
        </td>
        <td class="text-center">
            <button type="button" class="btn btn-outline-danger btn-sm" onclick="eliminarFila(this)">
                <i class="bi bi-trash"></i>
            </button>
        </td>
    `;
    
    tbody.appendChild(newRow);
    actualizarBotonesEliminar();
}

function eliminarFila(btn) {
    const tbody = document.getElementById('tbodyMaterias');
    if (tbody.children.length > 1) {
        const row = btn.closest('tr');
        row.remove();
        actualizarBotonesEliminar();
    }
}

function actualizarBotonesEliminar() {
    const tbody = document.getElementById('tbodyMaterias');
    const botones = tbody.querySelectorAll('.btn-outline-danger');
    
    if (tbody.children.length === 1) {
        botones[0].disabled = true;
    } else {
        botones.forEach(btn => btn.disabled = false);
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>

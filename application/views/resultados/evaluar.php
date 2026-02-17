<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-clipboard-check"></i> Evaluar Postulante
                    </h5>
                    <a href="<?php echo base_url('resultados/index/' . $postulante->plaza_id); ?>" class="btn btn-light btn-sm">
                        <i class="bi bi-arrow-left"></i> Volver
                    </a>
                </div>
                <div class="card-body">
                    <!-- Información del Postulante -->
                    <div class="alert alert-info">
                        <div class="row">
                            <div class="col-md-6">
                                <strong>DNI:</strong> <?php echo $postulante->dni; ?><br>
                                <strong>Apellidos y Nombres:</strong> <?php echo $postulante->apellidos_nombres; ?>
                            </div>
                            <div class="col-md-6">
                                <strong>Expediente:</strong> <?php echo $postulante->expediente ?? 'N/A'; ?><br>
                                <strong>Folios:</strong> <?php echo $postulante->folios ?? 'N/A'; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Formulario de Evaluación -->
                    <?php echo form_open('resultados/evaluar/' . $postulante->id, array('class' => 'needs-validation', 'novalidate' => '')); ?>
                        
                        <!-- Puntaje Total (Campo principal obligatorio) -->
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="puntaje_total" class="form-label">
                                    Puntaje Total <span class="text-danger">*</span>
                                    <small class="text-muted">(Máx: 100 puntos)</small>
                                </label>
                                <input 
                                    type="number" 
                                    class="form-control form-control-lg <?php echo form_error('puntaje_total') ? 'is-invalid' : ''; ?>" 
                                    id="puntaje_total" 
                                    name="puntaje_total" 
                                    value="<?php echo set_value('puntaje_total', $resultado->puntaje ?? ''); ?>"
                                    min="0"
                                    max="100"
                                    step="0.01"
                                    required
                                    style="font-size: 1.5rem; font-weight: bold; text-align: center;"
                                >
                                <?php if (form_error('puntaje_total')): ?>
                                    <div class="invalid-feedback"><?php echo form_error('puntaje_total'); ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Desglose de Puntajes (Opcionales) -->
                        <div class="card mb-3">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">📊 Desglose de Puntajes (Opcional)</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <!-- Puntaje Académico -->
                                    <div class="col-md-6 mb-3">
                                        <label for="puntaje_academico" class="form-label">
                                            Puntaje Académico
                                            <small class="text-muted">(Máx: 70 puntos)</small>
                                        </label>
                                        <input 
                                            type="number" 
                                            class="form-control <?php echo form_error('puntaje_academico') ? 'is-invalid' : ''; ?>" 
                                            id="puntaje_academico" 
                                            name="puntaje_academico" 
                                            value="<?php echo set_value('puntaje_academico', $resultado->puntaje_academico ?? ''); ?>"
                                            min="0"
                                            max="70"
                                            step="0.01"
                                        >
                                        <?php if (form_error('puntaje_academico')): ?>
                                            <div class="invalid-feedback"><?php echo form_error('puntaje_academico'); ?></div>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Puntaje Profesional -->
                                    <div class="col-md-6 mb-3">
                                        <label for="puntaje_profesional" class="form-label">
                                            Puntaje Profesional
                                            <small class="text-muted">(Máx: 30 puntos)</small>
                                        </label>
                                        <input 
                                            type="number" 
                                            class="form-control <?php echo form_error('puntaje_profesional') ? 'is-invalid' : ''; ?>" 
                                            id="puntaje_profesional" 
                                            name="puntaje_profesional" 
                                            value="<?php echo set_value('puntaje_profesional', $resultado->puntaje_profesional ?? ''); ?>"
                                            min="0"
                                            max="30"
                                            step="0.01"
                                        >
                                        <?php if (form_error('puntaje_profesional')): ?>
                                            <div class="invalid-feedback"><?php echo form_error('puntaje_profesional'); ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Condición -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="condicion" class="form-label">
                                    Condición <span class="text-danger">*</span>
                                </label>
                                <select 
                                    class="form-select <?php echo form_error('condicion') ? 'is-invalid' : ''; ?>" 
                                    id="condicion" 
                                    name="condicion"
                                    required
                                >
                                    <option value="">Seleccione...</option>
                                    <option value="apto" <?php echo set_select('condicion', 'apto', ($resultado->condicion ?? '') == 'apto'); ?>>✅ Apto</option>
                                    <option value="no_apto" <?php echo set_select('condicion', 'no_apto', ($resultado->condicion ?? '') == 'no_apto'); ?>>❌ No Apto</option>
                                </select>
                                <?php if (form_error('condicion')): ?>
                                    <div class="invalid-feedback"><?php echo form_error('condicion'); ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Observaciones (Obligatorias si es No Apto) -->
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="observacion" class="form-label">
                                    Observaciones
                                    <span id="observacion_required" class="text-danger" style="display:none;">*</span>
                                </label>
                                <textarea 
                                    class="form-control <?php echo form_error('observacion') ? 'is-invalid' : ''; ?>" 
                                    id="observacion" 
                                    name="observacion" 
                                    rows="3"
                                    maxlength="500"
                                ><?php echo set_value('observacion', $resultado->observacion ?? ''); ?></textarea>
                                <small class="text-muted">Máximo 500 caracteres. <strong id="observacion_hint" style="display:none; color:#dc3545;">Obligatorio para condición "No Apto"</strong></small>
                                <?php if (form_error('observacion')): ?>
                                    <div class="invalid-feedback"><?php echo form_error('observacion'); ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Botones -->
                        <div class="row">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save"></i> Guardar Evaluación
                                </button>
                                <a href="<?php echo base_url('resultados/index/' . $postulante->plaza_id); ?>" class="btn btn-secondary">
                                    <i class="bi bi-x-circle"></i> Cancelar
                                </a>
                            </div>
                        </div>

                    <?php echo form_close(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Validación condicional de observaciones
document.addEventListener('DOMContentLoaded', function() {
    const condicionSelect = document.getElementById('condicion');
    const observacionTextarea = document.getElementById('observacion');
    const observacionRequired = document.getElementById('observacion_required');
    const observacionHint = document.getElementById('observacion_hint');
    const form = observacionTextarea.closest('form');

    function toggleObservacionRequired() {
        if (condicionSelect.value === 'no_apto') {
            observacionTextarea.required = true;
            observacionRequired.style.display = 'inline';
            observacionHint.style.display = 'inline';
            observacionTextarea.classList.add('border-danger');
        } else {
            observacionTextarea.required = false;
            observacionRequired.style.display = 'none';
            observacionHint.style.display = 'none';
            observacionTextarea.classList.remove('border-danger');
        }
    }

    condicionSelect.addEventListener('change', toggleObservacionRequired);
    
    // Validar al enviar
    form.addEventListener('submit', function(e) {
        if (condicionSelect.value === 'no_apto' && !observacionTextarea.value.trim()) {
            e.preventDefault();
            observacionTextarea.classList.add('is-invalid');
            alert('Debe ingresar observaciones para la condición "No Apto"');
            observacionTextarea.focus();
        }
    });
    
    // Ejecutar al cargar
    toggleObservacionRequired();
});
</script>

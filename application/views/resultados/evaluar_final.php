<div class="py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2><i class="bi bi-clipboard-check"></i> Evaluación Final</h2>
            <p class="text-muted mb-0">
                <?php echo $postulante->dni; ?> - <?php echo $postulante->apellidos_nombres; ?>
            </p>
        </div>
        <a href="<?php echo base_url('resultados/index/' . $postulante->plaza_id); ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>

    <!-- Alerta informativa -->
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> 
        <strong>Evaluación Final:</strong> Modifique los puntajes y condición según los reclamos presentados. 
        Los cambios quedarán registrados en el historial de auditoría.
    </div>

    <!-- Comparación: Preliminar vs Final -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card border-primary">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-file-earmark-text"></i> Resultado Preliminar</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <tr>
                            <th width="50%">Puntaje Académico:</th>
                            <td><?php echo $resultado_preliminar->puntaje_academico ? number_format($resultado_preliminar->puntaje_academico, 2) : '-'; ?></td>
                        </tr>
                        <tr>
                            <th>Puntaje Profesional:</th>
                            <td><?php echo $resultado_preliminar->puntaje_profesional ? number_format($resultado_preliminar->puntaje_profesional, 2) : '-'; ?></td>
                        </tr>
                        <tr>
                            <th>Puntaje Total:</th>
                            <td><strong class="text-primary"><?php echo number_format($resultado_preliminar->puntaje, 2); ?></strong></td>
                        </tr>
                        <tr>
                            <th>Condición:</th>
                            <td>
                                <?php if ($resultado_preliminar->condicion == 'apto'): ?>
                                    <span class="badge bg-success">✅ Apto</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">❌ No Apto</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php if ($resultado_preliminar->observacion): ?>
                        <tr>
                            <th>Observaciones:</th>
                            <td><small class="text-muted"><?php echo $resultado_preliminar->observacion; ?></small></td>
                        </tr>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </div>

        <?php if ($resultado_final): ?>
        <div class="col-md-6">
            <div class="card border-success">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-check-circle"></i> Resultado Final Actual</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <tr>
                            <th width="50%">Puntaje Académico:</th>
                            <td><?php echo $resultado_final->puntaje_academico ? number_format($resultado_final->puntaje_academico, 2) : '-'; ?></td>
                        </tr>
                        <tr>
                            <th>Puntaje Profesional:</th>
                            <td><?php echo $resultado_final->puntaje_profesional ? number_format($resultado_final->puntaje_profesional, 2) : '-'; ?></td>
                        </tr>
                        <tr>
                            <th>Puntaje Total:</th>
                            <td><strong class="text-success"><?php echo number_format($resultado_final->puntaje, 2); ?></strong></td>
                        </tr>
                        <tr>
                            <th>Condición:</th>
                            <td>
                                <?php if ($resultado_final->condicion == 'apto'): ?>
                                    <span class="badge bg-success">✅ Apto</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">❌ No Apto</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php if ($resultado_final->observacion): ?>
                        <tr>
                            <th>Observaciones:</th>
                            <td><small class="text-muted"><?php echo $resultado_final->observacion; ?></small></td>
                        </tr>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Formulario de Evaluación Final -->
    <div class="card">
        <div class="card-header bg-warning">
            <h5 class="mb-0"><i class="bi bi-pencil-square"></i> Modificar Evaluación Final</h5>
        </div>
        <div class="card-body">
            <?php echo form_open('resultados/evaluar_final/' . $postulante->id); ?>
            
            <!-- Puntaje Total (Principal) -->
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="puntaje_total" class="form-label">
                        Puntaje Total <span class="text-danger">*</span>
                        <small class="text-muted">(0-100)</small>
                    </label>
                    <input 
                        type="number" 
                        step="0.01" 
                        class="form-control <?php echo form_error('puntaje_total') ? 'is-invalid' : ''; ?>" 
                        id="puntaje_total" 
                        name="puntaje_total" 
                        value="<?php echo set_value('puntaje_total', $resultado_final ? $resultado_final->puntaje : $resultado_preliminar->puntaje); ?>"
                        min="0" 
                        max="100" 
                        required
                    >
                    <?php if (form_error('puntaje_total')): ?>
                        <div class="invalid-feedback"><?php echo form_error('puntaje_total'); ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Desglose Opcional -->
            <div class="card mb-3 bg-light">
                <div class="card-body">
                    <h6 class="card-title text-muted">Desglose de Puntajes (Opcional)</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="puntaje_academico" class="form-label">
                                Puntaje Académico
                                <small class="text-muted">(0-70)</small>
                            </label>
                            <input 
                                type="number" 
                                step="0.01" 
                                class="form-control <?php echo form_error('puntaje_academico') ? 'is-invalid' : ''; ?>" 
                                id="puntaje_academico" 
                                name="puntaje_academico" 
                                value="<?php echo set_value('puntaje_academico', $resultado_final ? $resultado_final->puntaje_academico : $resultado_preliminar->puntaje_academico); ?>"
                                min="0" 
                                max="70"
                            >
                            <?php if (form_error('puntaje_academico')): ?>
                                <div class="invalid-feedback"><?php echo form_error('puntaje_academico'); ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="puntaje_profesional" class="form-label">
                                Puntaje Profesional
                                <small class="text-muted">(0-30)</small>
                            </label>
                            <input 
                                type="number" 
                                step="0.01" 
                                class="form-control <?php echo form_error('puntaje_profesional') ? 'is-invalid' : ''; ?>" 
                                id="puntaje_profesional" 
                                name="puntaje_profesional" 
                                value="<?php echo set_value('puntaje_profesional', $resultado_final ? $resultado_final->puntaje_profesional : $resultado_preliminar->puntaje_profesional); ?>"
                                min="0" 
                                max="30"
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
                        <option value="apto" <?php echo set_select('condicion', 'apto', ($resultado_final ? $resultado_final->condicion : $resultado_preliminar->condicion) == 'apto'); ?>>✅ Apto</option>
                        <option value="no_apto" <?php echo set_select('condicion', 'no_apto', ($resultado_final ? $resultado_final->condicion : $resultado_preliminar->condicion) == 'no_apto'); ?>>❌ No Apto</option>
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
                    ><?php echo set_value('observacion', $resultado_final ? $resultado_final->observacion : $resultado_preliminar->observacion); ?></textarea>
                    <small class="text-muted">Máximo 500 caracteres. <strong id="observacion_hint" style="display:none; color:#dc3545;">Obligatorio para condición "No Apto"</strong></small>
                    <?php if (form_error('observacion')): ?>
                        <div class="invalid-feedback"><?php echo form_error('observacion'); ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Botones -->
            <div class="row">
                <div class="col-md-12">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle"></i> Guardar Evaluación Final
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    const condicionSelect = document.getElementById('condicion');
    const observacionTextarea = document.getElementById('observacion');
    const observacionRequired = document.getElementById('observacion_required');
    const observacionHint = document.getElementById('observacion_hint');

    function updateObservacionRequirement() {
        if (condicionSelect.value === 'no_apto') {
            observacionTextarea.required = true;
            observacionRequired.style.display = 'inline';
            observacionHint.style.display = 'inline';
            observacionTextarea.style.borderColor = '#dc3545';
        } else {
            observacionTextarea.required = false;
            observacionRequired.style.display = 'none';
            observacionHint.style.display = 'none';
            observacionTextarea.style.borderColor = '';
        }
    }

    condicionSelect.addEventListener('change', updateObservacionRequirement);
    updateObservacionRequirement(); // Ejecutar al cargar
});
</script>

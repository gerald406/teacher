<div class="py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-pencil-square"></i> Editar Asignación</h2>
        <a href="<?php echo base_url('configuracion'); ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>
    
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Modificar Asignación #<?php echo $config->id; ?></h5>
                </div>
                <div class="card-body">
                    <?php echo form_open('configuracion/edit/' . $config->id); ?>
                    
                    <div class="mb-3">
                        <label for="usuario_id" class="form-label">
                            <i class="bi bi-person"></i> Usuario <span class="text-danger">*</span>
                        </label>
                        <select class="form-select" id="usuario_id" name="usuario_id" required>
                            <option value="">Seleccione un usuario</option>
                            <?php if (!empty($usuarios)): ?>
                                <?php foreach ($usuarios as $usr): ?>
                                <option value="<?php echo $usr->id; ?>" 
                                        <?php echo set_select('usuario_id', $usr->id, $config->usuario_id == $usr->id); ?>>
                                    <?php echo $usr->nombre_completo . ' (' . $usr->gmail . ')'; ?>
                                </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <?php echo form_error('usuario_id', '<small class="text-danger">', '</small>'); ?>
                    </div>
                    
                    <div class="mb-3">
                        <label for="plaza_id" class="form-label">
                            <i class="bi bi-briefcase"></i> Plaza <span class="text-danger">*</span>
                        </label>
                        <select class="form-select" id="plaza_id" name="plaza_id" required>
                            <option value="">Seleccione una plaza</option>
                            <?php if (!empty($plazas)): ?>
                                <?php foreach ($plazas as $plaza): ?>
                                <option value="<?php echo $plaza->id; ?>" 
                                        <?php echo set_select('plaza_id', $plaza->id, $config->plaza_id == $plaza->id); ?>>
                                    <?php echo $plaza->codigo . ' - ' . $plaza->programa_estudios; ?>
                                </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <?php echo form_error('plaza_id', '<small class="text-danger">', '</small>'); ?>
                    </div>
                    
                    <hr>
                    
                    <h6 class="mb-3"><i class="bi bi-shield-check"></i> Permisos</h6>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="puede_editar" name="puede_editar" 
                                   value="1" <?php echo set_checkbox('puede_editar', '1', $config->puede_editar); ?>>
                            <label class="form-check-label" for="puede_editar">
                                <strong>Puede Editar</strong>
                                <small class="d-block text-muted">
                                    Permite al usuario registrar y editar postulantes en esta plaza
                                </small>
                            </label>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="puede_publicar" name="puede_publicar" 
                                   value="1" <?php echo set_checkbox('puede_publicar', '1', $config->puede_publicar); ?>>
                            <label class="form-check-label" for="puede_publicar">
                                <strong>Puede Publicar</strong>
                                <small class="d-block text-muted">
                                    Permite al usuario publicar resultados preliminares y finales
                                </small>
                            </label>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?php echo base_url('configuracion'); ?>" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-save"></i> Actualizar Asignación
                        </button>
                    </div>
                    
                    <?php echo form_close(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

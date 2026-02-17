<div class="py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-pencil-square"></i> Editar Postulante</h2>
        <a href="<?php echo base_url('postulantes'); ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>
    
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">DNI: <?php echo $postulante->dni; ?></h5>
                </div>
                <div class="card-body">
                    <?php echo form_open('postulantes/edit/' . $postulante->id); ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="dni" class="form-label">
                                <i class="bi bi-card-text"></i> DNI <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="dni" name="dni" 
                                   placeholder="8 dígitos" required maxlength="8"
                                   value="<?php echo set_value('dni', $postulante->dni); ?>">
                            <?php echo form_error('dni', '<small class="text-danger">', '</small>'); ?>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="plaza_id" class="form-label">
                                <i class="bi bi-briefcase"></i> Plaza <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="plaza_id" name="plaza_id" required>
                                <option value="">Seleccione una plaza</option>
                                <?php if (!empty($plazas)): ?>
                                    <?php foreach ($plazas as $plaza): ?>
                                    <option value="<?php echo $plaza->id; ?>" 
                                            <?php echo set_select('plaza_id', $plaza->id, $postulante->plaza_id == $plaza->id); ?>>
                                        <?php echo $plaza->codigo . ' - ' . $plaza->programa_estudios; ?>
                                    </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <?php echo form_error('plaza_id', '<small class="text-danger">', '</small>'); ?>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="apellidos_nombres" class="form-label">
                            <i class="bi bi-person"></i> Apellidos y Nombres <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="apellidos_nombres" name="apellidos_nombres" 
                               placeholder="APELLIDO PATERNO, APELLIDO MATERNO, NOMBRES" required
                               value="<?php echo set_value('apellidos_nombres', $postulante->apellidos_nombres); ?>">
                        <?php echo form_error('apellidos_nombres', '<small class="text-danger">', '</small>'); ?>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="expediente" class="form-label">
                                <i class="bi bi-folder"></i> N° Expediente
                            </label>
                            <input type="text" class="form-control" id="expediente" name="expediente" 
                                   placeholder="Ej: EXP-001-2026"
                                   value="<?php echo set_value('expediente', $postulante->expediente); ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="folios" class="form-label">
                                <i class="bi bi-files"></i> N° Folios
                            </label>
                            <input type="text" class="form-control" id="folios" name="folios" 
                                   placeholder="Ej: 25"
                                   value="<?php echo set_value('folios', $postulante->folios); ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="celular" class="form-label">
                                <i class="bi bi-phone"></i> Celular
                            </label>
                            <input type="text" class="form-control" id="celular" name="celular" 
                                   placeholder="Ej: 987654321"
                                   value="<?php echo set_value('celular', $postulante->celular); ?>">
                            <?php echo form_error('celular', '<small class="text-danger">', '</small>'); ?>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">
                                <i class="bi bi-envelope"></i> Email
                            </label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   placeholder="correo@ejemplo.com"
                                   value="<?php echo set_value('email', $postulante->email); ?>">
                            <?php echo form_error('email', '<small class="text-danger">', '</small>'); ?>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="estado" class="form-label">
                            <i class="bi bi-toggle-on"></i> Estado
                        </label>
                        <select class="form-select" id="estado" name="estado">
                            <option value="registrado" <?php echo set_select('estado', 'registrado', $postulante->estado == 'registrado'); ?>>Registrado</option>
                            <option value="evaluado" <?php echo set_select('estado', 'evaluado', $postulante->estado == 'evaluado'); ?>>Evaluado</option>
                            <option value="descalificado" <?php echo set_select('estado', 'descalificado', $postulante->estado == 'descalificado'); ?>>Descalificado</option>
                        </select>
                    </div>
                    
                    <hr>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?php echo base_url('postulantes'); ?>" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-save"></i> Actualizar Postulante
                        </button>
                    </div>
                    
                    <?php echo form_close(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

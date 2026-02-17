<div class="py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-pencil-square"></i> Editar Usuario</h2>
        <a href="<?php echo base_url('usuarios'); ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>
    
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Usuario: <?php echo $usuario_edit->gmail; ?></h5>
                </div>
                <div class="card-body">
                    <?php echo form_open('usuarios/edit/' . $usuario_edit->id); ?>
                    
                    <div class="mb-3">
                        <label for="gmail" class="form-label">
                            <i class="bi bi-envelope"></i> Email (Gmail) <span class="text-danger">*</span>
                        </label>
                        <input type="email" class="form-control" id="gmail" name="gmail" 
                               placeholder="usuario@ejemplo.com" required
                               value="<?php echo set_value('gmail', $usuario_edit->gmail); ?>">
                        <?php echo form_error('gmail', '<small class="text-danger">', '</small>'); ?>
                    </div>
                    
                    <div class="mb-3">
                        <label for="nombre_completo" class="form-label">
                            <i class="bi bi-person"></i> Nombre Completo <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="nombre_completo" name="nombre_completo" 
                               placeholder="Nombre completo del usuario" required
                               value="<?php echo set_value('nombre_completo', $usuario_edit->nombre_completo); ?>">
                        <?php echo form_error('nombre_completo', '<small class="text-danger">', '</small>'); ?>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> Deja los campos de contraseña vacíos si no deseas cambiarla
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">
                                <i class="bi bi-lock"></i> Nueva Contraseña
                            </label>
                            <input type="password" class="form-control" id="password" name="password" 
                                   placeholder="Dejar vacío para mantener actual">
                            <?php echo form_error('password', '<small class="text-danger">', '</small>'); ?>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="password_confirm" class="form-label">
                                <i class="bi bi-lock-fill"></i> Confirmar Nueva Contraseña
                            </label>
                            <input type="password" class="form-control" id="password_confirm" name="password_confirm" 
                                   placeholder="Repetir nueva contraseña">
                            <?php echo form_error('password_confirm', '<small class="text-danger">', '</small>'); ?>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="rol" class="form-label">
                            <i class="bi bi-shield-check"></i> Rol <span class="text-danger">*</span>
                        </label>
                        <select class="form-select" id="rol" name="rol" required>
                            <option value="">Seleccione un rol</option>
                            <option value="admin" <?php echo set_select('rol', 'admin', $usuario_edit->rol == 'admin'); ?>>Administrador</option>
                            <option value="evaluador" <?php echo set_select('rol', 'evaluador', $usuario_edit->rol == 'evaluador'); ?>>Evaluador</option>
                            <option value="visualizador" <?php echo set_select('rol', 'visualizador', $usuario_edit->rol == 'visualizador'); ?>>Visualizador</option>
                        </select>
                        <?php echo form_error('rol', '<small class="text-danger">', '</small>'); ?>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="activo" name="activo" 
                                   value="1" <?php echo set_checkbox('activo', '1', $usuario_edit->activo); ?>>
                            <label class="form-check-label" for="activo">
                                Usuario Activo
                            </label>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?php echo base_url('usuarios'); ?>" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-save"></i> Actualizar Usuario
                        </button>
                    </div>
                    
                    <?php echo form_close(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

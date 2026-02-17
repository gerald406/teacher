<div class="py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-person-plus"></i> Crear Usuario</h2>
        <a href="<?php echo base_url('usuarios'); ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>
    
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Datos del Usuario</h5>
                </div>
                <div class="card-body">
                    <?php echo form_open('usuarios/create'); ?>
                    
                    <div class="mb-3">
                        <label for="gmail" class="form-label">
                            <i class="bi bi-envelope"></i> Email (Gmail) <span class="text-danger">*</span>
                        </label>
                        <input type="email" class="form-control" id="gmail" name="gmail" 
                               placeholder="usuario@ejemplo.com" required
                               value="<?php echo set_value('gmail'); ?>">
                        <?php echo form_error('gmail', '<small class="text-danger">', '</small>'); ?>
                    </div>
                    
                    <div class="mb-3">
                        <label for="nombre_completo" class="form-label">
                            <i class="bi bi-person"></i> Nombre Completo <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="nombre_completo" name="nombre_completo" 
                               placeholder="Nombre completo del usuario" required
                               value="<?php echo set_value('nombre_completo'); ?>">
                        <?php echo form_error('nombre_completo', '<small class="text-danger">', '</small>'); ?>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">
                                <i class="bi bi-lock"></i> Contraseña <span class="text-danger">*</span>
                            </label>
                            <input type="password" class="form-control" id="password" name="password" 
                                   placeholder="Mínimo 6 caracteres" required>
                            <?php echo form_error('password', '<small class="text-danger">', '</small>'); ?>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="password_confirm" class="form-label">
                                <i class="bi bi-lock-fill"></i> Confirmar Contraseña <span class="text-danger">*</span>
                            </label>
                            <input type="password" class="form-control" id="password_confirm" name="password_confirm" 
                                   placeholder="Repetir contraseña" required>
                            <?php echo form_error('password_confirm', '<small class="text-danger">', '</small>'); ?>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="rol" class="form-label">
                            <i class="bi bi-shield-check"></i> Rol <span class="text-danger">*</span>
                        </label>
                        <select class="form-select" id="rol" name="rol" required>
                            <option value="">Seleccione un rol</option>
                            <option value="admin" <?php echo set_select('rol', 'admin'); ?>>Administrador</option>
                            <option value="evaluador" <?php echo set_select('rol', 'evaluador', TRUE); ?>>Evaluador</option>
                            <option value="visualizador" <?php echo set_select('rol', 'visualizador'); ?>>Visualizador</option>
                        </select>
                        <?php echo form_error('rol', '<small class="text-danger">', '</small>'); ?>
                        <small class="form-text text-muted">
                            <strong>Admin:</strong> Acceso total | 
                            <strong>Evaluador:</strong> Puede evaluar plazas asignadas | 
                            <strong>Visualizador:</strong> Solo lectura
                        </small>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="activo" name="activo" 
                                   value="1" <?php echo set_checkbox('activo', '1', TRUE); ?>>
                            <label class="form-check-label" for="activo">
                                Usuario Activo
                            </label>
                        </div>
                        <small class="form-text text-muted">
                            Los usuarios inactivos no pueden iniciar sesión
                        </small>
                    </div>
                    
                    <hr>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?php echo base_url('usuarios'); ?>" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Crear Usuario
                        </button>
                    </div>
                    
                    <?php echo form_close(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

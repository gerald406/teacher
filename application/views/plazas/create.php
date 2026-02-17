<div class="py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-briefcase-fill"></i> Nueva Plaza</h2>
        <a href="<?php echo base_url('plazas'); ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>
    
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Datos de la Plaza</h5>
                </div>
                <div class="card-body">
                    <?php echo form_open('plazas/create'); ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="codigo" class="form-label">
                                <i class="bi bi-upc"></i> Código de Plaza <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="codigo" name="codigo" 
                                   placeholder="Ej: PLAZA-2026-001" required
                                   value="<?php echo set_value('codigo'); ?>">
                            <?php echo form_error('codigo', '<small class="text-danger">', '</small>'); ?>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="estado" class="form-label">
                                <i class="bi bi-toggle-on"></i> Estado
                            </label>
                            <select class="form-select" id="estado" name="estado">
                                <option value="activa" <?php echo set_select('estado', 'activa', TRUE); ?>>Activa</option>
                                <option value="cerrada" <?php echo set_select('estado', 'cerrada'); ?>>Cerrada</option>
                                <option value="cancelada" <?php echo set_select('estado', 'cancelada'); ?>>Cancelada</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="formacion" class="form-label">
                            <i class="bi bi-mortarboard"></i> Formación Requerida <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="formacion" name="formacion" 
                               placeholder="Ej: Título Profesional en Ingeniería de Sistemas" required
                               value="<?php echo set_value('formacion'); ?>">
                        <?php echo form_error('formacion', '<small class="text-danger">', '</small>'); ?>
                    </div>
                    
                    <div class="mb-3">
                        <label for="programa_estudios" class="form-label">
                            <i class="bi bi-book"></i> Programa de Estudios <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="programa_estudios" name="programa_estudios" 
                               placeholder="Ej: Desarrollo de Sistemas de Información" required
                               value="<?php echo set_value('programa_estudios'); ?>">
                        <?php echo form_error('programa_estudios', '<small class="text-danger">', '</small>'); ?>
                    </div>
                    
                    <div class="mb-3">
                        <label for="motivo" class="form-label">
                            <i class="bi bi-info-circle"></i> Motivo de la Convocatoria <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="motivo" name="motivo" 
                               placeholder="Ej: Contratación por incremento de carga académica" required
                               value="<?php echo set_value('motivo'); ?>">
                        <?php echo form_error('motivo', '<small class="text-danger">', '</small>'); ?>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="fecha_inicio" class="form-label">
                                <i class="bi bi-calendar-check"></i> Fecha de Inicio
                            </label>
                            <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio"
                                   value="<?php echo set_value('fecha_inicio'); ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="fecha_cierre" class="form-label">
                                <i class="bi bi-calendar-x"></i> Fecha de Cierre
                            </label>
                            <input type="date" class="form-control" id="fecha_cierre" name="fecha_cierre"
                                   value="<?php echo set_value('fecha_cierre'); ?>">
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?php echo base_url('plazas'); ?>" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Crear Plaza
                        </button>
                    </div>
                    
                    <?php echo form_close(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

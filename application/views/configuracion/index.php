<div class="py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-gear-fill"></i> Configuración de Asignaciones</h2>
        <a href="<?php echo base_url('configuracion/create'); ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nueva Asignación
        </a>
    </div>
    
    <div class="card">
        <div class="card-body">
            <p class="text-muted">
                <i class="bi bi-info-circle"></i> 
                Asigna usuarios a plazas específicas y define sus permisos de edición y publicación.
            </p>
            
            <?php if (!empty($configuraciones)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Usuario</th>
                            <th>Email</th>
                            <th>Plaza</th>
                            <th>Programa de Estudios</th>
                            <th>Puede Editar</th>
                            <th>Puede Publicar</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($configuraciones as $config): ?>
                        <tr>
                            <td><?php echo $config->id; ?></td>
                            <td><strong><?php echo $config->nombre_completo; ?></strong></td>
                            <td><?php echo $config->gmail; ?></td>
                            <td><span class="badge bg-info"><?php echo $config->codigo; ?></span></td>
                            <td><?php echo $config->programa_estudios; ?></td>
                            <td>
                                <?php if ($config->puede_editar): ?>
                                    <span class="badge bg-success"><i class="bi bi-check-circle"></i> Sí</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary"><i class="bi bi-x-circle"></i> No</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($config->puede_publicar): ?>
                                    <span class="badge bg-success"><i class="bi bi-check-circle"></i> Sí</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary"><i class="bi bi-x-circle"></i> No</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?php echo base_url('configuracion/edit/' . $config->id); ?>" 
                                   class="btn btn-sm btn-warning" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button onclick="eliminarRegistro('<?php echo base_url('configuracion/delete/' . $config->id); ?>', '¿Eliminar esta asignación?')" 
                                        class="btn btn-sm btn-danger" title="Eliminar">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> No hay asignaciones configuradas. 
                <a href="<?php echo base_url('configuracion/create'); ?>">Crear la primera asignación</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

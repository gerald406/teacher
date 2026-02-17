<div class="py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-people"></i> Gestión de Usuarios</h2>
        <a href="<?php echo base_url('usuarios/create'); ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nuevo Usuario
        </a>
    </div>
    
    <div class="card">
        <div class="card-body">
            <?php if (!empty($usuarios)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Email</th>
                            <th>Nombre Completo</th>
                            <th>Rol</th>
                            <th>Estado</th>
                            <th>Último Acceso</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $usr): ?>
                        <tr>
                            <td><?php echo $usr->id; ?></td>
                            <td><?php echo $usr->gmail; ?></td>
                            <td><strong><?php echo $usr->nombre_completo; ?></strong></td>
                            <td>
                                <?php if ($usr->rol == 'admin'): ?>
                                    <span class="badge bg-danger">Administrador</span>
                                <?php elseif ($usr->rol == 'evaluador'): ?>
                                    <span class="badge bg-primary">Evaluador</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Visualizador</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($usr->activo): ?>
                                    <span class="badge bg-success">Activo</span>
                                <?php else: ?>
                                    <span class="badge bg-warning">Inactivo</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php 
                                if ($usr->ultimo_acceso) {
                                    echo date('d/m/Y H:i', strtotime($usr->ultimo_acceso));
                                } else {
                                    echo '<span class="text-muted">Nunca</span>';
                                }
                                ?>
                            </td>
                            <td>
                                <a href="<?php echo base_url('usuarios/edit/' . $usr->id); ?>" 
                                   class="btn btn-sm btn-warning" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                
                                <?php if ($usr->id != $this->session->userdata('usuario_id')): ?>
                                <button onclick="eliminarRegistro('<?php echo base_url('usuarios/delete/' . $usr->id); ?>', '¿Eliminar este usuario?')" 
                                        class="btn btn-sm btn-danger" title="Eliminar">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> No hay usuarios registrados.
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

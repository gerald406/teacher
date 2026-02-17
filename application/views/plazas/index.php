<div class="py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-briefcase"></i> Gestión de Plazas</h2>
        <?php if (isset($usuario) && $usuario->rol == 'admin'): ?>
        <a href="<?php echo base_url('plazas/create'); ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nueva Plaza
        </a>
        <?php endif; ?>
    </div>
    
    <div class="card">
        <div class="card-body">
            <?php if (!empty($plazas)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Programa de Estudios</th>
                            <th>Formación</th>
                            <th>Motivo</th>
                            <th>Estado</th>
                            <th>Postulantes</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($plazas as $plaza): ?>
                        <tr>
                            <td><strong><?php echo $plaza->codigo; ?></strong></td>
                            <td><?php echo $plaza->programa_estudios; ?></td>
                            <td><?php echo $plaza->formacion; ?></td>
                            <td><?php echo $plaza->motivo; ?></td>
                            <td>
                                <?php if ($plaza->estado == 'activa'): ?>
                                    <span class="badge bg-success">Activa</span>
                                <?php elseif ($plaza->estado == 'cerrada'): ?>
                                    <span class="badge bg-secondary">Cerrada</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Cancelada</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-info">
                                    <?php 
                                    $this->load->model('Plaza_model');
                                    echo $this->Plaza_model->contar_postulantes($plaza->id); 
                                    ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?php echo base_url('postulantes/index/' . $plaza->id); ?>" 
                                   class="btn btn-sm btn-info" title="Ver Postulantes">
                                    <i class="bi bi-people"></i>
                                </a>
                                <?php if (isset($usuario) && $usuario->rol == 'admin'): ?>
                                <a href="<?php echo base_url('plazas/edit/' . $plaza->id); ?>" 
                                   class="btn btn-sm btn-warning" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button onclick="eliminarRegistro('<?php echo base_url('plazas/delete/' . $plaza->id); ?>', '¿Eliminar esta plaza?')" 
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
                <i class="bi bi-info-circle"></i> No hay plazas registradas.
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

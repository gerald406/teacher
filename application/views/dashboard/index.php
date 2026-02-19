<div class="py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-speedometer2"></i> Dashboard</h2>
        <span class="badge bg-primary">
            <?php echo date('d/m/Y H:i'); ?>
        </span>
    </div>

    <!-- Tarjetas de Estadísticas -->
    <div class="row mb-4">
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card border-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Plazas</h6>
                            <h3 class="mb-0"><?php echo isset($total_plazas) ? $total_plazas : 0; ?></h3>
                        </div>
                        <div class="text-primary">
                            <i class="bi bi-briefcase" style="font-size: 2.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card border-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Postulantes</h6>
                            <h3 class="mb-0"><?php echo isset($total_postulantes) ? $total_postulantes : 0; ?></h3>
                        </div>
                        <div class="text-success">
                            <i class="bi bi-people" style="font-size: 2.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card border-info">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Plazas Asignadas</h6>
                            <h3 class="mb-0"><?php echo isset($plazas_asignadas) ? count($plazas_asignadas) : 0; ?></h3>
                        </div>
                        <div class="text-info">
                            <i class="bi bi-clipboard-check" style="font-size: 2.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card border-warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Usuario</h6>
                            <h6 class="mb-0"><?php echo isset($usuario) ? $usuario->rol : ''; ?></h6>
                        </div>
                        <div class="text-warning">
                            <i class="bi bi-person-badge" style="font-size: 2.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Plazas Asignadas -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-briefcase"></i> Mis Plazas Asignadas</h5>
        </div>
        <div class="card-body">
            <?php if (isset($plazas_asignadas) && !empty($plazas_asignadas)): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Programa de Estudios</th>
                                <th>Formación</th>
                                <th>Estado</th>
                                <th>Permisos</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($plazas_asignadas as $plaza): ?>
                                <tr>
                                    <td><strong><?php echo $plaza->codigo; ?></strong></td>
                                    <td><?php echo $plaza->programa_estudios; ?></td>
                                    <td><?php echo $plaza->formacion; ?></td>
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
                                        <?php if ($plaza->puede_editar): ?>
                                            <span class="badge bg-info">Editar</span>
                                        <?php endif; ?>
                                        <?php if ($plaza->puede_publicar): ?>
                                            <span class="badge bg-warning">Publicar</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <!-- <a href="<?php //echo base_url('postulantes/index/' . $plaza->id); 
                                                        ?>" 
                                   class="btn btn-sm btn-primary" title="Ver Postulantes">
                                    <i class="bi bi-people"></i>
                                </a> -->
                                        <a href="<?php echo base_url('resultados/index/' . $plaza->id); ?>"
                                            class="btn btn-sm btn-success" title="Resultados">
                                            <i class="bi bi-clipboard-data"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> No tiene plazas asignadas actualmente.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Bienvenida -->
    <div class="card mt-4">
        <div class="card-body text-center">
            <h4>Bienvenido, <?php echo isset($usuario) ? $usuario->nombre_completo : ''; ?></h4>
            <p class="text-muted">Sistema de Gestión de Convocatoria Docente</p>
        </div>
    </div>
</div>
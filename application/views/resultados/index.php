<div class="py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2><i class="bi bi-clipboard-data"></i> Resultados - <?php echo $plaza->codigo; ?></h2>
            <p class="text-muted mb-0"><?php echo $plaza->programa_estudios; ?></p>
        </div>
        <div>
            <?php if ($puede_publicar && !$bloqueado_preliminar): ?>
                <button onclick="publicarResultados('<?php echo base_url('resultados/publicar_preliminar/' . $plaza->id); ?>', 'preliminar')"
                    class="btn btn-warning">
                    <i class="bi bi-file-earmark-text"></i> Publicar Preliminar
                </button>
            <?php endif; ?>

            <?php if ($puede_publicar && $bloqueado_preliminar && !$bloqueado_final): ?>
                <button onclick="publicarResultados('<?php echo base_url('resultados/publicar_final/' . $plaza->id); ?>', 'final')"
                    class="btn btn-success">
                    <i class="bi bi-file-earmark-check"></i> Publicar Final
                </button>
            <?php endif; ?>

            <?php if ($bloqueado_preliminar): ?>
                <a href="<?php echo base_url('resultados/preliminares/' . $plaza->id); ?>"
                    class="btn btn-info">
                    <i class="bi bi-eye"></i> Ver Preliminares
                </a>
            <?php endif; ?>

            <?php if ($bloqueado_final): ?>
                <a href="<?php echo base_url('resultados/finales/' . $plaza->id); ?>"
                    class="btn btn-primary">
                    <i class="bi bi-trophy"></i> Cuadro de Méritos
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Alertas de Estado -->
    <?php if ($bloqueado_preliminar): ?>
        <div class="alert alert-warning">
            <i class="bi bi-lock"></i> Los resultados preliminares están publicados y bloqueados.
        </div>
    <?php endif; ?>

    <?php if ($bloqueado_final): ?>
        <div class="alert alert-success">
            <i class="bi bi-check-circle"></i> Los resultados finales están publicados. El proceso ha concluido.
        </div>
    <?php endif; ?>

    <!-- Tabla de Evaluación -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Evaluación de Postulantes</h5>
        </div>
        <div class="card-body">
            <?php if (!empty($postulantes)): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>DNI</th>
                                <th>Apellidos y Nombres</th>
                                <th>P. Académico</th>
                                <th>P. Profesional</th>
                                <th>Puntaje Total</th>
                                <th>Condición</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($postulantes as $postulante): ?>
                                <tr>
                                    <td><?php echo $postulante->dni; ?></td>
                                    <td><strong><?php echo $postulante->apellidos_nombres; ?></strong></td>
                                    <td>
                                        <?php echo $postulante->puntaje_academico ? number_format($postulante->puntaje_academico, 2) : '-'; ?>
                                    </td>
                                    <td>
                                        <?php echo $postulante->puntaje_profesional ? number_format($postulante->puntaje_profesional, 2) : '-'; ?>
                                    </td>
                                    <td>
                                        <strong><?php echo $postulante->puntaje ? number_format($postulante->puntaje, 2) : '-'; ?></strong>
                                    </td>
                                    <td>
                                        <?php if ($postulante->condicion == 'apto'): ?>
                                            <span class="badge bg-success">Apto</span>
                                        <?php elseif ($postulante->condicion == 'no_apto'): ?>
                                            <span class="badge bg-danger">No Apto</span>
                                        <?php elseif ($postulante->condicion == 'observado'): ?>
                                            <span class="badge bg-warning">Observado</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Sin Evaluar</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!$bloqueado_preliminar): ?>
                                            <!-- Evaluación de Borrador (Preliminar) -->
                                            <a href="<?php echo base_url('resultados/evaluar/' . $postulante->id); ?>"
                                                class="btn btn-sm btn-primary">
                                                <i class="bi bi-pencil-square"></i> Evaluar
                                            </a>
                                        <?php elseif ($bloqueado_preliminar && !$bloqueado_final): ?>
                                            <!-- Evaluación Final (después de preliminar publicado) -->
                                            <a href="<?php echo base_url('resultados/evaluar_final/' . $postulante->id); ?>"
                                                class="btn btn-sm btn-warning">
                                                <i class="bi bi-clipboard-check"></i> Evaluar Final
                                            </a>
                                        <?php else: ?>
                                            <!-- Todo bloqueado -->
                                            <button class="btn btn-sm btn-secondary" disabled>
                                                <i class="bi bi-lock"></i> Bloqueado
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
                    <i class="bi bi-info-circle"></i> No hay postulantes registrados en esta plaza.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
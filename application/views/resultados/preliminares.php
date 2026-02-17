<div class="py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2><i class="bi bi-file-earmark-text"></i> Resultados Preliminares</h2>
            <p class="text-muted mb-0"><?php echo $plaza->codigo; ?> - <?php echo $plaza->programa_estudios; ?></p>
        </div>
        <div>
            <a href="<?php echo base_url('resultados/preliminares_pdf/' . $plaza->id); ?>" 
               class="btn btn-danger" target="_blank">
                <i class="bi bi-file-pdf"></i> Descargar PDF
            </a>
            <a href="<?php echo base_url('resultados/index/' . $plaza->id); ?>" 
               class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>
    
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> Los resultados preliminares han sido publicados y están bloqueados para edición.
    </div>
    
    <!-- Tabla de Resultados -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Cuadro de Resultados Preliminares</h5>
        </div>
        <div class="card-body">
            <?php if (!empty($postulantes)): ?>
            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">N°</th>
                            <th class="text-center">DNI</th>
                            <th>Apellidos y Nombres</th>
                            <th class="text-center">P. Académico</th>
                            <th class="text-center">P. Profesional</th>
                            <th class="text-center">Puntaje Total</th>
                            <th class="text-center">Condición</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $num = 1; foreach ($postulantes as $postulante): ?>
                        <tr>
                            <td class="text-center"><?php echo $num++; ?></td>
                            <td class="text-center"><?php echo $postulante->dni; ?></td>
                            <td><strong><?php echo $postulante->apellidos_nombres; ?></strong></td>
                            <td class="text-center">
                                <?php echo $postulante->puntaje_academico ? number_format($postulante->puntaje_academico, 2) : '-'; ?>
                            </td>
                            <td class="text-center">
                                <?php echo $postulante->puntaje_profesional ? number_format($postulante->puntaje_profesional, 2) : '-'; ?>
                            </td>
                            <td class="text-center">
                                <strong class="text-primary"><?php echo number_format($postulante->puntaje, 2); ?></strong>
                            </td>
                            <td class="text-center">
                                <?php if ($postulante->condicion == 'apto'): ?>
                                    <span class="badge bg-success">✅ Apto</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">❌ No Apto</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php if ($postulante->observacion): ?>
                        <tr>
                            <td colspan="7" class="bg-light">
                                <small class="text-muted">
                                    <i class="bi bi-chat-left-text"></i> 
                                    <strong>Observaciones:</strong> <?php echo $postulante->observacion; ?>
                                </small>
                            </td>
                        </tr>
                        <?php endif; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle"></i> No hay resultados preliminares publicados.
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-people"></i> Gestión de Postulantes</h2>
        <a href="<?php echo base_url('postulantes/create'); ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nuevo Postulante
        </a>
    </div>

    <!-- Filtro por Plaza -->
    <div class="card mb-3">
        <div class="card-body">
            <div class="row align-items-end">
                <div class="col-md-6">
                    <label for="plaza_filter" class="form-label">Filtrar por Plaza</label>
                    <select id="plaza_filter" class="form-select" onchange="filtrarPorPlaza(this.value)">
                        <option value="">Todas las plazas</option>
                        <?php if (!empty($plazas)): ?>
                            <?php foreach ($plazas as $plaza): ?>
                                <option value="<?php echo $plaza->id; ?>"
                                    <?php echo ($plaza_seleccionada == $plaza->id) ? 'selected' : ''; ?>>
                                    <?php echo $plaza->codigo . ' - ' . $plaza->programa_estudios; ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <script>
        function filtrarPorPlaza(plazaId) {
            if (plazaId) {
                window.location.href = '<?php echo base_url('postulantes/index/'); ?>' + plazaId;
            } else {
                window.location.href = '<?php echo base_url('postulantes'); ?>';
            }
        }
    </script>

    <!-- Tabla de Postulantes -->
    <div class="card">
        <div class="card-body">
            <?php if (!empty($postulantes)): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>DNI</th>
                                <th>Apellidos y Nombres</th>
                                <th>Plaza</th>
                                <th>Expediente</th>
                                <th>Folios</th>
                                <th>Celular</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($postulantes as $postulante): ?>
                                <tr>
                                    <td><?php echo $postulante->dni; ?></td>
                                    <td><strong><?php echo $postulante->apellidos_nombres; ?></strong></td>
                                    <td><?php echo $postulante->plaza_codigo; ?></td>
                                    <td><?php echo $postulante->expediente; ?></td>
                                    <td><?php echo $postulante->folios; ?></td>
                                    <td><?php echo $postulante->celular; ?></td>
                                    <td>
                                        <?php if ($postulante->estado == 'registrado'): ?>
                                            <span class="badge bg-info">Registrado</span>
                                        <?php elseif ($postulante->estado == 'evaluado'): ?>
                                            <span class="badge bg-success">Evaluado</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Descalificado</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="<?php echo base_url('postulantes/edit/' . $postulante->id); ?>"
                                            class="btn btn-sm btn-warning" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button onclick="eliminarRegistro('<?php echo base_url('postulantes/delete/' . $postulante->id); ?>', '¿Eliminar este postulante?')"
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
                    <i class="bi bi-info-circle"></i> No hay postulantes registrados.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
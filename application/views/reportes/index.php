<div class="py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2><i class="bi bi-file-earmark-bar-graph"></i> Reportes</h2>
            <p class="text-muted mb-0">Generar reportes en PDF con filtros personalizados</p>
        </div>
    </div>

    <!-- Formulario de Filtros -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-funnel"></i> Filtros de Reporte Preliminar</h5>
        </div>
        <div class="card-body">
            <?php echo form_open('reportes/preliminar_filtrado', ['method' => 'get']); ?>
            
            <div class="row">
                <!-- Filtro por Código Nexus -->
                <div class="col-md-12 mb-3">
                    <label for="codigo_nexus" class="form-label">
                        <i class="bi bi-upc-scan"></i> Código de Plaza Nexus <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" id="codigo_nexus" name="codigo_nexus" required>
                        <option value="">-- Seleccione una plaza --</option>
                        <?php foreach ($plazas as $plaza): ?>
                        <option value="<?php echo $plaza->codigo; ?>">
                            <?php echo $plaza->codigo; ?> - <?php echo $plaza->formacion; ?> - <?php echo $plaza->programa_estudios; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <small class="text-muted">Seleccione el código de plaza para generar el reporte</small>
                </div>
            </div>

            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> 
                <strong>Nota:</strong> El reporte incluirá solo los resultados preliminares de la plaza seleccionada.
            </div>

            <!-- Botones -->
            <div class="row">
                <div class="col-md-12">
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-file-pdf"></i> Generar Reporte PDF
                    </button>
                    <button type="reset" class="btn btn-secondary" onclick="resetFilters()">
                        <i class="bi bi-arrow-counterclockwise"></i> Limpiar Filtros
                    </button>
                </div>
            </div>

            <?php echo form_close(); ?>
        </div>
    </div>

    <!-- Información Adicional -->
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-file-earmark-pdf text-danger" style="font-size: 3rem;"></i>
                    <h5 class="card-title mt-3">Resultados Preliminares</h5>
                    <p class="card-text text-muted">
                        Genera PDF con resultados preliminares de la plaza seleccionada
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-upc-scan text-primary" style="font-size: 3rem;"></i>
                    <h5 class="card-title mt-3">Por Código Nexus</h5>
                    <p class="card-text text-muted">
                        Seleccione una plaza específica por su código Nexus
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-printer text-success" style="font-size: 3rem;"></i>
                    <h5 class="card-title mt-3">Formato Oficial</h5>
                    <p class="card-text text-muted">
                        PDF con logos institucionales y formato oficial del proceso
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function resetFilters() {
    document.getElementById('codigo_nexus').value = '';
}
</script>

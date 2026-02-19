<?php if ($this->session->userdata('usuario_id')): ?>
    <div class="col-md-3 col-lg-2 bg-light sidebar py-3">
        <div class="position-sticky">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link <?php echo $this->uri->segment(1) == 'dashboard' ? 'active' : ''; ?>" href="<?php echo base_url('dashboard'); ?>">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>



                <li class="nav-item">
                    <a class="nav-link" href="#" data-bs-toggle="collapse" data-bs-target="#resultadosMenu">
                        <i class="bi bi-clipboard-data"></i> Resultados
                    </a>
                    <div class="collapse <?php echo $this->uri->segment(1) == 'resultados' ? 'show' : ''; ?>" id="resultadosMenu">
                        <ul class="nav flex-column ms-3">
                            <?php if (isset($plazas_asignadas) && !empty($plazas_asignadas)): ?>
                                <?php foreach ($plazas_asignadas as $plaza): ?>
                                    <li class="nav-item">
                                        <a class="nav-link small" href="<?php echo base_url('resultados/index/' . $plaza->id); ?>">
                                            <?php echo $plaza->codigo; ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </ul>
                    </div>
                </li>

                <?php if (isset($usuario) && $usuario->rol == 'admin'): ?>
                    <li class="nav-item mt-3">
                        <h6 class="sidebar-heading px-3 text-muted">
                            <span>Gestión</span>
                        </h6>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?php echo $this->uri->segment(1) == 'plazas' ? 'active' : ''; ?>" href="<?php echo base_url('plazas'); ?>">
                            <i class="bi bi-briefcase"></i> Plazas
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?php echo $this->uri->segment(1) == 'postulantes' ? 'active' : ''; ?>" href="<?php echo base_url('postulantes'); ?>">
                            <i class="bi bi-people"></i> Postulantes
                        </a>
                    </li>

                    <li class="nav-item mt-3">
                        <h6 class="sidebar-heading px-3 text-muted">
                            <span>Administración</span>
                        </h6>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('usuarios'); ?>">
                            <i class="bi bi-person-gear"></i> Usuarios
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('configuracion'); ?>">
                            <i class="bi bi-gear"></i> Configuración
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?php echo $this->uri->segment(1) == 'reportes' ? 'active' : ''; ?>" href="<?php echo base_url('reportes'); ?>">
                            <i class="bi bi-file-earmark-bar-graph"></i> Reportes
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('auditoria'); ?>">
                            <i class="bi bi-file-text"></i> Auditoría
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>

    <div class="col-md-9 col-lg-10 px-md-4 main-content">
    <?php endif; ?>
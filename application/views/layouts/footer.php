        </div>
    </div>
    
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Custom JS -->
    <script src="<?php echo base_url('assets/js/app.js'); ?>"></script>
    
    <!-- Flash Messages -->
    <?php if ($this->session->flashdata('success')): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: '¡Éxito!',
            text: '<?php echo $this->session->flashdata('success'); ?>',
            timer: 3000,
            showConfirmButton: false
        });
    </script>
    <?php endif; ?>
    
    <?php if ($this->session->flashdata('error')): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: '<?php echo $this->session->flashdata('error'); ?>',
            confirmButtonText: 'Aceptar'
        });
    </script>
    <?php endif; ?>
    
    <?php if ($this->session->flashdata('warning')): ?>
    <script>
        Swal.fire({
            icon: 'warning',
            title: 'Advertencia',
            text: '<?php echo $this->session->flashdata('warning'); ?>',
            confirmButtonText: 'Aceptar'
        });
    </script>
    <?php endif; ?>
    
</body>
</html>

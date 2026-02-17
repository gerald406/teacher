<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Eliminación de Usuarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="container mt-5">
        <h2>🧪 Test de Eliminación de Usuarios</h2>
        <hr>
        
        <div class="alert alert-info">
            <strong>Instrucciones:</strong>
            <ol>
                <li>Abre la consola del navegador (F12)</li>
                <li>Haz clic en el botón "Probar Eliminación"</li>
                <li>Observa los mensajes en la consola</li>
                <li>Copia aquí TODOS los mensajes que aparezcan</li>
            </ol>
        </div>
        
        <button onclick="testEliminar()" class="btn btn-danger btn-lg">
            <i class="bi bi-trash"></i> Probar Eliminación (Usuario ID: 4)
        </button>
        
        <div id="resultado" class="mt-4"></div>
    </div>
    
    <script>
        function testEliminar() {
            const url = '<?php echo base_url("usuarios/delete/4"); ?>';
            console.log('='.repeat(50));
            console.log('🧪 INICIANDO TEST DE ELIMINACIÓN');
            console.log('='.repeat(50));
            console.log('URL:', url);
            console.log('Método: POST');
            console.log('Headers: X-Requested-With: XMLHttpRequest');
            console.log('-'.repeat(50));
            
            Swal.fire({
                title: 'Confirmar Eliminación',
                text: '¿Eliminar usuario ID 4?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    console.log('✅ Usuario confirmó la eliminación');
                    console.log('📡 Enviando petición AJAX...');
                    
                    fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => {
                        console.log('📥 Respuesta recibida');
                        console.log('Status:', response.status);
                        console.log('Status Text:', response.statusText);
                        console.log('Headers:', [...response.headers.entries()]);
                        console.log('-'.repeat(50));
                        
                        return response.text();
                    })
                    .then(text => {
                        console.log('📄 Contenido de la respuesta (texto crudo):');
                        console.log(text);
                        console.log('-'.repeat(50));
                        
                        try {
                            const data = JSON.parse(text);
                            console.log('✅ JSON parseado correctamente:');
                            console.log(data);
                            
                            if (data.success) {
                                console.log('✅ SUCCESS: true');
                                Swal.fire('¡Éxito!', data.message, 'success');
                            } else {
                                console.log('❌ SUCCESS: false');
                                Swal.fire('Error', data.message, 'error');
                            }
                        } catch (e) {
                            console.error('❌ ERROR al parsear JSON:');
                            console.error(e);
                            console.log('La respuesta NO es JSON válido');
                            
                            document.getElementById('resultado').innerHTML = `
                                <div class="alert alert-danger">
                                    <strong>Error:</strong> La respuesta no es JSON válido<br>
                                    <strong>Respuesta recibida:</strong><br>
                                    <pre>${text}</pre>
                                </div>
                            `;
                        }
                        console.log('='.repeat(50));
                    })
                    .catch(error => {
                        console.error('❌ ERROR en la petición AJAX:');
                        console.error(error);
                        Swal.fire('Error', 'Error al procesar la solicitud', 'error');
                    });
                } else {
                    console.log('❌ Usuario canceló la eliminación');
                }
            });
        }
    </script>
</body>
</html>

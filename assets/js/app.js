/**
 * Sistema de Convocatoria Docente
 * JavaScript Principal
 */

// Configuración global
const App = {
    baseUrl: window.location.origin + '/teacher/',
    csrfToken: document.querySelector('meta[name="csrf-token"]')?.content || ''
};

// Utilidades
const Utils = {
    /**
     * Realizar petición AJAX
     */
    ajax: function(url, method = 'GET', data = {}) {
        return fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': App.csrfToken
            },
            body: method !== 'GET' ? JSON.stringify(data) : null
        }).then(response => response.json());
    },

    /**
     * Confirmar acción con SweetAlert2
     */
    confirm: function(title, text, icon = 'warning') {
        return Swal.fire({
            title: title,
            text: text,
            icon: icon,
            showCancelButton: true,
            confirmButtonColor: '#667eea',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, continuar',
            cancelButtonText: 'Cancelar'
        });
    },

    /**
     * Mostrar mensaje de éxito
     */
    success: function(message) {
        Swal.fire({
            icon: 'success',
            title: '¡Éxito!',
            text: message,
            timer: 3000,
            showConfirmButton: false
        });
    },

    /**
     * Mostrar mensaje de error
     */
    error: function(message) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: message,
            confirmButtonText: 'Aceptar'
        });
    },

    /**
     * Mostrar spinner de carga
     */
    showLoading: function() {
        Swal.fire({
            title: 'Procesando...',
            html: 'Por favor espere',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
    },

    /**
     * Ocultar spinner de carga
     */
    hideLoading: function() {
        Swal.close();
    }
};

// Funciones de eliminación

function eliminarRegistro(url, mensaje = '¿Está seguro de eliminar este registro?') {
    Utils.confirm('Confirmar Eliminación', mensaje, 'warning')
        .then((result) => {
            if (result.isConfirmed) {
                Utils.showLoading();
                
                fetch(url, {
                    method: 'GET', // Mantenemos GET para la compatibilidad con el CSRF
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Error de red o servidor');
                    }
                    return response.json();
                })
                .then(data => {
                    Utils.hideLoading();
                    
                    if (data.success) {
                        Utils.success(data.message);
                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                    } else {
                        Utils.error(data.message);
                    }
                })
                .catch(error => {
                    Utils.hideLoading();
                    Utils.error('Error al procesar la solicitud');
                    console.error('Detalle del error:', error);
                });
            }
        });
}

// Funciones de publicación
// Funciones de publicación
function publicarResultados(url, tipo) {
    const mensajes = {
        'preliminar': '¿Está seguro de publicar los resultados preliminares? Esta acción bloqueará la edición.',
        'final': '¿Está seguro de publicar los resultados finales? Esta acción es irreversible.'
    };
    
    Utils.confirm('Confirmar Publicación', mensajes[tipo], 'warning')
        .then((result) => {
            if (result.isConfirmed) {
                Utils.showLoading();
                
                fetch(url, {
                    method: 'GET', // 🔴 CAMBIO CLAVE: DE POST A GET
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Error en el servidor');
                    }
                    return response.text();
                })
                .then(text => {
                    Utils.hideLoading();
                    
                    try {
                        const data = JSON.parse(text);
                        
                        if (data.success) {
                            Utils.success(data.message);
                            setTimeout(() => {
                                location.reload();
                            }, 1500);
                        } else {
                            Utils.error(data.message);
                        }
                    } catch(e) {
                        console.error('Error al parsear JSON:', e);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error del Servidor',
                            html: '<div style="text-align:left; font-size:12px; max-height:250px; overflow-y:auto; background:#222; color:#0f0; padding:10px; border-radius:5px;">' + text + '</div>',
                            width: '800px',
                            confirmButtonText: 'Entendido'
                        });
                    }
                })
                .catch(error => {
                    Utils.hideLoading();
                    Utils.error('Error de red al procesar la solicitud');
                });
            }
        });
}

// Validación de formularios
document.addEventListener('DOMContentLoaded', function() {
    // Validar DNI (solo números, 8 dígitos)
    const dniInputs = document.querySelectorAll('input[name="dni"]');
    dniInputs.forEach(input => {
        input.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '').substring(0, 8);
        });
    });

    // Validar celular (solo números)
    const celularInputs = document.querySelectorAll('input[name="celular"]');
    celularInputs.forEach(input => {
        input.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '').substring(0, 15);
        });
    });

    // Convertir apellidos y nombres a mayúsculas
    const nombresInputs = document.querySelectorAll('input[name="apellidos_nombres"]');
    nombresInputs.forEach(input => {
        input.addEventListener('blur', function() {
            this.value = this.value.toUpperCase();
        });
    });

    // Calcular puntaje total automáticamente
    const puntajeAcademico = document.querySelector('input[name="puntaje_academico"]');
    const puntajeProfesional = document.querySelector('input[name="puntaje_profesional"]');
    const puntajeTotal = document.querySelector('#puntaje_total');

    if (puntajeAcademico && puntajeProfesional && puntajeTotal) {
        function calcularTotal() {
            const academico = parseFloat(puntajeAcademico.value) || 0;
            const profesional = parseFloat(puntajeProfesional.value) || 0;
            puntajeTotal.textContent = (academico + profesional).toFixed(2);
        }

        puntajeAcademico.addEventListener('input', calcularTotal);
        puntajeProfesional.addEventListener('input', calcularTotal);
    }
});

// Función para imprimir
function imprimirPagina() {
    window.print();
}

// Exportar funciones globales
window.App = App;
window.Utils = Utils;
window.eliminarRegistro = eliminarRegistro;
window.publicarResultados = publicarResultados;
window.imprimirPagina = imprimirPagina;

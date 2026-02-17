<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Helper de Auditoría
 * Funciones para registrar acciones del sistema
 */

if (!function_exists('registrar_auditoria')) {
    /**
     * Registrar acción en auditoría
     */
    function registrar_auditoria($accion, $tabla, $registro_id = null, $datos_anteriores = null, $datos_nuevos = null)
    {
        $CI =& get_instance();
        $CI->load->model('Auditoria_model');
        return $CI->Auditoria_model->registrar($accion, $tabla, $registro_id, $datos_anteriores, $datos_nuevos);
    }
}

if (!function_exists('auditar_creacion')) {
    /**
     * Auditar creación de registro
     */
    function auditar_creacion($tabla, $registro_id, $datos)
    {
        return registrar_auditoria('CREAR', $tabla, $registro_id, null, $datos);
    }
}

if (!function_exists('auditar_actualizacion')) {
    /**
     * Auditar actualización de registro
     */
    function auditar_actualizacion($tabla, $registro_id, $datos_anteriores, $datos_nuevos)
    {
        return registrar_auditoria('ACTUALIZAR', $tabla, $registro_id, $datos_anteriores, $datos_nuevos);
    }
}

if (!function_exists('auditar_eliminacion')) {
    /**
     * Auditar eliminación de registro
     */
    function auditar_eliminacion($tabla, $registro_id, $datos_anteriores)
    {
        return registrar_auditoria('ELIMINAR', $tabla, $registro_id, $datos_anteriores, null);
    }
}

if (!function_exists('auditar_publicacion')) {
    /**
     * Auditar publicación de resultados
     */
    function auditar_publicacion($plaza_id, $tipo_resultado, $cantidad)
    {
        $datos = array(
            'plaza_id' => $plaza_id,
            'tipo_resultado' => $tipo_resultado,
            'cantidad_publicados' => $cantidad
        );
        return registrar_auditoria('PUBLICAR_RESULTADOS', 'resultados', $plaza_id, null, $datos);
    }
}

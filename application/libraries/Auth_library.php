<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Librería de Autenticación
 * Gestiona sesiones y permisos de usuarios
 */
class Auth_library
{
    protected $CI;

    public function __construct()
    {
        $this->CI =& get_instance();
        $this->CI->load->model('Usuario_model');
        $this->CI->load->model('Configuracion_model');
    }

    /**
     * Verificar si el usuario está autenticado
     */
    public function esta_autenticado()
    {
        return $this->CI->session->userdata('usuario_id') !== null;
    }

    /**
     * Requerir autenticación (redirigir si no está autenticado)
     */
    public function requerir_autenticacion()
    {
        if (!$this->esta_autenticado()) {
            $this->CI->session->set_flashdata('error', 'Debe iniciar sesión para acceder a esta página');
            redirect('auth/login');
        }
    }

    /**
     * Obtener datos del usuario actual
     */
    public function usuario_actual()
    {
        if (!$this->esta_autenticado()) {
            return null;
        }
        
        $usuario_id = $this->CI->session->userdata('usuario_id');
        return $this->CI->Usuario_model->obtener($usuario_id);
    }

    /**
     * Verificar si el usuario es administrador
     */
    public function es_admin()
    {
        $usuario = $this->usuario_actual();
        return $usuario && $usuario->rol === 'admin';
    }

    /**
     * Requerir rol de administrador
     */
    public function requerir_admin()
    {
        $this->requerir_autenticacion();
        
        if (!$this->es_admin()) {
            show_error('No tiene permisos para acceder a esta página', 403, 'Acceso Denegado');
        }
    }

    /**
     * Verificar si el usuario tiene acceso a una plaza
     */
    public function tiene_acceso_plaza($plaza_id)
    {
        if ($this->es_admin()) {
            return true; // Admin tiene acceso a todo
        }
        
        $usuario_id = $this->CI->session->userdata('usuario_id');
        return $this->CI->Configuracion_model->tiene_acceso($usuario_id, $plaza_id);
    }

    /**
     * Verificar si el usuario puede editar una plaza
     */
    public function puede_editar_plaza($plaza_id)
    {
        if ($this->es_admin()) {
            return true;
        }
        
        $usuario_id = $this->CI->session->userdata('usuario_id');
        return $this->CI->Configuracion_model->puede_editar($usuario_id, $plaza_id);
    }

    /**
     * Verificar si el usuario puede publicar resultados
     */
    public function puede_publicar_resultados($plaza_id)
    {
        if ($this->es_admin()) {
            return true;
        }
        
        $usuario_id = $this->CI->session->userdata('usuario_id');
        return $this->CI->Configuracion_model->puede_publicar($usuario_id, $plaza_id);
    }

    /**
     * Requerir permiso de edición en plaza
     */
    public function requerir_permiso_edicion($plaza_id)
    {
        $this->requerir_autenticacion();
        
        if (!$this->puede_editar_plaza($plaza_id)) {
            show_error('No tiene permisos para editar esta plaza', 403, 'Acceso Denegado');
        }
    }

    /**
     * Requerir permiso de publicación
     */
    public function requerir_permiso_publicacion($plaza_id)
    {
        $this->requerir_autenticacion();
        
        if (!$this->puede_publicar_resultados($plaza_id)) {
            show_error('No tiene permisos para publicar resultados de esta plaza', 403, 'Acceso Denegado');
        }
    }

    /**
     * Cerrar sesión
     */
    public function cerrar_sesion()
    {
        $this->CI->session->sess_destroy();
        redirect('auth/login');
    }
}

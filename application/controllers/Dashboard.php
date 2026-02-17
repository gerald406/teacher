<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controlador de Dashboard
 * Panel principal del sistema
 */
class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('Auth_library');
        $this->auth_library->requerir_autenticacion();
        $this->load->model('Plaza_model');
        $this->load->model('Postulante_model');
        $this->load->model('Usuario_model');
    }

    /**
     * Página principal del dashboard
     */
    public function index()
    {
        $data = array();
        
        // Obtener usuario actual
        $data['usuario'] = $this->auth_library->usuario_actual();
        
        // Obtener plazas asignadas
        $data['plazas_asignadas'] = $this->Usuario_model->obtener_plazas_asignadas($data['usuario']->id);
        
        // Estadísticas generales
        if ($this->auth_library->es_admin()) {
            $data['total_plazas'] = count($this->Plaza_model->obtener_todas());
            $data['total_postulantes'] = count($this->Postulante_model->obtener_todos());
        } else {
            $data['total_plazas'] = count($data['plazas_asignadas']);
            $total_postulantes = 0;
            foreach ($data['plazas_asignadas'] as $plaza) {
                $total_postulantes += $this->Plaza_model->contar_postulantes($plaza->id);
            }
            $data['total_postulantes'] = $total_postulantes;
        }
        
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar', $data);
        $this->load->view('dashboard/index', $data);
        $this->load->view('layouts/footer');
    }
}

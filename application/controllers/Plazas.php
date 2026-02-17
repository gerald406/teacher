<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controlador de Plazas
 * Gestiona CRUD de plazas convocadas
 */
class Plazas extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('Auth_library');
        $this->auth_library->requerir_autenticacion();
        $this->load->model('Plaza_model');
        $this->load->library('form_validation');
    }

    /**
     * Listar todas las plazas
     */
    public function index()
    {
        $data['usuario'] = $this->auth_library->usuario_actual();
        
        if ($this->auth_library->es_admin()) {
            $data['plazas'] = $this->Plaza_model->obtener_todas();
        } else {
            $data['plazas'] = $this->load->model('Usuario_model');
            $data['plazas'] = $this->Usuario_model->obtener_plazas_asignadas($data['usuario']->id);
        }
        
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar', $data);
        $this->load->view('plazas/index', $data);
        $this->load->view('layouts/footer');
    }

    /**
     * Crear nueva plaza
     */
    public function create()
    {
        $this->auth_library->requerir_admin();
        
        $data['usuario'] = $this->auth_library->usuario_actual();
        
        if ($this->input->post()) {
            $this->form_validation->set_rules('codigo', 'Código', 'required|max_length[50]');
            $this->form_validation->set_rules('formacion', 'Formación', 'required|max_length[200]');
            $this->form_validation->set_rules('motivo', 'Motivo', 'required|max_length[200]');
            $this->form_validation->set_rules('programa_estudios', 'Programa de Estudios', 'required|max_length[200]');

            if ($this->form_validation->run()) {
                $codigo = $this->input->post('codigo');
                
                // Verificar si el código ya existe
                if ($this->Plaza_model->codigo_existe($codigo)) {
                    $this->session->set_flashdata('error', 'El código de plaza ya existe');
                } else {
                    $datos = array(
                        'codigo' => $codigo,
                        'formacion' => $this->input->post('formacion'),
                        'motivo' => $this->input->post('motivo'),
                        'programa_estudios' => $this->input->post('programa_estudios'),
                        'estado' => $this->input->post('estado') ?: 'activa',
                        'fecha_inicio' => $this->input->post('fecha_inicio'),
                        'fecha_cierre' => $this->input->post('fecha_cierre')
                    );
                    
                    if ($this->Plaza_model->crear($datos)) {
                        auditar_creacion('plazas', $this->db->insert_id(), $datos);
                        $this->session->set_flashdata('success', 'Plaza creada correctamente');
                        redirect('plazas');
                    } else {
                        $this->session->set_flashdata('error', 'Error al crear la plaza');
                    }
                }
            }
        }
        
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar', $data);
        $this->load->view('plazas/create', $data);
        $this->load->view('layouts/footer');
    }

    /**
     * Editar plaza
     */
    public function edit($id)
    {
        $this->auth_library->requerir_admin();
        
        $data['usuario'] = $this->auth_library->usuario_actual();
        $data['plaza'] = $this->Plaza_model->obtener($id);
        
        if (!$data['plaza']) {
            show_404();
        }
        
        if ($this->input->post()) {
            $this->form_validation->set_rules('codigo', 'Código', 'required|max_length[50]');
            $this->form_validation->set_rules('formacion', 'Formación', 'required|max_length[200]');
            $this->form_validation->set_rules('motivo', 'Motivo', 'required|max_length[200]');
            $this->form_validation->set_rules('programa_estudios', 'Programa de Estudios', 'required|max_length[200]');

            if ($this->form_validation->run()) {
                $codigo = $this->input->post('codigo');
                
                // Verificar si el código ya existe (excluyendo el actual)
                if ($this->Plaza_model->codigo_existe($codigo, $id)) {
                    $this->session->set_flashdata('error', 'El código de plaza ya existe');
                } else {
                    $datos_anteriores = (array) $data['plaza'];
                    
                    $datos_nuevos = array(
                        'codigo' => $codigo,
                        'formacion' => $this->input->post('formacion'),
                        'motivo' => $this->input->post('motivo'),
                        'programa_estudios' => $this->input->post('programa_estudios'),
                        'estado' => $this->input->post('estado'),
                        'fecha_inicio' => $this->input->post('fecha_inicio'),
                        'fecha_cierre' => $this->input->post('fecha_cierre')
                    );
                    
                    if ($this->Plaza_model->actualizar($id, $datos_nuevos)) {
                        auditar_actualizacion('plazas', $id, $datos_anteriores, $datos_nuevos);
                        $this->session->set_flashdata('success', 'Plaza actualizada correctamente');
                        redirect('plazas');
                    } else {
                        $this->session->set_flashdata('error', 'Error al actualizar la plaza');
                    }
                }
            }
        }
        
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar', $data);
        $this->load->view('plazas/edit', $data);
        $this->load->view('layouts/footer');
    }

    /**
     * Eliminar plaza (AJAX)
     */
    public function delete($id)
    {
        // Configurar respuesta como JSON
        $this->output->set_content_type('application/json');
        
        $this->auth_library->requerir_admin();
        
        $plaza = $this->Plaza_model->obtener($id);
        
        if (!$plaza) {
            echo json_encode(array('success' => false, 'message' => 'Plaza no encontrada'));
            return;
        }
        
        // Verificar si tiene postulantes
        $total_postulantes = $this->Plaza_model->contar_postulantes($id);
        
        if ($total_postulantes > 0) {
            echo json_encode(array('success' => false, 'message' => 'No se puede eliminar una plaza con postulantes registrados'));
            return;
        }
        
        if ($this->Plaza_model->eliminar($id)) {
            auditar_eliminacion('plazas', $id, (array) $plaza);
            echo json_encode(array('success' => true, 'message' => 'Plaza eliminada correctamente'));
        } else {
            echo json_encode(array('success' => false, 'message' => 'Error al eliminar la plaza'));
        }
    }
}

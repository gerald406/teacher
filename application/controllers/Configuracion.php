<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controlador de Configuración
 * Gestión de asignación de usuarios a plazas (solo administradores)
 */
class Configuracion extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('Auth_library');
        $this->auth_library->requerir_autenticacion();
        $this->auth_library->requerir_admin();
        $this->load->model('Configuracion_model');
        $this->load->model('Usuario_model');
        $this->load->model('Plaza_model');
        $this->load->library('form_validation');
        $this->load->helper('audit');
    }

    /**
     * Listar configuraciones
     */
    public function index()
    {
        $data['usuario'] = $this->auth_library->usuario_actual();
        
        // Obtener todas las configuraciones con información de usuario y plaza
        $this->db->select('configuracion.*, usuarios.nombre_completo, usuarios.gmail, plazas.codigo, plazas.programa_estudios');
        $this->db->from('configuracion');
        $this->db->join('usuarios', 'usuarios.id = configuracion.usuario_id');
        $this->db->join('plazas', 'plazas.id = configuracion.plaza_id');
        $this->db->where('usuarios.deleted_at IS NULL');
        $this->db->where('plazas.deleted_at IS NULL');
        $this->db->order_by('usuarios.nombre_completo', 'ASC');
        $data['configuraciones'] = $this->db->get()->result();
        
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar', $data);
        $this->load->view('configuracion/index', $data);
        $this->load->view('layouts/footer');
    }

    /**
     * Crear nueva asignación
     */
    public function create()
    {
        $data['usuario'] = $this->auth_library->usuario_actual();
        $data['usuarios'] = $this->Usuario_model->obtener_todos();
        $data['plazas'] = $this->Plaza_model->obtener_todas();
        
        if ($this->input->post()) {
            $this->form_validation->set_rules('usuario_id', 'Usuario', 'required|numeric');
            $this->form_validation->set_rules('plaza_id', 'Plaza', 'required|numeric');

            if ($this->form_validation->run()) {
                $usuario_id = $this->input->post('usuario_id');
                $plaza_id = $this->input->post('plaza_id');
                
                // Verificar si ya existe la asignación
                if ($this->Configuracion_model->existe_asignacion($usuario_id, $plaza_id)) {
                    $this->session->set_flashdata('error', 'Esta asignación ya existe');
                } else {
                    $datos = array(
                        'usuario_id' => $usuario_id,
                        'plaza_id' => $plaza_id,
                        'puede_editar' => $this->input->post('puede_editar') ? 1 : 0,
                        'puede_publicar' => $this->input->post('puede_publicar') ? 1 : 0
                    );
                    
                    if ($this->Configuracion_model->crear($datos)) {
                        auditar_creacion('configuracion', $this->db->insert_id(), $datos);
                        $this->session->set_flashdata('success', 'Asignación creada correctamente');
                        redirect('configuracion');
                    } else {
                        $this->session->set_flashdata('error', 'Error al crear la asignación');
                    }
                }
            }
        }
        
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar', $data);
        $this->load->view('configuracion/create', $data);
        $this->load->view('layouts/footer');
    }

    /**
     * Editar asignación
     */
    public function edit($id)
    {
        $data['usuario'] = $this->auth_library->usuario_actual();
        $data['config'] = $this->Configuracion_model->obtener($id);
        
        if (!$data['config']) {
            show_404();
        }
        
        $data['usuarios'] = $this->Usuario_model->obtener_todos();
        $data['plazas'] = $this->Plaza_model->obtener_todas();
        
        if ($this->input->post()) {
            $this->form_validation->set_rules('usuario_id', 'Usuario', 'required|numeric');
            $this->form_validation->set_rules('plaza_id', 'Plaza', 'required|numeric');

            if ($this->form_validation->run()) {
                $usuario_id = $this->input->post('usuario_id');
                $plaza_id = $this->input->post('plaza_id');
                
                // Verificar si ya existe otra asignación igual (excluyendo la actual)
                $existe = $this->db->where('usuario_id', $usuario_id)
                                   ->where('plaza_id', $plaza_id)
                                   ->where('id !=', $id)
                                   ->get('configuracion')
                                   ->row();
                
                if ($existe) {
                    $this->session->set_flashdata('error', 'Ya existe otra asignación con este usuario y plaza');
                } else {
                    $datos_anteriores = (array) $data['config'];
                    
                    $datos_nuevos = array(
                        'usuario_id' => $usuario_id,
                        'plaza_id' => $plaza_id,
                        'puede_editar' => $this->input->post('puede_editar') ? 1 : 0,
                        'puede_publicar' => $this->input->post('puede_publicar') ? 1 : 0
                    );
                    
                    if ($this->Configuracion_model->actualizar($id, $datos_nuevos)) {
                        auditar_actualizacion('configuracion', $id, $datos_anteriores, $datos_nuevos);
                        $this->session->set_flashdata('success', 'Asignación actualizada correctamente');
                        redirect('configuracion');
                    } else {
                        $this->session->set_flashdata('error', 'Error al actualizar la asignación');
                    }
                }
            }
        }
        
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar', $data);
        $this->load->view('configuracion/edit', $data);
        $this->load->view('layouts/footer');
    }

    /**
     * Eliminar asignación (AJAX)
     */
    public function delete($id)
    {
        // Configurar respuesta como JSON
        $this->output->set_content_type('application/json');
        
        $config = $this->Configuracion_model->obtener($id);
        
        if (!$config) {
            echo json_encode(array('success' => false, 'message' => 'Asignación no encontrada'));
            return;
        }
        
        if ($this->Configuracion_model->eliminar($id)) {
            auditar_eliminacion('configuracion', $id, (array) $config);
            echo json_encode(array('success' => true, 'message' => 'Asignación eliminada correctamente'));
        } else {
            echo json_encode(array('success' => false, 'message' => 'Error al eliminar la asignación'));
        }
    }
}

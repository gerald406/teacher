<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controlador de Postulantes
 * Gestiona CRUD de postulantes
 */
class Postulantes extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('Auth_library');
        $this->auth_library->requerir_autenticacion();
        $this->load->model('Postulante_model');
        $this->load->model('Plaza_model');
        $this->load->library('form_validation');
    }

    /**
     * Listar postulantes
     */
    public function index($plaza_id = null)
    {
        $data['usuario'] = $this->auth_library->usuario_actual();
        
        // Verificar permisos si se especifica plaza
        if ($plaza_id && !$this->auth_library->tiene_acceso_plaza($plaza_id)) {
            show_error('No tiene permisos para ver esta plaza', 403);
        }
        
        $data['postulantes'] = $this->Postulante_model->obtener_todos($plaza_id);
        $data['plazas'] = $this->Plaza_model->obtener_activas();
        $data['plaza_seleccionada'] = $plaza_id;
        
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar', $data);
        $this->load->view('postulantes/index', $data);
        $this->load->view('layouts/footer');
    }

    /**
     * Crear postulante
     */
    public function create()
    {
        $data['usuario'] = $this->auth_library->usuario_actual();
        $data['plazas'] = $this->Plaza_model->obtener_activas();
        
        if ($this->input->post()) {
            $this->form_validation->set_rules('dni', 'DNI', 'required|exact_length[8]|numeric');
            $this->form_validation->set_rules('apellidos_nombres', 'Apellidos y Nombres', 'required|max_length[200]');
            $this->form_validation->set_rules('plaza_id', 'Plaza', 'required|numeric');
            $this->form_validation->set_rules('celular', 'Celular', 'max_length[20]');
            $this->form_validation->set_rules('email', 'Email', 'valid_email|max_length[100]');

            if ($this->form_validation->run()) {
                $dni = $this->input->post('dni');
                $plaza_id = $this->input->post('plaza_id');
                
                // Verificar permisos
                if (!$this->auth_library->puede_editar_plaza($plaza_id)) {
                    $this->session->set_flashdata('error', 'No tiene permisos para agregar postulantes a esta plaza');
                    redirect('postulantes');
                    return;
                }
                
                // Verificar si DNI ya existe en la plaza
                if ($this->Postulante_model->dni_existe_en_plaza($dni, $plaza_id)) {
                    $this->session->set_flashdata('error', 'El DNI ya está registrado en esta plaza');
                } else {
                    $datos = array(
                        'dni' => $dni,
                        'apellidos_nombres' => strtoupper($this->input->post('apellidos_nombres')),
                        'plaza_id' => $plaza_id,
                        'expediente' => $this->input->post('expediente'),
                        'folios' => $this->input->post('folios'),
                        'celular' => $this->input->post('celular'),
                        'email' => $this->input->post('email'),
                        'estado' => 'registrado'
                    );
                    
                    if ($this->Postulante_model->crear($datos)) {
                        auditar_creacion('postulantes', $this->db->insert_id(), $datos);
                        $this->session->set_flashdata('success', 'Postulante registrado correctamente');
                        redirect('postulantes/index/' . $plaza_id);
                    } else {
                        $this->session->set_flashdata('error', 'Error al registrar el postulante');
                    }
                }
            }
        }
        
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar', $data);
        $this->load->view('postulantes/create', $data);
        $this->load->view('layouts/footer');
    }

    /**
     * Editar postulante
     */
    public function edit($id)
    {
        $data['usuario'] = $this->auth_library->usuario_actual();
        $data['postulante'] = $this->Postulante_model->obtener($id);
        
        if (!$data['postulante']) {
            show_404();
        }
        
        // Verificar permisos
        if (!$this->auth_library->puede_editar_plaza($data['postulante']->plaza_id)) {
            show_error('No tiene permisos para editar este postulante', 403);
        }
        
        $data['plazas'] = $this->Plaza_model->obtener_activas();
        
        if ($this->input->post()) {
            $this->form_validation->set_rules('dni', 'DNI', 'required|exact_length[8]|numeric');
            $this->form_validation->set_rules('apellidos_nombres', 'Apellidos y Nombres', 'required|max_length[200]');
            $this->form_validation->set_rules('plaza_id', 'Plaza', 'required|numeric');
            $this->form_validation->set_rules('celular', 'Celular', 'max_length[20]');
            $this->form_validation->set_rules('email', 'Email', 'valid_email|max_length[100]');

            if ($this->form_validation->run()) {
                $dni = $this->input->post('dni');
                $plaza_id = $this->input->post('plaza_id');
                
                // Verificar si DNI ya existe en la plaza (excluyendo el actual)
                if ($this->Postulante_model->dni_existe_en_plaza($dni, $plaza_id, $id)) {
                    $this->session->set_flashdata('error', 'El DNI ya está registrado en esta plaza');
                } else {
                    $datos_anteriores = (array) $data['postulante'];
                    
                    $datos_nuevos = array(
                        'dni' => $dni,
                        'apellidos_nombres' => strtoupper($this->input->post('apellidos_nombres')),
                        'plaza_id' => $plaza_id,
                        'expediente' => $this->input->post('expediente'),
                        'folios' => $this->input->post('folios'),
                        'celular' => $this->input->post('celular'),
                        'email' => $this->input->post('email'),
                        'estado' => $this->input->post('estado')
                    );
                    
                    if ($this->Postulante_model->actualizar($id, $datos_nuevos)) {
                        auditar_actualizacion('postulantes', $id, $datos_anteriores, $datos_nuevos);
                        $this->session->set_flashdata('success', 'Postulante actualizado correctamente');
                        redirect('postulantes/index/' . $plaza_id);
                    } else {
                        $this->session->set_flashdata('error', 'Error al actualizar el postulante');
                    }
                }
            }
        }
        
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar', $data);
        $this->load->view('postulantes/edit', $data);
        $this->load->view('layouts/footer');
    }

    /**
     * Eliminar postulante (AJAX)
     */
    public function delete($id)
    {
        // Configurar respuesta como JSON
        $this->output->set_content_type('application/json');
        
        $postulante = $this->Postulante_model->obtener($id);
        
        if (!$postulante) {
            echo json_encode(array('success' => false, 'message' => 'Postulante no encontrado'));
            return;
        }
        
        // Verificar permisos
        if (!$this->auth_library->puede_editar_plaza($postulante->plaza_id)) {
            echo json_encode(array('success' => false, 'message' => 'No tiene permisos para eliminar este postulante'));
            return;
        }
        
        if ($this->Postulante_model->eliminar($id)) {
            auditar_eliminacion('postulantes', $id, (array) $postulante);
            echo json_encode(array('success' => true, 'message' => 'Postulante eliminado correctamente'));
        } else {
            echo json_encode(array('success' => false, 'message' => 'Error al eliminar el postulante'));
        }
    }
}

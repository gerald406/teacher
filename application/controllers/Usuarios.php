<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controlador de Usuarios
 * Gestión de usuarios del sistema (solo administradores)
 */
class Usuarios extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('Auth_library');
        $this->auth_library->requerir_autenticacion();
        $this->auth_library->requerir_admin();
        $this->load->model('Usuario_model');
        $this->load->library('form_validation');
    }

    /**
     * Listar usuarios
     */
    public function index()
    {
        $data['usuario'] = $this->auth_library->usuario_actual();
        $data['usuarios'] = $this->Usuario_model->obtener_todos();
        
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar', $data);
        $this->load->view('usuarios/index', $data);
        $this->load->view('layouts/footer');
    }

    /**
     * Crear nuevo usuario
     */
    public function create()
    {
        $data['usuario'] = $this->auth_library->usuario_actual();
        
        if ($this->input->post()) {
            $this->form_validation->set_rules('gmail', 'Email', 'required|valid_email|max_length[100]|is_unique[usuarios.gmail]');
            $this->form_validation->set_rules('password', 'Contraseña', 'required|min_length[6]');
            $this->form_validation->set_rules('password_confirm', 'Confirmar Contraseña', 'required|matches[password]');
            $this->form_validation->set_rules('nombre_completo', 'Nombre Completo', 'required|max_length[200]');
            $this->form_validation->set_rules('rol', 'Rol', 'required|in_list[admin,evaluador,visualizador]');

            if ($this->form_validation->run()) {
                $datos = array(
                    'gmail' => $this->input->post('gmail'),
                    'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT, ['cost' => 12]),
                    'nombre_completo' => $this->input->post('nombre_completo'),
                    'rol' => $this->input->post('rol'),
                    'activo' => $this->input->post('activo') ? 1 : 0
                );
                
                if ($this->Usuario_model->crear($datos)) {
                    auditar_creacion('usuarios', $this->db->insert_id(), $datos);
                    $this->session->set_flashdata('success', 'Usuario creado correctamente');
                    redirect('usuarios');
                } else {
                    $this->session->set_flashdata('error', 'Error al crear el usuario');
                }
            }
        }
        
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar', $data);
        $this->load->view('usuarios/create', $data);
        $this->load->view('layouts/footer');
    }

    /**
     * Editar usuario
     */
    public function edit($id)
    {
        $data['usuario'] = $this->auth_library->usuario_actual();
        $data['usuario_edit'] = $this->Usuario_model->obtener($id);
        
        if (!$data['usuario_edit']) {
            show_404();
        }
        
        if ($this->input->post()) {
            $this->form_validation->set_rules('gmail', 'Email', 'required|valid_email|max_length[100]');
            $this->form_validation->set_rules('nombre_completo', 'Nombre Completo', 'required|max_length[200]');
            $this->form_validation->set_rules('rol', 'Rol', 'required|in_list[admin,evaluador,visualizador]');
            
            // Solo validar contraseña si se ingresó una nueva
            if ($this->input->post('password')) {
                $this->form_validation->set_rules('password', 'Contraseña', 'min_length[6]');
                $this->form_validation->set_rules('password_confirm', 'Confirmar Contraseña', 'matches[password]');
            }

            if ($this->form_validation->run()) {
                $gmail = $this->input->post('gmail');
                
                // Verificar si el email ya existe (excluyendo el usuario actual)
                $usuario_existente = $this->Usuario_model->obtener_por_gmail($gmail);
                if ($usuario_existente && $usuario_existente->id != $id) {
                    $this->session->set_flashdata('error', 'El email ya está registrado');
                } else {
                    $datos_anteriores = (array) $data['usuario_edit'];
                    
                    $datos_nuevos = array(
                        'gmail' => $gmail,
                        'nombre_completo' => $this->input->post('nombre_completo'),
                        'rol' => $this->input->post('rol'),
                        'activo' => $this->input->post('activo') ? 1 : 0
                    );
                    
                    // Solo actualizar contraseña si se ingresó una nueva
                    if ($this->input->post('password')) {
                        $datos_nuevos['password'] = password_hash($this->input->post('password'), PASSWORD_BCRYPT, ['cost' => 12]);
                    }
                    
                    if ($this->Usuario_model->actualizar($id, $datos_nuevos)) {
                        auditar_actualizacion('usuarios', $id, $datos_anteriores, $datos_nuevos);
                        $this->session->set_flashdata('success', 'Usuario actualizado correctamente');
                        redirect('usuarios');
                    } else {
                        $this->session->set_flashdata('error', 'Error al actualizar el usuario');
                    }
                }
            }
        }
        
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar', $data);
        $this->load->view('usuarios/edit', $data);
        $this->load->view('layouts/footer');
    }

    /**
     * Eliminar usuario (AJAX)
     */
    public function delete($id)
    {
        $usuario = $this->Usuario_model->obtener($id);
        
        if (!$usuario) {
            echo json_encode(array('success' => false, 'message' => 'Usuario no encontrado'));
            return;
        }
        
        // No permitir eliminar el propio usuario
        if ($usuario->id == $this->session->userdata('usuario_id')) {
            echo json_encode(array('success' => false, 'message' => 'No puede eliminar su propio usuario'));
            return;
        }
        
        if ($this->Usuario_model->eliminar($id)) {
            auditar_eliminacion('usuarios', $id, (array) $usuario);
            echo json_encode(array('success' => true, 'message' => 'Usuario eliminado correctamente'));
        } else {
            echo json_encode(array('success' => false, 'message' => 'Error al eliminar el usuario'));
        }
    }

    /**
     * Cambiar estado activo/inactivo (AJAX)
     */
    public function toggle_estado($id)
    {
        $usuario = $this->Usuario_model->obtener($id);
        
        if (!$usuario) {
            echo json_encode(array('success' => false, 'message' => 'Usuario no encontrado'));
            return;
        }
        
        $nuevo_estado = $usuario->activo ? 0 : 1;
        
        if ($this->Usuario_model->actualizar($id, array('activo' => $nuevo_estado))) {
            $mensaje = $nuevo_estado ? 'Usuario activado' : 'Usuario desactivado';
            echo json_encode(array('success' => true, 'message' => $mensaje, 'nuevo_estado' => $nuevo_estado));
        } else {
            echo json_encode(array('success' => false, 'message' => 'Error al cambiar el estado'));
        }
    }
}

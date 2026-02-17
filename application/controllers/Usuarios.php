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

        $this->load->helper('audit');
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
                    'password' => $this->input->post('password'), // El modelo lo encriptará
                    'nombre_completo' => $this->input->post('nombre_completo'),
                    'rol' => $this->input->post('rol'),
                    'activo' => $this->input->post('activo') ? 1 : 0
                );

                // ==========================================
                // INICIO CÓDIGO DE DEBUG (CREAR)
                // ==========================================
                /* echo "<div style='background:#111; color:#0f0; padding:20px; font-family:monospace; margin:20px; border-radius:8px;'>";
                echo "<h3>🛠️ DEBUG: CREACIÓN DE USUARIO</h3>";
                echo "<strong>1. Contraseña capturada (texto plano):</strong> [" . $datos['password'] . "]<br>";
                echo "<strong>2. Longitud de la contraseña:</strong> " . strlen($datos['password']) . " caracteres<br>";
                echo "<strong>3. Hash de simulación (Bcrypt):</strong> " . password_hash($datos['password'], PASSWORD_BCRYPT, ['cost' => 12]) . "<br>";
                echo "<strong>4. Datos que se enviarán al modelo:</strong><br><pre style='color:#0aa'>";
                print_r($datos);
                echo "</pre><br><strong style='color:red;'>El proceso se detuvo aquí para revisar. Borra o comenta este bloque para que el sistema guarde.</strong>";
                echo "</div>";
                die(); */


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
            $password_nueva = trim($this->input->post('password'));
            if (!empty($password_nueva)) {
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

                    // Solo actualizar contraseña si se ingresó una nueva (no vacía)
                    $password_nueva = trim($this->input->post('password'));
                    if (!empty($password_nueva)) {
                        $datos_nuevos['password'] = $password_nueva; // El modelo lo encriptará
                    }

                    // ==========================================
                    // INICIO CÓDIGO DE DEBUG (EDITAR)
                    // ==========================================
                    /* echo "<div style='background:#111; color:#0f0; padding:20px; font-family:monospace; margin:20px; border-radius:8px;'>";
                    echo "<h3>🛠️ DEBUG: EDICIÓN DE USUARIO</h3>";
                    if (!empty($password_nueva)) {
                        echo "<strong>1. Nueva contraseña (texto plano):</strong> [" . $password_nueva . "]<br>";
                        echo "<strong>2. Longitud:</strong> " . strlen($password_nueva) . " caracteres<br>";
                        echo "<strong>3. Hash de simulación:</strong> " . password_hash($password_nueva, PASSWORD_BCRYPT, ['cost' => 12]) . "<br>";
                    } else {
                        echo "<strong>1. Contraseña:</strong> [NO SE MODIFICÓ - SE MANTIENE LA ANTERIOR]<br>";
                    }
                    echo "<strong>4. Datos que se enviarán al modelo:</strong><br><pre style='color:#0aa'>";
                    print_r($datos_nuevos);
                    echo "</pre><br><strong style='color:red;'>El proceso se detuvo aquí. Borra o comenta esto para guardar.</strong>";
                    echo "</div>";
                    die(); */
                    // ==========================================
                    // FIN CÓDIGO DE DEBUG
                    // ==========================================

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
        // Configurar respuesta como JSON
        header('Content-Type: application/json');

        // Deshabilitar vistas automáticas
        $this->output->set_content_type('application/json');

        $usuario = $this->Usuario_model->obtener($id);
        
        if (!$usuario) {
            echo json_encode(array('success' => false, 'message' => 'Usuario no encontrado'));
            exit();
        }

        // No permitir eliminar el propio usuario
        if ($usuario->id == $this->session->userdata('usuario_id')) {
            echo json_encode(array('success' => false, 'message' => 'No puede eliminar su propio usuario'));
            exit();
        }
        
        if ($this->Usuario_model->eliminar($id)) {
            auditar_eliminacion('usuarios', $id, (array) $usuario);
            echo json_encode(array('success' => true, 'message' => 'Usuario eliminado correctamente'));
            exit();
        } else {
            echo json_encode(array('success' => false, 'message' => 'Error al eliminar el usuario'));
            exit();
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

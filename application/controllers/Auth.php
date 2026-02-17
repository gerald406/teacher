<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controlador de Autenticación
 * Gestiona login, logout y recuperación de contraseña
 */
class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Usuario_model');
        $this->load->library('form_validation');
    }

    /**
     * Página de login
     */
    public function login()
    {
        // Si ya está autenticado, redirigir al dashboard
        if ($this->session->userdata('usuario_id')) {
            redirect('dashboard');
        }

        // Procesar formulario
        if ($this->input->post()) {
            $this->form_validation->set_rules('gmail', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('password', 'Contraseña', 'required');

            if ($this->form_validation->run()) {
                $gmail = $this->input->post('gmail');
                $password = $this->input->post('password');

                $usuario = $this->Usuario_model->autenticar($gmail, $password);

                if ($usuario) {
                    // Establecer sesión
                    $session_data = array(
                        'usuario_id' => $usuario->id,
                        'nombre_completo' => $usuario->nombre_completo,
                        'gmail' => $usuario->gmail,
                        'rol' => $usuario->rol,
                        'autenticado' => true
                    );
                    $this->session->set_userdata($session_data);

                    // Registrar auditoría
                    registrar_auditoria('LOGIN', 'usuarios', $usuario->id);

                    // Redirigir al dashboard
                    redirect('dashboard');
                } else {
                    $this->session->set_flashdata('error', 'Credenciales incorrectas');
                }
            }
        }

        $this->load->view('auth/login');
    }

    /**
     * Cerrar sesión
     */
    public function logout()
    {
        // Registrar auditoría antes de destruir sesión
        if ($this->session->userdata('usuario_id')) {
            registrar_auditoria('LOGOUT', 'usuarios', $this->session->userdata('usuario_id'));
        }

        $this->session->sess_destroy();
        $this->session->set_flashdata('success', 'Sesión cerrada correctamente');
        redirect('auth/login');
    }
}

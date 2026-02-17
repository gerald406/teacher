<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controlador de Resultados
 * Gestiona evaluación, publicación y bloqueo de resultados
 */
class Resultados extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('Auth_library');
        $this->auth_library->requerir_autenticacion();
        $this->load->model('Resultado_model');
        $this->load->model('Postulante_model');
        $this->load->model('Plaza_model');
        $this->load->library('form_validation');
    }

    /**
     * Listar resultados por plaza
     */
    public function index($plaza_id)
    {
        // Verificar permisos
        if (!$this->auth_library->tiene_acceso_plaza($plaza_id)) {
            show_error('No tiene permisos para ver esta plaza', 403);
        }
        
        $data['usuario'] = $this->auth_library->usuario_actual();
        $data['plaza'] = $this->Plaza_model->obtener($plaza_id);
        
        if (!$data['plaza']) {
            show_404();
        }
        
        // Obtener postulantes con sus resultados
        $data['postulantes'] = $this->Postulante_model->obtener_con_resultados($plaza_id, 'borrador');
        $data['bloqueado_preliminar'] = $this->Resultado_model->estan_bloqueados($plaza_id, 'preliminar');
        $data['bloqueado_final'] = $this->Resultado_model->estan_bloqueados($plaza_id, 'final');
        $data['puede_publicar'] = $this->auth_library->puede_publicar_resultados($plaza_id);
        
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar', $data);
        $this->load->view('resultados/index', $data);
        $this->load->view('layouts/footer');
    }

    /**
     * Evaluar postulante
     */
    public function evaluar($postulante_id)
    {
        $postulante = $this->Postulante_model->obtener($postulante_id);
        
        if (!$postulante) {
            show_404();
        }
        
        // Verificar permisos
        if (!$this->auth_library->puede_editar_plaza($postulante->plaza_id)) {
            show_error('No tiene permisos para evaluar en esta plaza', 403);
        }
        
        $data['usuario'] = $this->auth_library->usuario_actual();
        $data['postulante'] = $postulante;
        $data['resultado'] = $this->Resultado_model->obtener_por_postulante($postulante_id, 'borrador');
        
        if ($this->input->post()) {
            $this->form_validation->set_rules('puntaje_academico', 'Puntaje Académico', 'required|numeric|greater_than_equal_to[0]');
            $this->form_validation->set_rules('puntaje_profesional', 'Puntaje Profesional', 'required|numeric|greater_than_equal_to[0]');
            $this->form_validation->set_rules('condicion', 'Condición', 'required|in_list[apto,no_apto,observado]');

            if ($this->form_validation->run()) {
                $puntaje_academico = $this->input->post('puntaje_academico');
                $puntaje_profesional = $this->input->post('puntaje_profesional');
                $puntaje_total = $puntaje_academico + $puntaje_profesional;
                
                $datos = array(
                    'usuario_id' => $data['usuario']->id,
                    'postulante_id' => $postulante_id,
                    'puntaje_academico' => $puntaje_academico,
                    'puntaje_profesional' => $puntaje_profesional,
                    'puntaje' => $puntaje_total,
                    'condicion' => $this->input->post('condicion'),
                    'observacion' => $this->input->post('observacion'),
                    'tipo_resultado' => 'borrador',
                    'estado_bloqueo' => 0
                );
                
                $resultado = $this->Resultado_model->guardar($datos);
                
                if ($resultado['success']) {
                    $this->session->set_flashdata('success', $resultado['message']);
                    redirect('resultados/index/' . $postulante->plaza_id);
                } else {
                    $this->session->set_flashdata('error', $resultado['message']);
                }
            }
        }
        
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar', $data);
        $this->load->view('resultados/evaluar', $data);
        $this->load->view('layouts/footer');
    }

    /**
     * Publicar resultados preliminares
     */
    public function publicar_preliminar($plaza_id)
    {
        // Verificar permisos
        $this->auth_library->requerir_permiso_publicacion($plaza_id);
        
        $plaza = $this->Plaza_model->obtener($plaza_id);
        
        if (!$plaza) {
            echo json_encode(array('success' => false, 'message' => 'Plaza no encontrada'));
            return;
        }
        
        // Verificar si ya están publicados
        if ($this->Resultado_model->estan_bloqueados($plaza_id, 'preliminar')) {
            echo json_encode(array('success' => false, 'message' => 'Los resultados preliminares ya están publicados'));
            return;
        }
        
        $usuario_id = $this->session->userdata('usuario_id');
        $publicados = $this->Resultado_model->publicar($plaza_id, 'borrador', 'preliminar', $usuario_id);
        
        if ($publicados > 0) {
            auditar_publicacion($plaza_id, 'preliminar', $publicados);
            echo json_encode(array('success' => true, 'message' => "Se publicaron {$publicados} resultados preliminares"));
        } else {
            echo json_encode(array('success' => false, 'message' => 'No hay resultados para publicar'));
        }
    }

    /**
     * Publicar resultados finales
     */
    public function publicar_final($plaza_id)
    {
        // Verificar permisos
        $this->auth_library->requerir_permiso_publicacion($plaza_id);
        
        $plaza = $this->Plaza_model->obtener($plaza_id);
        
        if (!$plaza) {
            echo json_encode(array('success' => false, 'message' => 'Plaza no encontrada'));
            return;
        }
        
        // Verificar si ya están publicados
        if ($this->Resultado_model->estan_bloqueados($plaza_id, 'final')) {
            echo json_encode(array('success' => false, 'message' => 'Los resultados finales ya están publicados'));
            return;
        }
        
        // Verificar si existen resultados preliminares
        if (!$this->Resultado_model->estan_bloqueados($plaza_id, 'preliminar')) {
            echo json_encode(array('success' => false, 'message' => 'Debe publicar primero los resultados preliminares'));
            return;
        }
        
        $usuario_id = $this->session->userdata('usuario_id');
        $publicados = $this->Resultado_model->publicar($plaza_id, 'preliminar', 'final', $usuario_id);
        
        if ($publicados > 0) {
            auditar_publicacion($plaza_id, 'final', $publicados);
            echo json_encode(array('success' => true, 'message' => "Se publicaron {$publicados} resultados finales"));
        } else {
            echo json_encode(array('success' => false, 'message' => 'No hay resultados para publicar'));
        }
    }

    /**
     * Ver resultados preliminares
     */
    public function preliminares($plaza_id)
    {
        $data['usuario'] = $this->auth_library->usuario_actual();
        $data['plaza'] = $this->Plaza_model->obtener($plaza_id);
        $data['postulantes'] = $this->Postulante_model->obtener_con_resultados($plaza_id, 'preliminar');
        
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar', $data);
        $this->load->view('resultados/preliminares', $data);
        $this->load->view('layouts/footer');
    }

    /**
     * Ver resultados finales (cuadro de méritos)
     */
    public function finales($plaza_id)
    {
        $data['usuario'] = $this->auth_library->usuario_actual();
        $data['plaza'] = $this->Plaza_model->obtener($plaza_id);
        $data['postulantes'] = $this->Resultado_model->obtener_cuadro_meritos($plaza_id, 'final');
        
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar', $data);
        $this->load->view('resultados/finales', $data);
        $this->load->view('layouts/footer');
    }
}

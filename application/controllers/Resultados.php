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
            $this->form_validation->set_rules('puntaje_total', 'Puntaje Total', 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]');
            // $this->form_validation->set_rules('puntaje_academico', 'Puntaje Académico', 'numeric|greater_than_equal_to[0]|less_than_equal_to[70]');
            // $this->form_validation->set_rules('puntaje_profesional', 'Puntaje Profesional', 'numeric|greater_than_equal_to[0]|less_than_equal_to[30]');
            $this->form_validation->set_rules('condicion', 'Condición', 'required|in_list[apto,no_apto]');

            // Validación condicional: observaciones obligatorias si es "no_apto"
            if ($this->input->post('condicion') == 'no_apto') {
                $this->form_validation->set_rules('observacion', 'Observaciones', 'required|max_length[500]');
            } else {
                $this->form_validation->set_rules('observacion', 'Observaciones', 'max_length[500]');
            }

            if ($this->form_validation->run()) {
                $puntaje_total = $this->input->post('puntaje_total');
                // $puntaje_academico = $this->input->post('puntaje_academico') ?: null;
                // $puntaje_profesional = $this->input->post('puntaje_profesional') ?: null;

                $puntaje_academico =  null;
                $puntaje_profesional =  null;
                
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
        // Configurar respuesta como JSON
        $this->output->set_content_type('application/json');

        // Verificar permisos manualmente (sin show_error)
        if (!$this->auth_library->puede_publicar_resultados($plaza_id)) {
            echo json_encode(array('success' => false, 'message' => 'No tiene permisos para publicar resultados de esta plaza'));
            exit();
        }
        
        $plaza = $this->Plaza_model->obtener($plaza_id);
        
        if (!$plaza) {
            echo json_encode(array('success' => false, 'message' => 'Plaza no encontrada'));
            exit();
        }
        
        // Verificar si ya están publicados
        if ($this->Resultado_model->estan_bloqueados($plaza_id, 'preliminar')) {
            echo json_encode(array('success' => false, 'message' => 'Los resultados preliminares ya están publicados'));
            exit();
        }
        
        $usuario_id = $this->session->userdata('usuario_id');
        $publicados = $this->Resultado_model->publicar($plaza_id, 'borrador', 'preliminar', $usuario_id);
        
        if ($publicados > 0) {
            auditar_publicacion($plaza_id, 'preliminar', $publicados);
            echo json_encode(array('success' => true, 'message' => "Se publicaron {$publicados} resultados preliminares"));
        } else {
            echo json_encode(array('success' => false, 'message' => 'No hay resultados para publicar'));
        }
        exit();
    }

    /**
     * Publicar resultados finales
     */
    public function publicar_final($plaza_id)
    {
        // Configurar respuesta como JSON
        $this->output->set_content_type('application/json');

        // Verificar permisos
        $this->auth_library->requerir_permiso_publicacion($plaza_id);
        
        $plaza = $this->Plaza_model->obtener($plaza_id);
        
        if (!$plaza) {
            echo json_encode(array('success' => false, 'message' => 'Plaza no encontrada'));
            exit();
        }
        
        // Verificar si ya están publicados
        if ($this->Resultado_model->estan_bloqueados($plaza_id, 'final')) {
            echo json_encode(array('success' => false, 'message' => 'Los resultados finales ya están publicados'));
            exit();
        }
        
        // Verificar si existen resultados preliminares
        if (!$this->Resultado_model->estan_bloqueados($plaza_id, 'preliminar')) {
            echo json_encode(array('success' => false, 'message' => 'Debe publicar primero los resultados preliminares'));
            exit();
        }
        
        $usuario_id = $this->session->userdata('usuario_id');
        $publicados = $this->Resultado_model->publicar($plaza_id, 'preliminar', 'final', $usuario_id);
        
        if ($publicados > 0) {
            auditar_publicacion($plaza_id, 'final', $publicados);
            echo json_encode(array('success' => true, 'message' => "Se publicaron {$publicados} resultados finales"));
        } else {
            echo json_encode(array('success' => false, 'message' => 'No hay resultados para publicar'));
        }
        exit();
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

    /**
     * Evaluar resultado final (modificar preliminar)
     */
    public function evaluar_final($postulante_id)
    {
        $postulante = $this->Postulante_model->obtener($postulante_id);


        if (!$postulante) {
            show_404();
        }

        // Verificar permisos de acceso (no de edición, ya que preliminares están bloqueados)
        if (!$this->auth_library->tiene_acceso_plaza($postulante->plaza_id)) {
            show_error('No tiene permisos para acceder a esta plaza', 403);
        }

        // Verificar que existan resultados preliminares PUBLICADOS
        $resultado_preliminar = $this->Resultado_model->obtener_por_postulante($postulante_id, 'preliminar');
        if (!$resultado_preliminar) {
            $this->session->set_flashdata('error', 'No existe resultado preliminar para este postulante');
            redirect('resultados/index/' . $postulante->plaza_id);
        }

        // Verificar que los resultados preliminares estén bloqueados/publicados
        if (!$this->Resultado_model->estan_bloqueados($postulante->plaza_id, 'preliminar')) {
            $this->session->set_flashdata('error', 'Debe publicar primero los resultados preliminares antes de evaluar finales');
            redirect('resultados/index/' . $postulante->plaza_id);
        }

        $data['usuario'] = $this->auth_library->usuario_actual();
        $data['postulante'] = $postulante;
        $data['resultado_preliminar'] = $resultado_preliminar;

        // Obtener resultado final si existe
        $data['resultado_final'] = $this->Resultado_model->obtener_por_postulante($postulante_id, 'final');

        if ($this->input->post()) {
            $this->form_validation->set_rules('puntaje_total', 'Puntaje Total', 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]');
            $this->form_validation->set_rules('puntaje_academico', 'Puntaje Académico', 'numeric|greater_than_equal_to[0]|less_than_equal_to[70]');
            $this->form_validation->set_rules('puntaje_profesional', 'Puntaje Profesional', 'numeric|greater_than_equal_to[0]|less_than_equal_to[30]');
            $this->form_validation->set_rules('condicion', 'Condición', 'required|in_list[apto,no_apto]');

            // Validación condicional: observaciones obligatorias si es "no_apto"
            if ($this->input->post('condicion') == 'no_apto') {
                $this->form_validation->set_rules('observacion', 'Observaciones', 'required|max_length[500]');
            } else {
                $this->form_validation->set_rules('observacion', 'Observaciones', 'max_length[500]');
            }

            if ($this->form_validation->run()) {
                $puntaje_total = $this->input->post('puntaje_total');
                $puntaje_academico = $this->input->post('puntaje_academico') ?: null;
                $puntaje_profesional = $this->input->post('puntaje_profesional') ?: null;

                $datos = array(
                    'usuario_id' => $data['usuario']->id,
                    'postulante_id' => $postulante_id,
                    'puntaje_academico' => $puntaje_academico,
                    'puntaje_profesional' => $puntaje_profesional,
                    'puntaje' => $puntaje_total,
                    'condicion' => $this->input->post('condicion'),
                    'observacion' => $this->input->post('observacion'),
                    'tipo_resultado' => 'final',
                    'estado_bloqueo' => 0
                );

                $resultado = $this->Resultado_model->guardar($datos);

                if ($resultado['success']) {
                    // Auditar cambios
                    $cambios = array(
                        'postulante_id' => $postulante_id,
                        'puntaje_preliminar' => $resultado_preliminar->puntaje,
                        'puntaje_final' => $puntaje_total,
                        'condicion_preliminar' => $resultado_preliminar->condicion,
                        'condicion_final' => $this->input->post('condicion')
                    );
                    registrar_auditoria('EVALUAR_FINAL', 'resultados', $postulante_id, $resultado_preliminar, $cambios);

                    $this->session->set_flashdata('success', $resultado['message']);
                    redirect('resultados/index/' . $postulante->plaza_id);
                } else {
                    $this->session->set_flashdata('error', $resultado['message']);
                }
            }
        }

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar', $data);
        $this->load->view('resultados/evaluar_final', $data);
        $this->load->view('layouts/footer');
    }

    public function preliminares_pdf($plaza_id)
    {
        // Cargar librería FPDF
        $this->load->library('Fpdf_gev2');

        // Obtener datos
        $plaza = $this->Plaza_model->obtener($plaza_id);
        $postulantes = $this->Postulante_model->obtener_con_resultados($plaza_id, 'preliminar');

        if (!$plaza) {
            show_404();
        }

        // Crear PDF en formato Horizontal (Landscape)
        $pdf = new Fpdf_gev2('L', 'mm', 'A4');

        // Configurar márgenes estrictos (Izquierda, Arriba, Derecha)
        $pdf->SetMargins(10, 10, 10);
        $pdf->SetAutoPageBreak(true, 15);

        if (method_exists($pdf, 'AddPageEx')) {
            $pdf->AddPageEx('L', 'A4', 1, 1);
        } else {
            $pdf->AddPage('L', 'A4');
        }

        // =========================================================
        // 1. ENCABEZADO PRINCIPAL (Texto e Imágenes)
        // =========================================================

        // Forzar el inicio más arriba en la hoja
        $pdf->SetY(12);

        // Definir rutas absolutas usando FCPATH
        $ruta_logo_izq = FCPATH . 'assets/img/logo_minedu.jpg';
        $ruta_logo_der = FCPATH . 'assets/img/logo_puno.jpg';

        // Insertar logo izquierdo (MINEDU)
        if (file_exists($ruta_logo_izq)) {
            $pdf->Image($ruta_logo_izq, 15, 8, 35);
        }

        // Insertar logo derecho (Región Puno)
        if (file_exists($ruta_logo_der)) {
            $pdf->Image($ruta_logo_der, 252, 10, 22);
        }

        // Títulos centrales
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(0, 5, utf8_decode('INSTITUTO DE EDUCACIÓN SUPERIOR TECNOLÓGICO PÚBLICO "JOSÉ ANTONIO ENCINAS" DE PUNO'), 0, 1, 'C');

        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(0, 4.5, utf8_decode('RESULTADO PRELIMINAR DE EVALUACIÓN CURRICULAR DEL PROCESO DE'), 0, 1, 'C');
        $pdf->Cell(0, 4.5, utf8_decode('SELECCIÓN Y CONTRATACIÓN DE DOCENTES REGULARES PARA LOS IESTP Y IES DEL'), 0, 1, 'C');
        $pdf->Cell(0, 4.5, utf8_decode('AMBITO DE LA REGIÓN PUNO 2026'), 0, 1, 'C');

        $pdf->Ln(7); // Espacio entre el título central y los datos

        // =========================================================
        // 2. DATOS DE IDENTIFICACIÓN DE LA PLAZA
        // =========================================================
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(45, 5, utf8_decode('CÓDIGO DE PLAZA NEXUS :'), 0, 0, 'L');
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(0, 5, utf8_decode($plaza->codigo), 0, 1, 'L');

        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(45, 5, utf8_decode('PERFIL / FORMACIÓN      :'), 0, 0, 'L');
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(0, 5, utf8_decode($plaza->formacion), 0, 1, 'L');

        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(45, 5, utf8_decode('PROG. DE ESTUDIOS      :'), 0, 0, 'L');
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(0, 5, utf8_decode($plaza->programa_estudios), 0, 1, 'L');

        $pdf->Ln(4); // Espacio antes de la tabla

        // =========================================================
        // 3. ENCABEZADO DE LA TABLA (Fondo Negro)
        // =========================================================
        $pdf->SetFillColor(0, 0, 0); // Fondo negro
        $pdf->SetTextColor(255, 255, 255); // Texto blanco
        $pdf->SetFont('Arial', 'B', 8);

        $w_codigo = 45;
        $w_apellidos = 80;
        $w_puntaje = 30;
        $w_condicion = 30;
        $w_obs = 90;

        $pdf->Cell($w_codigo, 9, utf8_decode('CÓDIGO DE PLAZA NEXUS'), 1, 0, 'C', true);
        $pdf->Cell($w_apellidos, 9, 'APELLIDOS Y NOMBRES', 1, 0, 'C', true);
        $pdf->Cell($w_puntaje, 9, 'TOTAL PUNTAJE', 1, 0, 'C', true);
        $pdf->Cell($w_condicion, 9, utf8_decode('CONDICIÓN'), 1, 0, 'C', true);
        $pdf->Cell($w_obs, 9, 'OBSERVACIONES', 1, 1, 'C', true);

        // =========================================================
        // 4. CUERPO DE LA TABLA
        // =========================================================
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetFont('Arial', '', 8);

        $margen_inferior = 20;
        $altura_pagina   = $pdf->GetPageHeight();
        $line_height     = 5;

        foreach ($postulantes as $p) {
            $nombre_limpio   = utf8_decode($p->apellidos_nombres);
            $obs_limpia      = utf8_decode($p->observacion);
            $condicion_texto = $p->condicion == 'apto' ? 'APTO' : 'NO APTO';
            $puntaje_total   = number_format($p->puntaje, 2);

            // ── Calcular altura real de la fila ─────────────────────────
            $lines_nombre = $pdf->NbLines($w_apellidos, $nombre_limpio);
            $lines_obs    = $pdf->NbLines($w_obs, $obs_limpia);
            $row_height   = max(1, $lines_nombre, $lines_obs) * $line_height;

            // ── Salto de página si no cabe ───────────────────────────────
            if ($pdf->GetY() + $row_height > $altura_pagina - $margen_inferior) {
                $pdf->AddPage();

                $pdf->SetFillColor(0, 0, 0);
                $pdf->SetTextColor(255, 255, 255);
                $pdf->SetFont('Arial', 'B', 8);
                $pdf->Cell($w_codigo,    9, utf8_decode('CÓDIGO DE PLAZA NEXUS'), 1, 0, 'C', true);
                $pdf->Cell($w_apellidos, 9, 'APELLIDOS Y NOMBRES',                 1, 0, 'C', true);
                $pdf->Cell($w_puntaje,   9, 'TOTAL PUNTAJE',                       1, 0, 'C', true);
                $pdf->Cell($w_condicion, 9, utf8_decode('CONDICIÓN'),              1, 0, 'C', true);
                $pdf->Cell($w_obs,       9, 'OBSERVACIONES',                       1, 1, 'C', true);
                $pdf->SetTextColor(0, 0, 0);
                $pdf->SetFont('Arial', '', 8);
            }

            $x_start = $pdf->GetX();
            $y_start = $pdf->GetY();

            // ── Dibujar borde exterior de toda la fila primero ──────────
            // Esto evita que MultiCell tape bordes de otras celdas

            // ── Col 1: CÓDIGO (centrado vertical) ───────────────────────
            // Dibujamos el borde con rect y el texto manualmente centrado
            $pdf->Rect($x_start, $y_start, $w_codigo, $row_height);
            $pdf->SetXY($x_start, $y_start + ($row_height / 2) - ($line_height / 2));
            $pdf->Cell($w_codigo, $line_height, utf8_decode($plaza->codigo), 0, 0, 'C');

            // ── Col 2: APELLIDOS Y NOMBRES (centrado vertical) ──────────
            $x_col2 = $x_start + $w_codigo;
            $pdf->Rect($x_col2, $y_start, $w_apellidos, $row_height);
            $pdf->SetXY($x_col2, $y_start + ($row_height / 2) - (($lines_nombre * $line_height) / 2));
            $pdf->MultiCell($w_apellidos, $line_height, $nombre_limpio, 0, 'L');

            // ── Col 3: PUNTAJE (centrado vertical + negrita) ─────────────
            $x_col3 = $x_col2 + $w_apellidos;
            $pdf->Rect($x_col3, $y_start, $w_puntaje, $row_height);
            $pdf->SetFont('Arial', 'B', 8);
            $pdf->SetXY($x_col3, $y_start + ($row_height / 2) - ($line_height / 2));
            $pdf->Cell($w_puntaje, $line_height, $puntaje_total, 0, 0, 'C');
            $pdf->SetFont('Arial', '', 8);

            // ── Col 4: CONDICIÓN (centrado vertical) ─────────────────────
            $x_col4 = $x_col3 + $w_puntaje;
            $pdf->Rect($x_col4, $y_start, $w_condicion, $row_height);
            $pdf->SetXY($x_col4, $y_start + ($row_height / 2) - ($line_height / 2));

            // Color según condición
            if ($p->condicion == 'apto') {
                $pdf->SetTextColor(0, 128, 0); // Verde para APTO
            } else {
                $pdf->SetTextColor(255, 0, 0); // Rojo para NO APTO
            }
            $pdf->Cell($w_condicion, $line_height, utf8_decode($condicion_texto), 0, 0, 'C');
            $pdf->SetTextColor(0, 0, 0);

            // ── Col 5: OBSERVACIONES (empieza arriba, sin centrar) ───────
            $x_col5 = $x_col4 + $w_condicion;
            $pdf->Rect($x_col5, $y_start, $w_obs, $row_height);
            $pdf->SetXY($x_col5, $y_start); // desde arriba
            $pdf->MultiCell($w_obs, $line_height, $obs_limpia, 0, 'L');

            // ── Avanzar a la siguiente fila ──────────────────────────────
            $pdf->SetXY($x_start, $y_start + $row_height);
        }


        // Salida del PDF
        $filename = 'Resultado_Preliminar_' . $plaza->codigo . '.pdf';
        $pdf->Output('I', $filename);
    }

    /**
     * Generar PDF de resultados finales (cuadro de méritos)
     */
    public function finales_pdf($plaza_id)
    {
        // Cargar librería FPDF
        $this->load->library('Fpdf_gev2');

        // Obtener datos
        $plaza = $this->Plaza_model->obtener($plaza_id);
        $postulantes = $this->Resultado_model->obtener_cuadro_meritos($plaza_id, 'final');

        if (!$plaza) {
            show_404();
        }

        // Crear PDF en formato Horizontal (Landscape)
        $pdf = new Fpdf_gev2('L', 'mm', 'A4');

        // Configurar márgenes
        $pdf->SetMargins(10, 10, 10);
        $pdf->SetAutoPageBreak(true, 15);

        if (method_exists($pdf, 'AddPageEx')) {
            $pdf->AddPageEx('L', 'A4', 1, 1);
        } else {
            $pdf->AddPage('L', 'A4');
        }

        // =========================================================
        // 1. ENCABEZADO PRINCIPAL
        // =========================================================
        $pdf->SetY(12);

        $ruta_logo_izq = FCPATH . 'assets/img/logo_minedu.jpg';
        $ruta_logo_der = FCPATH . 'assets/img/logo_puno.jpg';

        if (file_exists($ruta_logo_izq)) {
            $pdf->Image($ruta_logo_izq, 15, 8, 35);
        }

        if (file_exists($ruta_logo_der)) {
            $pdf->Image($ruta_logo_der, 252, 10, 22);
        }

        // Títulos centrales
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(0, 5, utf8_decode('INSTITUTO DE EDUCACIÓN SUPERIOR TECNOLÓGICO PÚBLICO "JOSÉ ANTONIO ENCINAS" DE PUNO'), 0, 1, 'C');

        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(0, 4.5, utf8_decode('CUADRO DE MÉRITOS - RESULTADO FINAL'), 0, 1, 'C');
        $pdf->Cell(0, 4.5, utf8_decode('SELECCIÓN Y CONTRATACIÓN DE DOCENTES REGULARES PARA LOS IESTP Y IES DEL'), 0, 1, 'C');
        $pdf->Cell(0, 4.5, utf8_decode('AMBITO DE LA REGIÓN PUNO 2026'), 0, 1, 'C');

        $pdf->Ln(7);

        // =========================================================
        // 2. DATOS DE LA PLAZA
        // =========================================================
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(45, 5, utf8_decode('CÓDIGO DE PLAZA NEXUS :'), 0, 0, 'L');
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(0, 5, utf8_decode($plaza->codigo), 0, 1, 'L');

        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(45, 5, utf8_decode('PERFIL / FORMACIÓN      :'), 0, 0, 'L');
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(0, 5, utf8_decode($plaza->formacion), 0, 1, 'L');

        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(45, 5, utf8_decode('PROG. DE ESTUDIOS      :'), 0, 0, 'L');
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(0, 5, utf8_decode($plaza->programa_estudios), 0, 1, 'L');

        $pdf->Ln(4);

        // =========================================================
        // 3. ENCABEZADO DE LA TABLA
        // =========================================================
        $pdf->SetFillColor(0, 0, 0);
        $pdf->SetTextColor(255, 255, 255);
        $pdf->SetFont('Arial', 'B', 8);

        $w_orden = 20;
        $w_codigo = 45;
        $w_apellidos = 90;
        $w_puntaje = 30;
        $w_condicion = 30;
        $w_obs = 62;

        $pdf->Cell($w_orden, 9, utf8_decode('ORDEN'), 1, 0, 'C', true);
        $pdf->Cell($w_codigo, 9, utf8_decode('CÓDIGO DE PLAZA'), 1, 0, 'C', true);
        $pdf->Cell($w_apellidos, 9, 'APELLIDOS Y NOMBRES', 1, 0, 'C', true);
        $pdf->Cell($w_puntaje, 9, 'TOTAL PUNTAJE', 1, 0, 'C', true);
        $pdf->Cell($w_condicion, 9, utf8_decode('CONDICIÓN'), 1, 0, 'C', true);
        $pdf->Cell($w_obs, 9, 'OBSERVACIONES', 1, 1, 'C', true);

        // =========================================================
        // 4. CUERPO DE LA TABLA (Ordenado por puntaje)
        // =========================================================
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetFont('Arial', '', 8);

        $orden = 1;
        foreach ($postulantes as $p) {
            $nombre_limpio = utf8_decode(mb_strimwidth($p->apellidos_nombres, 0, 48, '...'));
            $obs_limpia = utf8_decode(mb_strimwidth($p->observacion, 0, 40, '...'));

            $condicion_texto = $p->condicion == 'apto' ? 'APTO' : 'NO APTO';
            $puntaje_total = number_format($p->puntaje, 2);

            // Resaltar al ganador (primer lugar)
            if ($orden == 1 && $p->condicion == 'apto') {
                $pdf->SetFillColor(255, 255, 200); // Amarillo claro
            } else {
                $pdf->SetFillColor(255, 255, 255); // Blanco
            }

            $pdf->Cell($w_orden, 8, $orden++, 1, 0, 'C', true);
            $pdf->Cell($w_codigo, 8, utf8_decode($plaza->codigo), 1, 0, 'C', true);
            $pdf->Cell($w_apellidos, 8, $nombre_limpio, 1, 0, 'L', true);

            // Puntaje en negrita
            $pdf->SetFont('Arial', 'B', 8);
            $pdf->Cell($w_puntaje, 8, $puntaje_total, 1, 0, 'C', true);
            $pdf->SetFont('Arial', '', 8);

            $pdf->Cell($w_condicion, 8, utf8_decode($condicion_texto), 1, 0, 'C', true);
            $pdf->Cell($w_obs, 8, $obs_limpia, 1, 1, 'L', true);
        }

        // Salida del PDF
        $filename = 'Cuadro_Meritos_' . $plaza->codigo . '.pdf';
        $pdf->Output('I', $filename);
    }
}

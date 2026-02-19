<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controlador de Reportes
 * Genera reportes en PDF filtrados por diferentes criterios
 */
class Reportes extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('Auth_library');
        $this->auth_library->requerir_autenticacion();
        
        // Solo administradores pueden acceder a reportes
        if (!$this->auth_library->es_admin()) {
            show_error('No tiene permisos para acceder a esta sección', 403);
        }
        
        $this->load->model('Plaza_model');
        $this->load->model('Resultado_model');
        $this->load->model('Postulante_model');
        $this->load->library('Fpdf_gev2');
    }

    /**
     * Vista principal de reportes
     */
    public function index()
    {
        $data['usuario'] = $this->auth_library->usuario_actual();
        
        // Obtener todas las plazas para el filtro
        $data['plazas'] = $this->Plaza_model->listar();
        
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar', $data);
        $this->load->view('reportes/index', $data);
        $this->load->view('layouts/footer');
    }

    /**
     * Generar reporte preliminar filtrado
     */
    public function preliminar_filtrado()
    {
        $codigo_nexus = $this->input->get('codigo_nexus');
        
        if (!$codigo_nexus) {
            $this->session->set_flashdata('error', 'Debe seleccionar un código de plaza');
            redirect('reportes');
        }

        // Obtener plaza específica
        $plaza = $this->Plaza_model->obtener_por_codigo($codigo_nexus);
        
        if (!$plaza) {
            $this->session->set_flashdata('error', 'No se encontró la plaza seleccionada');
            redirect('reportes');
        }
        
        // Obtener postulantes con resultados preliminares
        $postulantes = $this->Postulante_model->obtener_con_resultados($plaza->id, 'preliminar');
        
        if (empty($postulantes)) {
            $this->session->set_flashdata('error', 'La plaza seleccionada no tiene resultados preliminares');
            redirect('reportes');
        }

        // Crear PDF
        $pdf = new Fpdf_gev2('L', 'mm', 'A4');
        $pdf->SetMargins(10, 10, 10);
        $pdf->SetAutoPageBreak(true, 15);

        // Agregar página
        if (method_exists($pdf, 'AddPageEx')) {
            $pdf->AddPageEx('L', 'A4', 1, 1);
        } else {
            $pdf->AddPage('L', 'A4');
        }

        // Encabezado
        $pdf->SetY(12);
        
        $ruta_logo_izq = FCPATH . 'assets/img/logo_minedu.jpg';
        $ruta_logo_der = FCPATH . 'assets/img/logo_puno.jpg';

        if (file_exists($ruta_logo_izq)) {
            $pdf->Image($ruta_logo_izq, 15, 8, 35);
        }

        if (file_exists($ruta_logo_der)) {
            $pdf->Image($ruta_logo_der, 252, 10, 22);
        }

        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(0, 5, utf8_decode('INSTITUTO DE EDUCACIÓN SUPERIOR TECNOLÓGICO PÚBLICO "JOSÉ ANTONIO ENCINAS" DE PUNO'), 0, 1, 'C');

        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(0, 4.5, utf8_decode('RESULTADO PRELIMINAR DE EVALUACIÓN CURRICULAR DEL PROCESO DE'), 0, 1, 'C');
        $pdf->Cell(0, 4.5, utf8_decode('SELECCIÓN Y CONTRATACIÓN DE DOCENTES REGULARES PARA LOS IESTP Y IES DEL'), 0, 1, 'C');
        $pdf->Cell(0, 4.5, utf8_decode('AMBITO DE LA REGIÓN PUNO 2026'), 0, 1, 'C');

        $pdf->Ln(7);

        // Datos de la plaza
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

        // Tabla
        $pdf->SetFillColor(0, 0, 0);
        $pdf->SetTextColor(255, 255, 255);
        $pdf->SetFont('Arial', 'B', 8);

        $w_codigo = 45;
        $w_apellidos = 95;
        $w_puntaje = 30;
        $w_condicion = 30;
        $w_obs = 77;

        $pdf->Cell($w_codigo, 9, utf8_decode('CÓDIGO DE PLAZA NEXUS'), 1, 0, 'C', true);
        $pdf->Cell($w_apellidos, 9, 'APELLIDOS Y NOMBRES', 1, 0, 'C', true);
        $pdf->Cell($w_puntaje, 9, 'TOTAL PUNTAJE', 1, 0, 'C', true);
        $pdf->Cell($w_condicion, 9, utf8_decode('CONDICIÓN'), 1, 0, 'C', true);
        $pdf->Cell($w_obs, 9, 'OBSERVACIONES', 1, 1, 'C', true);

        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetFont('Arial', '', 8);

        foreach ($postulantes as $p) {
            $nombre_limpio = utf8_decode(mb_strimwidth($p->apellidos_nombres, 0, 48, '...'));
            $obs_limpia = utf8_decode(mb_strimwidth($p->observacion, 0, 45, '...'));

            $condicion_texto = $p->condicion == 'apto' ? 'APTO' : 'NO APTO';
            $puntaje_total = number_format($p->puntaje, 2);

            $pdf->Cell($w_codigo, 8, utf8_decode($plaza->codigo), 1, 0, 'C');
            $pdf->Cell($w_apellidos, 8, $nombre_limpio, 1, 0, 'L');

            $pdf->SetFont('Arial', 'B', 8);
            $pdf->Cell($w_puntaje, 8, $puntaje_total, 1, 0, 'C');
            $pdf->SetFont('Arial', '', 8);

            $pdf->Cell($w_condicion, 8, utf8_decode($condicion_texto), 1, 0, 'C');
            $pdf->Cell($w_obs, 8, $obs_limpia, 1, 1, 'L');
        }

        // Salida del PDF
        $filename = 'Reporte_Preliminar_' . $plaza->codigo . '_' . date('Ymd') . '.pdf';
        $pdf->Output('I', $filename);
    }
}

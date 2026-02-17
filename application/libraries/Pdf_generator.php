<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Librería PDF usando FPDF
 * Genera reportes en PDF para el sistema
 */

// Descargar FPDF si no existe
if (!file_exists(APPPATH . 'libraries/fpdf/fpdf.php')) {
    // Crear directorio
    if (!is_dir(APPPATH . 'libraries/fpdf')) {
        mkdir(APPPATH . 'libraries/fpdf', 0755, true);
    }
    
    // Descargar FPDF
    $fpdf_url = 'http://www.fpdf.org/en/dl.php?v=186&f=zip';
    $zip_file = APPPATH . 'libraries/fpdf/fpdf.zip';
    
    $ch = curl_init($fpdf_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    $data = curl_exec($ch);
    curl_close($ch);
    
    if ($data) {
        file_put_contents($zip_file, $data);
        
        $zip = new ZipArchive;
        if ($zip->open($zip_file) === TRUE) {
            $zip->extractTo(APPPATH . 'libraries/fpdf');
            $zip->close();
            unlink($zip_file);
        }
    }
}

require_once(APPPATH . 'libraries/fpdf/fpdf.php');

class Pdf_generator extends FPDF
{
    private $titulo_documento = '';
    private $subtitulo = '';
    
    /**
     * Constructor
     */
    public function __construct()
    {
        parent::__construct('P', 'mm', 'A4');
        $this->SetAutoPageBreak(true, 15);
        $this->SetMargins(15, 15, 15);
    }
    
    /**
     * Establecer título del documento
     */
    public function setTitulo($titulo, $subtitulo = '')
    {
        $this->titulo_documento = $titulo;
        $this->subtitulo = $subtitulo;
    }
    
    /**
     * Encabezado de página
     */
    function Header()
    {
        // Logo o título institucional
        $this->SetFont('Arial', 'B', 16);
        $this->Cell(0, 10, utf8_decode('SISTEMA DE CONVOCATORIA DOCENTE'), 0, 1, 'C');
        
        if ($this->titulo_documento) {
            $this->SetFont('Arial', 'B', 14);
            $this->Cell(0, 8, utf8_decode($this->titulo_documento), 0, 1, 'C');
        }
        
        if ($this->subtitulo) {
            $this->SetFont('Arial', '', 11);
            $this->Cell(0, 6, utf8_decode($this->subtitulo), 0, 1, 'C');
        }
        
        $this->Ln(5);
        
        // Línea separadora
        $this->SetDrawColor(200, 200, 200);
        $this->Line(15, $this->GetY(), 195, $this->GetY());
        $this->Ln(5);
    }
    
    /**
     * Pie de página
     */
    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(128, 128, 128);
        
        // Fecha y hora de generación
        $this->Cell(0, 10, utf8_decode('Generado el ' . date('d/m/Y H:i:s')), 0, 0, 'L');
        
        // Número de página
        $this->Cell(0, 10, utf8_decode('Página ') . $this->PageNo() . ' de {nb}', 0, 0, 'R');
    }
    
    /**
     * Generar tabla de resultados
     */
    public function generarTablaResultados($postulantes, $tipo = 'preliminar')
    {
        // Encabezados de tabla
        $this->SetFillColor(41, 128, 185);
        $this->SetTextColor(255, 255, 255);
        $this->SetFont('Arial', 'B', 9);
        
        $this->Cell(10, 8, utf8_decode('N°'), 1, 0, 'C', true);
        $this->Cell(25, 8, 'DNI', 1, 0, 'C', true);
        $this->Cell(70, 8, 'APELLIDOS Y NOMBRES', 1, 0, 'C', true);
        $this->Cell(25, 8, 'P. ACAD.', 1, 0, 'C', true);
        $this->Cell(25, 8, 'P. PROF.', 1, 0, 'C', true);
        $this->Cell(25, 8, 'TOTAL', 1, 0, 'C', true);
        $this->Ln();
        
        // Datos
        $this->SetTextColor(0, 0, 0);
        $this->SetFont('Arial', '', 8);
        
        $num = 1;
        $fill = false;
        
        foreach ($postulantes as $p) {
            // Color de fondo alternado
            if ($fill) {
                $this->SetFillColor(240, 240, 240);
            } else {
                $this->SetFillColor(255, 255, 255);
            }
            
            // Color según condición
            if ($p->condicion == 'no_apto') {
                $this->SetTextColor(200, 0, 0);
            } else {
                $this->SetTextColor(0, 0, 0);
            }
            
            $this->Cell(10, 7, $num++, 1, 0, 'C', true);
            $this->Cell(25, 7, $p->dni, 1, 0, 'C', true);
            $this->Cell(70, 7, utf8_decode(substr($p->apellidos_nombres, 0, 45)), 1, 0, 'L', true);
            $this->Cell(25, 7, $p->puntaje_academico ? number_format($p->puntaje_academico, 2) : '-', 1, 0, 'C', true);
            $this->Cell(25, 7, $p->puntaje_profesional ? number_format($p->puntaje_profesional, 2) : '-', 1, 0, 'C', true);
            
            // Puntaje total en negrita
            $this->SetFont('Arial', 'B', 8);
            $this->Cell(25, 7, number_format($p->puntaje, 2), 1, 0, 'C', true);
            $this->SetFont('Arial', '', 8);
            
            $this->Ln();
            
            // Si tiene observaciones, agregar fila adicional
            if ($p->observacion) {
                $this->SetTextColor(100, 100, 100);
                $this->Cell(10, 5, '', 0, 0, 'C');
                $this->SetFont('Arial', 'I', 7);
                $this->MultiCell(170, 4, utf8_decode('Obs: ' . $p->observacion), 0, 'L');
                $this->SetFont('Arial', '', 8);
            }
            
            $fill = !$fill;
        }
        
        $this->SetTextColor(0, 0, 0);
    }
    
    /**
     * Agregar información de plaza
     */
    public function agregarInfoPlaza($plaza)
    {
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(40, 6, utf8_decode('Código de Plaza:'), 0, 0);
        $this->SetFont('Arial', '', 10);
        $this->Cell(0, 6, utf8_decode($plaza->codigo), 0, 1);
        
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(40, 6, utf8_decode('Formación:'), 0, 0);
        $this->SetFont('Arial', '', 10);
        $this->Cell(0, 6, utf8_decode($plaza->formacion), 0, 1);
        
        if ($plaza->programa_estudios) {
            $this->SetFont('Arial', 'B', 10);
            $this->Cell(40, 6, 'Programa:'), 0, 0);
            $this->SetFont('Arial', '', 10);
            $this->Cell(0, 6, utf8_decode($plaza->programa_estudios), 0, 1);
        }
        
        $this->Ln(5);
    }
}

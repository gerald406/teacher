<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Modelo de Plazas
 * Gestiona operaciones CRUD de plazas convocadas
 */
class Plaza_model extends CI_Model
{
    private $table = 'plazas';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Obtener todas las plazas
     */
    public function obtener_todas($incluir_eliminadas = false)
    {
        if (!$incluir_eliminadas) {
            $this->db->where('deleted_at IS NULL');
        }
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get($this->table);
        return $query->result();
    }

    /**
     * Obtener plaza por ID
     */
    public function obtener($id)
    {
        $this->db->where('id', $id);
        $this->db->where('deleted_at IS NULL');
        $query = $this->db->get($this->table);
        return $query->row();
    }

    /**
     * Obtener plaza por código
     */
    public function obtener_por_codigo($codigo)
    {
        $this->db->where('codigo', $codigo);
        $this->db->where('deleted_at IS NULL');
        $query = $this->db->get($this->table);
        return $query->row();
    }

    /**
     * Crear nueva plaza
     */
    public function crear($datos)
    {
        $datos['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert($this->table, $datos);
    }

    /**
     * Actualizar plaza
     */
    public function actualizar($id, $datos)
    {
        $datos['updated_at'] = date('Y-m-d H:i:s');
        $this->db->where('id', $id);
        return $this->db->update($this->table, $datos);
    }

    /**
     * Eliminar plaza (soft delete)
     */
    public function eliminar($id)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, ['deleted_at' => date('Y-m-d H:i:s')]);
    }

    /**
     * Verificar si el código ya existe
     */
    public function codigo_existe($codigo, $excluir_id = null)
    {
        $this->db->where('codigo', $codigo);
        $this->db->where('deleted_at IS NULL');
        
        if ($excluir_id) {
            $this->db->where('id !=', $excluir_id);
        }
        
        $query = $this->db->get($this->table);
        return $query->num_rows() > 0;
    }

    /**
     * Obtener plazas activas
     */
    public function obtener_activas()
    {
        $this->db->where('estado', 'activa');
        $this->db->where('deleted_at IS NULL');
        $this->db->order_by('codigo', 'ASC');
        $query = $this->db->get($this->table);
        return $query->result();
    }

    /**
     * Contar postulantes por plaza
     */
    public function contar_postulantes($plaza_id)
    {
        $this->db->where('plaza_id', $plaza_id);
        $this->db->where('deleted_at IS NULL');
        return $this->db->count_all_results('postulantes');
    }

    /**
     * Obtener estadísticas de una plaza
     */
    public function obtener_estadisticas($plaza_id)
    {
        $stats = array();
        
        // Total de postulantes
        $this->db->where('plaza_id', $plaza_id);
        $this->db->where('deleted_at IS NULL');
        $stats['total_postulantes'] = $this->db->count_all_results('postulantes');
        
        // Postulantes evaluados
        $this->db->select('COUNT(DISTINCT postulantes.id) as evaluados');
        $this->db->from('postulantes');
        $this->db->join('resultados', 'resultados.postulante_id = postulantes.id');
        $this->db->where('postulantes.plaza_id', $plaza_id);
        $this->db->where('postulantes.deleted_at IS NULL');
        $query = $this->db->get();
        $stats['evaluados'] = $query->row()->evaluados;
        
        return $stats;
    }

    /**
     * Listar todas las plazas (alias de obtener_todas)
     */
    public function listar()
    {
        return $this->obtener_todas();
    }

    /**
     * Obtener programas de estudios únicos
     */
    public function obtener_programas_unicos()
    {
        $this->db->select('programa_estudios');
        $this->db->distinct();
        $this->db->where('deleted_at IS NULL');
        $this->db->where('programa_estudios IS NOT NULL');
        $this->db->where('programa_estudios !=', '');
        $this->db->order_by('programa_estudios', 'ASC');
        $query = $this->db->get($this->table);
        return $query->result();
    }

    /**
     * Filtrar plazas por código Nexus y/o programa
     */
    public function filtrar($codigo_nexus = null, $programa = null)
    {
        $this->db->where('deleted_at IS NULL');

        if ($codigo_nexus) {
            $this->db->where('codigo', $codigo_nexus);
        }

        if ($programa) {
            $this->db->where('programa_estudios', $programa);
        }

        $this->db->order_by('codigo', 'ASC');
        $query = $this->db->get($this->table);
        return $query->result();
    }
}

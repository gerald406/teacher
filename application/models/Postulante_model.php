<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Modelo de Postulantes
 * Gestiona operaciones CRUD de postulantes
 */
class Postulante_model extends CI_Model
{
    private $table = 'postulantes';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Obtener todos los postulantes
     */
    public function obtener_todos($plaza_id = null)
    {
        $this->db->select('postulantes.*, plazas.codigo as plaza_codigo, plazas.programa_estudios');
        $this->db->from($this->table);
        $this->db->join('plazas', 'plazas.id = postulantes.plaza_id');
        
        if ($plaza_id) {
            $this->db->where('postulantes.plaza_id', $plaza_id);
        }
        
        $this->db->where('postulantes.deleted_at IS NULL');
        $this->db->order_by('postulantes.apellidos_nombres', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Obtener postulante por ID
     */
    public function obtener($id)
    {
        $this->db->select('postulantes.*, plazas.codigo as plaza_codigo, plazas.programa_estudios');
        $this->db->from($this->table);
        $this->db->join('plazas', 'plazas.id = postulantes.plaza_id');
        $this->db->where('postulantes.id', $id);
        $this->db->where('postulantes.deleted_at IS NULL');
        $query = $this->db->get();
        return $query->row();
    }

    /**
     * Crear nuevo postulante
     */
    public function crear($datos)
    {
        $datos['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert($this->table, $datos);
    }

    /**
     * Actualizar postulante
     */
    public function actualizar($id, $datos)
    {
        $datos['updated_at'] = date('Y-m-d H:i:s');
        $this->db->where('id', $id);
        return $this->db->update($this->table, $datos);
    }

    /**
     * Eliminar postulante (soft delete)
     */
    public function eliminar($id)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, ['deleted_at' => date('Y-m-d H:i:s')]);
    }

    /**
     * Verificar si DNI ya existe en la plaza
     */
    public function dni_existe_en_plaza($dni, $plaza_id, $excluir_id = null)
    {
        $this->db->where('dni', $dni);
        $this->db->where('plaza_id', $plaza_id);
        $this->db->where('deleted_at IS NULL');
        
        if ($excluir_id) {
            $this->db->where('id !=', $excluir_id);
        }
        
        $query = $this->db->get($this->table);
        return $query->num_rows() > 0;
    }

    /**
     * Obtener postulantes por plaza con resultados
     */
    public function obtener_con_resultados($plaza_id, $tipo_resultado = 'borrador')
    {
        $this->db->select('postulantes.*, 
                          resultados.puntaje, 
                          resultados.puntaje_academico, 
                          resultados.puntaje_profesional,
                          resultados.condicion, 
                          resultados.observacion,
                          resultados.tipo_resultado,
                          resultados.estado_bloqueo');
        $this->db->from($this->table);
        $this->db->join('resultados', 'resultados.postulante_id = postulantes.id AND resultados.tipo_resultado = "' . $tipo_resultado . '"', 'left');
        $this->db->where('postulantes.plaza_id', $plaza_id);
        $this->db->where('postulantes.deleted_at IS NULL');
        $this->db->order_by('resultados.puntaje', 'DESC');
        $this->db->order_by('postulantes.apellidos_nombres', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Buscar postulantes
     */
    public function buscar($termino, $plaza_id = null)
    {
        $this->db->select('postulantes.*, plazas.codigo as plaza_codigo');
        $this->db->from($this->table);
        $this->db->join('plazas', 'plazas.id = postulantes.plaza_id');
        $this->db->group_start();
        $this->db->like('postulantes.dni', $termino);
        $this->db->or_like('postulantes.apellidos_nombres', $termino);
        $this->db->or_like('postulantes.expediente', $termino);
        $this->db->group_end();
        
        if ($plaza_id) {
            $this->db->where('postulantes.plaza_id', $plaza_id);
        }
        
        $this->db->where('postulantes.deleted_at IS NULL');
        $this->db->order_by('postulantes.apellidos_nombres', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }
}

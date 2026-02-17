<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Modelo de Configuración
 * Gestiona asignación de usuarios a plazas
 */
class Configuracion_model extends CI_Model
{
    private $table = 'configuracion';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Asignar usuario a plaza
     */
    public function asignar($usuario_id, $plaza_id, $puede_editar = 1, $puede_publicar = 0)
    {
        $datos = array(
            'usuario_id' => $usuario_id,
            'plaza_id' => $plaza_id,
            'puede_editar' => $puede_editar,
            'puede_publicar' => $puede_publicar,
            'created_at' => date('Y-m-d H:i:s')
        );
        
        return $this->db->insert($this->table, $datos);
    }

    /**
     * Actualizar permisos
     */
    public function actualizar_permisos($id, $puede_editar, $puede_publicar)
    {
        $datos = array(
            'puede_editar' => $puede_editar,
            'puede_publicar' => $puede_publicar,
            'updated_at' => date('Y-m-d H:i:s')
        );
        
        $this->db->where('id', $id);
        return $this->db->update($this->table, $datos);
    }

    /**
     * Eliminar asignación
     */
    public function eliminar($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }

    /**
     * Verificar si usuario tiene acceso a plaza
     */
    public function tiene_acceso($usuario_id, $plaza_id)
    {
        $this->db->where('usuario_id', $usuario_id);
        $this->db->where('plaza_id', $plaza_id);
        $query = $this->db->get($this->table);
        return $query->num_rows() > 0;
    }

    /**
     * Verificar si usuario puede editar plaza
     */
    public function puede_editar($usuario_id, $plaza_id)
    {
        $this->db->where('usuario_id', $usuario_id);
        $this->db->where('plaza_id', $plaza_id);
        $this->db->where('puede_editar', 1);
        $query = $this->db->get($this->table);
        return $query->num_rows() > 0;
    }

    /**
     * Verificar si usuario puede publicar resultados
     */
    public function puede_publicar($usuario_id, $plaza_id)
    {
        $this->db->where('usuario_id', $usuario_id);
        $this->db->where('plaza_id', $plaza_id);
        $this->db->where('puede_publicar', 1);
        $query = $this->db->get($this->table);
        return $query->num_rows() > 0;
    }

    /**
     * Obtener configuración de usuario-plaza
     */
    public function obtener_configuracion($usuario_id, $plaza_id)
    {
        $this->db->where('usuario_id', $usuario_id);
        $this->db->where('plaza_id', $plaza_id);
        $query = $this->db->get($this->table);
        return $query->row();
    }

    /**
     * Obtener todas las asignaciones
     */
    public function obtener_todas()
    {
        $this->db->select('configuracion.*, usuarios.nombre_completo, usuarios.gmail, plazas.codigo as plaza_codigo');
        $this->db->from($this->table);
        $this->db->join('usuarios', 'usuarios.id = configuracion.usuario_id');
        $this->db->join('plazas', 'plazas.id = configuracion.plaza_id');
        $this->db->where('usuarios.deleted_at IS NULL');
        $this->db->where('plazas.deleted_at IS NULL');
        $this->db->order_by('usuarios.nombre_completo', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Obtener configuración por ID
     */
    public function obtener($id)
    {
        $this->db->where('id', $id);
        $query = $this->db->get($this->table);
        return $query->row();
    }

    /**
     * Crear nueva asignación
     */
    public function crear($datos)
    {
        $datos['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert($this->table, $datos);
    }

    /**
     * Actualizar asignación
     */
    public function actualizar($id, $datos)
    {
        $datos['updated_at'] = date('Y-m-d H:i:s');
        $this->db->where('id', $id);
        return $this->db->update($this->table, $datos);
    }

    /**
     * Verificar si existe una asignación
     */
    public function existe_asignacion($usuario_id, $plaza_id)
    {
        $this->db->where('usuario_id', $usuario_id);
        $this->db->where('plaza_id', $plaza_id);
        $query = $this->db->get($this->table);
        return $query->num_rows() > 0;
    }
}

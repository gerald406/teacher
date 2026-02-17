<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Modelo de Auditoría
 * Registra acciones importantes del sistema
 */
class Auditoria_model extends CI_Model
{
    private $table = 'auditoria';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Registrar acción
     */
    public function registrar($accion, $tabla, $registro_id = null, $datos_anteriores = null, $datos_nuevos = null)
    {
        //$CI =& get_instance();
        
        $datos = array(
            'usuario_id' => $this->session->userdata('usuario_id'),
            'accion' => $accion,
            'tabla' => $tabla,
            'registro_id' => $registro_id,
            'datos_anteriores' => $datos_anteriores ? json_encode($datos_anteriores) : null,
            'datos_nuevos' => $datos_nuevos ? json_encode($datos_nuevos) : null,
            'ip_address' => $this->input->ip_address(),
            'user_agent' => $this->input->user_agent(),
            
            'created_at' => date('Y-m-d H:i:s')
        );
        
        return $this->db->insert($this->table, $datos);
    }

    /**
     * Obtener auditorías
     */
    public function obtener_todas($limite = 100, $offset = 0)
    {
        $this->db->select('auditoria.*, usuarios.nombre_completo');
        $this->db->from($this->table);
        $this->db->join('usuarios', 'usuarios.id = auditoria.usuario_id', 'left');
        $this->db->order_by('auditoria.created_at', 'DESC');
        $this->db->limit($limite, $offset);
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Obtener auditorías por usuario
     */
    public function obtener_por_usuario($usuario_id, $limite = 50)
    {
        $this->db->where('usuario_id', $usuario_id);
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limite);
        $query = $this->db->get($this->table);
        return $query->result();
    }

    /**
     * Obtener auditorías por tabla y registro
     */
    public function obtener_por_registro($tabla, $registro_id)
    {
        $this->db->select('auditoria.*, usuarios.nombre_completo');
        $this->db->from($this->table);
        $this->db->join('usuarios', 'usuarios.id = auditoria.usuario_id', 'left');
        $this->db->where('auditoria.tabla', $tabla);
        $this->db->where('auditoria.registro_id', $registro_id);
        $this->db->order_by('auditoria.created_at', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }
}

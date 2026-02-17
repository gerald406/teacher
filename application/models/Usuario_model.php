<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Modelo de Usuarios
 * Gestiona autenticación y operaciones CRUD de usuarios
 */
class Usuario_model extends CI_Model
{
    private $table = 'usuarios';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Autenticar usuario
     * @param string $gmail
     * @param string $password
     * @return object|false
     */
    public function autenticar($gmail, $password)
    {
        $this->db->where('gmail', $gmail);
        $this->db->where('activo', 1);
        $this->db->where('deleted_at IS NULL');
        $query = $this->db->get($this->table);

        if ($query->num_rows() == 1) {
            $usuario = $query->row();
            
            // Verificar contraseña
            if (password_verify($password, $usuario->password)) {
                // Actualizar último acceso
                $this->db->where('id', $usuario->id);
                $this->db->update($this->table, ['ultimo_acceso' => date('Y-m-d H:i:s')]);
                
                return $usuario;
            }
        }
        
        return false;
    }

    /**
     * Obtener usuario por ID
     */
    public function obtener($id)
    {
        $this->db->where('id', $id);
        $this->db->where('deleted_at IS NULL');
        $query = $this->db->get($this->table);
        return $query->row();
    }

    /**
     * Obtener todos los usuarios activos
     */
    public function obtener_todos()
    {
        $this->db->where('deleted_at IS NULL');
        $this->db->order_by('nombre_completo', 'ASC');
        $query = $this->db->get($this->table);
        return $query->result();
    }

    /**
     * Obtener usuario por email
     */
    public function obtener_por_gmail($gmail)
    {
        $this->db->where('gmail', $gmail);
        $this->db->where('deleted_at IS NULL');
        $query = $this->db->get($this->table);
        return $query->row();
    }

    /**
     * Crear nuevo usuario
     */
    public function crear($datos)
    {
        // Encriptar contraseña
        if (isset($datos['password'])) {
            $datos['password'] = password_hash($datos['password'], PASSWORD_BCRYPT, ['cost' => 12]);
        }
        
        $datos['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert($this->table, $datos);
    }

    /**
     * Actualizar usuario
     */
    public function actualizar($id, $datos)
    {
        // Encriptar contraseña si se proporciona
        if (isset($datos['password']) && !empty($datos['password'])) {
            $datos['password'] = password_hash($datos['password'], PASSWORD_BCRYPT, ['cost' => 12]);
        } else {
            unset($datos['password']);
        }
        
        $datos['updated_at'] = date('Y-m-d H:i:s');
        $this->db->where('id', $id);
        return $this->db->update($this->table, $datos);
    }

    /**
     * Eliminar usuario (soft delete)
     */
    public function eliminar($id)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, ['deleted_at' => date('Y-m-d H:i:s')]);
    }

    /**
     * Verificar si el email ya existe
     */
    public function email_existe($gmail, $excluir_id = null)
    {
        $this->db->where('gmail', $gmail);
        $this->db->where('deleted_at IS NULL');
        
        if ($excluir_id) {
            $this->db->where('id !=', $excluir_id);
        }
        
        $query = $this->db->get($this->table);
        return $query->num_rows() > 0;
    }

    /**
     * Obtener plazas asignadas a un usuario
     */
    public function obtener_plazas_asignadas($usuario_id)
    {
        $this->db->select('plazas.*, configuracion.puede_editar, configuracion.puede_publicar');
        $this->db->from('configuracion');
        $this->db->join('plazas', 'plazas.id = configuracion.plaza_id');
        $this->db->where('configuracion.usuario_id', $usuario_id);
        $this->db->where('plazas.deleted_at IS NULL');
        $query = $this->db->get();
        return $query->result();
    }
}

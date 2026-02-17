<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Modelo de Resultados
 * Gestiona evaluación, publicación y bloqueo de resultados
 */
class Resultado_model extends CI_Model
{
    private $table = 'resultados';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Guardar o actualizar resultado
     */
    public function guardar($datos)
    {
        // Verificar si ya existe un resultado para este postulante y tipo
        $this->db->where('postulante_id', $datos['postulante_id']);
        $this->db->where('tipo_resultado', $datos['tipo_resultado']);
        $query = $this->db->get($this->table);
        
        if ($query->num_rows() > 0) {
            // Actualizar
            $resultado = $query->row();
            
            // Verificar si está bloqueado
            if ($resultado->estado_bloqueo == 1) {
                return array('success' => false, 'message' => 'El resultado está bloqueado y no puede ser modificado');
            }
            
            $datos['updated_at'] = date('Y-m-d H:i:s');
            $this->db->where('id', $resultado->id);
            $success = $this->db->update($this->table, $datos);
            
            return array('success' => $success, 'message' => 'Resultado actualizado');
        } else {
            // Crear
            $datos['created_at'] = date('Y-m-d H:i:s');
            $success = $this->db->insert($this->table, $datos);
            
            return array('success' => $success, 'message' => 'Resultado guardado');
        }
    }

    /**
     * Obtener resultado de un postulante
     */
    public function obtener_por_postulante($postulante_id, $tipo_resultado = 'borrador')
    {
        $this->db->where('postulante_id', $postulante_id);
        $this->db->where('tipo_resultado', $tipo_resultado);
        $query = $this->db->get($this->table);
        return $query->row();
    }

    /**
     * Publicar resultados (cambiar de borrador a preliminar o de preliminar a final)
     */
    public function publicar($plaza_id, $tipo_actual, $tipo_nuevo, $usuario_id)
    {
        // Obtener todos los postulantes de la plaza
        $this->db->select('postulantes.id');
        $this->db->from('postulantes');
        $this->db->where('plaza_id', $plaza_id);
        $this->db->where('deleted_at IS NULL');
        $postulantes = $this->db->get()->result();
        
        $publicados = 0;
        
        foreach ($postulantes as $postulante) {
            // Obtener resultado actual
            $this->db->where('postulante_id', $postulante->id);
            $this->db->where('tipo_resultado', $tipo_actual);
            $resultado_actual = $this->db->get($this->table)->row();
            
            if ($resultado_actual) {
                // Crear nuevo resultado con el nuevo tipo
                $nuevo_resultado = array(
                    'usuario_id' => $resultado_actual->usuario_id,
                    'postulante_id' => $postulante->id,
                    'puntaje' => $resultado_actual->puntaje,
                    'puntaje_academico' => $resultado_actual->puntaje_academico,
                    'puntaje_profesional' => $resultado_actual->puntaje_profesional,
                    'condicion' => $resultado_actual->condicion,
                    'observacion' => $resultado_actual->observacion,
                    'tipo_resultado' => $tipo_nuevo,
                    'estado_bloqueo' => 1, // Bloquear automáticamente
                    'fecha_publicacion' => date('Y-m-d H:i:s'),
                    'publicado_por' => $usuario_id,
                    'created_at' => date('Y-m-d H:i:s')
                );
                
                // Verificar si ya existe resultado del nuevo tipo
                $this->db->where('postulante_id', $postulante->id);
                $this->db->where('tipo_resultado', $tipo_nuevo);
                $existe = $this->db->get($this->table)->row();
                
                if ($existe) {
                    // Actualizar
                    $this->db->where('id', $existe->id);
                    $this->db->update($this->table, $nuevo_resultado);
                } else {
                    // Insertar
                    $this->db->insert($this->table, $nuevo_resultado);
                }
                
                $publicados++;
            }
        }
        
        return $publicados;
    }

    /**
     * Verificar si los resultados están bloqueados
     */
    public function estan_bloqueados($plaza_id, $tipo_resultado)
    {
        $this->db->select('resultados.estado_bloqueo');
        $this->db->from($this->table);
        $this->db->join('postulantes', 'postulantes.id = resultados.postulante_id');
        $this->db->where('postulantes.plaza_id', $plaza_id);
        $this->db->where('resultados.tipo_resultado', $tipo_resultado);
        $this->db->where('resultados.estado_bloqueo', 1);
        $this->db->limit(1);
        $query = $this->db->get();
        
        return $query->num_rows() > 0;
    }

    /**
     * Obtener cuadro de méritos (ranking)
     */
    public function obtener_cuadro_meritos($plaza_id, $tipo_resultado = 'final')
    {
        $this->db->select('postulantes.*, 
                          resultados.puntaje, 
                          resultados.puntaje_academico, 
                          resultados.puntaje_profesional,
                          resultados.condicion, 
                          resultados.observacion');
        $this->db->from('postulantes');
        $this->db->join('resultados', 'resultados.postulante_id = postulantes.id AND resultados.tipo_resultado = "' . $tipo_resultado . '"');
        $this->db->where('postulantes.plaza_id', $plaza_id);
        $this->db->where('postulantes.deleted_at IS NULL');
        $this->db->order_by('resultados.puntaje', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Eliminar resultados de un postulante
     */
    public function eliminar_por_postulante($postulante_id)
    {
        $this->db->where('postulante_id', $postulante_id);
        $this->db->where('estado_bloqueo', 0); // Solo eliminar si no está bloqueado
        return $this->db->delete($this->table);
    }
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Paciente_model extends CI_Model {

    public function get_pacientes() {
        return $this->db->get('pacientes')->result();
    }

    public function get_paciente($id) {
        $this->db->where('id', $id);
        return $this->db->get('pacientes')->row();
    }

    public function crear_paciente($data) {
        return $this->db->insert('pacientes', $data);
    }

    public function actualizar_paciente($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('pacientes', $data);
    }

    public function eliminar_paciente($id) {
        $this->db->where('id', $id);
        return $this->db->delete('pacientes');
    }
}
?>
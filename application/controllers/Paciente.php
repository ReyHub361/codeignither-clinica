<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Paciente extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('url');
        $this->load->database();
    }

    public function index() {
        $query = $this->db->get('pacientes');
        $data['pacientes'] = $query->result();
        $this->load->view('header');
        $this->load->view('lista', $data);
        $this->load->view('footer');
    }

    public function crear() {
        $this->load->view('header');
        $this->load->view('formulario');
        $this->load->view('footer');
    }

    public function guardar() {
        if($this->input->post()) {
            $data = array(
                'nombre_completo' => $this->input->post('nombre_completo'),
                'diagnostico' => $this->input->post('diagnostico'),
                'fecha_ingreso' => $this->input->post('fecha_ingreso')
            );
            
            if($this->db->insert('pacientes', $data)) {
                redirect('index.php/paciente');
            } else {
                echo "Error al guardar el paciente";
            }
        } else {
            echo "No se recibieron datos";
        }
    }

    public function editar($id) {
        $data['paciente'] = $this->db->get_where('pacientes', array('id' => $id))->row();
        $this->load->view('header');
        $this->load->view('editar', $data);
        $this->load->view('footer');
    }

    public function actualizar($id) {
        $data = array(
            'nombre_completo' => $this->input->post('nombre_completo'),
            'diagnostico' => $this->input->post('diagnostico'),
            'fecha_ingreso' => $this->input->post('fecha_ingreso')
        );
        
        $this->db->where('id', $id);
        $this->db->update('pacientes', $data);
        redirect('index.php/paciente');
    }

    public function eliminar($id) {
        $this->db->where('id', $id);
        $this->db->delete('pacientes');
        redirect('index.php/paciente');
    }
}
?>
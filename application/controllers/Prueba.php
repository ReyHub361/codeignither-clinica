<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Prueba extends CI_Controller {
    public function index() {
        echo "El controlador funciona correctamente";
    }
    
    public function bd() {
        $this->load->database();
        $query = $this->db->query("SHOW TABLES");
        echo "<pre>";
        print_r($query->result());
        echo "</pre>";
    }
}
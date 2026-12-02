<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_Model extends CI_Model{
protected $table = 'admins';

    public function get_by_email($email)
    {
        return $this->db
            ->where('email', $email)
            ->limit(1)
            ->get($this->table)
            ->row_array();
    }

    public function get_by_id($id)
    {
        return $this->db
            ->where('id', (int) $id)
            ->limit(1)
            ->get($this->table)
            ->row_array();
    }

}

?>
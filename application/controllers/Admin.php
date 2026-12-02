<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller{

public function __construct()
{
    parent::__construct();

        if ($this->session->userdata('is_admin_logged_in') !== TRUE) {
            $this->session->set_flashdata('error', 'Silakan login terlebih dahulu.');
            redirect('login');
            exit;
        }
    }

    public function index()
    {
        $data = [
            'admin_id'    => $this->session->userdata('admin_id'),
            'admin_name'  => $this->session->userdata('admin_name'),
            'admin_email' => $this->session->userdata('admin_email'),
        ];

        $this->load->view('admin/dashboard', $data);
    }


}

?>
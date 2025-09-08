<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

	public function __construct()
    {
        parent::__construct();
        // Load model 'My_model'
        $this->load->model('Pegawai_model');
        $this->load->model('Auth_model');
    }

	public function index()
	{
		
        $data['list_pegawai'] = $this->Pegawai_model->get_data_pegawai();
        $data['pegawai'] = $this->Pegawai_model->get_data_pegawai_admin();
		$this->load->view('useradmin/main', $data);
	}

    function insert_new_admin(){
        $nip = $this->input->post('nip');

        $this->db->where('nip', $nip);
        $this->db->set('usergroup', 1);
        $this->db->update('mst_pegawai');

        $this->session->set_flashdata('success', 'Useradmin Berhasil ditambahkan');
		redirect('user');

    }


}
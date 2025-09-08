<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class About extends CI_Controller {

	public function __construct()
    {
        parent::__construct();
        // Load model 'My_model'
         $this->load->model('Master_model');

		
    }

	public function index()
	{
        $data['about'] = $this->Master_model->get_data_by_id('tbl_about', 1);

        $this->load->view('admin/about', $data);
	}

  

    function update($id)  {
        
    
        $keterangan = $this->input->post('deskripsi');

        $data = array(
            'deskripsi' => $keterangan
        );


        $this->db->where('id', $id);
        $this->db->update('tbl_about', $data);
        $this->session->set_flashdata('message', 'Berhasil. data about berhasil diupdate');
        redirect('admin/about');
        
    }
}


<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Contact extends CI_Controller {

	public function __construct()
    {
        parent::__construct();
        // Load model 'My_model'
         $this->load->model('Master_model');

		
    }

	public function index()
	{
        $data['contact'] = $this->Master_model->get_data_by_id('tbl_contact', 1);

        $this->load->view('admin/contact', $data);
	}

  

    function update($id)  {
        

        $data = array(
            'no_tlp' => $this->input->post('no_tlp'),
            'no_hp' => $this->input->post('no_hp'),
            'email' => $this->input->post('email'),
            'ig' => $this->input->post('ig'),

            
        );


        $this->db->where('id', $id);
        $this->db->update('tbl_contact', $data);

        $this->session->set_flashdata('message', 'Berhasil. contact berhasil diupdate');
        redirect('admin/contact');
        
    }
}


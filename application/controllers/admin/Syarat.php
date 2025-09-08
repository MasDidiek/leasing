<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Syarat extends CI_Controller {

	public function __construct()
    {
        parent::__construct();
        // Load model 'My_model'
         $this->load->model('Master_model');

		
    }

	public function index()
	{
        $data['syarat'] = $this->Master_model->get_data('tbl_syarat');

        $this->load->view('admin/syarat', $data);
	}

    function tambah()  {
        $this->load->view('admin/add_syarat');
    }

    function simpan()  {
        
        $syarat = $this->input->post('syarat');
        $keterangan = $this->input->post('deskripsi');

        $id = $this->Master_model->getLastID('tbl_syarat');
        $data = array(
            'id'=>$id,
            'syarat' => $syarat,
            'deskripsi' => $keterangan
        );

        $this->db->insert('tbl_syarat', $data);
        redirect('admin/syarat');
        
    }
    function edit($id)  {
        $data['syarat'] = $this->Master_model->get_data_by_id('tbl_syarat', $id);
        $this->load->view('admin/edit_syarat', $data);
    }


    function update($id)  {
        
       
        $syarat = $this->input->post('syarat');
        $keterangan = $this->input->post('deskripsi');

        $data = array(
            'syarat' => $syarat,
            'deskripsi' => $keterangan
        );

        $this->db->where('id', $id);
        $this->db->update('tbl_syarat', $data);
        redirect('admin/syarat');
        
    }

    function delete($id) {

        $this->db->where('id', $id);
        $this->db->delete('tbl_syarat');
        redirect('admin/syarat');
        
    }
}


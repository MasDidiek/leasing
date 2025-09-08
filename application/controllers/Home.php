<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

	public function __construct()
    {
        parent::__construct();
        // Load model 'My_model'
         $this->load->model('Master_model');

		
    }

	public function index()
	{

        $data['about'] = $this->Master_model->get_data_by_id('tbl_about', 1);
        $data['contact'] = $this->Master_model->get_data_by_id('tbl_contact', 1);
        $data['syarat'] = $this->Master_model->get_data('tbl_syarat');
        
        $this->load->view('home', $data);
	}
}

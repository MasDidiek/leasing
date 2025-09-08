<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

	public function __construct()
    {
        parent::__construct();
        // Load model 'My_model'
        $this->load->model('Auth_model');
    }

	public function login_form()
	{
		
		$this->load->view('login_form');
	}

    function login() {
        $username     = $this->input->post('username');
        $password  = $this->input->post('password');
        

        $this->load->library('form_validation');
        $this->form_validation->set_rules('username', 'Username', 'required');
		$this->form_validation->set_rules('password', 'Password', 'required');

		
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('login_form');
        } else {

     
            $password = md5($password);
            $cekuserAuth = $this->Auth_model->cekAuthUser($username, $password);

            if(empty($cekuserAuth)){
                $this->session->set_flashdata('error', 'Username atau password salah ');
                $this->session->set_userdata('email_login', $username);
                redirect('auth/login_form');
            }else{
               

                $nama = $cekuserAuth[0]->nama;
                $userID = $cekuserAuth[0]->id;
                $username = $cekuserAuth[0]->username;

                    $newArray = array(
                        'userEmail'=> $username,
                        'userName' => $nama,
                        'userID' => $userID,
                        'usergroup' =>  1
                    );
                    $this->session->set_userdata($newArray);
                    redirect('admin/home/index');
                
            }
        }
    }


    function createUser(){
            $nama = 'Evan';
            $username = 'evan@gmail.com';
            $password = 'evan@123';

            $md5pass = md5($password);

            $newArray = array(
                'id' => 1,
                'username' => $username,
                'user_password' => $md5pass,
                'nama' => $nama
            );

            $this->db->insert('tbl_user', $newArray);

            return true;


    }

    function logout(){
        $this->session->sess_destroy();
        redirect('auth/login_form');
    }


}
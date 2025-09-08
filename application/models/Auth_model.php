<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        // Load database library
        $this->load->database();
        $this->cekAuthLogin();
      
    }

     // Contoh fungsi untuk mengambil data
     public function cekAuthUser($username, $password)
     {
         // Query untuk mengambil data dari database
         $query = $this->db->get_where('tbl_user', array('username'=> $username, 'user_password'=> $password));
         return $query->result(); // Mengembalikan hasil query dalam bentuk array objek
     }
     
     
     function cekAuthLogin(){
         
        $page = $this->uri->segment(1);

        // print_array($this->session->userdata);
        // exit;
        if($page != 'auth'){
             
              $userEmail = $this->session->userdata('userEmail');
             if($userEmail ==''){
              redirect('auth/login_form');
            }
        }
      
       
    }


   }
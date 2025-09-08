<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Surat_masuk extends CI_Controller {

	public function __construct()
    {
        parent::__construct();
        $this->load->model('Auth_model');
     
    }

	public function index()
	{
		
		$data['last_no'] = $this->Master_model->get_last_no_surat();
        $data['jenis_surat'] = $this->Master_model->getMasterDataList('mst_jenis_surat');


        $data['surtug'] = $this->Master_model->getlistSuratMasuk();

		$this->load->view('surat_masuk/main', $data);
	}

   
    function create_session_jenis() {
        $jenis = $this->input->post('id_jenis');
        
        $this->session->set_userdata('jenis_surat', $jenis);
        //$this->session->set_userdata($this->input->post());
    }


    public function create()
	{
        $data['last_no'] = $this->Master_model->get_last_no_surat();
        $data['jenis_surat'] = $this->Master_model->getMasterDataList('mst_jenis_surat');
		$this->load->view('surat_masuk/create', $data);
	}


	function edit($id){
		$data['surat_masuk'] = $this->Master_model->get_detail_surat_masuk($id);
	
		$this->load->view('surat_masuk/edit', $data);
	}

    public function insert()
    {
		//print_array($this->input->post());

        $tgl = $this->input->post('tgl');
        $tgl_surat = $this->input->post('tgl_surat');
        $created_at = date('Y-m-d H:i:s');

        $jenis                = $this->input->post('jenis');
        $perihal              = $this->input->post('perihal');

        $deskripsi_permintaan = $this->input->post('deskripsi_permintaan');
        $deskripsi_surat      = $this->input->post('deskripsi_surat');

        if($jenis==2 || $jenis==3){
             //permintaan barang , laporan kerusakan
            $deskripsi_detail = $deskripsi_permintaan;
        }else{
            $deskripsi_detail = $deskripsi_surat;
        }

     
        $data = array(
            'no' => $this->input->post('no'),
            'tanggal' => format_db($tgl),
            'pengirim' => $this->input->post('pengirim'),
            'jenis' => $this->input->post('jenis'),
            'no_surat' => $this->input->post('no_surat'),
            'kategori_permintaan' => $this->input->post('kategori'),
            'deskripsi_detail' => $deskripsi_detail,
            'tanggal_surat' => format_db($tgl_surat),
			'perihal' =>  $perihal,
            'disposisi' =>  '-',
			'keterangan' => $this->input->post('keterangan'),
			'created_at' => $created_at,
		
        );


        $this->db->insert('ts_surat_masuk', $data);
	
		$this->session->set_flashdata('success', 'Data   Berhasil disimpan');
		redirect('surat_masuk');

    }
    function update_disposisi(){

        $id_surat = $this->input->post('id_surat');
        $disposisi = $this->input->post('disposisi');

        $tgl = date('Y-m-d');


        $this->db->where('id', $id_surat);
        $this->db->set('disposisi', $disposisi);
        $this->db->set('tgl_disposisi', $tgl);
        $this->db->update('ts_surat_masuk');

    

        $this->session->set_flashdata('success', '<div class="alert alert-success"> <strong>Berhasil !! </strong> Surat berhasil didisposisi</div>');
		redirect('surat_masuk/detail/'.$id_surat);
    }


	public function update($id_surat)
    {

        
        $tgl = $this->input->post('tgl');
        $tgl_surat = $this->input->post('tgl_surat');
        $jenis                = $this->input->post('jenis');
        $perihal              = $this->input->post('perihal');

        $deskripsi_permintaan = $this->input->post('deskripsi_permintaan');
        $deskripsi_surat      = $this->input->post('deskripsi_surat');

        if($jenis==2 || $jenis==3){
             //permintaan barang , laporan kerusakan
            $deskripsi_detail = $deskripsi_permintaan;
        }else{
            $deskripsi_detail = $deskripsi_surat;
        }



        $data = array(
            'no' => $this->input->post('no'),
            'tanggal' => format_db($tgl),
            'pengirim' => $this->input->post('pengirim'),
            'no_surat' => $this->input->post('no_surat'),
            'jenis' => $this->input->post('jenis'),
             'kategori_permintaan' => $this->input->post('kategori'),
             'deskripsi_detail' => $deskripsi_detail,
            'tanggal_surat' => format_db($tgl_surat),
			'perihal' =>  $perihal,
			'keterangan' => $this->input->post('keterangan')
		
        );

        $this->db->where('id', $id_surat);
        $this->db->update('ts_surat_masuk', $data);
       // print_array($data);
       $this->session->set_flashdata('success', 'Data   Berhasil disimpan');
		redirect('surat_masuk/detail/'.$id_surat);

    }


	public function detail($id)
	{
		$data['surat_masuk'] = $this->Master_model->get_detail_surat_masuk($id);
        $data['mst_dispo'] = $this->Master_model->getListPJ();
		
		$this->load->view('surat_masuk/detail', $data);
	}

    function upload_file($id){

        $dateNow = date('YmdHis');
      
        $file_name  = 'surat_masuk'.$dateNow;
 
        $namaFileDB      =  $file_name.'.pdf';

        $path = 'surat_masuk';
        $uploadFile = $this->Master_model->uploadFilePDF($path, $file_name, '5000');


        if ($uploadFile) {

          
            $this->session->set_flashdata('success', 'File berhasil diupload');
            $this->db->where('id', $id);
            $this->db->set('file_name', $namaFileDB);
            $this->db->update('ts_surat_masuk');
           
        } 

        redirect('surat_masuk/detail/'.$id );


    }

    function filter_surat()  {


        $this->session->set_userdata($this->input->post());
        redirect('surat_masuk');
        
    }
	

    function craete_session_disposisi($status){
         $this->session->set_userdata('status_surat', 2);
         redirect('surat_masuk');
    }


}

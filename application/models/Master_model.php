<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Master_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        // Load database library
     $this->load->database();
       // $this->cekAuthLogin();
    }

    public function getListPJ()
     {
         // Query untuk mengambil data dari database
         $query = $this->db->get('mst_penanggung_jawab');
         return $query->result(); // Mengembalikan hiasil query dalam bentuk array objek
     }

     function getLastID($table) {
        $this->db->order_by('id', 'DESC');
        $query = $this->db->get($table, 1,0);
        $row = $query->result();

        if(empty($row)){
           $last_id = 1;
        }else{
           $id = $row[0]->id;

           $last_id = $id+1;
        }

        return $last_id;
        
     }

     // Contoh fungsi untuk mengambil data
     public function get_data($table)
     {
         $this->db->order_by('id', 'DESC');
         $query = $this->db->get($table);
         return $query->result(); // Mengembalikan hasil query dalam bentuk array objek
     }

        public function get_data_by_id($table, $id)
        {
            $this->db->where('id', $id);
            $query = $this->db->get($table);
            return $query->result(); // Mengembalikan hasil query dalam bentuk array objek
        }
    


     public function getSuratKematian()
     {
         $this->db->order_by('created_at', 'DESC');
         $query = $this->db->get('ts_surat_kematian');
         return $query->result(); // Mengembalikan hasil query dalam bentuk array objek
     }

     public function getDetailSuratKematian($id)
     {
         $this->db->where('id', $id);
         $query = $this->db->get('ts_surat_kematian');
         return $query->result(); // Mengembalikan hasil query dalam bentuk array objek
     }
     

     function getTotalPegawaiByJabatan($jabatan=1){
        $this->db->where('id_jabatan', $jabatan);
        $query = $this->db->get('mst_pegawai');
        return $query->num_rows();
     }



     function getTotalPegawai($jns='PNS'){
        $this->db->where('jns_pegawai', $jns);
        $query = $this->db->get('mst_pegawai');
        return $query->num_rows();
     }

    // Contoh fungsi untuk mengambil data
    public function get_data_surtug()
    {
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get('ts_surat_tugas');
        return $query->result(); // Mengembalikan hasil query dalam bentuk array objek
    }

    public function get_surat_undangan()
    {
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get('ts_surat_undangan');
        return $query->result(); // Mengembalikan hasil query dalam bentuk array objek
    }

    public function get_kontrak_kerja()
    {
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get('ts_kontrak_kerja');
        return $query->result(); // Mengembalikan hasil query dalam bentuk array objek
    }
    
    public function get_detail_kontrak_kerja($id)
    {
        $this->db->where('id', $id);
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get('ts_kontrak_kerja');
        return $query->result(); // Mengembalikan hasil query dalam bentuk array objek
    }


    public function get_detail_surat_masuk($id)
    {
        $this->db->where('id', $id);
        $query = $this->db->get('ts_surat_masuk');
        return $query->result(); // Mengembalikan hasil query dalam bentuk array objek
    }
    public function get_data_detail_surtug($id)
    {
        $this->db->where('id', $id);
        $query = $this->db->get('ts_surat_tugas');
        return $query->result(); // Mengembalikan hasil query dalam bentuk array objek
    }

    public function get_detail_surat_undangan($id)
    {
        $this->db->where('id', $id);
        $query = $this->db->get('ts_surat_undangan');
        return $query->result(); // Mengembalikan hasil query dalam bentuk array objek
    }

    public function get_data_peserta($id)
    {
         $this->db->order_by('sort_by', 'ASC');
        $this->db->where('id_surtug', $id);
        $query = $this->db->get('ts_peserta_tugas');
        return $query->result(); // Mengembalikan hasil query dalam bentuk array objek
    }

     // Contoh fungsi untuk mengambil data
     public function get_surat_masuk()
     {
         $this->db->order_by('no', 'DESC');
         $query = $this->db->get('ts_surat_masuk');
         return $query->result(); // Mengembalikan hasil query dalam bentuk array objek
     }


     // Contoh fungsi untuk mengambil data
     public function get_surat_keluar()
     {
         $this->db->order_by('no', 'DESC');
         $query = $this->db->get('ts_surat_keluar');
         return $query->result(); // Mengembalikan hasil query dalam bentuk array objek
     }

     function getPP($id){
        $this->db->where('id_pegawai', $id);
        $query = $this->db->get('mst_pegawai');
        $row  = $query->result();

        $profile_pict = $row[0]->profile_pict;
        return $profile_pict;
     }

     


     function getNamaSuratKeluar($id){
        $this->db->where('id', $id);
        $query = $this->db->get('mst_jenis_surat');
        $row  = $query->result();

        $nama = $row[0]->nama;
        return $nama;
     }

     

     public function getlistSuratMasuk()
     {
        
        $jenis_surat  = $this->session->userdata('jenis_surat');
        $status_surat = $this->session->userdata('status_surat');
        $and = '';

        //print_array($this->session->userdata);
        if($jenis_surat != ''){

            if($status_surat==0){
                //semua
                $and = "WHERE jenis = '$jenis_surat'";
            }else if($status_surat==1){
                  //sudah-
                $and = "WHERE jenis = '$jenis_surat'  AND disposisi != '-'" ;
            }else{
                    //belum
                $and = "WHERE jenis = '$jenis_surat'  AND disposisi = '-'" ;
            }
        }else{

         
            if($status_surat==0){

            }else if($status_surat==1){
                  //sudah
                $and = " WHERE disposisi != '-'" ;
            }else{
                    //belum
                $and = " WHERE disposisi = '-'" ;
            }
            

        }

        

         $sql = "SELECT * FROM ts_surat_masuk  $and  ORDER BY no DESC";
         $query = $this->db->query($sql);
         return $query->result(); // Mengembalikan hasil query dalam bentuk array objek
     }




     public function get_last_no_surat($table='ts_surat_masuk')
     {
         $this->db->order_by('no', 'DESC');
         $query = $this->db->get($table, 1,0);
         $row = $query->result();

         if(empty($row)){
            $last_no = 1;
         }else{
            $no = $row[0]->no;

            $last_no = $no+1;
         }

         return $last_no; // Mengembalikan hasil query dalam bentuk array objek
     }


     function numSuratTugas(){
      
        $query = $this->db->get('ts_surat_tugas');
        $row = $query->num_rows();
        return $row;
     }
     
     function numSuratUndangan(){
      
        $query = $this->db->get('ts_surat_undangan');
        $row = $query->num_rows();
        return $row;
     }

     function getNumSuratPendingDispo(){
        $this->db->where('disposisi', '-');
        $query = $this->db->get('ts_surat_masuk');
        $row = $query->num_rows();
        return $row;
     }

     

    function insertSuratTugas($post_data){
        $this->db->insert('ts_surat_tugas', $post_data);
        $insert_id = $this->db->insert_id();
     
        return  $insert_id;
     }

     function insertSuratUndangan($post_data){
        $this->db->insert('ts_surat_undangan', $post_data);
        $insert_id = $this->db->insert_id();
     
        return  $insert_id;
     }

     

    // Contoh fungsi untuk menyimpan data
    public function insert_data_peserta($data)
    {
        // Insert data ke dalam tabel
        $this->db->insert('ts_peserta_tugas', $data);
        return $this->db->affected_rows(); // Mengembalikan jumlah baris yang terpengaruh
    }

    // Contoh fungsi untuk mengupdate data
    public function updateSuratTugas($id, $data)
    {
        // Update data di dalam tabel
        $this->db->where('id', $id);
        $this->db->update('ts_surat_tugas', $data);
        return $this->db->affected_rows(); // Mengembalikan jumlah baris yang terpengaruh
    }

    // Contoh fungsi untuk menghapus data
    public function delete_data($id)
    {
        // Hapus data dari tabel berdasarkan id
        $this->db->where('id', $id);
        $this->db->delete('nama_tabel');
        return $this->db->affected_rows(); // Mengembalikan jumlah baris yang terpengaruh
    }


    function deletePeserta($id_surtug){
        $this->db->where('id_surtug', $id_surtug);
        $this->db->delete('ts_peserta_tugas');
        return $this->db->affected_rows();
    }

    public function getDetPegawai($nip){
        $this->db->where('nip', $nip);
        $query = $this->db->get('mst_pegawai');
        return $query->result(); 
    }

    function getMstJenisSurat()  {
        $this->db->order_by('sort', 'ASC');
        $query = $this->db->get('mst_jenis_surat');
        $row = $query->result();
        return $row;
    }

    function getMasterDataList($table){
      //  $this->db->order_by('nama','asc'); 
        $query = $this->db->get($table);
        $row = $query->result();
        return $row;
    }
    

    function getNamaJabatan($id){
        $this->db->where('id', $id);
        $query = $this->db->get('mst_jabatan');
        $row = $query->result();
        $nama_jabatan = $row[0]->nama;
        return $nama_jabatan; 
    }

    public function getNamaPuskesmas($id){
        $this->db->where('id_puskesmas', $id);
        $query = $this->db->get('mst_puskesmas');
        $row = $query->result();
        $puskesmas = $row[0]->nama;
        return $puskesmas; 
    }


    function cekAuthLogin(){
        $userName = $this->session->userdata('userName');

        if($userName==''){
            redirect('auth/login_form');
        }
    }


    function getMenuKategori(){
        $this->db->group_by('MenuKategori');
        $this->db->order_by('MenuKategori', 'ASC');
        $this->db->select('MenuKategori');
        $query = $this->db->get('mst_menu');
        $row = $query->result();

        return $row; 
        
    }


    function insertSuratKeluar($no, $tgl, $id_surat, $jenis, $kode_surat, $perihal, $keterangan)  {
        
         
        $created_at = date('Y-m-d H:i:s');
        $data = array(
            'no' => $no,
            'tanggal' => format_db($tgl),
            'id_surat' => $id_surat,
            'jenis_surat' => $jenis,
            'kode_surat' => $kode_surat,
			'perihal' =>  $perihal,
			'keterangan' => $keterangan,
			'created_at' => $created_at,
		
        );


        $this->db->insert('ts_surat_keluar', $data);

        return true;
    }
    
   
    function getMenuByKategori($id_kategori){

        $this->db->order_by('MenuID', 'ASC');
        $query = $this->db->get_where('mst_menu', array('MenuKategori'=> $id_kategori, 'MenuLevel'=> 2));
        $row = $query->result();

        return $row; 
    }

    function uploadFilePDF($path, $file_name, $max_size){

	
		$config = array(
            'upload_path'   => './uploads/'.$path.'/',
            'allowed_types' => 'pdf',
            'overwrite'     => 1, 
            'max_size'     => $max_size,
            'file_name'    => $file_name         
        );

        $this->load->library('upload');
        $this->upload->initialize($config);

		if ($this->upload->do_upload('filedocs')) {
            $this->upload->data();
         
			return true;
        } else {
          
            $error = array('error' => $this->upload->display_errors());
			$err_msg = $error['error'];
			

			if($err_msg=='<p>The file you are attempting to upload is larger than the permitted size.</p>'){
				$error_message = 'Ukuran file terlalu besar! Ukuran yang diizinkan = 1 MB';
			}else if($err_msg=='<p>The filetype you are attempting to upload is not allowed.</p>'){
				$error_message = 'Format file tidak dizinkan! Hanya format file PDF yang diizinkan';
			}else if($err_msg=='<p>The uploaded file exceeds the maximum allowed size in your PHP configuration file.</p>'){
				$error_message = 'Ukuran file terlalu besar! Ukuran yang diizinkan = 1 MB';
			}else{
				$error_message = $err_msg;
			}

	
			echo $error_message;
			$this->session->set_flashdata('message', $error_message);
			$this->session->set_userdata($this->input->post());

			return false;
			
  
        }

	}


}

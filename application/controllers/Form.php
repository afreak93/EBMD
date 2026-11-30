<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Form extends CI_Controller {

	public function index()
	{

	}

	public function dd($m='')
	{

		$this->load->model($m);
		$limit  = ($this->input->get('limit')) ? $this->input->get('limit') : 30 ;
		$page   = ($this->input->get('page')) ? $this->input->get('page') : 1 ;
		$page	= $page - 1;
		if ($this->input->get('q')) {
			$this->db->like($this->$m->label, $this->input->get('q'));
		}
		$this->db->limit($limit,($page*$limit));
		$data_db =$this->{$m}->order_by('created_at', 'desc')->get_all();
		$res     =array();
		if ($data_db) {
			foreach ($data_db as $r) {
				$item=array();
				$item['id']    = $r->{$this->$m->primary_key};
				$item['title'] = $r->{$this->$m->label};
				$res[] = $item;
			}
		}
		$output["items"]=$res;
		$output["total_count"]=$this->{$m}->count_rows();
		$this->output->set_content_type('application/json')->set_output(json_encode($output));
	}
	public function ddHargaBarang($m='')
	{

		$this->load->model($m);
		$limit  = ($this->input->get('limit')) ? $this->input->get('limit') : 30 ;
		$page   = ($this->input->get('page')) ? $this->input->get('page') : 1 ;
		$page	= $page - 1;
		if ($this->input->get('q')) {
			$this->db->like($this->$m->label, $this->input->get('q'));
			$this->db->or_like($this->$m->nm_barang, $this->input->get('q'));
			
		}
		$this->db->limit($limit,($page*$limit));
		$data_db =$this->{$m}->order_by('created_at', 'desc')->get_all();
		$res     =array();
		if ($data_db) {
			foreach ($data_db as $r) {
				$item=array();
				$item['id']    = $r->{$this->$m->primary_key};
				$item['title'] = "[".$r->{$this->$m->label}."]"."-".$r->{$this->$m->nm_barang};
				$res[] = $item;
			}
		}
		$output["items"]=$res;
		$output["total_count"]=$this->{$m}->count_rows();
		$this->output->set_content_type('application/json')->set_output(json_encode($output));
	}

	public function ddKendaraan($m='')
	{

		$this->load->model($m);
		$limit  = ($this->input->get('limit')) ? $this->input->get('limit') : 30 ;
		$page   = ($this->input->get('page')) ? $this->input->get('page') : 1 ;
		$page	= $page - 1;
		if ($this->input->get('q')) {
			$this->db->like($this->$m->label, $this->input->get('q'));
			$this->db->or_like($this->$m->nomor_polisi, $this->input->get('q'));
			
		}
		$this->db->limit($limit,($page*$limit));
		$data_db =$this->{$m}->order_by('created_at', 'desc')->get_all();
		$res     =array();
		if ($data_db) {
			foreach ($data_db as $r) {
				$item=array();
				$item['id']    = $r->{$this->$m->primary_key};
				$item['title'] = $r->{$this->$m->nomor_polisi};
				$res[] = $item;
			}
		}
		$output["items"]=$res;
		$output["total_count"]=$this->{$m}->count_rows();
		$this->output->set_content_type('application/json')->set_output(json_encode($output));
	}



	// summernote

	//Upload image summernote
	function upload_img_summernote(){
        $this->load->helper('security');

		if(isset($_FILES["image"]["name"])){
			$config['upload_path'] = './uploads/summernote/';
			$config['allowed_types'] = 'jpg|jpeg|png|gif';
			$config['max_size']      = '3000';
			// $config['file_name']     = do_hash(date("Y/m/d h:i:sa"));

			$this->load->library('upload', $config);
	
			if(!file_exists($config['upload_path'])) {
				mkdir($config['upload_path'],0775,true);
			}
			
			// $this->upload->initialize($config);
			if(!$this->upload->do_upload('image')){
				$this->upload->display_errors();
				return FALSE;
			}else{
				$data = $this->upload->data();
				//Compress Image
				$config['image_library']='gd2';
				$config['source_image']='./uploads/summernote/'.$data['file_name'];
				$config['create_thumb']= FALSE;
				$config['maintain_ratio']= TRUE;	
				$config['quality']= '80%';
				$config['width']= 800;
				$config['height']= 800;
				$config['new_image']= './uploads/summernote/'.$data['file_name'];
				$this->load->library('image_lib', $config);
				$this->image_lib->resize();
				echo base_url().'uploads/summernote/'.$data['file_name'];
			}
		}
	}

	//Delete image summernote
	function delete_img_summernote(){
		$src = $this->input->post('src');
		$file_name = str_replace(base_url(), '', $src);
		if(unlink($file_name))
		{
			echo 'File Delete Successfully';
		}
	}


	 public function ddLokasi($lokasiId)
    {

        $limit  = ($this->input->get('limit')) ? $this->input->get('limit') : 30 ;
        $page   = ($this->input->get('page')) ? $this->input->get('page') : 1 ;
        $page   = $page - 1;
        $where =array();
        $start =  ($page*$limit);
        $length = $limit;
         $q = "SELECT * FROM master_lokasi";    
         if($lokasiId <> 1){
             $where[] = "id_master_lokasi = '".strtolower($lokasiId)."'";
         }
          
        if ($this->input->get('q')) {
            $where[] = "(LOWER(nama_lokasi) LIKE '%".strtolower($this->input->get('q'))."%') OR (LOWER(id_master_lokasi) LIKE '%".strtolower($this->input->get('q'))."%') ";
        }
        
        if ( count($where) > 0 ) 
        {
            $where = implode(' AND ', $where);
            $q .= " WHERE $where"; 
        }
            $q .= " ORDER BY id_master_lokasi";
            $q .= " LIMIT $start , $length ";
        $data_db = $this->db->query($q);

        $res     =array();
        if ($data_db) {
            foreach ($data_db->result() as $r) {
                $item=array();
                $item['id']    = $r->id_master_lokasi;
                $item['title'] = $r->nama_lokasi;
                $res[] = $item;
            }
        }
        $output["items"]=$res;
        $output["total_count"]=$data_db->num_rows();
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function ddPegawai($lokasiId)
    {

        $limit  = ($this->input->get('limit')) ? $this->input->get('limit') : 30 ;
        $page   = ($this->input->get('page')) ? $this->input->get('page') : 1 ;
        $page   = $page - 1;
        $where =array();
        $whereqt =array();
        $start =  ($page*$limit);
        $length = $limit;
         $q = "SELECT * FROM pegawai";    
         if($lokasiId <> 1){
             $where[] = "master_lokasi_id = '".strtolower($lokasiId)."'";
         }
          
        if ($this->input->get('q')) {
            $where[] = "(LOWER(nama_pegawai) LIKE '%".strtolower($this->input->get('q'))."%' OR LOWER(nip) LIKE '%".strtolower($this->input->get('q'))."%')   ";
        }
        
        if ( count($where) > 0 ) 
        {
            $where = implode(' AND ', $where);
            $q .= " WHERE $where"; 
        }
            $q .= " ORDER BY id_pegawai";
            $q .= " LIMIT $start , $length ";
        $data_db = $this->db->query($q);

        $qt = "SELECT * FROM pegawai";    
         if($lokasiId <> 1){
             $whereqt[] = "master_lokasi_id = '".strtolower($lokasiId)."'";
         }
          
        if ($this->input->get('q')) {
            $whereqt[] = "(LOWER(nama_pegawai) LIKE '%".strtolower($this->input->get('q'))."%' OR LOWER(nip) LIKE '%".strtolower($this->input->get('q'))."%')   ";
        }
        
        if ( count($whereqt) > 0 ) 
        {
            $where = implode(' AND ', $whereqt);
            $qt .= " WHERE $where"; 
        }
            $qt .= " ORDER BY id_pegawai";
        $ttl_data_db = $this->db->query($qt);

        $res     =array();
        if ($data_db) {
            foreach ($data_db->result() as $r) {
                $item=array();
                $item['id']    = $r->id_pegawai;
                $item['title'] = $r->nip.'- '.$r->nama_pegawai;
                $res[] = $item;
            }
        }
        $output["items"]=$res;
        $output["total_count"]=$ttl_data_db->num_rows();
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function ddLapKib()
    {

        $limit  = ($this->input->get('limit')) ? $this->input->get('limit') : 30 ;
        $page   = ($this->input->get('page')) ? $this->input->get('page') : 1 ;
        $page   = $page - 1;
        $where =array();
        $start =  ($page*$limit);
        $length = $limit;
         $q = "SELECT DISTINCT(tipe_data),CONCAT('Laporan Kib ',tipe_data) as tipe_laporan FROM `master_data_aset`";    
         
        if ($this->input->get('q')) {
            $where[] = "LOWER(tipe_data) LIKE '%".strtolower($this->input->get('q'))."%'";
        }
        
        if ( count($where) > 0 ) 
        {
            $where = implode(' AND ', $where);
            $q .= " WHERE $where"; 
        }
            $q .= " ORDER BY tipe_data";
            $q .= " LIMIT $start , $length ";
        $data_db = $this->db->query($q);

        $res     =array();
        if ($data_db) {
            foreach ($data_db->result() as $r) {
                $item=array();
                $item['id']    = $r->tipe_data;
                $item['title'] = $r->tipe_laporan;
                $res[] = $item;
            }
        }
        $output["items"]=$res;
        $output["total_count"]=$data_db->num_rows();
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

     public function ddRuangan($lokasiId)
    {

        $limit  = ($this->input->get('limit')) ? $this->input->get('limit') : 30 ;
        $page   = ($this->input->get('page')) ? $this->input->get('page') : 1 ;
        $page   = $page - 1;
        $where =array();
        $start =  ($page*$limit);
        $length = $limit;
         $q = "SELECT * FROM master_ruangan";    
         if($lokasiId <> 1){
             $where[] = "master_lokasi_id = '".strtolower($lokasiId)."'";
         }
          
        if ($this->input->get('q')) {
            $where[] = "(LOWER(nama_ruangan) LIKE '%".strtolower($this->input->get('q'))."%' OR LOWER(id_master_ruangan) LIKE '%".strtolower($this->input->get('q'))."%')   ";
        }
        
        if ( count($where) > 0 ) 
        {
            $where = implode(' AND ', $where);
            $q .= " WHERE $where"; 
        }
            $q .= " ORDER BY id_master_ruangan";
            $q .= " LIMIT $start , $length ";
        $data_db = $this->db->query($q);

        $res     =array();
        if ($data_db) {
            foreach ($data_db->result() as $r) {
                $item=array();
                $item['id']    = $r->id_master_ruangan;
                $item['title'] = $r->nama_ruangan;
                $res[] = $item;
            }
        }
        $output["items"]=$res;
        $output["total_count"]=$data_db->num_rows();
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }
    
      public function ddShbSubSubRincianObjek($kodeAsetId)
    {

        $limit  = ($this->input->get('limit')) ? $this->input->get('limit') : 30 ;
        $page   = ($this->input->get('page')) ? $this->input->get('page') : 1 ;
        $page   = $page - 1;
        $where =array();
        $whereqt =array();
        $start =  ($page*$limit);
        $length = $limit;
         $q = "SELECT * FROM shb_sub_sub_rincian_objek";    
             $where[] = "kd_shb_sub_sub_rincian_objek LIKE '".strtolower($kodeAsetId)."%'";
         
          
        if ($this->input->get('q')) {
            $where[] = "(LOWER(nama_shb_sub_sub_rincian_objek) LIKE '%".strtolower($this->input->get('q'))."%') OR (LOWER(kd_shb_sub_sub_rincian_objek) LIKE '%".strtolower($this->input->get('q'))."%') ";
        }
        
        if ( count($where) > 0 ) 
        {
            $where = implode(' AND ', $where);
            $q .= " WHERE $where"; 
        }
            $q .= " ORDER BY kd_shb_sub_sub_rincian_objek";


            $q .= " LIMIT $start , $length ";
        $data_db = $this->db->query($q);
         
         $qt = " SELECT * FROM shb_sub_sub_rincian_objek ";    
             $whereqt[] = "kd_shb_sub_sub_rincian_objek LIKE '".strtolower($kodeAsetId)."%'";
         
          
        if ($this->input->get('q')) {
            $whereqt[] = "(LOWER(nama_shb_sub_sub_rincian_objek) LIKE '%".strtolower($this->input->get('q'))."%') OR (LOWER(kd_shb_sub_sub_rincian_objek) LIKE '%".strtolower($this->input->get('q'))."%') ";
        }
        
        if ( count($whereqt) > 0 ) 
        {
            $where = implode(' AND ', $whereqt);
            $qt .= " WHERE $where"; 
        }
            $qt .= " ORDER BY kd_shb_sub_sub_rincian_objek";
        $ttl_data_db = $this->db->query($qt);


        $res     =array();
        if ($data_db) {
            foreach ($data_db->result() as $r) {
                $item=array();
                $item['id']    = $r->id_shb_sub_sub_rincian_objek;
                $item['title'] = $r->kd_shb_sub_sub_rincian_objek.' '.$r->nama_shb_sub_sub_rincian_objek;
                $res[] = $item;
            }
        }
        $output["items"]=$res;
        $output["total_count"]=$ttl_data_db->num_rows();
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }
    
          public function ddKeyAnggaranKegiatan($lokasiId)
    {

        $limit  = ($this->input->get('limit')) ? $this->input->get('limit') : 30 ;
        $page   = ($this->input->get('page')) ? $this->input->get('page') : 1 ;
        $page   = $page - 1;
        $where =array();
        $whereqt =array();
        $start =  ($page*$limit);
        $length = $limit;
         $q = "SELECT * FROM anggaran_kegiatan";    
           
             $where[] = "kd_subunit = '".strtolower($lokasiId)."'";
         
          
        if ($this->input->get('q')) {
            $where[] = "(LOWER(nama_rekening) LIKE '%".strtolower($this->input->get('q'))."%' OR LOWER(nama_sub_kegiatan) LIKE '%".strtolower($this->input->get('q'))."%') ";
        }
        
        if ( count($where) > 0 ) 
        {
            $where = implode(' AND ', $where);
            $q .= " WHERE $where"; 
        }
            $q .= " ORDER BY kd_sub_kegiatan,kd_rekening";


            $q .= " LIMIT $start , $length ";
        $data_db = $this->db->query($q);
         
         $qt = " SELECT * FROM anggaran_kegiatan ";    
           
                $whereqt[] = "kd_subunit = '".strtolower($lokasiId)."'";
            
         
          
        if ($this->input->get('q')) {
            $whereqt[] = "(LOWER(nama_rekening) LIKE '%".strtolower($this->input->get('q'))."%' OR LOWER(nama_sub_kegiatan) LIKE '%".strtolower($this->input->get('q'))."%') ";
        }
        
        if ( count($whereqt) > 0 ) 
        {
            $where = implode(' AND ', $whereqt);
            $qt .= " WHERE $where"; 
        }
            $qt .= " ORDER BY kd_sub_kegiatan,kd_rekening";
        $ttl_data_db = $this->db->query($qt);

       

        $res     =array();
        if ($data_db) {
            foreach ($data_db->result() as $r) {
                $item=array();
                $item['id']    = $r->kd_sub_kegiatan.'#'.$r->kd_rekening;
                $item['title'] = $r->kd_sub_kegiatan.' '.$r->nama_sub_kegiatan.' - '.$r->nama_rekening;
                $res[] = $item;
            }
        }
        $output["items"]=$res;
        $output["total_count"]=$ttl_data_db->num_rows();
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }



}

/* End of file Form.php */
/* Location: ./application/controllers/Form.php */

<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class Singkronisasi extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'Singkronisasi';
        $this->areaUrl = site_url('singkronisasi/');
        
        $this->load->model([
    
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        $data['get']       = $this->db->get('singkronisasi')->row();
        $data['action']    = $this->areaUrl.'store';
        $this->template('Singkronisasi/vList',$data);
    }
  

 
    public function store()
    {
        $this->cek_create();
            if ($d=$this->_sync())
            {
                $res['url']     = $this->areaUrl;
                $res['success'] = true;
                $res['message'] = 'Tambah data berhasil';
            }
        
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

    private function _sync()
    {
        $this->db->trans_start();
        $this->db->trans_strict();
        $data = array(
            'tgl_singkronisasi' => date('Y-m-d H:i:s'),
            'updated_by'        => $this->jwt->user_id
        );
        $this->db->empty_table('dw_kib_a');
        $this->db->query("insert into dw_kib_a select * from laporan_kib_a");
        $this->db->empty_table('dw_kib_b');
        $this->db->query("insert into dw_kib_b select * from laporan_kib_b");
        $this->db->empty_table('dw_kib_c');
        $this->db->query("insert into dw_kib_c select * from laporan_kib_c");
        $this->db->empty_table('dw_kib_d');
        $this->db->query("insert into dw_kib_d select * from laporan_kib_d");
        $this->db->empty_table('dw_kib_e');
        $this->db->query("insert into dw_kib_e select * from laporan_kib_e");

        $this->db->update('singkronisasi', $data);

        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE){
            return FALSE;
        }else{
            return TRUE;
        }
    }




 
 

}

/* End of file Pegawai.php */
/* Location: ./application/controllers/Pegawai.php */
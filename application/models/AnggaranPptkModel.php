<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class AnggaranPptkModel extends MY_Model
{
    public $table       = 'anggaran_pptk';
    public $view        = 'view_anggaran_sub_kegiatan';
    public $primary_key = 'id_anggaran_pptk';
    public $label       = 'nama_pptk';
    public $pegawai_id  = 'pegawai_id';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_anggaran_pptk'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
        $this->has_one['pegawai'] = array('pegawaiModel','id_pegawai','pegawai_id');
    }
    
    // get dataTable
    function getData() 
    {
        $order  = $this->input->post('order');
        $length = $this->input->post('length');
        $start  = $this->input->post('start');

        $result['draw'] = $this->input->post('draw');
        
        $dataOrder = array();
        $where     = array();

        $i = 0;
        $dataOrder[$i++] = $this->primary_key;
        $dataOrder[$i++] = 'pegawai_id';
        $dataOrder[$i++] = 'nama_pptk';
        $dataOrder[$i++] = 'nip';
        $dataOrder[$i++] = 'satker_id'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('pegawai_id')) )
        {
            $where[] = " pegawai_id = ". $this->input->post('pegawai_id');
        }
        if( !empty($this->input->post('nama_pptk')) )
        {
            $where[] = " LOWER(nama_pptk) LIKE '%".strtolower($this->input->post('nama_pptk'))."%'";
        }
        if( !empty($this->input->post('nip')) )
        {
            $where[] = " LOWER(nip) LIKE '%".strtolower($this->input->post('nip'))."%'";
        }
        if( !empty($this->input->post('satker_id')) )
        {
            $where[] = " LOWER(satker_id) LIKE '%".strtolower($this->input->post('satker_id'))."%'";
        }

        $q .= "
    		LEFT JOIN pegawai ON pegawai_id = id_pegawai ";

        if ( count($where) > 0 ) 
        {
            $where = implode(' AND ', $where);
            $q .= " WHERE $where"; 
        }

        $result['total_rows'] = $this->db->query($q)->num_rows();

        if ($order)
        {
            $q .= " ORDER BY ". $dataOrder[$order[0]['column']] ." ". $order[0]['dir'];
        }
        else
        {
            $q .= " ORDER BY created_at DESC ";
        }

        $q .= " LIMIT $start , $length ";

        $result['rows'] = $this->db->query($q)->result();

        return $result;
    }

     function getDataKegiatan($Id) 
    {
        $order  = $this->input->post('order');
        $length = $this->input->post('length');
        $start  = $this->input->post('start');

        $result['draw'] = $this->input->post('draw');
        
        $dataOrder = array();
        $where     = array();

        $i = 0;
        $dataOrder[$i++] = $this->primary_key;
        $dataOrder[$i++] = 'kd_sub_kegiatan';
        $dataOrder[$i++] = 'nama_pptk';
        $dataOrder[$i++] = 'nip';
        $dataOrder[$i++] = 'satker_id'; 

        $q = "SELECT * FROM $this->view ";

        $where[] = " LOWER(anggaran_pptk_id) LIKE '%".$Id."%'";
        
        if( !empty($this->input->post('pegawai_id')) )
        {
            $where[] = " pegawai_id = ". $this->input->post('pegawai_id');
        }
        if( !empty($this->input->post('nama_pptk')) )
        {
            $where[] = " LOWER(nama_pptk) LIKE '%".strtolower($this->input->post('nama_pptk'))."%'";
        }
        if( !empty($this->input->post('nip')) )
        {
            $where[] = " LOWER(nip) LIKE '%".strtolower($this->input->post('nip'))."%'";
        }
        if( !empty($this->input->post('satker_id')) )
        {
            $where[] = " LOWER(satker_id) LIKE '%".strtolower($this->input->post('satker_id'))."%'";
        }

      

        if ( count($where) > 0 ) 
        {
            $where = implode(' AND ', $where);
            $q .= " WHERE $where"; 
        }

        $result['total_rows'] = $this->db->query($q)->num_rows();

        if ($order)
        {
            $q .= " ORDER BY ". $dataOrder[$order[0]['column']] ." ". $order[0]['dir'];
        }
        else
        {
            $q .= " ORDER BY created_at DESC ";
        }

        $q .= " LIMIT $start , $length ";

        $result['rows'] = $this->db->query($q)->result();

        return $result;
    }


    public function getKegiatanByPptk($Id)
    {
        $pisah = explode("#",$Id);
        $satker_id = $pisah[0];
        $kd_kegiatan = $pisah[1];
        $kd_sub_kegiatan = $pisah[2];
        $row = $this->db->get_where($this->view,array('kd_subunit'=>$satker_id,'kd_kegiatan'=>$kd_kegiatan,'kd_sub_kegiatan'=>$kd_sub_kegiatan));
        return $this->cekRow($row);
    }

    public function delKegiatanByPptk($Id)
    {
        $this->db->trans_start();
        $this->db->trans_strict();
        $pisah = explode("#",$Id);
        $satker_id = $pisah[0];
        $kd_kegiatan = $pisah[1];
        $kd_sub_kegiatan = $pisah[2];
        $data = array(
            'anggaran_pptk_id'=> "0"
        );
        $where = array('kd_subunit'=>$satker_id,'kd_kegiatan'=>$kd_kegiatan,'kd_sub_kegiatan'=>$kd_sub_kegiatan);
        $this->db->where($where);
        $this->db->update('anggaran_kegiatan', $data);
        
        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE){
            return FALSE;
        }else{
            return TRUE;
        }
    }

    public function InKegiatanByPptk($Id,$pptk_id)
    {
        $this->db->trans_start();
        $this->db->trans_strict();
        $pisah = explode("#",$Id);
        $satker_id = $pisah[0];
        $kd_kegiatan = $pisah[1];
        $kd_sub_kegiatan = $pisah[2];
        $data = array(
            'anggaran_pptk_id'=> $pptk_id
        );
        $where = array('kd_subunit'=>$satker_id,'kd_kegiatan'=>$kd_kegiatan,'kd_sub_kegiatan'=>$kd_sub_kegiatan);
        $this->db->where($where);
        $this->db->update('anggaran_kegiatan', $data);
        
        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE){
            return FALSE;
        }else{
            return TRUE;
        }
    }

    public function getKegiatanKosong()
    {

        $satker_id = $this->jwt->wilayah_id;
        $row=$this->db->get_where($this->view,array('anggaran_pptk_id'=>"0","kd_subunit"=>$satker_id));
        return $this->cekRows($row);
    }

}

/* End of file AnggaranPptkModel.php */
/* Location: ./application/models/AnggaranPptkModel.php */
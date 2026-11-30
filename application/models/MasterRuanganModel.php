<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class MasterRuanganModel extends MY_Model
{
    public $table       = 'master_ruangan';
    public $primary_key = 'id_master_ruangan';
    public $label       = 'nama_ruangan';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_master_ruangan'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
        $this->has_one['masterLokasi'] = array('masterLokasiModel','id_master_lokasi','master_lokasi_id');
        $this->has_one['pegawai'] = array('pegawaiModel','id_pegawai','penanggung_jawab');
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
        $dataOrder[$i++] = 'nama_ruangan';
        $dataOrder[$i++] = 'keterangan';
        $dataOrder[$i++] = 'gambar_ruangan_img';
        $dataOrder[$i++] = 'master_lokasi_id'; 

        $q = "SELECT * FROM $this->table ";

         $lokasi = $this->jwt->wilayah_id;
            if($lokasi<>'1'){
                 $where[] = " master_ruangan.master_lokasi_id = ". $lokasi;
            }
        
        if( !empty($this->input->post('nama_ruangan')) )
        {
            $where[] = " LOWER(nama_ruangan) LIKE '%".strtolower($this->input->post('nama_ruangan'))."%'";
        }
        if( !empty($this->input->post('keterangan')) )
        {
            $where[] = " LOWER(keterangan) LIKE '%".strtolower($this->input->post('keterangan'))."%'";
        }
        if( !empty($this->input->post('gambar_img')) )
        {
            $where[] = " LOWER(gambar_ruangan_img) LIKE '%".strtolower($this->input->post('gambar_img'))."%'";
        }
        if( !empty($this->input->post('master_lokasi_id')) )
        {
            $where[] = " master_ruangan.master_lokasi_id = ". $this->input->post('master_lokasi_id');
        }

        $q .= "
    		LEFT JOIN master_lokasi ON master_lokasi_id = id_master_lokasi ";
        $q .= "
            LEFT JOIN pegawai ON penanggung_jawab = id_pegawai ";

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

      public function insert_data($data)
    {
        $this->db->insert('master_ruangan', $data);
        return $this->db->affected_rows();
    }


}

/* End of file MasterRuanganModel.php */
/* Location: ./application/models/MasterRuanganModel.php */
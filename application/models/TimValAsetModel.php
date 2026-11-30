<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class TimValAsetModel extends MY_Model
{
    public $table       = 'tim_val_aset';
    public $primary_key = 'id_tim_val_aset';
    public $label       = 'master_lokasi_id';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_tim_val_aset'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
        $this->has_one['masterLokasi'] = array('masterLokasiModel','id_master_lokasi','master_lokasi_id');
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
        $dataOrder[$i++] = 'tim_val_aset.master_lokasi_id';
        $dataOrder[$i++] = 'tim_val_aset.pegawai_id'; 

        $q = "SELECT * FROM $this->table ";

         $lokasi = $this->jwt->wilayah_id;
            if($lokasi<>'1'){
                 $where[] = " tim_val_aset.master_lokasi_id = ". $lokasi;
            }
        
        if( !empty($this->input->post('master_lokasi_id')) )
        {
            $where[] = " master_lokasi_id = ". $this->input->post('master_lokasi_id');
        }
        if( !empty($this->input->post('pegawai_id')) )
        {
            $where[] = " pegawai_id = ". $this->input->post('pegawai_id');
        }

        $q .= "
    		LEFT JOIN master_lokasi ON master_lokasi_id = id_master_lokasi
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

    public function getTim($lokasiId)
    {
        $this->db->select('pegawai.nip,pegawai.nama_pegawai,pegawai.jabatan');
        $this->db->from('tim_val_aset');
        $this->db->join('master_lokasi', 'master_lokasi.id_master_lokasi = tim_val_aset.master_lokasi_id', 'inner');
        $this->db->join('pegawai', 'pegawai.id_pegawai = tim_val_aset.pegawai_id', 'inner');
        if($lokasiId <> ''){
            $this->db->where('tim_val_aset.master_lokasi_id', $lokasiId);
        }
        $result=$this->db->get();
        return $this->cekRows($result);
    }

}

/* End of file TimValAsetModel.php */
/* Location: ./application/models/TimValAsetModel.php */
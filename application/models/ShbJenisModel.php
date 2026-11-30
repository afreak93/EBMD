<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ShbJenisModel extends MY_Model
{
    public $table       = 'shb_jenis';
    public $primary_key = 'id_shb_jenis';
    public $label       = 'kd_shb_jenis';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_shb_jenis'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
        $this->has_one['shbKelompok'] = array('shbKelompokModel','shb_akun_id','shb_kelompok_id');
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
        $dataOrder[$i++] = 'kd_shb_jenis';
        $dataOrder[$i++] = 'nama_shb_jenis';
        $dataOrder[$i++] = 'shb_kelompok_id'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('kd_shb_jenis')) )
        {
            $where[] = " LOWER(kd_shb_jenis) LIKE '%".strtolower($this->input->post('kd_shb_jenis'))."%'";
        }
        if( !empty($this->input->post('nama_shb_jenis')) )
        {
            $where[] = " LOWER(nama_shb_jenis) LIKE '%".strtolower($this->input->post('nama_shb_jenis'))."%'";
        }
        if( !empty($this->input->post('shb_kelompok_id')) )
        {
            $where[] = " shb_kelompok_id = ". $this->input->post('shb_kelompok_id');
        }

        $q .= "
    		LEFT JOIN shb_kelompok ON shb_kelompok_id = shb_akun_id ";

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

}

/* End of file ShbJenisModel.php */
/* Location: ./application/models/ShbJenisModel.php */
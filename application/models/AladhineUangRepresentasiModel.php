<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class AladhineUangRepresentasiModel extends MY_Model
{
    public $table       = 'aladhine_uang_representasi';
    public $primary_key = 'id_aladhine_uang_representasi';
    public $label       = 'nama_pejabat';
    public $uang_harian_luar_kota       = 'uang_harian_luar_kota';
    public $uang_harian_dalam_kota      = 'uang_harian_dalam_kota';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_aladhine_uang_representasi'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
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
        $dataOrder[$i++] = 'nama_pejabat';
        $dataOrder[$i++] = 'uang_harian_luar_kota';
        $dataOrder[$i++] = 'uang_harian_dalam_kota'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('nama_pejabat')) )
        {
            $where[] = " LOWER(nama_pejabat) LIKE '%".strtolower($this->input->post('nama_pejabat'))."%'";
        }
        if( !empty($this->input->post('uang_harian_luar_kota')) )
        {
            $where[] = " LOWER(uang_harian_luar_kota) LIKE '%".strtolower($this->input->post('uang_harian_luar_kota'))."%'";
        }
        if( !empty($this->input->post('uang_harian_dalam_kota')) )
        {
            $where[] = " LOWER(uang_harian_dalam_kota) LIKE '%".strtolower($this->input->post('uang_harian_dalam_kota'))."%'";
        }

        $q .= " ";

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

/* End of file AladhineUangRepresentasiModel.php */
/* Location: ./application/models/AladhineUangRepresentasiModel.php */
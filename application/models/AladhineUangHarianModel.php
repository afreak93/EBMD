<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class AladhineUangHarianModel extends MY_Model
{
    public $table       = 'aladhine_uang_harian';
    public $primary_key = 'id_aladhine_uang_harian';
    public $label       = 'wilayah';
    public $luar_kota_pns       = 'luar_kota_pns';
    public $luar_kota_non_pns   = 'luar_kota_non_pns';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_aladhine_uang_harian'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
        $this->has_one['aladhineKategoriUangHarian'] = array('aladhineKategoriUangHarianModel','id_aladhine_kategori_uang_harian','aladhine_kategori_uang_harian_id');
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
        $dataOrder[$i++] = 'wilayah';
        $dataOrder[$i++] = 'luar_kota_pns';
        $dataOrder[$i++] = 'luar_kota_non_pns';
        $dataOrder[$i++] = 'dalam_kota';
        $dataOrder[$i++] = 'diklat';
        $dataOrder[$i++] = 'aladhine_kategori_uang_harian_id'; 

        $q = "SELECT * FROM $this->table A";
        
        if( !empty($this->input->post('wilayah')) )
        {
            $where[] = " LOWER(wilayah) LIKE '%".strtolower($this->input->post('wilayah'))."%'";
        }
        if( !empty($this->input->post('luar_kota_pns')) )
        {
            $where[] = " LOWER(luar_kota_pns) LIKE '%".strtolower($this->input->post('luar_kota_pns'))."%'";
        }
        if( !empty($this->input->post('luar_kota_non_pns')) )
        {
            $where[] = " LOWER(luar_kota_non_pns) LIKE '%".strtolower($this->input->post('luar_kota_non_pns'))."%'";
        }
        if( !empty($this->input->post('dalam_kota')) )
        {
            $where[] = " LOWER(dalam_kota) LIKE '%".strtolower($this->input->post('dalam_kota'))."%'";
        }
        if( !empty($this->input->post('diklat')) )
        {
            $where[] = " LOWER(diklat) LIKE '%".strtolower($this->input->post('diklat'))."%'";
        }
        if( !empty($this->input->post('aladhine_kategori_uang_harian_id')) )
        {
            $where[] = " aladhine_kategori_uang_harian_id = ". $this->input->post('aladhine_kategori_uang_harian_id');
        }

        $q .= "
    		LEFT JOIN aladhine_kategori_uang_harian B ON A.aladhine_kategori_uang_harian_id = B.id_aladhine_kategori_uang_harian ";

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

/* End of file AladhineUangHarianModel.php */
/* Location: ./application/models/AladhineUangHarianModel.php */
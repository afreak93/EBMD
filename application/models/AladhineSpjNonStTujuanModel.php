<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class AladhineSpjNonStTujuanModel extends MY_Model
{
    public $table       = 'aladhine_spj_non_st_tujuan';
    public $primary_key = 'id_aladhine_spj_non_st_tujuan';
    public $label       = 'aladhine_spj_id';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_aladhine_spj_non_st_tujuan'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
        $this->has_one['aladhineSpj'] = array('aladhineSpjModel','id_aladhine_spj','aladhine_spj_id');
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
        $dataOrder[$i++] = 'aladhine_spj_id';
        $dataOrder[$i++] = 'master_rekanan_id';
        $dataOrder[$i++] = 'nama_penerima';
        $dataOrder[$i++] = 'npwp';
        $dataOrder[$i++] = 'nama_rek_bank';
        $dataOrder[$i++] = 'no_rek_bank'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('aladhine_spj_id')) )
        {
            $where[] = " aladhine_spj_id = ". $this->input->post('aladhine_spj_id');
        }
        if( !empty($this->input->post('master_rekanan_id')) )
        {
            $where[] = " LOWER(master_rekanan_id) LIKE '%".strtolower($this->input->post('master_rekanan_id'))."%'";
        }
        if( !empty($this->input->post('nama_penerima')) )
        {
            $where[] = " LOWER(nama_penerima) LIKE '%".strtolower($this->input->post('nama_penerima'))."%'";
        }
        if( !empty($this->input->post('npwp')) )
        {
            $where[] = " LOWER(npwp) LIKE '%".strtolower($this->input->post('npwp'))."%'";
        }
        if( !empty($this->input->post('nama_rek_bank')) )
        {
            $where[] = " LOWER(nama_rek_bank) LIKE '%".strtolower($this->input->post('nama_rek_bank'))."%'";
        }
        if( !empty($this->input->post('no_rek_bank')) )
        {
            $where[] = " LOWER(no_rek_bank) LIKE '%".strtolower($this->input->post('no_rek_bank'))."%'";
        }

        $q .= "
    		LEFT JOIN aladhine_spj ON aladhine_spj_id = id_aladhine_spj ";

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

/* End of file AladhineSpjNonStTujuanModel.php */
/* Location: ./application/models/AladhineSpjNonStTujuanModel.php */
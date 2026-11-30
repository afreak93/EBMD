<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class AladhineUangHarianSupirModel extends MY_Model
{
    public $table       = 'aladhine_uang_harian_supir';
    public $primary_key = 'id_aladhine_uang_harian_supir';
    public $label       = 'wilayah';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_aladhine_uang_harian_supir'); // ...Or you can set an array with the fields that cannot be filled by insert/update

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
        $dataOrder[$i++] = 'wilayah';
        $dataOrder[$i++] = 'uang_harian';
        $dataOrder[$i++] = 'uang_tambahan'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('wilayah')) )
        {
            $where[] = " LOWER(wilayah) LIKE '%".strtolower($this->input->post('wilayah'))."%'";
        }
        if( !empty($this->input->post('uang_harian')) )
        {
            $where[] = " LOWER(uang_harian) LIKE '%".strtolower($this->input->post('uang_harian'))."%'";
        }
        if( !empty($this->input->post('uang_tambahan')) )
        {
            $where[] = " LOWER(uang_tambahan) LIKE '%".strtolower($this->input->post('uang_tambahan'))."%'";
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

/* End of file AladhineUangHarianSupirModel.php */
/* Location: ./application/models/AladhineUangHarianSupirModel.php */
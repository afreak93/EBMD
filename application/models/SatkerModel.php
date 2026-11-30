<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class SatkerModel extends MY_Model
{
    public $table       = 'satker';
    public $primary_key = 'id_satker';
    public $label       = 'kode_sipd';
    public $nama_satker = 'nama_satker';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_satker'); // ...Or you can set an array with the fields that cannot be filled by insert/update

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
        $dataOrder[$i++] = 'kode_sipd';
        $dataOrder[$i++] = 'nama_satker';
        $dataOrder[$i++] = 'is_satker_pemkab'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('kode_sipd')) )
        {
            $where[] = " LOWER(kode_sipd) LIKE '%".strtolower($this->input->post('kode_sipd'))."%'";
        }
        if( !empty($this->input->post('nama_satker')) )
        {
            $where[] = " LOWER(nama_satker) LIKE '%".strtolower($this->input->post('nama_satker'))."%'";
        }
        if( !empty($this->input->post('is_satker_pemkab')) )
        {
            $where[] = " LOWER(is_satker_pemkab) LIKE '%".strtolower($this->input->post('is_satker_pemkab'))."%'";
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

/* End of file SatkerModel.php */
/* Location: ./application/models/SatkerModel.php */
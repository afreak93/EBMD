<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class MasterBarangModel extends MY_Model
{
    public $table       = 'master_barang';
    public $primary_key = 'id_master_barang';
    public $label       = 'kd_sku';
    public $nm_barang   = 'nm_barang';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_master_barang'); // ...Or you can set an array with the fields that cannot be filled by insert/update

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
        $dataOrder[$i++] = 'kd_sku';
        $dataOrder[$i++] = 'nm_barang';
        $dataOrder[$i++] = 'keterangan'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('kd_sku')) )
        {
            $where[] = " LOWER(kd_sku) LIKE '%".strtolower($this->input->post('kd_sku'))."%'";
        }
        if( !empty($this->input->post('nm_barang')) )
        {
            $where[] = " LOWER(nm_barang) LIKE '%".strtolower($this->input->post('nm_barang'))."%'";
        }
        if( !empty($this->input->post('keterangan')) )
        {
            $where[] = " LOWER(keterangan) LIKE '%".strtolower($this->input->post('keterangan'))."%'";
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

/* End of file MasterBarangModel.php */
/* Location: ./application/models/MasterBarangModel.php */
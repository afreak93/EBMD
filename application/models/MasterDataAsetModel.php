<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class MasterDataAsetModel extends MY_Model
{
    public $table       = 'master_data_aset';
    public $primary_key = 'id_master_data_aset';
    public $label       = 'nama_data_aset';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_master_data_aset'); // ...Or you can set an array with the fields that cannot be filled by insert/update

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
        $dataOrder[$i++] = 'kode_data';
        $dataOrder[$i++] = 'nama_data_aset';
        $dataOrder[$i++] = 'tipe_data';
        $dataOrder[$i++] = 'keterangan'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('kode_data')) )
        {
            $where[] = " LOWER(kode_data) LIKE '%".strtolower($this->input->post('kode_data'))."%'";
        }
        if( !empty($this->input->post('nama_data_aset')) )
        {
            $where[] = " LOWER(nama_data_aset) LIKE '%".strtolower($this->input->post('nama_data_aset'))."%'";
        }
        if( !empty($this->input->post('tipe_data')) )
        {
            $where[] = " LOWER(tipe_data) LIKE '%".strtolower($this->input->post('tipe_data'))."%'";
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

/* End of file MasterDataAsetModel.php */
/* Location: ./application/models/MasterDataAsetModel.php */
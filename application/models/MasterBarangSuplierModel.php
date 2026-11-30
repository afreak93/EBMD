<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class MasterBarangSuplierModel extends MY_Model
{
    public $table       = 'master_barang_suplier';
    public $primary_key = 'id_master_barang_suplier';
    public $label       = 'id_master_barang_suplier';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_master_barang_suplier'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
        $this->has_one['masterBarang'] = array('masterBarangModel','id_master_barang','master_barang_id');
        $this->has_one['masterSuplier'] = array('masterSuplierModel','id_master_suplier','master_suplier_id');
    }
    
    // get dataTable
    function getData($id='') 
    {
        $order  = $this->input->post('order');
        $length = $this->input->post('length');
        $start  = $this->input->post('start');

        $result['draw'] = $this->input->post('draw');
        
        $dataOrder = array();
        $where     = array();

        $i = 0;
        $dataOrder[$i++] = $this->primary_key;
        $dataOrder[$i++] = 'master_barang_id';
        $dataOrder[$i++] = 'master_suplier_id';
        $dataOrder[$i++] = 'harga'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('master_barang_id')) )
        {
            $where[] = " master_barang_id = ". $this->input->post('master_barang_id');
        }
        if( !empty($this->input->post('master_suplier_id')) )
        {
            $where[] = " master_suplier_id = ". $this->input->post('master_suplier_id');
        }
        if( !empty($this->input->post('harga')) )
        {
            $where[] = " LOWER(harga) LIKE '%".strtolower($this->input->post('harga'))."%'";
        }
        if( !empty($id))
        {
            $where[] = " master_suplier_id = '$id'";
        }

        $q .= "
    		LEFT JOIN master_barang ON master_barang_id = id_master_barang
    		LEFT JOIN master_suplier ON master_suplier_id = id_master_suplier ";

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

/* End of file MasterBarangSuplierModel.php */
/* Location: ./application/models/MasterBarangSuplierModel.php */
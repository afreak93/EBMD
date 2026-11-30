<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class MasterHargaSatuanModel extends MY_Model
{
    public $table       = 'master_harga_satuan';
    public $primary_key = 'id_master_harga_satuan';
    public $label       = 'id_master_harga_satuan';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_master_harga_satuan'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
        $this->has_one['masterBarang'] = array('masterBarangModel','id_master_barang','master_barang_id');
        $this->has_one['satuan'] = array('satuanModel','id_satuan','satuan_id');
        $this->has_one['masterGroupHarga'] = array('masterGroupHargaModel','id_master_group_harga','master_group_id');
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
        $dataOrder[$i++] = 'master_barang_id';
        $dataOrder[$i++] = 'satuan_id';
        $dataOrder[$i++] = 'master_group_id';
        $dataOrder[$i++] = 'harga'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('master_barang_id')) )
        {
            $where[] = " master_barang_id = ". $this->input->post('master_barang_id');
        }
        if( !empty($this->input->post('satuan_id')) )
        {
            $where[] = " satuan_id = ". $this->input->post('satuan_id');
        }
        if( !empty($this->input->post('master_group_id')) )
        {
            $where[] = " master_group_id = ". $this->input->post('master_group_id');
        }
        if( !empty($this->input->post('harga')) )
        {
            $where[] = " LOWER(harga) LIKE '%".strtolower($this->input->post('harga'))."%'";
        }

        $q .= "
    		LEFT JOIN master_barang ON master_barang_id = id_master_barang
    		LEFT JOIN satuan ON satuan_id = id_satuan
    		LEFT JOIN master_group_harga ON master_group_id = id_master_group_harga ";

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

    public function cekHargaBarang($barangId,$satuanId,$groupId)
    {
        $where=array('master_barang_id' => $barangId ,'satuan_id' => $satuanId,'master_group_id' => $groupId);
        $this->db->where($where);
        $q=$this->db->get('master_harga_satuan');
        return $this->cekRow($q);
    }
}

/* End of file MasterHargaSatuanModel.php */
/* Location: ./application/models/MasterHargaSatuanModel.php */
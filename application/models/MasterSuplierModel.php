<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class MasterSuplierModel extends MY_Model
{
    public $table       = 'master_suplier';
    public $primary_key = 'id_master_suplier';
    public $label       = 'nm_suplier';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_master_suplier'); // ...Or you can set an array with the fields that cannot be filled by insert/update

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
        $dataOrder[$i++] = 'nm_suplier';
        $dataOrder[$i++] = 'alamat';
        $dataOrder[$i++] = 'telepon'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('nm_suplier')) )
        {
            $where[] = " LOWER(nm_suplier) LIKE '%".strtolower($this->input->post('nm_suplier'))."%'";
        }
        if( !empty($this->input->post('alamat')) )
        {
            $where[] = " LOWER(alamat) LIKE '%".strtolower($this->input->post('alamat'))."%'";
        }
        if( !empty($this->input->post('telepon')) )
        {
            $where[] = " LOWER(telepon) LIKE '%".strtolower($this->input->post('telepon'))."%'";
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

    public function getBarangSuplier($id)
    {
        $barangId[]='';
        $brgSP = $this->db->get_where('master_barang_suplier',array('master_suplier_id'=>$id))->result();
        foreach ($brgSP as $k) {
            $barangId[]="'$k->master_barang_id'";
        }
        $id_barang  = implode(',',$barangId);
        $where     = array();
        $q = "SELECT * from master_barang";
        if( $brgSP ){
            $where[] = "id_master_barang not in ($id_barang)";
        }
         if ( count($where) > 0 ) 
        {
            $where = implode(' AND ', $where);
            $q .= " WHERE $where"; 
        }
            $result = $this->db->query($q);
            return $this->cekRows($result);
    }

}

/* End of file MasterSuplierModel.php */
/* Location: ./application/models/MasterSuplierModel.php */
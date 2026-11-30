<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class TransaksiTypeDetailModel extends MY_Model
{
    public $table       = 'transaksi_type_detail';
    public $primary_key = 'id_transaksi_type_detail';
    public $label       = 'transasksi_id';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_transaksi_type_detail'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
        $this->has_one['transaksi'] = array('transaksiModel','id_transaksi','transasksi_id');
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
        $dataOrder[$i++] = 'transasksi_id';
        $dataOrder[$i++] = 'objek_transaksi'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('transasksi_id')) )
        {
            $where[] = " transasksi_id = ". $this->input->post('transasksi_id');
        }
        if( !empty($this->input->post('objek_transaksi')) )
        {
            $where[] = " LOWER(objek_transaksi) LIKE '%".strtolower($this->input->post('objek_transaksi'))."%'";
        }

        $q .= "
    		LEFT JOIN transaksi ON transasksi_id = id_transaksi ";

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

        public function masterHapus($id)
    {
        $user_id    = $this->jwt->user_id;
        $time       = "'".date('Y-m-d H:i:s')."'";
        $q = " INSERT INTO master_hapus_transaksi_type_detail  SELECT 
        '' as id_transaksi_type_detail,
        transaksi_id,
        objek_transaksi,
        $time as created_at,
        $user_id as created_by,
        '' as updated_at,
        '' as updated_by
        from $this->table where transaksi_id = '$id' ";
        $query = $this->db->query($q);
        return $this->db->affected_rows();
    }

}

/* End of file TransaksiTypeDetailModel.php */
/* Location: ./application/models/TransaksiTypeDetailModel.php */
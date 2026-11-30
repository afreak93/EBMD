<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class TransaksiPengembalianModel extends MY_Model
{
    public $table       = 'transaksi_pengembalian';
    public $primary_key = 'id_transaksi_pengembalian';
    public $label       = 'transaksi_id';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_transaksi_pengembalian'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
        $this->has_one['transaksi'] = array('transaksiModel','id_transaksi','transaksi_id');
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
        $dataOrder[$i++] = 'transaksi_id';
        $dataOrder[$i++] = 'ref_transaksi_id';
        $dataOrder[$i++] = 'keterangan'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('transaksi_id')) )
        {
            $where[] = " transaksi_id = ". $this->input->post('transaksi_id');
        }
        if( !empty($this->input->post('ref_transaksi_id')) )
        {
            $where[] = " LOWER(ref_transaksi_id) LIKE '%".strtolower($this->input->post('ref_transaksi_id'))."%'";
        }
        if( !empty($this->input->post('keterangan')) )
        {
            $where[] = " LOWER(keterangan) LIKE '%".strtolower($this->input->post('keterangan'))."%'";
        }

        $q .= "
    		LEFT JOIN transaksi ON transaksi_id = id_transaksi ";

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

/* End of file TransaksiPengembalianModel.php */
/* Location: ./application/models/TransaksiPengembalianModel.php */
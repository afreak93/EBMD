<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class BebanModel extends MY_Model
{
    public $table       = 'beban';
    public $primary_key = 'id_beban';
    public $label       = 'id_trx';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_beban'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
    }
    
    // get dataTable
    function getData($param,$trxId) 
    {
        $user_id = $this->jwt->user_id;
        $order  = $this->input->post('order');
        $length = $this->input->post('length');
        $start  = $this->input->post('start');

        $result['draw'] = $this->input->post('draw');
        
        $dataOrder = array();
        $where     = array();

        $i = 0;
        $dataOrder[$i++] = $this->primary_key;
        $dataOrder[$i++] = 'tgl_transaksi';
        $dataOrder[$i++] = 'id_trx';
        $dataOrder[$i++] = 'type_beban';
        $dataOrder[$i++] = 'tgl_transaksi';
        $dataOrder[$i++] = 'jumlah'; 

        $q = "SELECT * FROM $this->table ";
        if($this->jwt->group_id != 1){
            $where[] = " created_by = '$user_id' ";
        }
        
        if( !empty($this->input->post('keterangan')) )
        {
            $where[] = " LOWER(keterangan) LIKE '%".strtolower($this->input->post('keterangan'))."%'";
        }
        if( !empty($this->input->post('id_trx')) )
        {
            $where[] = " LOWER(id_trx) LIKE '%".strtolower($this->input->post('id_trx'))."%'";
        }
        if( !empty($this->input->post('type_beban')) )
        {
            $where[] = " LOWER(type_beban) LIKE '%".strtolower($this->input->post('type_beban'))."%'";
        }
        if( !empty($this->input->post('tgl_transaksi_start')) )
        {
            $where[] = " tgl_transaksi >= '". $this->input->post('tgl_transaksi_start') . "'";
        }
        if( !empty($this->input->post('tgl_transaksi_end')) )
        {
            $where[] = " tgl_transaksi <= '". $this->input->post('tgl_transaksi_end') . "'";
        }
        if( !empty($this->input->post('jumlah')) )
        {
            $where[] = " LOWER(jumlah) LIKE '%".strtolower($this->input->post('jumlah'))."%'";
        }

        $where[] = " LOWER(type_beban) LIKE '%".$param."%'";
        if($param=='BebanPembelian'){
            $where[] = " LOWER(id_trx) LIKE '%".$trxId."%'";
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
            $q .= " ORDER BY tgl_transaksi DESC ";
        }

        $q .= " LIMIT $start , $length ";

        $result['rows'] = $this->db->query($q)->result();

        return $result;
    }

     public function insert_data($data)
    {
        $this->db->insert('beban', $data);
        return $this->db->affected_rows();
    }
    

}

/* End of file BebanModel.php */
/* Location: ./application/models/BebanModel.php */
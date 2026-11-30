<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ValidasiAsetRuangModel extends MY_Model
{
    public $table       = 'validasi_aset_ruang';
    public $primary_key = 'id_validasi_aset_ruang';
    public $label       = 'master_ruangan_id';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_validasi_aset_ruang'); // ...Or you can set an array with the fields that cannot be filled by insert/update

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
        $dataOrder[$i++] = 'tanggal_validasi';
        $dataOrder[$i++] = 'master_ruangan_id';
        $dataOrder[$i++] = 'petugas_id';
        $dataOrder[$i++] = 'status_validasi'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('tanggal_validasi_start')) )
        {
            $where[] = " tanggal_validasi >= '". $this->input->post('tanggal_validasi_start') . "'";
        }
        if( !empty($this->input->post('tanggal_validasi_end')) )
        {
            $where[] = " tanggal_validasi <= '". $this->input->post('tanggal_validasi_end') . "'";
        }
        if( !empty($this->input->post('master_ruangan_id')) )
        {
            $where[] = " LOWER(master_ruangan_id) LIKE '%".strtolower($this->input->post('master_ruangan_id'))."%'";
        }
        if( !empty($this->input->post('petugas_id')) )
        {
            $where[] = " LOWER(petugas_id) LIKE '%".strtolower($this->input->post('petugas_id'))."%'";
        }
        if( !empty($this->input->post('status_validasi')) )
        {
            $where[] = " LOWER(status_validasi) LIKE '%".strtolower($this->input->post('status_validasi'))."%'";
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

/* End of file ValidasiAsetRuangModel.php */
/* Location: ./application/models/ValidasiAsetRuangModel.php */
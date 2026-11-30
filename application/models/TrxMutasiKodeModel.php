<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class TrxMutasiKodeModel extends MY_Model
{
    public $table       = 'trx_mutasi_kode';
    public $primary_key = 'id_trx_mutasi_kode';
    public $label       = 'trx_id_lama';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_trx_mutasi_kode'); // ...Or you can set an array with the fields that cannot be filled by insert/update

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
        $dataOrder[$i++] = 'tgl_transaksi';
        $dataOrder[$i++] = 'trx_id_lama';
        $dataOrder[$i++] = 'trx_id_baru';
        $dataOrder[$i++] = 'nama_barang';
        $dataOrder[$i++] = 'trx_tabel_lama';
        $dataOrder[$i++] = 'trx_tabel_baru'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('tgl_transaksi_start')) )
        {
            $where[] = " tgl_transaksi >= '". $this->input->post('tgl_transaksi_start') . "'";
        }
        if( !empty($this->input->post('tgl_transaksi_end')) )
        {
            $where[] = " tgl_transaksi <= '". $this->input->post('tgl_transaksi_end') . "'";
        }
        if( !empty($this->input->post('trx_id_lama')) )
        {
            $where[] = " LOWER(trx_id_lama) LIKE '%".strtolower($this->input->post('trx_id_lama'))."%'";
        }
        if( !empty($this->input->post('trx_id_baru')) )
        {
            $where[] = " LOWER(trx_id_baru) LIKE '%".strtolower($this->input->post('trx_id_baru'))."%'";
        }
        if( !empty($this->input->post('nama_barang')) )
        {
            $where[] = " LOWER(nama_barang) LIKE '%".strtolower($this->input->post('nama_barang'))."%'";
        }
        if( !empty($this->input->post('trx_tabel_lama')) )
        {
            $where[] = " LOWER(trx_tabel_lama) LIKE '%".strtolower($this->input->post('trx_tabel_lama'))."%'";
        }
        if( !empty($this->input->post('trx_tabel_baru')) )
        {
            $where[] = " LOWER(trx_tabel_baru) LIKE '%".strtolower($this->input->post('trx_tabel_baru'))."%'";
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

/* End of file TrxMutasiKodeModel.php */
/* Location: ./application/models/TrxMutasiKodeModel.php */
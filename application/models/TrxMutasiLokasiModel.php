<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class TrxMutasiLokasiModel extends MY_Model
{
    public $table       = 'trx_mutasi_lokasi';
    public $primary_key = 'id_trx_mutasi_lokasi';
    public $label       = 'nomor_mutasi';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_trx_mutasi_lokasi'); // ...Or you can set an array with the fields that cannot be filled by insert/update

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
        $dataOrder[$i++] = 'nomor_mutasi';
        $dataOrder[$i++] = 'trx_tabel';
        $dataOrder[$i++] = 'kode_lokasi_lama';
        $dataOrder[$i++] = 'kode_lokasi_baru';
        $dataOrder[$i++] = 'status';


        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('tgl_transaksi')) )
        {
            $where[] = " tgl_transaksi >= '". $this->input->post('tgl_transaksi') . "'";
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
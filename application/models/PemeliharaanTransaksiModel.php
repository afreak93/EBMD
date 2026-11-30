<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class PemeliharaanTransaksiModel extends MY_Model
{
    public $table       = 'pemeliharaan_transaksi';
    public $primary_key = 'id_pemeliharaan_transaksi';
    public $label       = 'pemeliharaan_pengajuan_id';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_pemeliharaan_transaksi'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
        $this->has_one['pemeliharaanPengajuan'] = array('pemeliharaanPengajuanModel','id_pemeliharaan_pengajuan','pemeliharaan_pengajuan_id');
        $this->has_one['dataAlatAngkutan'] = array('dataAlatAngkutanModel','id_data_alat_angkutan','transaksi_kendaraan_id');
        $this->has_one['pemeliharaanJenis'] = array('pemeliharaanJenisModel','id_pemeliharaan_jenis','transaksi_pemeliharaan_jenis_id');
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
        $dataOrder[$i++] = 'pemeliharaan_pengajuan_id';
        $dataOrder[$i++] = 'transaksi_kendaraan_id';
        $dataOrder[$i++] = 'transaksi_pemeliharaan_jenis_id';
       
        $dataOrder[$i++] = 'uraian';
        $dataOrder[$i++] = 'jumlah';
        $dataOrder[$i++] = 'no_polisi';
        $dataOrder[$i++] = 'bukti_transaksi_img'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('pemeliharaan_pengajuan_id')) )
        {
            $where[] = " pemeliharaan_pengajuan_id = ". $this->input->post('pemeliharaan_pengajuan_id');
        }
        if( !empty($this->input->post('transaksi_kendaraan_id')) )
        {
            $where[] = " transaksi_kendaraan_id = ". $this->input->post('transaksi_kendaraan_id');
        }
        if( !empty($this->input->post('transaksi_pemeliharaan_jenis_id')) )
        {
            $where[] = " transaksi_pemeliharaan_jenis_id = ". $this->input->post('transaksi_pemeliharaan_jenis_id');
        }
        if( !empty($this->input->post('tgl_transaksi_start')) )
        {
            $where[] = " tgl_transaksi >= '". $this->input->post('tgl_transaksi_start') . "'";
        }
        if( !empty($this->input->post('tgl_transaksi_end')) )
        {
            $where[] = " tgl_transaksi <= '". $this->input->post('tgl_transaksi_end') . "'";
        }
        if( !empty($this->input->post('uraian')) )
        {
            $where[] = " LOWER(uraian) LIKE '%".strtolower($this->input->post('uraian'))."%'";
        }
        if( !empty($this->input->post('jumlah')) )
        {
            $where[] = " LOWER(jumlah) LIKE '%".strtolower($this->input->post('jumlah'))."%'";
        }
        if( !empty($this->input->post('no_polisi')) )
        {
            $where[] = " LOWER(no_polisi) LIKE '%".strtolower($this->input->post('no_polisi'))."%'";
        }
        if( !empty($this->input->post('bukti_transaksi_img')) )
        {
            $where[] = " LOWER(bukti_transaksi_img) LIKE '%".strtolower($this->input->post('bukti_transaksi_img'))."%'";
        }

        $q .= "
    		LEFT JOIN pemeliharaan_pengajuan ON pemeliharaan_pengajuan_id = id_pemeliharaan_pengajuan
    		LEFT JOIN data_alat_angkutan ON transaksi_kendaraan_id = id_data_alat_angkutan
    		LEFT JOIN pemeliharaan_jenis ON transaksi_pemeliharaan_jenis_id = id_pemeliharaan_jenis ";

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

    
    public function insert_data($data)
    {
        $this->db->insert('pemeliharaan_transaksi', $data);
        return $this->db->affected_rows();
    }


}

/* End of file PemeliharaanTransaksiModel.php */
/* Location: ./application/models/PemeliharaanTransaksiModel.php */
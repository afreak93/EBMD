<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class MasterPelangganModel extends MY_Model
{
    public $table       = 'master_pelanggan';
    public $primary_key = 'id_master_pelanggan';
    public $label       = 'nama';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_master_pelanggan'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
        $this->has_one['masterGroupHarga'] = array('masterGroupHargaModel','id_master_group_harga','master_group_harga_id');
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
        $dataOrder[$i++] = 'nik';
        $dataOrder[$i++] = 'nama';
        $dataOrder[$i++] = 'alamat';
        $dataOrder[$i++] = 'telepon';
        $dataOrder[$i++] = 'master_group_harga_id'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('nik')) )
        {
            $where[] = " LOWER(nik) LIKE '%".strtolower($this->input->post('nik'))."%'";
        }
        if( !empty($this->input->post('nama')) )
        {
            $where[] = " LOWER(nama) LIKE '%".strtolower($this->input->post('nama'))."%'";
        }
        if( !empty($this->input->post('alamat')) )
        {
            $where[] = " LOWER(alamat) LIKE '%".strtolower($this->input->post('alamat'))."%'";
        }
        if( !empty($this->input->post('telepon')) )
        {
            $where[] = " LOWER(telepon) LIKE '%".strtolower($this->input->post('telepon'))."%'";
        }
        if( !empty($this->input->post('master_group_harga_id')) )
        {
            $where[] = " master_group_harga_id = ". $this->input->post('master_group_harga_id');
        }

        $q .= "
    		LEFT JOIN master_group_harga ON master_group_harga_id = id_master_group_harga ";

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

    public function getGroupPelanggan()
    {
        $q=$this->db->get_where('master_pelanggan',array('utama'=>'selected'));
        return $this->cekRow($q);
    }

    public function getPelangganbyTransaksi($transaksiId)
    {
        $this->db->select('nama,alamat,telepon');
        $this->db->from('master_pelanggan');
        $this->db->join('transaksi_type_detail', 'transaksi_type_detail.objek_transaksi = master_pelanggan.id_master_pelanggan', 'inner');
        $this->db->where('transaksi_type_detail.transaksi_id', $transaksiId);
        $q= $this->db->get();
        return $this->cekRow($q);
    }

}

/* End of file MasterPelangganModel.php */
/* Location: ./application/models/MasterPelangganModel.php */
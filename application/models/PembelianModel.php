<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class PembelianModel extends MY_Model
{
    public $table       = 'v_pembelian';
    public $primary_key = '';
    public $label       = 'id_transaksi';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array(''); // ...Or you can set an array with the fields that cannot be filled by insert/update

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
        $dataOrder[$i++] = 'id_transaksi';
        $dataOrder[$i++] = 'no_transaksi';
        $dataOrder[$i++] = 'tgl_transaksi';
        $dataOrder[$i++] = 'total';
        $dataOrder[$i++] = 'nm_suplier';
        $dataOrder[$i++] = 'alamat'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('id_transaksi')) )
        {
            $where[] = " LOWER(id_transaksi) LIKE '%".strtolower($this->input->post('id_transaksi'))."%'";
        }
        if( !empty($this->input->post('no_transaksi')) )
        {
            $where[] = " LOWER(no_transaksi) LIKE '%".strtolower($this->input->post('no_transaksi'))."%'";
        }
        if( !empty($this->input->post('tgl_transaksi')) )
        {
            $where[] = " LOWER(tgl_transaksi) LIKE '%".strtolower($this->input->post('tgl_transaksi'))."%'";
        }
        if( !empty($this->input->post('total')) )
        {
            $where[] = " LOWER(total) LIKE '%".strtolower($this->input->post('total'))."%'";
        }
        if( !empty($this->input->post('nm_suplier')) )
        {
            $where[] = " LOWER(nm_suplier) LIKE '%".strtolower($this->input->post('nm_suplier'))."%'";
        }
        if( !empty($this->input->post('alamat')) )
        {
            $where[] = " LOWER(alamat) LIKE '%".strtolower($this->input->post('alamat'))."%'";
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

    public function UpdatePerubahanHarga($hs,$hb,$master_suplier_id,$master_barang_id)
    {
        $this->db->trans_start();
        $this->db->trans_strict();
        $dbcond = array('master_suplier_id' => $master_suplier_id,'master_barang_id'=> $master_barang_id);
        $this->db->where($dbcond); 
        $this->db->update('master_barang_suplier', $hs);
        $this->db->where('id_master_barang', $master_barang_id);
        $this->db->update('master_barang', $hb);


        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE){
            return FALSE;
        }else{
            return TRUE;
        }
    }

}

/* End of file PembelianModel.php */
/* Location: ./application/models/PembelianModel.php */
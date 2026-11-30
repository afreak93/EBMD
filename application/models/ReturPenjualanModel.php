<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ReturPenjualanModel extends MY_Model
{
    public $table       = 'v_retur_penjualan';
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

        if( !empty($this->input->post('no_nota')) )
        {
            $where[] = " LOWER(nota_penjualan) LIKE '%".strtolower($this->input->post('no_nota'))."%'";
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

        $where[] = " jns_trx='0' ";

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

    public function get_id($id)
    {
        $q=$this->db->get_where('v_retur_penjualan', array('id_transaksi'=>$id));
        return $this->cekRow($q);
    }

    public function getTransaksiId($transaksiId)
    {
        $q=$this->db->get_where('transaksi_pengembalian', array('transaksi_id'=>$transaksiId));
        return $this->cekRow($q);
    }
   public function getDetailTransaksi($transaksiId)
    {
        $q=$this->db->get_where('transaksi_detail', array('transaksi_id'=>$transaksiId));
        return $this->cekRows($q);
    } 

}

/* End of file ReturPembelianModel.php */
/* Location: ./application/models/ReturPembelianModel.php */
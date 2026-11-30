<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class VStokBarangModel extends MY_Model
{
    public $table       = 'v_stok_barang';
    public $primary_key = 'id_master_barang';
    public $label       = 'kd_sku';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array(''); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
    }
    
    // get dataTable
    function getDatas() 
    {
        $order  = $this->input->post('order');
        $length = $this->input->post('length');
        $start  = $this->input->post('start');

        $result['draw'] = $this->input->post('draw');
        
        $dataOrder = array();
        $where     = array();

        $i = 0;
        $dataOrder[$i++] = $this->primary_key;
        $dataOrder[$i++] = 'id_master_barang';
        $dataOrder[$i++] = 'kd_sku';
        $dataOrder[$i++] = 'nm_barang';
        $dataOrder[$i++] = 'stokbarang'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('id_master_barang')) )
        {
            $where[] = " LOWER(id_master_barang) LIKE '%".strtolower($this->input->post('id_master_barang'))."%'";
        }
        if( !empty($this->input->post('kd_sku')) )
        {
            $where[] = " LOWER(kd_sku) LIKE '%".strtolower($this->input->post('kd_sku'))."%'";
        }
        if( !empty($this->input->post('nm_barang')) )
        {
            $where[] = " LOWER(nm_barang) LIKE '%".strtolower($this->input->post('nm_barang'))."%'";
        }
        if( !empty($this->input->post('stokbarang')) )
        {
            $where[] = " LOWER(stokbarang) LIKE '%".strtolower($this->input->post('stokbarang'))."%'";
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
        $dataOrder[$i++] = 'id_master_barang';
        $dataOrder[$i++] = 'kd_sku';
        $dataOrder[$i++] = 'nm_barang';
        $dataOrder[$i++] = 'stokbarang'; 

        $q = "SELECT
        .`master_barang`.`id_master_barang` AS `id_master_barang`,
        .`master_barang`.`kd_sku` AS `kd_sku`,
        .`master_barang`.`nm_barang` AS `nm_barang`,
        sum(.`transaksi_detail`.`jml_debet` ) - sum(.`transaksi_detail`.`jml_kredit` ) AS `stokbarang`,
        .`master_barang`.`harga_pembelian` AS `harga_pembelian` 
    FROM
        (
            .`transaksi_detail`
        JOIN.`transaksi` ON (.`transaksi`.`id_transaksi` =.`transaksi_detail`.`transaksi_id` )
        JOIN.`master_barang` ON (.`master_barang`.`id_master_barang` =.`transaksi_detail`.`master_barang_id` ))";
        
        if( !empty($this->input->post('id_master_barang')) )
        {
            $where[] = " LOWER(master_barang.id_master_barang) LIKE '%".strtolower($this->input->post('id_master_barang'))."%'";
        }
        if( !empty($this->input->post('kd_sku')) )
        {
            $where[] = " LOWER(master_barang.kd_sku) LIKE '%".strtolower($this->input->post('kd_sku'))."%'";
        }
        if( !empty($this->input->post('nm_barang')) )
        {
            $where[] = " LOWER(master_barang.nm_barang) LIKE '%".strtolower($this->input->post('nm_barang'))."%'";
        }
        if( !empty($this->input->post('stokbarang')) )
        {
            $where[] = " DATE(transaksi.tgl_transaksi) <= '".strtolower(reFormatTanggal($this->input->post('stokbarang')))."'";
        }

        $q .= " ";

        if ( count($where) > 0 ) 
        {
            $where = implode(' AND ', $where);
            $q .= " WHERE $where"; 
        }

        $result['total_rows'] = $this->db->query($q)->num_rows();
        $q .= " GROUP BY master_barang.id_master_barang ";

        if ($order)
        {
            $q .= " ORDER BY ". $dataOrder[$order[0]['column']] ." ". $order[0]['dir'];
        }
        else
        {
            $q .= " ORDER BY  ";
        }

        $q .= " LIMIT $start , $length ";
        
        

        $result['rows'] = $this->db->query($q)->result();

        return $result;
    }

}

/* End of file VStokBarangModel.php */
/* Location: ./application/models/VStokBarangModel.php */
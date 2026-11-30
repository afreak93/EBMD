<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class PenjualanModel extends MY_Model
{
    public $table       = 'v_penjualan';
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
        $user_id = $this->jwt->user_id;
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
        $dataOrder[$i++] = 'nama';
        $dataOrder[$i++] = 'alamat'; 

        $q = "SELECT * FROM $this->table ";
        $where[] = "jns_trx = '0' ";

        if($this->jwt->group_id != 1){
            $where[] = " created_by = '$user_id' ";
        }
        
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
        if( !empty($this->input->post('nama')) )
        {
            $where[] = " LOWER(nama) LIKE '%".strtolower($this->input->post('nama'))."%'";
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
       function getDataParon() 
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
        $dataOrder[$i++] = 'id_transaksi';
        $dataOrder[$i++] = 'no_transaksi';
        $dataOrder[$i++] = 'tgl_transaksi';
        $dataOrder[$i++] = 'total';
        $dataOrder[$i++] = 'nama';
        $dataOrder[$i++] = 'alamat'; 

        $q = "SELECT * FROM $this->table ";
        $where[] = "jns_trx = '1' ";

        if($this->jwt->group_id != 1){
            $where[] = " created_by = '$user_id' ";
        }
        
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
        if( !empty($this->input->post('nama')) )
        {
            $where[] = " LOWER(nama) LIKE '%".strtolower($this->input->post('nama'))."%'";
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

    function getDataSampah() 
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
        $dataOrder[$i++] = 'id_transaksi';
        $dataOrder[$i++] = 'no_transaksi';
        $dataOrder[$i++] = 'tgl_transaksi';
        $dataOrder[$i++] = 'total';
        $dataOrder[$i++] = 'nama';
        $dataOrder[$i++] = 'alamat'; 

        $q = "SELECT
    master_hapus_transaksi.id_transaksi,
    master_hapus_transaksi.no_transaksi,
    DATE(master_hapus_transaksi.tgl_transaksi) as tgl_transaksi,
    master_hapus_transaksi.total,
    master_pelanggan.nama,
    master_pelanggan.alamat,
    master_hapus_transaksi.created_by,
    master_hapus_transaksi.created_at,
    GROUP_CONCAT(
        ' ',
    CONCAT( nm_barang, ' : ', jml_kredit, ' = ', subtotal_kredit )) AS detail_barang 
FROM
    `master_hapus_transaksi_detail`
    INNER JOIN master_hapus_transaksi ON master_hapus_transaksi.id_transaksi = master_hapus_transaksi_detail.transaksi_id
    INNER JOIN master_hapus_transaksi_type_detail ON master_hapus_transaksi_type_detail.transaksi_id = master_hapus_transaksi.id_transaksi
    LEFT JOIN master_pelanggan ON master_pelanggan.id_master_pelanggan = master_hapus_transaksi_type_detail.objek_transaksi 
    ";
        $where[] = "jns_trx = '0' ";
        $where[] = "type_transaksi_id = '3' ";

        if($this->jwt->group_id != 1){
            $where[] = " created_by = '$user_id' ";
        }
        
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
        if( !empty($this->input->post('nama')) )
        {
            $where[] = " LOWER(nama) LIKE '%".strtolower($this->input->post('nama'))."%'";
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

        $q .= " GROUP BY master_hapus_transaksi.id_transaksi ";
        $result['total_rows'] = $this->db->query($q)->num_rows();
        

        if ($order)
        {
            $q .= " ORDER BY ". $dataOrder[$order[0]['column']] ." ". $order[0]['dir'];
        }
        else
        {
            $q .= " ORDER BY master_hapus_transaksi.created_at DESC ";
        }


        $q .= " LIMIT $start , $length ";

        $result['rows'] = $this->db->query($q)->result();

        return $result;
    }


}

/* End of file PenjualanModel.php */
/* Location: ./application/models/PenjualanModel.php */
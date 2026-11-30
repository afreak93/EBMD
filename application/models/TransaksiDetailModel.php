<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class TransaksiDetailModel extends MY_Model
{
    public $table       = 'transaksi_detail';
    public $primary_key = 'id_transaksi_detail';
    public $label       = 'transaksi_id';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_transaksi_detail'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
        $this->has_one['transaksi'] = array('transaksiModel','id_transaksi','transaksi_id');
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
        $dataOrder[$i++] = 'transaksi_id';
        $dataOrder[$i++] = 'master_barang_id';
        $dataOrder[$i++] = 'nm_barang';
        $dataOrder[$i++] = 'harga_debet';
        $dataOrder[$i++] = 'jml_debet';
        $dataOrder[$i++] = 'subtotal_debet';
        $dataOrder[$i++] = 'harga_kredit';
        $dataOrder[$i++] = 'jml_kredit';
        $dataOrder[$i++] = 'subtotal_kredit'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('transaksi_id')) )
        {
            $where[] = " transaksi_id = ". $this->input->post('transaksi_id');
        }
        if( !empty($this->input->post('master_barang_id')) )
        {
            $where[] = " LOWER(master_barang_id) LIKE '%".strtolower($this->input->post('master_barang_id'))."%'";
        }
        if( !empty($this->input->post('nm_barang')) )
        {
            $where[] = " LOWER(nm_barang) LIKE '%".strtolower($this->input->post('nm_barang'))."%'";
        }
        if( !empty($this->input->post('harga_debet')) )
        {
            $where[] = " LOWER(harga_debet) LIKE '%".strtolower($this->input->post('harga_debet'))."%'";
        }
        if( !empty($this->input->post('jml_debet')) )
        {
            $where[] = " LOWER(jml_debet) LIKE '%".strtolower($this->input->post('jml_debet'))."%'";
        }
        if( !empty($this->input->post('subtotal_debet')) )
        {
            $where[] = " LOWER(subtotal_debet) LIKE '%".strtolower($this->input->post('subtotal_debet'))."%'";
        }
        if( !empty($this->input->post('harga_kredit')) )
        {
            $where[] = " LOWER(harga_kredit) LIKE '%".strtolower($this->input->post('harga_kredit'))."%'";
        }
        if( !empty($this->input->post('jml_kredit')) )
        {
            $where[] = " LOWER(jml_kredit) LIKE '%".strtolower($this->input->post('jml_kredit'))."%'";
        }
        if( !empty($this->input->post('subtotal_kredit')) )
        {
            $where[] = " LOWER(subtotal_kredit) LIKE '%".strtolower($this->input->post('subtotal_kredit'))."%'";
        }

        $q .= "
    		LEFT JOIN transaksi ON transaksi_id = id_transaksi ";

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
        $this->db->insert('transaksi_detail', $data);
        return $this->db->affected_rows();
    }

    public function get_all_transaksi($transaksiId)
    {
        $this->db->select('master_barang_id,nm_barang,harga_kredit harga,SUM(jml_kredit) jml ,SUM(subtotal_kredit) subtotal');
        $this->db->from('transaksi_detail');
        $this->db->group_by('master_barang_id');
        $this->db->where('transaksi_id', $transaksiId);
        $q = $this->db->get();
        return $this->cekRows($q);
    }
    
         public function masterHapus($id)
    {
        $user_id    = $this->jwt->user_id;
        $time       = "'".date('Y-m-d H:i:s')."'";
        $q = " INSERT INTO master_hapus_transaksi_detail  SELECT 
        '' as id_transaksi_detail,
        transaksi_id,
        master_barang_id,
        nm_barang,
        harga_debet,
        jml_debet,
        subtotal_debet,
        harga_kredit,
        jml_kredit,
        subtotal_kredit,
        $time as created_at,
        $user_id as created_by,
        '' as updated_at,
        '' as updated_by
        from $this->table where transaksi_id = '$id' ";
        $query = $this->db->query($q);
        return $this->db->affected_rows();
    }

}

/* End of file TransaksiDetailModel.php */
/* Location: ./application/models/TransaksiDetailModel.php */
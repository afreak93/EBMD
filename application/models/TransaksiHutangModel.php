<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class TransaksiHutangModel extends MY_Model
{
    public $table       = 'transaksi_hutang';
    public $primary_key = 'id_transaksi_hutang';
    public $label       = 'transaksi_id';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_transaksi_hutang'); // ...Or you can set an array with the fields that cannot be filled by insert/update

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
        $dataOrder[$i++] = 'jenis_transaksi_hutang';
        $dataOrder[$i++] = 'tgl_transaksi';
        $dataOrder[$i++] = 'jml_debet';
        $dataOrder[$i++] = 'jml_kredit'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('transaksi_id')) )
        {
            $where[] = " transaksi_id = ". $this->input->post('transaksi_id');
        }
        if( !empty($this->input->post('jenis_transaksi_hutang')) )
        {
            $where[] = " LOWER(jenis_transaksi_hutang) LIKE '%".strtolower($this->input->post('jenis_transaksi_hutang'))."%'";
        }
        if( !empty($this->input->post('tgl_transaksi')) )
        {
            $where[] = " LOWER(tgl_transaksi) LIKE '%".strtolower($this->input->post('tgl_transaksi'))."%'";
        }
        if( !empty($this->input->post('jml_debet')) )
        {
            $where[] = " LOWER(jml_debet) LIKE '%".strtolower($this->input->post('jml_debet'))."%'";
        }
        if( !empty($this->input->post('jml_kredit')) )
        {
            $where[] = " LOWER(jml_kredit) LIKE '%".strtolower($this->input->post('jml_kredit'))."%'";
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

    public function get_transaksi($transaksi_id)
    {
        $q=$this->db->get_where('transaksi_hutang', array('transaksi_id'=>$transaksi_id));
        return $this->cekRow($q);
    }

    public function delete_transaksi($id)
    {
        $this->db->where('transaksi_id', $id);
        $this->db->delete('transaksi_hutang');
        return $this->db->affected_rows();
    }

    public function insert_data($data)
    {
        $this->db->insert('transaksi_hutang', $data);
        return $this->db->affected_rows();
    }

    public function PengurangHutang($transaksiId,$jumlah)
    {
        $q = " update transaksi_hutang set jml_kredit=jml_kredit-$jumlah where transaksi_id = '$transaksiId' and jml_debet='0' ";
        $query = $this->db->query($q);
        return $this->db->affected_rows();
    }
    public function PenambahHutang($transaksiId,$jumlah)
    {
        $q = " update transaksi_hutang set jml_kredit=jml_kredit+$jumlah where transaksi_id = '$transaksiId' and jml_debet='0' ";
        $query = $this->db->query($q);
        return $this->db->affected_rows();
    }

}

/* End of file TransaksiHutangModel.php */
/* Location: ./application/models/TransaksiHutangModel.php */
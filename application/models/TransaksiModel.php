<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class TransaksiModel extends MY_Model
{
    public $table       = 'transaksi';
    public $primary_key = 'id_transaksi';
    public $label       = 'no_transaksi';
    public $fillable    = array('id_transaksi','no_transaksi','tgl_transaksi','total','type_transaksi_id','status_pengembalian'); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_transaks'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
        $this->has_one['typeTransaksi'] = array('typeTransaksiModel','id_type_transaksi','type_transaksi_id');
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
        $dataOrder[$i++] = 'no_transaksi';
        $dataOrder[$i++] = 'tgl_transaksi';
        $dataOrder[$i++] = 'total';
        $dataOrder[$i++] = 'type_transaksi_id'; 

        $q = "SELECT * FROM $this->table ";
        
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
        if( !empty($this->input->post('type_transaksi_id')) )
        {
            $where[] = " type_transaksi_id = ". $this->input->post('type_transaksi_id');
        }

        $q .= "
    		LEFT JOIN type_transaksi ON type_transaksi_id = id_type_transaksi ";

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
        $this->db->insert('transaksi', $data);
        return $this->db->affected_rows();
    }

    public function getCountPembelian()
    {
         $this->db->where('type_transaksi_id', '2');
         $this->db->from('transaksi');
         $q=$this->db->count_all_results();
         return $q;
    }

    public function getCountPenjualan()
    {
        $cond = array('type_transaksi_id' => '3' , 'jns_trx' => '0');
        $this->db->where($cond);
        $this->db->from('transaksi');
        $q=$this->db->count_all_results();
        return $q;
    }
     public function getCountPenjualanParon()
    {
        $cond = array('type_transaksi_id' => '3' , 'jns_trx' => '1');
        $this->db->where($cond);
        $this->db->from('transaksi');
        $q=$this->db->count_all_results();
        return $q;
    }


    public function batal_pengembalian($data,$id)
    {
        $this->db->where('id_transaksi', $id);
        $this->db->update('transaksi', $data);
        return $this->db->affected_rows();
    }
    
       public function masterHapus($id)
    {
        $user_id    = $this->jwt->user_id;
        $time       = "'".date('Y-m-d H:i:s')."'";
        $q = " INSERT INTO master_hapus_transaksi
         SELECT $this->table.id_transaksi,$this->table.no_transaksi,$this->table.tgl_transaksi,$this->table.total,$this->table.bayar,$this->table.kembali,$this->table.type_transaksi_id,$this->table.status_pengembalian,$this->table.tgl_jatuh_tempo,$this->table.jns_trx, $time as created_at, $user_id as created_by, '' as updated_at, '' as updated_by from $this->table where id_transaksi = '$id' ";
        $query = $this->db->query($q);
        return $this->db->affected_rows();
    }

    public function getLastTransaksi($transaksiId)
    {
       $q = $this->db->get_where('v_laba_harian',array('id_transaksi'=>$transaksiId));
       return $this->cekRows($q);
    }

     public function getLostLastTransaksi($pelangganId)
    {
        $query=" SELECT jenis,nm_barang,jumlah FROM v_laba_harian WHERE v_laba_harian.id_transaksi = (
            SELECT id_transaksi FROM `transaksi`
            INNER JOIN transaksi_type_detail ON transaksi_type_detail.transaksi_id=transaksi.id_transaksi
            WHERE transaksi_type_detail.objek_transaksi='$pelangganId'
            ORDER BY transaksi.created_at DESC limit 1
            )";
       $q = $this->db->query($query);
       return $this->cekRows($q);
    }



    public function updateLastHistoriTransaksi($transaksiId,$pelangganId)
    {
        $this->db->where('id_master_pelanggan', $pelangganId);
        $this->db->update('master_pelanggan', array('histori_transaksi_id'=>$transaksiId));
        return $this->db->affected_rows();
    }


}

/* End of file TransaksiModel.php */
/* Location: ./application/models/TransaksiModel.php */
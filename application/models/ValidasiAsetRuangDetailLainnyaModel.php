<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ValidasiAsetRuangDetailLainnyaModel extends MY_Model
{
    public $table       = 'validasi_aset_ruang_detail_lainnya';
    public $primary_key = 'id_validasi_aset_ruang_detail_lainnya';
    public $label       = 'qrcode';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_validasi_aset_ruang_detail_lainnya'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
        $this->has_one['validasiAsetRuang'] = array('validasiAsetRuangModel','id_validasi_aset_ruang','validasi_aset_ruang_id');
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
        $dataOrder[$i++] = 'validasi_aset_ruang_id';
        $dataOrder[$i++] = 'qrcode'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('validasi_aset_ruang_id')) )
        {
            $where[] = " validasi_aset_ruang_id = ". $this->input->post('validasi_aset_ruang_id');
        }
        if( !empty($this->input->post('qrcode')) )
        {
            $where[] = " LOWER(qrcode) LIKE '%".strtolower($this->input->post('qrcode'))."%'";
        }

        $q .= "
    		LEFT JOIN validasi_aset_ruang ON validasi_aset_ruang_id = id_validasi_aset_ruang ";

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

    public function get_aset_lainnya($id)
    {
        $q =$this->db->query("SELECT
         COALESCE
    ( laporan_kib_b.nama_data,SUBSTRING_INDEX( SUBSTRING_INDEX( validasi_aset_ruang_detail_lainnya.qrcode, '/', - 1 ), '.png', 1 ) ) AS nama_data,
    laporan_kib_b.nama_shb_sub_sub_rincian_objek,
    laporan_kib_b.no_register,
    laporan_kib_b.merk,
    laporan_kib_b.tipe,
    laporan_kib_b.tahun_perolehan,
    laporan_kib_b.nilai_baru,
    laporan_kib_b.nama_ruangan,
    IFNULL(laporan_kib_b.qrcode,1) as qrcode
        FROM
            `validasi_aset_ruang_detail_lainnya`
            LEFT JOIN laporan_kib_b ON laporan_kib_b.qrcode = validasi_aset_ruang_detail_lainnya.qrcode 
        WHERE
            validasi_aset_ruang_id = '$id'");
        return $this->cekRows($q); 
    }

}

/* End of file ValidasiAsetRuangDetailLainnyaModel.php */
/* Location: ./application/models/ValidasiAsetRuangDetailLainnyaModel.php */
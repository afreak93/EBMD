<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class AladhineSpjNonStRincianBastModel extends MY_Model
{
    public $table       = 'aladhine_spj_non_st_rincian_bast';
    public $primary_key = 'id_aladhine_spj_non_st_rincian_bast';
    public $label       = 'nama_barang';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_aladhine_spj_non_st_rincian_bast'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
        $this->has_one['aladhineSpjNonStRincian'] = array('aladhineSpjNonStRincianModel','id_aladhine_spj_non_st_rincian','aladhine_spj_non_st_rincian_id');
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
        $dataOrder[$i++] = 'aladhine_spj_non_st_rincian_id';
        $dataOrder[$i++] = 'nama_barang';
        $dataOrder[$i++] = 'harga';
        $dataOrder[$i++] = 'jumlah';
        $dataOrder[$i++] = 'satuan';
        $dataOrder[$i++] = 'subtotal'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('aladhine_spj_non_st_rincian_id')) )
        {
            $where[] = " aladhine_spj_non_st_rincian_id = ". $this->input->post('aladhine_spj_non_st_rincian_id');
        }
        if( !empty($this->input->post('nama_barang')) )
        {
            $where[] = " LOWER(nama_barang) LIKE '%".strtolower($this->input->post('nama_barang'))."%'";
        }
        if( !empty($this->input->post('harga')) )
        {
            $where[] = " LOWER(harga) LIKE '%".strtolower($this->input->post('harga'))."%'";
        }
        if( !empty($this->input->post('jumlah')) )
        {
            $where[] = " LOWER(jumlah) LIKE '%".strtolower($this->input->post('jumlah'))."%'";
        }
        if( !empty($this->input->post('satuan')) )
        {
            $where[] = " LOWER(satuan) LIKE '%".strtolower($this->input->post('satuan'))."%'";
        }
        if( !empty($this->input->post('subtotal')) )
        {
            $where[] = " LOWER(subtotal) LIKE '%".strtolower($this->input->post('subtotal'))."%'";
        }

        $q .= "
    		LEFT JOIN aladhine_spj_non_st_rincian ON aladhine_spj_non_st_rincian_id = id_aladhine_spj_non_st_rincian ";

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

    public function getRincian($spjId)
    {
        $q = " SELECT
    aladhine_spj_non_st_rincian_bast.id_aladhine_spj_non_st_rincian_bast,
    aladhine_spj_non_st_rincian_bast.aladhine_spj_non_st_rincian_id,
    aladhine_spj_non_st_rincian.kd_rekening,
    aladhine_spj_non_st_rincian.uraian,
    aladhine_spj_non_st_rincian.jumlah AS jumlah_belanja,
    aladhine_spj_non_st_rincian_bast.nama_barang,
    aladhine_spj_non_st_rincian_bast.harga,
    aladhine_spj_non_st_rincian_bast.jumlah,
    aladhine_spj_non_st_rincian_bast.satuan,
    aladhine_spj_non_st_rincian_bast.subtotal 
FROM
    aladhine_spj_non_st_rincian_bast
    INNER JOIN aladhine_spj_non_st_rincian ON aladhine_spj_non_st_rincian.id_aladhine_spj_non_st_rincian = aladhine_spj_non_st_rincian_bast.aladhine_spj_non_st_rincian_id 
WHERE
    aladhine_spj_non_st_rincian.aladhine_spj_id = '$spjId' 
ORDER BY aladhine_spj_non_st_rincian_id
    ";

    $result = $this->db->query($q);
    return $this->cekRows($result);


    }

}

/* End of file AladhineSpjNonStRincianBastModel.php */
/* Location: ./application/models/AladhineSpjNonStRincianBastModel.php */
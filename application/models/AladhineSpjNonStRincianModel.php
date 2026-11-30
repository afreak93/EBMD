<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class AladhineSpjNonStRincianModel extends MY_Model
{
    public $table       = 'aladhine_spj_non_st_rincian';
    public $primary_key = 'id_aladhine_spj_non_st_rincian';
    public $label       = 'aladhine_spj_id';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_aladhine_spj_non_st_rincian'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
        $this->has_one['aladhineSpj'] = array('aladhineSpjModel','id_aladhine_spj','aladhine_spj_id');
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
        $dataOrder[$i++] = 'aladhine_spj_id';
        $dataOrder[$i++] = 'kd_rekening';
        $dataOrder[$i++] = 'uraian';
        $dataOrder[$i++] = 'jumlah'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('aladhine_spj_id')) )
        {
            $where[] = " aladhine_spj_id = ". $this->input->post('aladhine_spj_id');
        }
        if( !empty($this->input->post('kd_rekening')) )
        {
            $where[] = " LOWER(kd_rekening) LIKE '%".strtolower($this->input->post('kd_rekening'))."%'";
        }
        if( !empty($this->input->post('uraian')) )
        {
            $where[] = " LOWER(uraian) LIKE '%".strtolower($this->input->post('uraian'))."%'";
        }
        if( !empty($this->input->post('jumlah')) )
        {
            $where[] = " LOWER(jumlah) LIKE '%".strtolower($this->input->post('jumlah'))."%'";
        }

        $q .= "
    		LEFT JOIN aladhine_spj ON aladhine_spj_id = id_aladhine_spj ";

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

      public function getRekening($spjId)
    {
        $q = " SELECT
    aladhine_spj_non_st_rincian.id_aladhine_spj_non_st_rincian,
    aladhine_spj_non_st_rincian.kd_rekening,
    aladhine_spj_non_st_rincian.uraian,
    aladhine_spj_non_st_rincian.jumlah,
    aladhine_spj_non_st_rincian.jumlah-SUM(IFNULL(aladhine_spj_non_st_rincian_bast.subtotal,0)) as jumlah_belanja
FROM
    aladhine_spj_non_st_rincian
    LEFT JOIN aladhine_spj_non_st_rincian_bast ON aladhine_spj_non_st_rincian_bast.aladhine_spj_non_st_rincian_id = aladhine_spj_non_st_rincian.id_aladhine_spj_non_st_rincian
WHERE
    aladhine_spj_non_st_rincian.aladhine_spj_id = '$spjId'
    GROUP BY aladhine_spj_non_st_rincian.id_aladhine_spj_non_st_rincian HAVING aladhine_spj_non_st_rincian.jumlah-SUM(IFNULL(aladhine_spj_non_st_rincian_bast.subtotal,0)) > 0 ";

    $result = $this->db->query($q);
    return $this->cekRows($result);


    }

    public function getRincianBast($spjId)
    {
        $q = " SELECT
    aladhine_spj_non_st_rincian_bast.id_aladhine_spj_non_st_rincian_bast,
    aladhine_spj_non_st_rincian_bast.aladhine_spj_non_st_rincian_id,
    aladhine_spj_non_st_rincian_bast.nama_barang,
    aladhine_spj_non_st_rincian_bast.harga,
    aladhine_spj_non_st_rincian_bast.jumlah,
    aladhine_spj_non_st_rincian_bast.satuan,
    aladhine_spj_non_st_rincian_bast.subtotal
FROM
    `aladhine_spj_non_st_rincian_bast`
    INNER JOIN aladhine_spj_non_st_rincian ON aladhine_spj_non_st_rincian.id_aladhine_spj_non_st_rincian = aladhine_spj_non_st_rincian_bast.aladhine_spj_non_st_rincian_id 
WHERE
    aladhine_spj_non_st_rincian.aladhine_spj_id = '$spjId' ";
        $result = $this->db->query($q);
        return $this->cekRows($result);
    }

}

/* End of file AladhineSpjNonStRincianModel.php */
/* Location: ./application/models/AladhineSpjNonStRincianModel.php */
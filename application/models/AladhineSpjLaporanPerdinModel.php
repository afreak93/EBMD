<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class AladhineSpjLaporanPerdinModel extends MY_Model
{
    public $table       = 'aladhine_spj_laporan_perdin';
    public $primary_key = 'id_aladhine_spj_laporan_perdin';
    public $label       = 'aladhine_spj_id';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_aladhine_spj_laporan_perdin'); // ...Or you can set an array with the fields that cannot be filled by insert/update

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
        $dataOrder[$i++] = 'hadir_dalam_pertemuan';
        $dataOrder[$i++] = 'petunjuk';
        $dataOrder[$i++] = 'masalah';
        $dataOrder[$i++] = 'saran_tindakan';
        $dataOrder[$i++] = 'lain_lain'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('aladhine_spj_id')) )
        {
            $where[] = " aladhine_spj_id = ". $this->input->post('aladhine_spj_id');
        }
        if( !empty($this->input->post('hadir_dalam_pertemuan')) )
        {
            $where[] = " LOWER(hadir_dalam_pertemuan) LIKE '%".strtolower($this->input->post('hadir_dalam_pertemuan'))."%'";
        }
        if( !empty($this->input->post('petunjuk')) )
        {
            $where[] = " LOWER(petunjuk) LIKE '%".strtolower($this->input->post('petunjuk'))."%'";
        }
        if( !empty($this->input->post('masalah')) )
        {
            $where[] = " LOWER(masalah) LIKE '%".strtolower($this->input->post('masalah'))."%'";
        }
        if( !empty($this->input->post('saran_tindakan')) )
        {
            $where[] = " LOWER(saran_tindakan) LIKE '%".strtolower($this->input->post('saran_tindakan'))."%'";
        }
        if( !empty($this->input->post('lain_lain')) )
        {
            $where[] = " LOWER(lain_lain) LIKE '%".strtolower($this->input->post('lain_lain'))."%'";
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

     public function insert_data($data)
    {
        $this->db->insert('aladhine_spj_laporan_perdin', $data);
        return $this->db->affected_rows();
    }


}

/* End of file AladhineSpjLaporanPerdinModel.php */
/* Location: ./application/models/AladhineSpjLaporanPerdinModel.php */
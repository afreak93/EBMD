<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class AladhineSpjNonStBastPenandatanganModel extends MY_Model
{
    public $table       = 'aladhine_spj_non_st_bast_penandatangan';
    public $primary_key = 'id_aladhine_spj_non_st_bast_penandatangan';
    public $label       = 'aladhine_spj_id';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_aladhine_spj_non_st_bast_penandatangan'); // ...Or you can set an array with the fields that cannot be filled by insert/update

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
        $dataOrder[$i++] = 'nip_pb';
        $dataOrder[$i++] = 'nama_pb';
        $dataOrder[$i++] = 'gol_pb';
        $dataOrder[$i++] = 'pangkat_pb';
        $dataOrder[$i++] = 'jab_pb';
        $dataOrder[$i++] = 'nip_pptk';
        $dataOrder[$i++] = 'nama_pptk';
        $dataOrder[$i++] = 'gol_pptk';
        $dataOrder[$i++] = 'pangkat_pptk';
        $dataOrder[$i++] = 'jab_pptk';
        $dataOrder[$i++] = 'nip_pa';
        $dataOrder[$i++] = 'nama_pa';
        $dataOrder[$i++] = 'gol_pa';
        $dataOrder[$i++] = 'pangkat_pa';
        $dataOrder[$i++] = 'jab_pa'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('aladhine_spj_id')) )
        {
            $where[] = " aladhine_spj_id = ". $this->input->post('aladhine_spj_id');
        }
        if( !empty($this->input->post('nip_pb')) )
        {
            $where[] = " LOWER(nip_pb) LIKE '%".strtolower($this->input->post('nip_pb'))."%'";
        }
        if( !empty($this->input->post('nama_pb')) )
        {
            $where[] = " LOWER(nama_pb) LIKE '%".strtolower($this->input->post('nama_pb'))."%'";
        }
        if( !empty($this->input->post('gol_pb')) )
        {
            $where[] = " LOWER(gol_pb) LIKE '%".strtolower($this->input->post('gol_pb'))."%'";
        }
        if( !empty($this->input->post('pangkat_pb')) )
        {
            $where[] = " LOWER(pangkat_pb) LIKE '%".strtolower($this->input->post('pangkat_pb'))."%'";
        }
        if( !empty($this->input->post('jab_pb')) )
        {
            $where[] = " LOWER(jab_pb) LIKE '%".strtolower($this->input->post('jab_pb'))."%'";
        }
        if( !empty($this->input->post('nip_pptk')) )
        {
            $where[] = " LOWER(nip_pptk) LIKE '%".strtolower($this->input->post('nip_pptk'))."%'";
        }
        if( !empty($this->input->post('nama_pptk')) )
        {
            $where[] = " LOWER(nama_pptk) LIKE '%".strtolower($this->input->post('nama_pptk'))."%'";
        }
        if( !empty($this->input->post('gol_pptk')) )
        {
            $where[] = " LOWER(gol_pptk) LIKE '%".strtolower($this->input->post('gol_pptk'))."%'";
        }
        if( !empty($this->input->post('pangkat_pptk')) )
        {
            $where[] = " LOWER(pangkat_pptk) LIKE '%".strtolower($this->input->post('pangkat_pptk'))."%'";
        }
        if( !empty($this->input->post('jab_pptk')) )
        {
            $where[] = " LOWER(jab_pptk) LIKE '%".strtolower($this->input->post('jab_pptk'))."%'";
        }
        if( !empty($this->input->post('nip_pa')) )
        {
            $where[] = " LOWER(nip_pa) LIKE '%".strtolower($this->input->post('nip_pa'))."%'";
        }
        if( !empty($this->input->post('nama_pa')) )
        {
            $where[] = " LOWER(nama_pa) LIKE '%".strtolower($this->input->post('nama_pa'))."%'";
        }
        if( !empty($this->input->post('gol_pa')) )
        {
            $where[] = " LOWER(gol_pa) LIKE '%".strtolower($this->input->post('gol_pa'))."%'";
        }
        if( !empty($this->input->post('pangkat_pa')) )
        {
            $where[] = " LOWER(pangkat_pa) LIKE '%".strtolower($this->input->post('pangkat_pa'))."%'";
        }
        if( !empty($this->input->post('jab_pa')) )
        {
            $where[] = " LOWER(jab_pa) LIKE '%".strtolower($this->input->post('jab_pa'))."%'";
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

}

/* End of file AladhineSpjNonStBastPenandatanganModel.php */
/* Location: ./application/models/AladhineSpjNonStBastPenandatanganModel.php */
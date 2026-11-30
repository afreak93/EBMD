<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ValidasiAsetRuangDetailModel extends MY_Model
{
    public $table       = 'validasi_aset_ruang_detail';
    public $primary_key = 'id_validasi_aset_ruang_detail';
    public $label       = 'qrcode_aset';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_validasi_aset_ruang_detail'); // ...Or you can set an array with the fields that cannot be filled by insert/update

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
        $dataOrder[$i++] = 'qrcode_aset';
        $dataOrder[$i++] = 'kondisi';
        $dataOrder[$i++] = 'ada';
        $dataOrder[$i++] = 'keterangan';
        $dataOrder[$i++] = 'foto'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('validasi_aset_ruang_id')) )
        {
            $where[] = " validasi_aset_ruang_id = ". $this->input->post('validasi_aset_ruang_id');
        }
        if( !empty($this->input->post('qrcode_aset')) )
        {
            $where[] = " LOWER(qrcode_aset) LIKE '%".strtolower($this->input->post('qrcode_aset'))."%'";
        }
        if( !empty($this->input->post('kondisi')) )
        {
            $where[] = " LOWER(kondisi) LIKE '%".strtolower($this->input->post('kondisi'))."%'";
        }
        if( !empty($this->input->post('ada')) )
        {
            $where[] = " LOWER(ada) LIKE '%".strtolower($this->input->post('ada'))."%'";
        }
        if( !empty($this->input->post('keterangan')) )
        {
            $where[] = " LOWER(keterangan) LIKE '%".strtolower($this->input->post('keterangan'))."%'";
        }
        if( !empty($this->input->post('foto')) )
        {
            $where[] = " LOWER(foto) LIKE '%".strtolower($this->input->post('foto'))."%'";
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

}

/* End of file ValidasiAsetRuangDetailModel.php */
/* Location: ./application/models/ValidasiAsetRuangDetailModel.php */
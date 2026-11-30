<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class MasterRekananModel extends MY_Model
{
    public $table       = 'master_rekanan';
    public $primary_key = 'id_master_rekanan';
    public $label       = 'nama_rekanan';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_master_rekanan'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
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
        $dataOrder[$i++] = 'nik_rekanan';
        $dataOrder[$i++] = 'nama_rekanan';
        $dataOrder[$i++] = 'alamat';
        $dataOrder[$i++] = 'telepon';
        $dataOrder[$i++] = 'npwp';
        $dataOrder[$i++] = 'nama_rek_bank';
        $dataOrder[$i++] = 'no_rek_bank'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('nik_rekanan')) )
        {
            $where[] = " LOWER(nik_rekanan) LIKE '%".strtolower($this->input->post('nik_rekanan'))."%'";
        }
        if( !empty($this->input->post('nama_rekanan')) )
        {
            $where[] = " LOWER(nama_rekanan) LIKE '%".strtolower($this->input->post('nama_rekanan'))."%'";
        }
        if( !empty($this->input->post('alamat')) )
        {
            $where[] = " LOWER(alamat) LIKE '%".strtolower($this->input->post('alamat'))."%'";
        }
        if( !empty($this->input->post('telepon')) )
        {
            $where[] = " LOWER(telepon) LIKE '%".strtolower($this->input->post('telepon'))."%'";
        }
        if( !empty($this->input->post('npwp')) )
        {
            $where[] = " LOWER(npwp) LIKE '%".strtolower($this->input->post('npwp'))."%'";
        }
        if( !empty($this->input->post('nama_rek_bank')) )
        {
            $where[] = " LOWER(nama_rek_bank) LIKE '%".strtolower($this->input->post('nama_rek_bank'))."%'";
        }
        if( !empty($this->input->post('no_rek_bank')) )
        {
            $where[] = " LOWER(no_rek_bank) LIKE '%".strtolower($this->input->post('no_rek_bank'))."%'";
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

}

/* End of file MasterRekananModel.php */
/* Location: ./application/models/MasterRekananModel.php */
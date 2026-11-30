<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ShbKelompokModel extends MY_Model
{
    public $table       = 'shb_kelompok';
    public $primary_key = 'id_shb_kelompok';
    public $label       = 'kd_shb_kelompok';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_shb_kelompok'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
        $this->has_one['shbAkun'] = array('shbAkunModel','id_shb_akun','shb_akun_id');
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
        $dataOrder[$i++] = 'kd_shb_kelompok';
        $dataOrder[$i++] = 'nama_shb_kelompok';
        $dataOrder[$i++] = 'shb_akun_id'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('kd_shb_kelompok')) )
        {
            $where[] = " LOWER(kd_shb_kelompok) LIKE '%".strtolower($this->input->post('kd_shb_kelompok'))."%'";
        }
        if( !empty($this->input->post('nama_shb_kelompok')) )
        {
            $where[] = " LOWER(nama_shb_kelompok) LIKE '%".strtolower($this->input->post('nama_shb_kelompok'))."%'";
        }
        if( !empty($this->input->post('shb_akun_id')) )
        {
            $where[] = " shb_akun_id = ". $this->input->post('shb_akun_id');
        }

        $q .= "
    		LEFT JOIN shb_akun ON shb_akun_id = id_shb_akun ";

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

/* End of file ShbKelompokModel.php */
/* Location: ./application/models/ShbKelompokModel.php */
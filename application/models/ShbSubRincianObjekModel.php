<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ShbSubRincianObjekModel extends MY_Model
{
    public $table       = 'shb_sub_rincian_objek';
    public $primary_key = 'id_shb_sub_rincian_objek';
    public $label       = 'kd_shb_sub_rincian_objek';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_shb_sub_rincian_objek'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
        $this->has_one['shbRincianObjek'] = array('shbRincianObjekModel','id_shb_rincian_objek','shb_rincian_objek_id');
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
        $dataOrder[$i++] = 'kd_shb_sub_rincian_objek';
        $dataOrder[$i++] = 'nama_shb_sub_rincian_objek';
        $dataOrder[$i++] = 'shb_rincian_objek_id'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('kd_shb_sub_rincian_objek')) )
        {
            $where[] = " LOWER(kd_shb_sub_rincian_objek) LIKE '%".strtolower($this->input->post('kd_shb_sub_rincian_objek'))."%'";
        }
        if( !empty($this->input->post('nama_shb_sub_rincian_objek')) )
        {
            $where[] = " LOWER(nama_shb_sub_rincian_objek) LIKE '%".strtolower($this->input->post('nama_shb_sub_rincian_objek'))."%'";
        }
        if( !empty($this->input->post('shb_rincian_objek_id')) )
        {
            $where[] = " shb_rincian_objek_id = ". $this->input->post('shb_rincian_objek_id');
        }

        $q .= "
    		LEFT JOIN shb_rincian_objek ON shb_rincian_objek_id = id_shb_rincian_objek ";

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

/* End of file ShbSubRincianObjekModel.php */
/* Location: ./application/models/ShbSubRincianObjekModel.php */
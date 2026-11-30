<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class UsersPptkModel extends MY_Model
{
    public $table       = 'users_pptk';
    public $primary_key = 'id_users_pptk';
    public $label       = 'pegawai_id';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_users_pptk'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
        $this->has_one['anggaranPptk'] = array('anggaranPptkModel','id_anggaran_pptk','pptk_id');
        $this->has_one['pegawai'] = array('pegawaiModel','id_pegawai','pegawai_id');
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
        $dataOrder[$i++] = 'pptk_id';
        $dataOrder[$i++] = 'pegawai_id';
        $dataOrder[$i++] = 'satker_id'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('pptk_id')) )
        {
            $where[] = " pptk_id = ". $this->input->post('pptk_id');
        }
        if( !empty($this->input->post('pegawai_id')) )
        {
            $where[] = " pegawai_id = ". $this->input->post('pegawai_id');
        }
        if( !empty($this->input->post('satker_id')) )
        {
            $where[] = " LOWER(satker_id) LIKE '%".strtolower($this->input->post('satker_id'))."%'";
        }

        $q .= "
    		LEFT JOIN anggaran_pptk ON pptk_id = id_anggaran_pptk
    		LEFT JOIN pegawai ON $this->table.pegawai_id = id_pegawai ";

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
    public function getPptk($wilayahId,$userId)
    {
        $where = array('satker_id'=>$wilayahId,'pegawai_id'=>$userId);
        $qr = $this->db->get_where('users_pptk', $where);
        $r = $this->cekRows($qr);
        $pptk= [];
        if($r){
            foreach ($r as $k) {
                $pptk[] = $k->pptk_id;
            }
        }
        return $pptk;
    }

}

/* End of file UsersPptkModel.php */
/* Location: ./application/models/UsersPptkModel.php */
<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class AladhineSuratTugasPelaksanaModel extends MY_Model
{
    public $table       = 'aladhine_surat_tugas_pelaksana';
    public $primary_key = 'id_aladhine_surat_tugas_pelaksana';
    public $label       = 'id_aladhine_surat_tugas_pelaksana';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array(''); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
        $this->has_one['aladhineSuratTugas'] = array('aladhineSuratTugasModel','id_aladhine_surat_tugas','aladhine_surat_tugas_id');
        $this->has_one['aladhineMasterPeranDalamTim'] = array('aladhineMasterPeranDalamTimModel','id_aladhine_master_peran_dalam_tim','peran_dalam_tim');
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
        $dataOrder[$i++] = 'id_aladhine_surat_tugas_pelaksana';
        $dataOrder[$i++] = 'pegawai_id';
        $dataOrder[$i++] = 'peran_dalam_tim';
        $dataOrder[$i++] = 'aladhine_surat_tugas_id';
        $dataOrder[$i++] = 'status_kordinator'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('id_aladhine_surat_tugas_pelaksana')) )
        {
            $where[] = " LOWER(id_aladhine_surat_tugas_pelaksana) LIKE '%".strtolower($this->input->post('id_aladhine_surat_tugas_pelaksana'))."%'";
        }
        if( !empty($this->input->post('pegawai_id')) )
        {
            $where[] = " pegawai_id = ". $this->input->post('pegawai_id');
        }
        if( !empty($this->input->post('peran_dalam_tim')) )
        {
            $where[] = " peran_dalam_tim = ". $this->input->post('peran_dalam_tim');
        }
        if( !empty($this->input->post('aladhine_surat_tugas_id')) )
        {
            $where[] = " aladhine_surat_tugas_id = ". $this->input->post('aladhine_surat_tugas_id');
        }
        if( !empty($this->input->post('status_kordinator')) )
        {
            $where[] = " LOWER(status_kordinator) LIKE '%".strtolower($this->input->post('status_kordinator'))."%'";
        }

        $q .= "
    		LEFT JOIN aladhine_surat_tugas ON aladhine_surat_tugas_id = id_aladhine_surat_tugas
    		LEFT JOIN aladhine_master_peran_dalam_tim ON peran_dalam_tim = id_aladhine_master_peran_dalam_tim
    		LEFT JOIN pegawai ON pegawai_id = id_pegawai ";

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

/* End of file AladhineSuratTugasPelaksanaModel.php */
/* Location: ./application/models/AladhineSuratTugasPelaksanaModel.php */
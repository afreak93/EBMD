<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class AladhineSuratTugasJadwalModel extends MY_Model
{
    public $table       = 'aladhine_surat_tugas_jadwal';
    public $primary_key = 'id_aladhine_surat_tugas_jadwal';
    public $label       = 'aladhine_surat_tugas_id';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_aladhine_surat_tugas_jadwal'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
        $this->has_one['aladhineSuratTugas'] = array('aladhineSuratTugasModel','id_aladhine_surat_tugas','aladhine_surat_tugas_id');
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
        $dataOrder[$i++] = 'aladhine_surat_tugas_id';
        $dataOrder[$i++] = 'pegawai_id';
        $dataOrder[$i++] = 'tgl_pelaksana'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('aladhine_surat_tugas_id')) )
        {
            $where[] = " aladhine_surat_tugas_id = ". $this->input->post('aladhine_surat_tugas_id');
        }
        if( !empty($this->input->post('pegawai_id')) )
        {
            $where[] = " LOWER(pegawai_id) LIKE '%".strtolower($this->input->post('pegawai_id'))."%'";
        }
        if( !empty($this->input->post('tgl_pelaksana_start')) )
        {
            $where[] = " tgl_pelaksana >= '". $this->input->post('tgl_pelaksana_start') . "'";
        }
        if( !empty($this->input->post('tgl_pelaksana_end')) )
        {
            $where[] = " tgl_pelaksana <= '". $this->input->post('tgl_pelaksana_end') . "'";
        }

        $q .= "
    		LEFT JOIN aladhine_surat_tugas ON aladhine_surat_tugas_id = id_aladhine_surat_tugas ";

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

/* End of file AladhineSuratTugasJadwalModel.php */
/* Location: ./application/models/AladhineSuratTugasJadwalModel.php */
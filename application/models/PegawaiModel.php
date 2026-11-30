<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class PegawaiModel extends MY_Model
{
    public $table       = 'pegawai';
    public $primary_key = 'id_pegawai';
    public $label       = 'nama_pegawai';
    public $nama_pegawai = 'nama_pegawai';
    public $pangkat     = 'pangkat';
    public $golongan    = 'gol_ruang';
    public $jabatan     = 'jabatan';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_pegawai'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
        $this->has_one['masterLokasi'] = array('masterLokasiModel','id_master_lokasi','kode_lokasi');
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
        $dataOrder[$i++] = 'nip';
        $dataOrder[$i++] = 'nama_pegawai';
        $dataOrder[$i++] = 'gol_ruang';
        $dataOrder[$i++] = 'jabatan'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('nip')) )
        {
            $where[] = " LOWER(nip) LIKE '%".strtolower($this->input->post('nip'))."%'";
        }
        if( !empty($this->input->post('nama_pegawai')) )
        {
            $where[] = " LOWER(nama_pegawai) LIKE '%".strtolower($this->input->post('nama_pegawai'))."%'";
        }
        if( !empty($this->input->post('gol_ruang')) )
        {
            $where[] = " LOWER(gol_ruang) LIKE '%".strtolower($this->input->post('gol_ruang'))."%'";
        }
        if( !empty($this->input->post('jabatan')) )
        {
            $where[] = " LOWER(jabatan) LIKE '%".strtolower($this->input->post('jabatan'))."%'";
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

     public function insert_data($data)
    {
        $data_insert = array(
            'created_by' => $this->jwt->user_id,
            'created_at' => date('Y-m-d H:i:s')
        );
        $this->db->insert('pegawai',array_merge($data,$data_insert));
        return $this->db->affected_rows();
    }

    public function update_data($data,$id)
    {
        $data_update = array(
            'updated_by' => $this->jwt->user_id,
            'updated_at' => date('Y-m-d H:i:s')
        );
        $this->db->where('id_pegawai', $id);
        $this->db->update('pegawai',array_merge($data,$data_update));
        return $this->db->affected_rows();
    }

}

/* End of file PegawaiModel.php */
/* Location: ./application/models/PegawaiModel.php */
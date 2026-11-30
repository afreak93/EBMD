<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class AladhineSpjJadwalOneWayModel extends MY_Model
{
    public $table       = 'aladhine_spj_jadwal_one_way';
    public $primary_key = 'id_aladhine_spj_jadwal_one_way';
    public $label       = 'aladhine_spj_id';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_aladhine_spj_jadwal_one_way'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
        $this->has_one['aladhineSpj'] = array('aladhineSpjModel','id_aladhine_spj','aladhine_spj_id');
    }
    
    // get dataTable
    function getData($spjId) 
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
        $dataOrder[$i++] = 'pegawai_id';
        $dataOrder[$i++] = 'nama_penerima';
        $dataOrder[$i++] = 'nip_penerima';
        $dataOrder[$i++] = 'jabatan_penerima';
        $dataOrder[$i++] = 'pangkat_penerima';
        $dataOrder[$i++] = 'golongan_penerima';
        $dataOrder[$i++] = 'peran_dalam_tim';
        $dataOrder[$i++] = 'npwp';
        $dataOrder[$i++] = 'nama_bank';
        $dataOrder[$i++] = 'no_rek_bank';
        $dataOrder[$i++] = 'tipe_pelaksana';
        $dataOrder[$i++] = 'tgl_pelaksana';
        $dataOrder[$i++] = 'kd_rekening';
        $dataOrder[$i++] = 'uraian_rincian';
        $dataOrder[$i++] = 'jumlah';
        $dataOrder[$i++] = 'satuan';
        $dataOrder[$i++] = 'uang_harian';
        $dataOrder[$i++] = 'uang_representasi';
        $dataOrder[$i++] = 'urutan'; 

        $q = "SELECT * FROM $this->table ";
        $where[] = " aladhine_spj_id = '".$spjId."'";
        
        if( !empty($this->input->post('aladhine_spj_id')) )
        {
            $where[] = " aladhine_spj_id = ". $this->input->post('aladhine_spj_id');
        }
        if( !empty($this->input->post('pegawai_id')) )
        {
            $where[] = " LOWER(pegawai_id) LIKE '%".strtolower($this->input->post('pegawai_id'))."%'";
        }
        if( !empty($this->input->post('nama_penerima')) )
        {
            $where[] = " LOWER(nama_penerima) LIKE '%".strtolower($this->input->post('nama_penerima'))."%'";
        }
        if( !empty($this->input->post('nip_penerima')) )
        {
            $where[] = " LOWER(nip_penerima) LIKE '%".strtolower($this->input->post('nip_penerima'))."%'";
        }
        if( !empty($this->input->post('jabatan_penerima')) )
        {
            $where[] = " LOWER(jabatan_penerima) LIKE '%".strtolower($this->input->post('jabatan_penerima'))."%'";
        }
        if( !empty($this->input->post('pangkat_penerima')) )
        {
            $where[] = " LOWER(pangkat_penerima) LIKE '%".strtolower($this->input->post('pangkat_penerima'))."%'";
        }
        if( !empty($this->input->post('golongan_penerima')) )
        {
            $where[] = " LOWER(golongan_penerima) LIKE '%".strtolower($this->input->post('golongan_penerima'))."%'";
        }
        if( !empty($this->input->post('peran_dalam_tim')) )
        {
            $where[] = " LOWER(peran_dalam_tim) LIKE '%".strtolower($this->input->post('peran_dalam_tim'))."%'";
        }
        if( !empty($this->input->post('npwp')) )
        {
            $where[] = " LOWER(npwp) LIKE '%".strtolower($this->input->post('npwp'))."%'";
        }
        if( !empty($this->input->post('nama_bank')) )
        {
            $where[] = " LOWER(nama_bank) LIKE '%".strtolower($this->input->post('nama_bank'))."%'";
        }
        if( !empty($this->input->post('no_rek_bank')) )
        {
            $where[] = " LOWER(no_rek_bank) LIKE '%".strtolower($this->input->post('no_rek_bank'))."%'";
        }
        if( !empty($this->input->post('tipe_pelaksana')) )
        {
            $where[] = " LOWER(tipe_pelaksana) LIKE '%".strtolower($this->input->post('tipe_pelaksana'))."%'";
        }
        if( !empty($this->input->post('tgl_pelaksana_start')) )
        {
            $where[] = " tgl_pelaksana >= '". $this->input->post('tgl_pelaksana_start') . "'";
        }
        if( !empty($this->input->post('tgl_pelaksana_end')) )
        {
            $where[] = " tgl_pelaksana <= '". $this->input->post('tgl_pelaksana_end') . "'";
        }
        if( !empty($this->input->post('kd_rekening')) )
        {
            $where[] = " LOWER(kd_rekening) LIKE '%".strtolower($this->input->post('kd_rekening'))."%'";
        }
        if( !empty($this->input->post('uraian_rincian')) )
        {
            $where[] = " LOWER(uraian_rincian) LIKE '%".strtolower($this->input->post('uraian_rincian'))."%'";
        }
        if( !empty($this->input->post('jumlah')) )
        {
            $where[] = " LOWER(jumlah) LIKE '%".strtolower($this->input->post('jumlah'))."%'";
        }
        if( !empty($this->input->post('satuan')) )
        {
            $where[] = " LOWER(satuan) LIKE '%".strtolower($this->input->post('satuan'))."%'";
        }
        if( !empty($this->input->post('uang_harian')) )
        {
            $where[] = " LOWER(uang_harian) LIKE '%".strtolower($this->input->post('uang_harian'))."%'";
        }
        if( !empty($this->input->post('uang_representasi')) )
        {
            $where[] = " LOWER(uang_representasi) LIKE '%".strtolower($this->input->post('uang_representasi'))."%'";
        }
        if( !empty($this->input->post('urutan')) )
        {
            $where[] = " LOWER(urutan) LIKE '%".strtolower($this->input->post('urutan'))."%'";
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

/* End of file AladhineSpjJadwalOneWayModel.php */
/* Location: ./application/models/AladhineSpjJadwalOneWayModel.php */
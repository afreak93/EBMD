<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ValidasiPengajuanModel extends MY_Model
{
    public $table       = 'pemeliharaan_pengajuan';
    public $primary_key = 'id_pemeliharaan_pengajuan';
    public $label       = 'no_pengajuan';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_pemeliharaan_pengajuan'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
        $this->has_one['dataAlatAngkutan'] = array('dataAlatAngkutanModel','id_data_alat_angkutan','kendaraan_id');
        $this->has_one['pemeliharaanJenis'] = array('pemeliharaanJenisModel','id_pemeliharaan_jenis','pemeliharaan_jenis_id');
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
        $dataOrder[$i++] = 'tgl_pengajuan';
        $dataOrder[$i++] = 'no_pengajuan';
        $dataOrder[$i++] = 'kendaraan_id';
        $dataOrder[$i++] = 'pemeliharaan_jenis_id';
        
        $dataOrder[$i++] = 'uraian';
        $dataOrder[$i++] = 'status_pengajuan'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('no_pengajuan')) )
        {
            $where[] = " LOWER(no_pengajuan) LIKE '%".strtolower($this->input->post('no_pengajuan'))."%'";
        }
        if( !empty($this->input->post('kendaraan_id')) )
        {
            $where[] = " kendaraan_id = ". $this->input->post('kendaraan_id');
        }
        if( !empty($this->input->post('pemeliharaan_jenis_id')) )
        {
            $where[] = " pemeliharaan_jenis_id = ". $this->input->post('pemeliharaan_jenis_id');
        }
        if( !empty($this->input->post('tgl_pengajuan_start')) )
        {
            $where[] = " tgl_pengajuan >= '". $this->input->post('tgl_pengajuan_start') . "'";
        }
        if( !empty($this->input->post('tgl_pengajuan_end')) )
        {
            $where[] = " tgl_pengajuan <= '". $this->input->post('tgl_pengajuan_end') . "'";
        }
        if( !empty($this->input->post('uraian')) )
        {
            $where[] = " LOWER(uraian) LIKE '%".strtolower($this->input->post('uraian'))."%'";
        }
        if( !empty($this->input->post('status_pengajuan')) )
        {
            $where[] = " LOWER(status_pengajuan) LIKE '%".strtolower($this->input->post('status_pengajuan'))."%'";
        }

        $q .= "
    		LEFT JOIN data_alat_angkutan ON kendaraan_id = id_data_alat_angkutan
    		LEFT JOIN pemeliharaan_jenis ON pemeliharaan_jenis_id = id_pemeliharaan_jenis ";
            $where[] = "status_pengajuan = '0' ";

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

     public function getNoPengajuan()
    {
        // $d = $this->where('satker_id', $this->jwt->satker_id)->order_by('creation_date', 'desc')->get();
        $d = $this->order_by('created_at', 'desc')->get();

        if ( $d ) 
        {
            $noUrut = substr($d->no_pengajuan,0,5);
        }
        else
        {
            $noUrut = 0;
        }
        $no_urut = sprintf("%05s", ++$noUrut);
        // return [$no_urut, "/PENGAJUAN/".$this->jwt->satker_id."/".date('Y')];  
        return [$no_urut, "/PENGAJUAN/".date('Y')];        
    }

     public function insert_data($data)
    {
        $this->db->insert('pemeliharaan_pengajuan', $data);
        return $this->db->affected_rows();
    }


}

/* End of file PemeliharaanPengajuanModel.php */
/* Location: ./application/models/PemeliharaanPengajuanModel.php */
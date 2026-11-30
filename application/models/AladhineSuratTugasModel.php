<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class AladhineSuratTugasModel extends MY_Model
{
    public $table       = 'aladhine_surat_tugas';
    public $primary_key = 'id_aladhine_surat_tugas';
    public $label       = 'no_surat';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_aladhine_surat_tugas'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
        $this->has_one['pegawai'] = array('pegawaiModel','id_pegawai','kordinator_pegawai_id');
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
        $dataOrder[$i++] = 'no_surat';
        $dataOrder[$i++] = 'tgl_surat';
        $dataOrder[$i++] = 'uraian_keperluan';
        $dataOrder[$i++] = 'tgl_awal_pelaksanaan';
        $dataOrder[$i++] = 'tgl_akhir_pelaksanaan';
        $dataOrder[$i++] = 'kordinator_pegawai_id';
        $dataOrder[$i++] = 'alamat_tujuan';
        $dataOrder[$i++] = 'status_spj';
        $dataOrder[$i++] = 'satker_id';
        $dataOrder[$i++] = 'pptk_id';
        $dataOrder[$i++] = 'kd_sub_kegiatan';
        $dataOrder[$i++] = 'kd_rekening'; 

        $q = "SELECT * FROM $this->table ";
        
        if($this->jwt->group_id === '999' )
        {
            $cond = array('satker_id'=>$this->jwt->wilayah_id,'pegawai_id'=>$this->jwt->email);
            $qr = $this->db->get_where('users_pptk', $cond)->result();
            $pptk= [];
            if($qr){
                foreach ($qr as $k) {
                    $pptk[] = $k->pptk_id;
                }
            }

            if(!empty($pptk)){
                $id_pptk  = implode(',',$pptk);
                $where[] = " aladhine_surat_tugas.pptk_id IN ($id_pptk) ";
            }else{
                $where[] = " aladhine_surat_tugas.pptk_id IN ('') ";
            }
        }
        if($this->jwt->group_id === '888' )
        {
            $cond = array('satker_id'=>$this->jwt->wilayah_id,'pegawai_id'=>$this->jwt->email);
            $qr = $this->db->get_where('users_pptk', $cond)->result();
            $pptk= [];
            if($qr){
                foreach ($qr as $k) {
                    $pptk[] = $k->pptk_id;
                }
            }

            if(!empty($pptk)){
                $id_pptk  = implode(',',$pptk);
                $where[] = " aladhine_surat_tugas.pptk_id IN ($id_pptk) ";
                $where[] = " aladhine_surat_tugas.created_by = '".$this->jwt->user_id."'";
            }else{
                $where[] = " aladhine_surat_tugas.pptk_id IN ('') ";
                $where[] = " aladhine_surat_tugas.created_by = '".$this->jwt->user_id."'";
            }
        }

        if( !empty($this->input->post('no_surat')) )
        {
            $where[] = " LOWER(no_surat) LIKE '%".strtolower($this->input->post('no_surat'))."%'";
        }
        if( !empty($this->input->post('tgl_surat_start')) )
        {
            $where[] = " tgl_surat >= '". $this->input->post('tgl_surat_start') . "'";
        }
        if( !empty($this->input->post('tgl_surat_end')) )
        {
            $where[] = " tgl_surat <= '". $this->input->post('tgl_surat_end') . "'";
        }
        if( !empty($this->input->post('uraian_keperluan')) )
        {
            $where[] = " LOWER(uraian_keperluan) LIKE '%".strtolower($this->input->post('uraian_keperluan'))."%'";
        }
        if( !empty($this->input->post('tgl_awal_pelaksanaan_start')) )
        {
            $where[] = " tgl_awal_pelaksanaan >= '". $this->input->post('tgl_awal_pelaksanaan_start') . "'";
        }
        if( !empty($this->input->post('tgl_awal_pelaksanaan_end')) )
        {
            $where[] = " tgl_awal_pelaksanaan <= '". $this->input->post('tgl_awal_pelaksanaan_end') . "'";
        }
        if( !empty($this->input->post('tgl_akhir_pelaksanaan_start')) )
        {
            $where[] = " tgl_akhir_pelaksanaan >= '". $this->input->post('tgl_akhir_pelaksanaan_start') . "'";
        }
        if( !empty($this->input->post('tgl_akhir_pelaksanaan_end')) )
        {
            $where[] = " tgl_akhir_pelaksanaan <= '". $this->input->post('tgl_akhir_pelaksanaan_end') . "'";
        }
        if( !empty($this->input->post('kordinator_pegawai_id')) )
        {
            $where[] = " kordinator_pegawai_id = ". $this->input->post('kordinator_pegawai_id');
        }
        if( !empty($this->input->post('alamat_tujuan')) )
        {
            $where[] = " LOWER(alamat_tujuan) LIKE '%".strtolower($this->input->post('alamat_tujuan'))."%'";
        }
        if( !empty($this->input->post('status_spj')) )
        {
            $where[] = " LOWER(status_spj) LIKE '%".strtolower($this->input->post('status_spj'))."%'";
        }
        if( !empty($this->input->post('satker_id')) )
        {
            $where[] = " LOWER(satker_id) LIKE '%".strtolower($this->input->post('satker_id'))."%'";
        }
        if( !empty($this->input->post('pptk_id')) )
        {
            $where[] = " LOWER(pptk_id) LIKE '%".strtolower($this->input->post('pptk_id'))."%'";
        }
        if( !empty($this->input->post('kd_sub_kegiatan')) )
        {
            $where[] = " LOWER(kd_sub_kegiatan) LIKE '%".strtolower($this->input->post('kd_sub_kegiatan'))."%'";
        }
        if( !empty($this->input->post('kd_rekening')) )
        {
            $where[] = " LOWER(kd_rekening) LIKE '%".strtolower($this->input->post('kd_rekening'))."%'";
        }

        $q .= "
    		LEFT JOIN pegawai ON kordinator_pegawai_id = id_pegawai ";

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

        function getDataPelaksana($Id) 
    {
        $order  = $this->input->post('order');
        $length = $this->input->post('length');
        $start  = $this->input->post('start');

        $result['draw'] = $this->input->post('draw');
        
        $dataOrder = array();
        $where     = array();

        $i = 0;
        $dataOrder[$i++] = 'id_aladhine_surat_tugas_pelaksana';
        $dataOrder[$i++] = 'id_aladhine_master_peran_dalam_tim';
        

        $q = "SELECT id_aladhine_surat_tugas_pelaksana, id_aladhine_master_peran_dalam_tim, nama_pegawai, nama, CONCAT('NIP. ',nip) as nip, jabatan, concat(COUNT(id_aladhine_surat_tugas_jadwal),' Hari') as waktu_monitoring, status_kordinator FROM aladhine_surat_tugas_pelaksana ";
        
            $where[] = "aladhine_surat_tugas_pelaksana.aladhine_surat_tugas_id = '".$Id."'";
        

        $q .= " LEFT JOIN aladhine_surat_tugas_jadwal ON aladhine_surat_tugas_jadwal.aladhine_surat_tugas_pelaksana_id = aladhine_surat_tugas_pelaksana.id_aladhine_surat_tugas_pelaksana ";
        $q .= " LEFT JOIN aladhine_master_peran_dalam_tim ON aladhine_master_peran_dalam_tim.id_aladhine_master_peran_dalam_tim = aladhine_surat_tugas_pelaksana.peran_dalam_tim ";
         $q .= " LEFT JOIN pegawai ON pegawai.id_pegawai = aladhine_surat_tugas_pelaksana.pegawai_id  ";

        if ( count($where) > 0 ) 
        {
            $where = implode(' AND ', $where);
            $q .= " WHERE $where"; 
        }

        $q .=" GROUP BY aladhine_surat_tugas_pelaksana.pegawai_id ";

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

         public function getNoSuratTugas()
    {
        $d = $this->where('satker_id', $this->jwt->wilayah_id)->order_by('created_at', 'desc')->get();
        // $d = $this->order_by('created_at', 'desc')->get();

        if ( $d ) 
        {
            $noUrut = substr($d->no_surat,4,5);
        }
        else
        {
            $noUrut = 0;
        }
        $no_urut = sprintf("%05s", ++$noUrut);
        // return [$no_urut, "/PENGAJUAN/".$this->jwt->satker_id."/".date('Y')];  
        return $no_urut;        
    }

    public function getDataPelaksanaSuratTugas($suratTugasid)
    {
        $q = "SELECT id_aladhine_surat_tugas_pelaksana,id_aladhine_master_peran_dalam_tim,nama_pegawai, pangkat,gol_ruang as golongan,jabatan, nama, CONCAT('NIP. ',nip) as nip, jabatan, concat(COUNT(id_aladhine_surat_tugas_jadwal),' Hari') as waktu_monitoring 
        FROM aladhine_surat_tugas_pelaksana
        LEFT JOIN aladhine_surat_tugas_jadwal ON aladhine_surat_tugas_jadwal.aladhine_surat_tugas_pelaksana_id = aladhine_surat_tugas_pelaksana.id_aladhine_surat_tugas_pelaksana
        LEFT JOIN aladhine_master_peran_dalam_tim ON aladhine_master_peran_dalam_tim.id_aladhine_master_peran_dalam_tim = aladhine_surat_tugas_pelaksana.peran_dalam_tim
        LEFT JOIN pegawai ON pegawai.id_pegawai = aladhine_surat_tugas_pelaksana.pegawai_id 
        WHERE aladhine_surat_tugas_pelaksana.aladhine_surat_tugas_id = '$suratTugasid' 
        GROUP BY aladhine_surat_tugas_pelaksana.pegawai_id
        ORDER BY aladhine_surat_tugas_pelaksana.peran_dalam_tim";
        $result= $this->db->query($q);
        return $this->cekRows($result);
    
    }

     public function insert_data($data)
    {
        $this->db->insert('aladhine_surat_tugas', $data);
        return $this->db->affected_rows();
    }

}

/* End of file AladhineSuratTugasModel.php */
/* Location: ./application/models/AladhineSuratTugasModel.php */
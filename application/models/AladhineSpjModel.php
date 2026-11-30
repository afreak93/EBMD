<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class AladhineSpjModel extends MY_Model
{
    public $table       = 'aladhine_spj';
    public $primary_key = 'id_aladhine_spj';
    public $label       = 'aladhine_surat_tugas_id';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_aladhine_spj'); // ...Or you can set an array with the fields that cannot be filled by insert/update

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
        $dataOrder[$i++] = 'uraian_spj';
        $dataOrder[$i++] = 'tgl_spj';
        $dataOrder[$i++] = 'no_spj';
        $dataOrder[$i++] = 'nama_bendahara';
        $dataOrder[$i++] = 'nip_bendahara';
        $dataOrder[$i++] = 'pangkat_bendahara';
        $dataOrder[$i++] = 'golongan_bendahara';
        $dataOrder[$i++] = 'status_terima'; 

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

        $where[] = " aladhine_spj.jenis_spj = 'SpjSt' ";
        
        if( !empty($this->input->post('aladhine_surat_tugas_id')) )
        {
            $where[] = " aladhine_surat_tugas_id = ". $this->input->post('aladhine_surat_tugas_id');
        }
        if( !empty($this->input->post('uraian_spj')) )
        {
            $where[] = " LOWER(uraian_spj) LIKE '%".strtolower($this->input->post('uraian_spj'))."%'";
        }
        if( !empty($this->input->post('tgl_spj_start')) )
        {
            $where[] = " tgl_spj >= '". $this->input->post('tgl_spj_start') . "'";
        }
        if( !empty($this->input->post('tgl_spj_end')) )
        {
            $where[] = " tgl_spj <= '". $this->input->post('tgl_spj_end') . "'";
        }
        if( !empty($this->input->post('no_spj')) )
        {
            $where[] = " LOWER(no_spj) LIKE '%".strtolower($this->input->post('no_spj'))."%'";
        }
        if( !empty($this->input->post('nama_bendahara')) )
        {
            $where[] = " LOWER(nama_bendahara) LIKE '%".strtolower($this->input->post('nama_bendahara'))."%'";
        }
        if( !empty($this->input->post('nip_bendahara')) )
        {
            $where[] = " LOWER(nip_bendahara) LIKE '%".strtolower($this->input->post('nip_bendahara'))."%'";
        }
        if( !empty($this->input->post('pangkat_bendahara')) )
        {
            $where[] = " LOWER(pangkat_bendahara) LIKE '%".strtolower($this->input->post('pangkat_bendahara'))."%'";
        }
        if( !empty($this->input->post('golongan_bendahara')) )
        {
            $where[] = " LOWER(golongan_bendahara) LIKE '%".strtolower($this->input->post('golongan_bendahara'))."%'";
        }
        if( !empty($this->input->post('status_terima')) )
        {
            $where[] = " LOWER(status_terima) LIKE '%".strtolower($this->input->post('status_terima'))."%'";
        }

        $where[] = $this->table.".satker_id = '".$this->jwt->wilayah_id."'";
            if($this->jwt->group_id === '999')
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
                $where[] = " aladhine_spj.pptk_id IN ($id_pptk) ";
            }else{
                $where[] = " aladhine_spj.pptk_id IN ('') ";
            }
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


         public function getNoSpj()
    {
        $d = $this->where('satker_id', $this->jwt->wilayah_id)->order_by('created_at', 'desc')->get();
        // $d = $this->order_by('created_at', 'desc')->get();

        if ( $d ) 
        {
            $noUrut = substr($d->no_spj,4,5);
        }
        else
        {
            $noUrut = 0;
        }
        $no_urut = sprintf("%05s", ++$noUrut);
        // return [$no_urut, "/PENGAJUAN/".$this->jwt->satker_id."/".date('Y')];  
        return $no_urut;        
    }

     public function insert_data($data)
    {
        $this->db->insert('aladhine_spj', $data);
        return $this->db->affected_rows();
    }

    public function getSuratTugas($spjId)
    {
        $q = "SELECT
    aladhine_surat_tugas.no_surat,
    aladhine_surat_tugas.alamat_tujuan,
    aladhine_surat_tugas.no_surat_perjalanan_dinas,
    aladhine_surat_tugas.tgl_surat,
    aladhine_surat_tugas.jenis_surat_tugas,
    CONCAT(
        DATE_FORMAT( tgl_awal_pelaksanaan, '%d' ),
        ' ',
    IF
        (
            DATE_FORMAT( tgl_awal_pelaksanaan, '%m' )= 01,
            'Januari',
        IF
            (
                DATE_FORMAT( tgl_awal_pelaksanaan, '%m' )= 02,
                'Februari',
            IF
                (
                    DATE_FORMAT( tgl_awal_pelaksanaan, '%m' )= 03,
                    'Maret',
                IF
                    (
                        DATE_FORMAT( tgl_awal_pelaksanaan, '%m' )= 04,
                        'April',
                    IF
                        (
                            DATE_FORMAT( tgl_awal_pelaksanaan, '%m' )= 05,
                            'Mei',
                        IF
                            (
                                DATE_FORMAT( tgl_awal_pelaksanaan, '%m' )= 06,
                                'Juni',
                            IF
                                (
                                    DATE_FORMAT( tgl_awal_pelaksanaan, '%m' )= 07,
                                    'Juli',
                                IF
                                    (
                                        DATE_FORMAT( tgl_awal_pelaksanaan, '%m' )= 08,
                                        'Agustus',
                                    IF
                                        (
                                            DATE_FORMAT( tgl_awal_pelaksanaan, '%m' )= 09,
                                            'September',
                                        IF
                                            (
                                                DATE_FORMAT( tgl_awal_pelaksanaan, '%m' )= 10,
                                                'Oktober',
                                            IF
                                                ( DATE_FORMAT( tgl_awal_pelaksanaan, '%m' )= 11, 'November', IF ( DATE_FORMAT( tgl_awal_pelaksanaan, '%m' )= 12, 'Desember', '' ) ) 
                                            ) 
                                        ) 
                                    ) 
                                ) 
                            ) 
                        ) 
                    ) 
                ) 
            ) 
        ),
        ' - ',
        DATE_FORMAT( tgl_akhir_pelaksanaan, '%d' ),
        ' ',
    IF
        (
            DATE_FORMAT( tgl_akhir_pelaksanaan, '%m' )= 01,
            'Januari',
        IF
            (
                DATE_FORMAT( tgl_akhir_pelaksanaan, '%m' )= 02,
                'Februari',
            IF
                (
                    DATE_FORMAT( tgl_akhir_pelaksanaan, '%m' )= 03,
                    'Maret',
                IF
                    (
                        DATE_FORMAT( tgl_akhir_pelaksanaan, '%m' )= 04,
                        'April',
                    IF
                        (
                            DATE_FORMAT( tgl_akhir_pelaksanaan, '%m' )= 05,
                            'Mei',
                        IF
                            (
                                DATE_FORMAT( tgl_akhir_pelaksanaan, '%m' )= 06,
                                'Juni',
                            IF
                                (
                                    DATE_FORMAT( tgl_akhir_pelaksanaan, '%m' )= 07,
                                    'Juli',
                                IF
                                    (
                                        DATE_FORMAT( tgl_akhir_pelaksanaan, '%m' )= 08,
                                        'Agustus',
                                    IF
                                        (
                                            DATE_FORMAT( tgl_akhir_pelaksanaan, '%m' )= 09,
                                            'September',
                                        IF
                                            (
                                                DATE_FORMAT( tgl_akhir_pelaksanaan, '%m' )= 10,
                                                'Oktober',
                                            IF
                                                ( DATE_FORMAT( tgl_akhir_pelaksanaan, '%m' )= 11, 'November', IF ( DATE_FORMAT( tgl_akhir_pelaksanaan, '%m' )= 12, 'Desember', '' ) ) 
                                            ) 
                                        ) 
                                    ) 
                                ) 
                            ) 
                        ) 
                    ) 
                ) 
            ) 
        ),' ',DATE_FORMAT( tgl_akhir_pelaksanaan, '%Y' ) 
    ) AS tgl_pelaksana,
    uraian_keperluan,
    CONCAT(IF
        (
            DATE_FORMAT( tgl_akhir_pelaksanaan, '%m' )= 01,
            'Januari',
        IF
            (
                DATE_FORMAT( tgl_akhir_pelaksanaan, '%m' )= 02,
                'Februari',
            IF
                (
                    DATE_FORMAT( tgl_akhir_pelaksanaan, '%m' )= 03,
                    'Maret',
                IF
                    (
                        DATE_FORMAT( tgl_akhir_pelaksanaan, '%m' )= 04,
                        'April',
                    IF
                        (
                            DATE_FORMAT( tgl_akhir_pelaksanaan, '%m' )= 05,
                            'Mei',
                        IF
                            (
                                DATE_FORMAT( tgl_akhir_pelaksanaan, '%m' )= 06,
                                'Juni',
                            IF
                                (
                                    DATE_FORMAT( tgl_akhir_pelaksanaan, '%m' )= 07,
                                    'Juli',
                                IF
                                    (
                                        DATE_FORMAT( tgl_akhir_pelaksanaan, '%m' )= 08,
                                        'Agustus',
                                    IF
                                        (
                                            DATE_FORMAT( tgl_akhir_pelaksanaan, '%m' )= 09,
                                            'September',
                                        IF
                                            (
                                                DATE_FORMAT( tgl_akhir_pelaksanaan, '%m' )= 10,
                                                'Oktober',
                                            IF
                                                ( DATE_FORMAT( tgl_akhir_pelaksanaan, '%m' )= 11, 'November', IF ( DATE_FORMAT( tgl_akhir_pelaksanaan, '%m' )= 12, 'Desember', '' ) ) 
                                            ) 
                                        ) 
                                    ) 
                                ) 
                            ) 
                        ) 
                    ) 
                ) 
            ) 
        ),' ',DATE_FORMAT( tgl_akhir_pelaksanaan, '%Y' ))  AS bulan,
        aladhine_surat_tugas.kordinator_pegawai_id,
        anggaran_kegiatan.nama_kegiatan,nama_sub_kegiatan,anggaran_kegiatan.kd_rekening,anggaran_kegiatan.nama_rekening,
        aladhine_spj.tgl_spj,
        aladhine_spj.no_spj,
        aladhine_spj.no_spj_bku,
        aladhine_spj.satker_id,
        aladhine_spj.pptk_id,
        aladhine_spj.kd_sub_kegiatan as kd_sub_kegiatan_spj,
        aladhine_surat_tugas.nama_ttd,
        aladhine_surat_tugas.nip_ttd,
        aladhine_surat_tugas.pangkat_ttd,
        aladhine_surat_tugas.jab_ttd,
        aladhine_surat_tugas.gol_ttd
FROM
    aladhine_spj
    INNER JOIN aladhine_surat_tugas ON aladhine_surat_tugas.id_aladhine_surat_tugas = aladhine_spj.aladhine_surat_tugas_id 
    INNER JOIN anggaran_kegiatan ON anggaran_kegiatan.kd_sub_kegiatan=aladhine_surat_tugas.kd_sub_kegiatan AND anggaran_kegiatan.kd_rekening = aladhine_surat_tugas.kd_rekening AND anggaran_kegiatan.kd_subunit=aladhine_surat_tugas.satker_id
    
WHERE
    aladhine_spj.id_aladhine_spj = '$spjId'";
        $r = $this->db->query($q);
        return $this->cekRow($r);
    }

    public function delete_data($id)
    {
        $this->db->trans_start();
        $this->db->trans_strict(); 
        $q= $this->db->get_where('aladhine_spj',['id_aladhine_spj'=>$id])->result();
        foreach ($q as $k) {
            $stId[]=$k->aladhine_surat_tugas_id;
        }
        $this->db->where('id_aladhine_spj', $id);
        $this->db->delete('aladhine_spj');
        $this->db->where_in('id_aladhine_surat_tugas',$stId);
        $this->db->update('aladhine_surat_tugas',['status_spj'=>'0']);

        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE){
            return FALSE;
        }else{
            return TRUE;
        }
    }



}

/* End of file AladhineSpjModel.php */
/* Location: ./application/models/AladhineSpjModel.php */
<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class AladhineSpjJadwalModel extends MY_Model
{
    public $table       = 'aladhine_spj_jadwal';
    public $primary_key = 'id_aladhine_spj_jadwal';
    public $label       = 'aladhine_spj_id';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_aladhine_spj_jadwal'); // ...Or you can set an array with the fields that cannot be filled by insert/update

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
        $dataOrder[$i++] = 'npwp';
        $dataOrder[$i++] = 'nama_bank';
        $dataOrder[$i++] = 'no_rek_bank';
        $dataOrder[$i++] = 'tipe_pelaksana';
        $dataOrder[$i++] = 'tgl_pelaksana';
        $dataOrder[$i++] = 'jumlah';
        $dataOrder[$i++] = 'satuan';
        $dataOrder[$i++] = 'uang_harian';
        $dataOrder[$i++] = 'uang_representasi'; 

        $q = "SELECT * FROM $this->table ";

        $where[] = " aladhine_spj_id = ". $spjId;
        
      
        if( !empty($this->input->post('pegawai_id')) )
        {
            $where[] = " LOWER(pegawai_id) LIKE '%".strtolower($this->input->post('pegawai_id'))."%'";
        }
        if( !empty($this->input->post('nama_penerima')) )
        {
            $where[] = " LOWER(nama_penerima) LIKE '%".strtolower($this->input->post('nama_penerima'))."%'";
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

    public function getPelaksana($spjId)
    {
        $q = "SELECT
    pegawai_id,
    nama_penerima,
    nip_penerima,
    jabatan_penerima,
    golongan_penerima,
    pangkat_penerima,
    npwp,
    nama_bank,
    no_rek_bank,
    tgl_pelaksana,
    hari,
    uang_harian,
    d_uang_harian,
    d_uang_representasi,
    sum( total ) AS total,
    uraian_spj,
    nama_bendahara,
    nip_bendahara,
    golongan_bendahara,
    pangkat_bendahara,
    nama_pptk,
    nip_pptk,
    golongan_pptk,
    pangkat_pptk,
    peran_dalam_tim 
FROM
    (
    SELECT
        id_aladhine_spj_jadwal,
        pegawai_id,
        nama_penerima,
        nip_penerima,
        jabatan_penerima,
        golongan_penerima,
        pangkat_penerima,
        npwp,
        nama_bank,
        no_rek_bank,
        CONCAT(GROUP_CONCAT(CONCAT(DATE_FORMAT(tgl_pelaksana,'%d'),'-',DATE_FORMAT(tgl_pelaksana,'%m'))),'/',DATE_FORMAT(tgl_pelaksana,'%Y')) AS tgl_pelaksana,
        COUNT( id_aladhine_spj_jadwal ) AS hari,
        ( uang_harian + uang_representasi ) uang_harian,
        uang_harian AS d_uang_harian,
        uang_representasi AS d_uang_representasi,
        (
        COUNT( id_aladhine_spj_jadwal )* ( uang_harian + uang_representasi )) AS total,
        aladhine_spj.uraian_spj,
        aladhine_spj.nama_bendahara,
        aladhine_spj.nip_bendahara,
        aladhine_spj.golongan_bendahara,
        aladhine_spj.pangkat_bendahara,
        aladhine_spj.nama_pptk,
        aladhine_spj.nip_pptk,
        aladhine_spj.golongan_pptk,
        aladhine_spj.pangkat_pptk,
        peran_dalam_tim 
    FROM
        aladhine_spj_jadwal
        INNER JOIN aladhine_spj ON aladhine_spj.id_aladhine_spj = aladhine_spj_jadwal.aladhine_spj_id 
    WHERE
        aladhine_spj_id = '$spjId' 
    GROUP BY
        pegawai_id,
        uraian_rincian 
        UNION ALL
     SELECT
        '' AS id_aladhine_spj_jadwal,
        pegawai_id,
        nama_penerima,
        nip_penerima,
        jabatan_penerima,
        golongan_penerima,
        pangkat_penerima,
        npwp,
        nama_bank,
        no_rek_bank,
        CONCAT(GROUP_CONCAT(CONCAT(DATE_FORMAT(tgl_pelaksana,'%d'),'-',DATE_FORMAT(tgl_pelaksana,'%m'))),'/',DATE_FORMAT(tgl_pelaksana,'%Y'))  AS tgl_pelaksana,
        0 AS hari,
        uang_harian AS uang_harian,
        uang_harian AS d_uang_harian,
        uang_representasi AS d_uang_representasi,
        uang_harian  AS total,
        aladhine_spj.uraian_spj,
        aladhine_spj.nama_bendahara,
        aladhine_spj.nip_bendahara,
        aladhine_spj.golongan_bendahara,
        aladhine_spj.pangkat_bendahara,
        aladhine_spj.nama_pptk,
        aladhine_spj.nip_pptk,
        aladhine_spj.golongan_pptk,
        aladhine_spj.pangkat_pptk,
        peran_dalam_tim 
    FROM
        aladhine_spj_jadwal_one_way
        INNER JOIN aladhine_spj ON aladhine_spj.id_aladhine_spj = aladhine_spj_jadwal_one_way.aladhine_spj_id 
    WHERE
        aladhine_spj_id = '$spjId' 
    GROUP BY
        id_aladhine_spj_jadwal_one_way,
        pegawai_id,
        uraian_rincian 
    ) X 
GROUP BY
    X.pegawai_id 
ORDER BY
    X.peran_dalam_tim,
    X.id_aladhine_spj_jadwal";
        $r= $this->db->query($q);
        return $this->cekRows($r);
    }

    public function getPelaksanaRincian($spjId)
    {
        $q = "
        SELECT * from (
        SELECT
                        urutan,
            pegawai_id,
            uraian_rincian,
            COUNT( id_aladhine_spj_jadwal ) AS hari,
            (uang_harian+uang_representasi) uang_harian,
            uang_harian AS d_uang_harian,
            uang_representasi AS d_uang_representasi,
            (COUNT( id_aladhine_spj_jadwal )* (uang_harian+uang_representasi)) AS total,
            peran_dalam_tim,
            '1' as jenis
            
        FROM
            aladhine_spj_jadwal 
                        INNER JOIN aladhine_spj ON aladhine_spj.id_aladhine_spj = aladhine_spj_jadwal.aladhine_spj_id
        WHERE
            aladhine_spj_id = '$spjId' 
                        GROUP BY
            pegawai_id,
            uraian_rincian
      
UNION ALL
SELECT
                        urutan,
            pegawai_id,
            uraian_rincian,
            jumlah AS hari,
            uang_harian uang_harian,
            uang_harian AS d_uang_harian,
            uang_representasi AS d_uang_representasi,
            uang_harian AS total,
            peran_dalam_tim,
            '2' as jenis
            
        FROM
            aladhine_spj_jadwal_one_way 
                        INNER JOIN aladhine_spj ON aladhine_spj.id_aladhine_spj = aladhine_spj_jadwal_one_way.aladhine_spj_id
        WHERE
            aladhine_spj_id = '$spjId' 
  

        ORDER BY
            peran_dalam_tim 
            ) XX ORDER BY XX.pegawai_id,
                        XX.urutan
            ";
        $r= $this->db->query($q);
        return $this->cekRows($r);
    }

 public function getPeserta($spjId='')
 {
    $q = " SELECT DISTINCT(id_pegawai),nip as nip_penerima,nama_pegawai as nama_penerima FROM `aladhine_surat_tugas_pelaksana`
INNER JOIN pegawai ON pegawai.id_pegawai = aladhine_surat_tugas_pelaksana.pegawai_id
INNER JOIN aladhine_surat_tugas ON aladhine_surat_tugas.id_aladhine_surat_tugas = aladhine_surat_tugas_pelaksana.aladhine_surat_tugas_id
INNER JOIN aladhine_spj ON aladhine_spj.aladhine_surat_tugas_id = aladhine_surat_tugas.id_aladhine_surat_tugas
WHERE aladhine_spj.id_aladhine_spj = '$spjId' ORDER BY aladhine_surat_tugas_pelaksana.id_aladhine_surat_tugas_pelaksana ";
    $r = $this->db->query($q);
    return $this->cekRows($r);
 }


  public function getPesertaSpj($spjId='')
 {
     $this->db->select('DISTINCT(pegawai_id),nip_penerima,nama_penerima');
    $r = $this->db->get_where('aladhine_spj_jadwal',['aladhine_spj_id'=>$spjId]);
    return $this->cekRows($r);
 }




 public function getPesertaNoPelapor($spjId='')
 {
    $q = " SELECT DISTINCT(id_pegawai),nip as nip_penerima,nama_pegawai as nama_penerima FROM `aladhine_surat_tugas_pelaksana`
INNER JOIN pegawai ON pegawai.id_pegawai = aladhine_surat_tugas_pelaksana.pegawai_id
INNER JOIN aladhine_surat_tugas ON aladhine_surat_tugas.id_aladhine_surat_tugas = aladhine_surat_tugas_pelaksana.aladhine_surat_tugas_id
INNER JOIN aladhine_spj ON aladhine_spj.aladhine_surat_tugas_id = aladhine_surat_tugas.id_aladhine_surat_tugas WHERE pegawai_id NOT IN (
SELECT pegawai_id_pelapor FROM `aladhine_spj_laporan_perdin`
WHERE id_aladhine_spj_laporan_perdin = '$spjId'
) AND aladhine_spj.id_aladhine_spj = '$spjId' ORDER BY aladhine_surat_tugas_pelaksana.id_aladhine_surat_tugas_pelaksana " ;
    $r = $this->db->query($q);
    return $this->cekRows($r);
 }




 public function getPesertaRekanan()
 {
    $this->db->select('id_master_rekanan as pegawai_id,nik_rekanan as nip_penerima,nama_rekanan as nama_penerima');
    $r = $this->db->get('master_rekanan');
    return $this->cekRows($r);
 }

}

/* End of file AladhineSpjJadwalModel.php */
/* Location: ./application/models/AladhineSpjJadwalModel.php */
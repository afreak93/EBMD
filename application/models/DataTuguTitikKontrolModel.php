<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class DataTuguTitikKontrolModel extends MY_Model
{
    public $table       = 'data_tugu_titik_kontrol';
    public $primary_key = 'id_data_tugu_titik_kontrol';
    public $label       = 'kode_alat_bantu';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_data_tugu_titik_kontrol'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
        $this->has_one['masterLokasi'] = array('masterLokasiModel','id_master_lokasi','kode_lokasi');
        $this->has_one['shbSubSubRincianObjek'] = array('shbSubSubRincianObjekModel','id_shb_sub_sub_rincian_objek','shb_sub_sub_rincian_objek_id');
        $this->has_one['pegawai'] = array('pegawaiModel','id_pegawai','pegawai_id');
        $this->has_one['masterRuangan'] = array('masterRuanganModel','id_master_ruangan','ruangan_id');
        $this->has_one['masterKondisi'] = array('masterKondisiModel','id_master_kondisi','kondisi_id');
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
        $dataOrder[$i++] = 'kode_alat_bantu';
        $dataOrder[$i++] = 'kode_tugu_titik_kontrol';
        $dataOrder[$i++] = 'kode_lokasi';
        $dataOrder[$i++] = 'shb_sub_sub_rincian_objek_id';
        $dataOrder[$i++] = 'no_register';
        $dataOrder[$i++] = 'nama_tugu_titik_kontrol';
        $dataOrder[$i++] = 'letak';
        $dataOrder[$i++] = 'luas_tanah';
        $dataOrder[$i++] = 'luas_bangunan';
        $dataOrder[$i++] = 'kontruksi';
        $dataOrder[$i++] = 'tingkat';
        $dataOrder[$i++] = 'pondasi';
        $dataOrder[$i++] = 'lantai';
        $dataOrder[$i++] = 'dinding';
        $dataOrder[$i++] = 'plafon';
        $dataOrder[$i++] = 'atap';
        $dataOrder[$i++] = 'tahun_pembuatan';
        $dataOrder[$i++] = 'tahun_perolehan';
        $dataOrder[$i++] = 'jumlah';
        $dataOrder[$i++] = 'satuan';
        $dataOrder[$i++] = 'asal_usul';
        $dataOrder[$i++] = 'nilai_baru';
        $dataOrder[$i++] = 'nilai_perolehan';
        $dataOrder[$i++] = 'gambar_img';
        $dataOrder[$i++] = 'qrcode';
        $dataOrder[$i++] = 'pegawai_id';
        $dataOrder[$i++] = 'ruangan_id';
        $dataOrder[$i++] = 'kondisi_id';
        $dataOrder[$i++] = 'keterangan';
        $dataOrder[$i++] = 'status'; 

        $q = "SELECT * FROM $this->table ";

        
         $lokasi = $this->jwt->wilayah_id;
            if($lokasi<>'1'){
                 $where[] = " kode_lokasi = ". $lokasi;
            }
        
        if( !empty($this->input->post('kode_alat_bantu')) )
        {
            $where[] = " LOWER(kode_alat_bantu) LIKE '%".strtolower($this->input->post('kode_alat_bantu'))."%'";
        }
        if( !empty($this->input->post('kode_tugu_titik_kontrol')) )
        {
            $where[] = " LOWER(kode_tugu_titik_kontrol) LIKE '%".strtolower($this->input->post('kode_tugu_titik_kontrol'))."%'";
        }
        if( !empty($this->input->post('kode_lokasi')) )
        {
            $where[] = " kode_lokasi = ". $this->input->post('kode_lokasi');
        }
        if( !empty($this->input->post('shb_sub_sub_rincian_objek_id')) )
        {
            $where[] = " shb_sub_sub_rincian_objek_id = ". $this->input->post('shb_sub_sub_rincian_objek_id');
        }
        if( !empty($this->input->post('no_register')) )
        {
            $where[] = " LOWER(no_register) LIKE '%".strtolower($this->input->post('no_register'))."%'";
        }
        if( !empty($this->input->post('nama_tugu_titik_kontrol')) )
        {
            $where[] = " LOWER(nama_tugu_titik_kontrol) LIKE '%".strtolower($this->input->post('nama_tugu_titik_kontrol'))."%'";
        }
        if( !empty($this->input->post('letak')) )
        {
            $where[] = " LOWER(letak) LIKE '%".strtolower($this->input->post('letak'))."%'";
        }
        if( !empty($this->input->post('luas_tanah')) )
        {
            $where[] = " LOWER(luas_tanah) LIKE '%".strtolower($this->input->post('luas_tanah'))."%'";
        }
        if( !empty($this->input->post('luas_bangunan')) )
        {
            $where[] = " LOWER(luas_bangunan) LIKE '%".strtolower($this->input->post('luas_bangunan'))."%'";
        }
        if( !empty($this->input->post('kontruksi')) )
        {
            $where[] = " LOWER(kontruksi) LIKE '%".strtolower($this->input->post('kontruksi'))."%'";
        }
        if( !empty($this->input->post('tingkat')) )
        {
            $where[] = " LOWER(tingkat) LIKE '%".strtolower($this->input->post('tingkat'))."%'";
        }
        if( !empty($this->input->post('pondasi')) )
        {
            $where[] = " LOWER(pondasi) LIKE '%".strtolower($this->input->post('pondasi'))."%'";
        }
        if( !empty($this->input->post('lantai')) )
        {
            $where[] = " LOWER(lantai) LIKE '%".strtolower($this->input->post('lantai'))."%'";
        }
        if( !empty($this->input->post('dinding')) )
        {
            $where[] = " LOWER(dinding) LIKE '%".strtolower($this->input->post('dinding'))."%'";
        }
        if( !empty($this->input->post('plafon')) )
        {
            $where[] = " LOWER(plafon) LIKE '%".strtolower($this->input->post('plafon'))."%'";
        }
        if( !empty($this->input->post('atap')) )
        {
            $where[] = " LOWER(atap) LIKE '%".strtolower($this->input->post('atap'))."%'";
        }
        if( !empty($this->input->post('tahun_pembuatan')) )
        {
            $where[] = " LOWER(tahun_pembuatan) LIKE '%".strtolower($this->input->post('tahun_pembuatan'))."%'";
        }
        if( !empty($this->input->post('tahun_perolehan')) )
        {
            $where[] = " LOWER(tahun_perolehan) LIKE '%".strtolower($this->input->post('tahun_perolehan'))."%'";
        }
        if( !empty($this->input->post('jumlah')) )
        {
            $where[] = " LOWER(jumlah) LIKE '%".strtolower($this->input->post('jumlah'))."%'";
        }
        if( !empty($this->input->post('satuan')) )
        {
            $where[] = " LOWER(satuan) LIKE '%".strtolower($this->input->post('satuan'))."%'";
        }
        if( !empty($this->input->post('asal_usul')) )
        {
            $where[] = " LOWER(asal_usul) LIKE '%".strtolower($this->input->post('asal_usul'))."%'";
        }
        if( !empty($this->input->post('nilai_baru')) )
        {
            $where[] = " LOWER(nilai_baru) LIKE '%".strtolower($this->input->post('nilai_baru'))."%'";
        }
        if( !empty($this->input->post('nilai_perolehan')) )
        {
            $where[] = " LOWER(nilai_perolehan) LIKE '%".strtolower($this->input->post('nilai_perolehan'))."%'";
        }
        if( !empty($this->input->post('gambar_img')) )
        {
            $where[] = " LOWER(gambar_img) LIKE '%".strtolower($this->input->post('gambar_img'))."%'";
        }
        if( !empty($this->input->post('qrcode')) )
        {
            $where[] = " LOWER(qrcode) LIKE '%".strtolower($this->input->post('qrcode'))."%'";
        }
        if( !empty($this->input->post('pegawai_id')) )
        {
            $where[] = " pegawai_id = ". $this->input->post('pegawai_id');
        }
        if( !empty($this->input->post('ruangan_id')) )
        {
            $where[] = " ruangan_id = ". $this->input->post('ruangan_id');
        }
        if( !empty($this->input->post('kondisi_id')) )
        {
            $where[] = " kondisi_id = ". $this->input->post('kondisi_id');
        }
        if( !empty($this->input->post('keterangan')) )
        {
            $where[] = " LOWER(keterangan) LIKE '%".strtolower($this->input->post('keterangan'))."%'";
        }
        if( !empty($this->input->post('status')) )
        {
            $where[] = " LOWER(status) LIKE '%".strtolower($this->input->post('status'))."%'";
        }

        $q .= "
    		LEFT JOIN master_lokasi ON kode_lokasi = id_master_lokasi
    		LEFT JOIN shb_sub_sub_rincian_objek ON shb_sub_sub_rincian_objek_id = id_shb_sub_sub_rincian_objek
    		LEFT JOIN pegawai ON pegawai_id = id_pegawai
    		LEFT JOIN master_ruangan ON ruangan_id = id_master_ruangan
    		LEFT JOIN master_kondisi ON kondisi_id = id_master_kondisi ";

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
        $this->db->insert('data_tugu_titik_kontrol', $data);
        return $this->db->affected_rows();
    }

}

/* End of file DataTuguTitikKontrolModel.php */
/* Location: ./application/models/DataTuguTitikKontrolModel.php */
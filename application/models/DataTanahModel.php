<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class DataTanahModel extends MY_Model
{
    public $table       = 'data_tanah';
    public $primary_key = 'id_data_tanah';
    public $label       = 'kode_tanah';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_data_tanah'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
        $this->has_one['masterLokasi'] = array('masterLokasiModel','id_master_lokasi','kode_lokasi');
        $this->has_one['shbSubSubRincianObjek'] = array('shbSubSubRincianObjekModel','id_shb_sub_sub_rincian_objek','shb_sub_sub_rincian_objek_id');
        $this->has_one['pegawai'] = array('pegawaiModel','id_pegawai','pegawai_id');
        $this->has_one['masterRuangan'] = array('masterRuanganModel','id_master_ruangan','ruangan_id');
        $this->has_one['masterStatusTanah'] = array('masterStatusTanahModel','id_master_status_tanah','status_tanah');
        $this->has_one['masterArea'] = array('masterAreaModel','id_master_area','area');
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
        $dataOrder[$i++] = 'kode_tanah';
        $dataOrder[$i++] = 'kode_lokasi';
        $dataOrder[$i++] = 'shb_sub_sub_rincian_objek_id';
        $dataOrder[$i++] = 'no_register';
        $dataOrder[$i++] = 'nama_tanah';
        $dataOrder[$i++] = 'letak';
        $dataOrder[$i++] = 'luas_tanah';
        $dataOrder[$i++] = 'status_tanah';
        $dataOrder[$i++] = 'no_sertifikat';
        $dataOrder[$i++] = 'tanggal_perolehan';
        $dataOrder[$i++] = 'penggunaan';
        $dataOrder[$i++] = 'nop';
        $dataOrder[$i++] = 'pemilik';
        $dataOrder[$i++] = 'area';
        $dataOrder[$i++] = 'batas_barat';
        $dataOrder[$i++] = 'batas_timur';
        $dataOrder[$i++] = 'batas_utara';
        $dataOrder[$i++] = 'batas_selatan';
        $dataOrder[$i++] = 'url_kordinat';
        $dataOrder[$i++] = 'tahun_perolehan';
        $dataOrder[$i++] = 'jumlah';
        $dataOrder[$i++] = 'satuan';
        $dataOrder[$i++] = 'asal_usul';
        $dataOrder[$i++] = 'nilai_baru';
        $dataOrder[$i++] = 'nilai_perolehan';
        $dataOrder[$i++] = 'gambar_tanah_img';
        $dataOrder[$i++] = 'pegawai_id';
        $dataOrder[$i++] = 'ruangan_id';
        $dataOrder[$i++] = 'keterangan'; 

        $q = "SELECT * FROM $this->table ";

        
         $lokasi = $this->jwt->wilayah_id;
            if($lokasi<>'1'){
                 $where[] = " kode_lokasi = ". $lokasi;
            }
        
        if( !empty($this->input->post('kode_tanah')) )
        {
            $where[] = " LOWER(kode_tanah) LIKE '%".strtolower($this->input->post('kode_tanah'))."%'";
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
        if( !empty($this->input->post('nama_tanah')) )
        {
            $where[] = " LOWER(nama_tanah) LIKE '%".strtolower($this->input->post('nama_tanah'))."%'";
        }
        if( !empty($this->input->post('letak')) )
        {
            $where[] = " LOWER(letak) LIKE '%".strtolower($this->input->post('letak'))."%'";
        }
        if( !empty($this->input->post('luas_tanah')) )
        {
            $where[] = " LOWER(luas_tanah) LIKE '%".strtolower($this->input->post('luas_tanah'))."%'";
        }
        if( !empty($this->input->post('status_tanah')) )
        {
            $where[] = " status_tanah = ". $this->input->post('status_tanah');
        }
        if( !empty($this->input->post('no_sertifikat')) )
        {
            $where[] = " LOWER(no_sertifikat) LIKE '%".strtolower($this->input->post('no_sertifikat'))."%'";
        }
        if( !empty($this->input->post('tanggal_perolehan_start')) )
        {
            $where[] = " tanggal_perolehan >= '". $this->input->post('tanggal_perolehan_start') . "'";
        }
        if( !empty($this->input->post('tanggal_perolehan_end')) )
        {
            $where[] = " tanggal_perolehan <= '". $this->input->post('tanggal_perolehan_end') . "'";
        }
        if( !empty($this->input->post('penggunaan')) )
        {
            $where[] = " LOWER(penggunaan) LIKE '%".strtolower($this->input->post('penggunaan'))."%'";
        }
        if( !empty($this->input->post('nop')) )
        {
            $where[] = " LOWER(nop) LIKE '%".strtolower($this->input->post('nop'))."%'";
        }
        if( !empty($this->input->post('pemilik')) )
        {
            $where[] = " LOWER(pemilik) LIKE '%".strtolower($this->input->post('pemilik'))."%'";
        }
        if( !empty($this->input->post('area')) )
        {
            $where[] = " area = ". $this->input->post('area');
        }
        if( !empty($this->input->post('batas_barat')) )
        {
            $where[] = " LOWER(batas_barat) LIKE '%".strtolower($this->input->post('batas_barat'))."%'";
        }
        if( !empty($this->input->post('batas_timur')) )
        {
            $where[] = " LOWER(batas_timur) LIKE '%".strtolower($this->input->post('batas_timur'))."%'";
        }
        if( !empty($this->input->post('batas_utara')) )
        {
            $where[] = " LOWER(batas_utara) LIKE '%".strtolower($this->input->post('batas_utara'))."%'";
        }
        if( !empty($this->input->post('batas_selatan')) )
        {
            $where[] = " LOWER(batas_selatan) LIKE '%".strtolower($this->input->post('batas_selatan'))."%'";
        }
        if( !empty($this->input->post('url_kordinat')) )
        {
            $where[] = " LOWER(url_kordinat) LIKE '%".strtolower($this->input->post('url_kordinat'))."%'";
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
        if( !empty($this->input->post('gambar_tanah_img')) )
        {
            $where[] = " LOWER(gambar_tanah_img) LIKE '%".strtolower($this->input->post('gambar_tanah_img'))."%'";
        }
        if( !empty($this->input->post('pegawai_id')) )
        {
            $where[] = " pegawai_id = ". $this->input->post('pegawai_id');
        }
        if( !empty($this->input->post('ruangan_id')) )
        {
            $where[] = " ruangan_id = ". $this->input->post('ruangan_id');
        }
        if( !empty($this->input->post('keterangan')) )
        {
            $where[] = " LOWER(keterangan) LIKE '%".strtolower($this->input->post('keterangan'))."%'";
        }

        $q .= "
    		LEFT JOIN master_lokasi ON kode_lokasi = id_master_lokasi
    		LEFT JOIN shb_sub_sub_rincian_objek ON shb_sub_sub_rincian_objek_id = id_shb_sub_sub_rincian_objek
    		LEFT JOIN pegawai ON pegawai_id = id_pegawai
    		LEFT JOIN master_ruangan ON ruangan_id = id_master_ruangan
    		LEFT JOIN master_status_tanah ON status_tanah = id_master_status_tanah
    		LEFT JOIN master_area ON area = id_master_area ";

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

    public function pindahKodeBaru($tabelAwal)
    {
        $id= getKey($this->jwt->user_id);
            $rincianId = $this->input->post('rincianId');
            $dataRincian = array();
            foreach ($rincianId as $key => $v) {
                $id_awal                        = implode(',',$this->input->post('id_'.$v));
                $kode_alat                     = implode(',',$this->input->post('kode_alat_'.$v));
                $kode_lokasi                    = implode(',',$this->input->post('kode_lokasi_'.$v));
                $shb_sub_sub_rincian_objek_id   = $this->input->post('barang_baru');
                $no_register                    = implode(',',$this->input->post('no_register_'.$v));
                $nama_barang                     = implode(',',$this->input->post('nama_barang_'.$v)); 
                $letak                          = implode(',',$this->input->post('letak_'.$v));   
                $luas_tanah                     = implode(',',$this->input->post('luas_tanah_'.$v));   
                $tahun_perolehan                = implode(',',$this->input->post('tahun_perolehan_'.$v));
                $jumlah                         = implode(',',$this->input->post('jumlah_'.$v));
                $satuan                         = implode(',',$this->input->post('satuan_'.$v));
                $nilai_baru                     = implode(',',$this->input->post('nilai_baru_'.$v));
                $nilai_perolehan                = implode(',',$this->input->post('nilai_perolehan_'.$v));
                $gambar_img               = implode(',',$this->input->post('gambar_barang_img_'.$v));
                $pegawai_id                     = implode(',',$this->input->post('pegawai_id_'.$v));
                $ruangan_id                     = implode(',',$this->input->post('ruangan_id_'.$v));    

                $dataRincian[] = array(
                    'id_data_tanah'                 => $id.$key,
                    'kode_tanah'                    => $kode_alat,
                    'kode_lokasi'                   => $kode_lokasi,
                    'shb_sub_sub_rincian_objek_id'  => $shb_sub_sub_rincian_objek_id,
                    'no_register'                   => $no_register,    
                    'nama_tanah'                    => $nama_barang,
                    'letak'                         => $letak,
                    'luas_tanah'                    => $luas_tanah,
                    'tahun_perolehan'               => $tahun_perolehan,
                    'jumlah'                        => $jumlah,    
                    'satuan'                        => $satuan,  
                    'nilai_baru'                    => $nilai_baru,  
                    'nilai_perolehan'               => $nilai_perolehan,
                    'gambar_tanah_img'              => $gambar_img,
                    'pegawai_id'                    => $pegawai_id,
                    'ruangan_id'                    => $ruangan_id,
                    'created_by'                    => $this->jwt->user_id,
                );

                $updateDataRincian[] = array(
                    'id_'.$tabelAwal    => $id_awal,
                    'status'            => '99',
                    'updated_by'        => $this->jwt->user_id
                );  

                $trxMutasiKode[] = array(
                    'tgl_transaksi'         => date('Y-m-d'),
                    'trx_id_lama'           => $id_awal,
                    'trx_id_baru'           => $id.$key,
                    'kode_barang'           => $kode_alat,
                    'nama_barang'           => $nama_barang,
                    'trx_tabel_lama'        => $tabelAwal,
                    'trx_tabel_baru'        => $this->table,
                    'created_by'            => $this->jwt->user_id,

                );
             }

        $this->db->trans_start();
        $this->db->trans_strict(); 
        $this->db->insert_batch($this->table, $dataRincian);
        $this->db->insert_batch('trx_mutasi_kode', $trxMutasiKode);
        $this->db->update_batch($tabelAwal, $updateDataRincian,'id_'.$tabelAwal);

        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE){
            return FALSE;
        }else{
            return TRUE;
        }

    }


    public function pindahLokasiBaru($tabelAwal)
    {
        $id= getKey($this->jwt->user_id);
            $rincianId = $this->input->post('rincianId');
            $dataRincian = array();
            foreach ($rincianId as $key => $v) {
                $id_awal                        = implode(',',$this->input->post('id_'.$v));
                $kode_alat                      = implode(',',$this->input->post('kode_alat_'.$v));
                $kode_lokasi                    = implode(',',$this->input->post('kode_lokasi_'.$v));
                $shb_sub_sub_rincian_objek_id   = $this->input->post('barang_baru');
                $no_register                    = implode(',',$this->input->post('no_register_'.$v));
                $nama_barang                    = implode(',',$this->input->post('nama_barang_'.$v)); 
                $letak                          = implode(',',$this->input->post('letak_'.$v));   
                $luas_tanah                     = implode(',',$this->input->post('luas_tanah_'.$v));   
                $tahun_perolehan                = implode(',',$this->input->post('tahun_perolehan_'.$v));
                $jumlah                         = implode(',',$this->input->post('jumlah_'.$v));
                $satuan                         = implode(',',$this->input->post('satuan_'.$v));
                $nilai_baru                     = implode(',',$this->input->post('nilai_baru_'.$v));
                $nilai_perolehan                = implode(',',$this->input->post('nilai_perolehan_'.$v));
                $merk                           = implode(',',$this->input->post('merk_'.$v));   
                $tipe                           = implode(',',$this->input->post('tipe_'.$v)); 
                $nomor_rangka                   = implode(',',$this->input->post('nomor_rangka_'.$v));  
                $nomor_mesin                    = implode(',',$this->input->post('nomor_mesin_'.$v));    
                $nomor_polisi                   = implode(',',$this->input->post('nomor_polisi_'.$v)); 
                $nomor_bpkb                     = implode(',',$this->input->post('nomor_bpkb_'.$v));       

                $dataRincian[] = array(
                    'id_trx_mutasi_lokasi_rincian'  => $id.$key,
                    'trx_mutasi_lokasi_id'          => $id,
                    'id_barang'                     => $id_awal,
                    'kode_barang'                   => $kode_alat,
                    'nm_barang'                     => $nama_barang,
                    'nilai'                         => $nilai_baru,    
                    'shb_sub_sub_rincian_obj_id'    => $shb_sub_sub_rincian_objek_id,
                    'kondisi'                       => '',
                    'tahun_perolehan'               => $tahun_perolehan,
                    'merk'                          => $merk,
                    'tipe'                          => $tipe,    
                    'nomor_rangka'                  => $nomor_rangka,  
                    'nomor_mesin'                   => $nomor_mesin,  
                    'nomor_bpkb'                    => $nomor_bpkb,
                    'nomor_polisi'                  => $nomor_polisi,
                    'created_by'                    => $this->jwt->user_id,
                );

                $updateDataRincian[] = array(
                    'id_'.$tabelAwal    => $id_awal,
                    'kode_lokasi'       => $this->input->post('kode_lokasi_baru'),
                    'updated_by'        => $this->jwt->user_id
                );  

                $trxMutasiLokasi = array(
                    'id_trx_mutasi_lokasi'  => $id,
                    'nomor_mutasi'          => $this->input->post('mutasi_no1').$this->input->post('mutasi_no2').$this->input->post('mutasi_no3') ,
                    'tgl_transaksi'         => sys_date($this->input->post('tgl_mutasi')),
                    'trx_tabel'             => $tabelAwal,
                    'nm_pengurus_barang'    => $this->input->post('nm_pb'),
                    'nip_pengurus_barang'   => $this->input->post('nip_pb'),
                    'jab_pengurus_barang'   => $this->input->post('jab_pb'),
                    'nm_penanggung_jawab'   => $this->input->post('nm_penanggung_jawab'),
                    'nip_penanggung_jawab'  => $this->input->post('nip_penanggung_jawab'),
                    'jab_penanggung_jawab'  => $this->input->post('jab_pj'),
                    'kode_lokasi_lama'      => $this->input->post('lokasi'),
                    'kode_lokasi_baru'      => $this->input->post('kode_lokasi_baru'),
                    'created_by'            => $this->jwt->user_id

                );
             }

        $this->db->trans_start();
        $this->db->trans_strict(); 
        $this->db->insert('trx_mutasi_lokasi', $trxMutasiLokasi);
        $this->db->insert_batch('trx_mutasi_lokasi_rincian', $dataRincian);
        $this->db->update_batch($tabelAwal, $updateDataRincian,'id_'.$tabelAwal);

        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE){
            return FALSE;
        }else{
            return TRUE;
        }

    }

    
    public function insert_data($data)
    {
        $this->db->insert('data_tanah', $data);
        return $this->db->affected_rows();
    }


}

/* End of file DataTanahModel.php */
/* Location: ./application/models/DataTanahModel.php */
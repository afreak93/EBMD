<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class DataAlatAngkutanModel extends MY_Model
{
    public $table            = 'data_alat_angkutan';
    public $primary_key      = 'id_data_alat_angkutan';
    public $label            = 'kode_alat_angkutan';
    public $nomor_polisi     = 'nomor_polisi';
    public $fillable         = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected        = array(); // ...Or you can set an array with the fields that cannot be filled by insert/update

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
        $dataOrder[$i++] = 'kode_alat_angkutan';
        $dataOrder[$i++] = 'kode_lokasi';
        $dataOrder[$i++] = 'shb_sub_sub_rincian_objek_id';
        $dataOrder[$i++] = 'nama_alat_angkutan';
        $dataOrder[$i++] = 'merk';
        $dataOrder[$i++] = 'tipe';
        $dataOrder[$i++] = 'kapasitas_mesin';
        $dataOrder[$i++] = 'warna';
        $dataOrder[$i++] = 'nomor_rangka';
        
        $dataOrder[$i++] = 'nomor_mesin';
        $dataOrder[$i++] = 'tahun_perolehan';
        $dataOrder[$i++] = 'tahun_pembuatan';
        
        $dataOrder[$i++] = 'nomor_polisi';
        $dataOrder[$i++] = 'nomor_bpkb';
        $dataOrder[$i++] = 'tgl_bpkb';
        $dataOrder[$i++] = 'kondisi';
        $dataOrder[$i++] = 'asal_usul';
        $dataOrder[$i++] = 'nilai_baru';
        $dataOrder[$i++] = 'nilai_perolehan';
        $dataOrder[$i++] = 'gambar_barang_img';
        $dataOrder[$i++] = 'gambar_stnk_img';
        $dataOrder[$i++] = 'gambar_bpkb_img';
        $dataOrder[$i++] = 'satuan';
        $dataOrder[$i++] = 'pegawai_id';
        $dataOrder[$i++] = 'ruangan_id'; 

        $q = "SELECT * FROM $this->table ";
         $lokasi = $this->jwt->wilayah_id;
            if($lokasi<>'1'){
                 $where[] = " kode_lokasi = ". $lokasi;
            }
        
        if( !empty($this->input->post('kode_alat_angkutan')) )
        {
            $where[] = " LOWER(kode_alat_angkutan) LIKE '%".strtolower($this->input->post('kode_alat_angkutan'))."%'";
        }
        if( !empty($this->input->post('kode_lokasi')) )
        {
            $where[] = " kode_lokasi = ". $this->input->post('kode_lokasi');
        }
        if( !empty($this->input->post('shb_sub_sub_rincian_objek_id')) )
        {
            $where[] = " shb_sub_sub_rincian_objek_id = ". $this->input->post('shb_sub_sub_rincian_objek_id');
        }
        if( !empty($this->input->post('nama_alat_angkutan')) )
        {
            $where[] = " LOWER(nama_alat_angkutan) LIKE '%".strtolower($this->input->post('nama_alat_angkutan'))."%'";
        }
        if( !empty($this->input->post('merk')) )
        {
            $where[] = " LOWER(merk) LIKE '%".strtolower($this->input->post('merk'))."%'";
        }
        if( !empty($this->input->post('tipe')) )
        {
            $where[] = " LOWER(tipe) LIKE '%".strtolower($this->input->post('tipe'))."%'";
        }
        if( !empty($this->input->post('kapasitas_mesin')) )
        {
            $where[] = " LOWER(kapasitas_mesin) LIKE '%".strtolower($this->input->post('kapasitas_mesin'))."%'";
        }
        if( !empty($this->input->post('warna')) )
        {
            $where[] = " LOWER(warna) LIKE '%".strtolower($this->input->post('warna'))."%'";
        }
        if( !empty($this->input->post('nomor_rangka')) )
        {
            $where[] = " LOWER(nomor_rangka) LIKE '%".strtolower($this->input->post('nomor_rangka'))."%'";
        }
        if( !empty($this->input->post('nomor_mesin')) )
        {
            $where[] = " LOWER(nomor_mesin) LIKE '%".strtolower($this->input->post('nomor_mesin'))."%'";
        }
        if( !empty($this->input->post('tahun_pembuatan')) )
        {
            $where[] = " LOWER(tahun_pembuatan) LIKE '%".strtolower($this->input->post('tahun_pembuatan'))."%'";
        }
        if( !empty($this->input->post('tahun_perolehan')) )
        {
            $where[] = " LOWER(tahun_perolehan) LIKE '%".strtolower($this->input->post('tahun_perolehan'))."%'";
        }
        if( !empty($this->input->post('nomor_polisi')) )
        {
            $where[] = " LOWER(nomor_polisi) LIKE '%".strtolower($this->input->post('nomor_polisi'))."%'";
        }
        if( !empty($this->input->post('nomor_bpkb')) )
        {
            $where[] = " LOWER(nomor_bpkb) LIKE '%".strtolower($this->input->post('nomor_bpkb'))."%'";
        }
        if( !empty($this->input->post('tgl_bpkb_start')) )
        {
            $where[] = " tgl_bpkb >= '". $this->input->post('tgl_bpkb_start') . "'";
        }
        if( !empty($this->input->post('tgl_bpkb_end')) )
        {
            $where[] = " tgl_bpkb <= '". $this->input->post('tgl_bpkb_end') . "'";
        }
        if( !empty($this->input->post('kondisi_id')) )
        {
            $where[] = " LOWER(kondisi_id) LIKE '%".strtolower($this->input->post('kondisi_id'))."%'";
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
        if( !empty($this->input->post('gambar_barang_img')) )
        {
            $where[] = " LOWER(gambar_barang_img) LIKE '%".strtolower($this->input->post('gambar_barang_img'))."%'";
        }
        if( !empty($this->input->post('gambar_stnk_img')) )
        {
            $where[] = " LOWER(gambar_stnk_img) LIKE '%".strtolower($this->input->post('gambar_stnk_img'))."%'";
        }
        if( !empty($this->input->post('gambar_bpkb_img')) )
        {
            $where[] = " LOWER(gambar_bpkb_img) LIKE '%".strtolower($this->input->post('gambar_bpkb_img'))."%'";
        }
        if( !empty($this->input->post('satuan')) )
        {
            $where[] = " LOWER(satuan) LIKE '%".strtolower($this->input->post('satuan'))."%'";
        }
        if( !empty($this->input->post('pegawai_id')) )
        {
            $where[] = " pegawai_id = ". $this->input->post('pegawai_id');
        }
        if( !empty($this->input->post('ruangan_id')) )
        {
            $where[] = " ruangan_id = ". $this->input->post('ruangan_id');
        }

        $q .= "
    		LEFT JOIN master_lokasi ON kode_lokasi = id_master_lokasi
    		LEFT JOIN shb_sub_sub_rincian_objek ON shb_sub_sub_rincian_objek_id = id_shb_sub_sub_rincian_objek
    		LEFT JOIN pegawai ON pegawai_id = id_pegawai
            LEFT JOIN master_kondisi ON kondisi_id = id_master_kondisi
    		LEFT JOIN master_ruangan ON ruangan_id = id_master_ruangan ";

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
        $this->db->insert('data_alat_angkutan', $data);
        return $this->db->affected_rows();
    }

       public function pindahKodeBaru($tabelAwal)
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
                $merk                           = implode(',',$this->input->post('merk_'.$v));   
                $tipe                           = implode(',',$this->input->post('tipe_'.$v));   
                $tahun_perolehan                = implode(',',$this->input->post('tahun_perolehan_'.$v));
                $jumlah                         = implode(',',$this->input->post('jumlah_'.$v));
                $satuan                         = implode(',',$this->input->post('satuan_'.$v));
                $nilai_baru                     = implode(',',$this->input->post('nilai_baru_'.$v));
                $nilai_perolehan                = implode(',',$this->input->post('nilai_perolehan_'.$v));
                $gambar_img                     = implode(',',$this->input->post('gambar_barang_img_'.$v));
                $pegawai_id                     = implode(',',$this->input->post('pegawai_id_'.$v));
                $ruangan_id                     = implode(',',$this->input->post('ruangan_id_'.$v)); 
                $kondisi_id                     = implode(',',$this->input->post('kondisi_id_'.$v));    
                $nomor_rangka                   = implode(',',$this->input->post('nomor_rangka_'.$v));  
                $nomor_mesin                    = implode(',',$this->input->post('nomor_mesin_'.$v));    
                $nomor_polisi                   = implode(',',$this->input->post('nomor_polisi_'.$v)); 
                $nomor_bpkb                     = implode(',',$this->input->post('nomor_bpkb_'.$v));   
                $gambar_stnk                    = implode(',',$this->input->post('gambar_stnk_img_'.$v)); 
                $gambar_bpkb                    = implode(',',$this->input->post('gambar_bpkb_img_'.$v)); 
                $tgl_bpkb                       = implode(',',$this->input->post('tgl_bpkb_'.$v)); 

                $dataRincian[] = array(
                    $this->primary_key              => $id.$key,
                    $this->label                    => $kode_alat,
                    'kode_lokasi'                   => $kode_lokasi,
                    'shb_sub_sub_rincian_objek_id'  => $shb_sub_sub_rincian_objek_id,
                    'no_register'                   => $no_register,    
                    'nama_alat_angkutan'            => $nama_barang,
                    'merk'                          => $merk,
                    'tipe'                          => $tipe,
                    'tahun_perolehan'               => $tahun_perolehan,
                    'jumlah'                        => $jumlah,    
                    'satuan'                        => $satuan,  
                    'nilai_baru'                    => $nilai_baru,  
                    'nilai_perolehan'               => $nilai_perolehan,
                    'gambar_barang_img'             => $gambar_img,
                    'pegawai_id'                    => $pegawai_id,
                    'ruangan_id'                    => $ruangan_id,
                    'kondisi_id'                    => $kondisi_id,
                    'nomor_rangka'                  => $nomor_rangka,
                    'nomor_mesin'                   => $nomor_mesin,
                    'nomor_polisi'                  => $nomor_polisi,
                    'nomor_bpkb'                    => $nomor_bpkb,
                    'gambar_stnk_img'               => $gambar_stnk,
                    'gambar_bpkb_img'               => $gambar_bpkb,
                    'tgl_bpkb'                      => $tgl_bpkb,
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

}

/* End of file DataAlatAngkutanModel.php */
/* Location: ./application/models/DataAlatAngkutanModel.php */
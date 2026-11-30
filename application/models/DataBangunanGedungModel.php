<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class DataBangunanGedungModel extends MY_Model
{
    public $table       = 'data_bangunan_gedung';
    public $primary_key = 'id_data_bangunan_gedung';
    public $label       = 'kode_bangunan_gedung';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_data_bangunan_gedung'); // ...Or you can set an array with the fields that cannot be filled by insert/update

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
        $dataOrder[$i++] = 'kode_bangunan_gedung';
        $dataOrder[$i++] = 'kode_lokasi';
        $dataOrder[$i++] = 'shb_sub_sub_rincian_objek_id';
        $dataOrder[$i++] = 'no_register';
        $dataOrder[$i++] = 'nama_bangunan_gedung';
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
        $dataOrder[$i++] = 'pln';
        $dataOrder[$i++] = 'pam';
        $dataOrder[$i++] = 'telp';
        $dataOrder[$i++] = 'tahun_pembuatan';
        $dataOrder[$i++] = 'tahun_perolehan';
        $dataOrder[$i++] = 'jumlah';
        $dataOrder[$i++] = 'satuan';
        $dataOrder[$i++] = 'asal_usul';
        $dataOrder[$i++] = 'nilai_baru';
        $dataOrder[$i++] = 'nilai_perolehan';
        $dataOrder[$i++] = 'gambar_barang_img';
        $dataOrder[$i++] = 'pegawai_id';
        $dataOrder[$i++] = 'ruangan_id';
        $dataOrder[$i++] = 'kondisi_id';
        $dataOrder[$i++] = 'keterangan'; 

        $q = "SELECT * FROM $this->table ";

            $lokasi = $this->jwt->wilayah_id;
            if($lokasi<>'1'){
                 $where[] = " kode_lokasi = ". $lokasi;
            }
        
        if( !empty($this->input->post('kode_bangunan_gedung')) )
        {
            $where[] = " LOWER(kode_bangunan_gedung) LIKE '%".strtolower($this->input->post('kode_bangunan_gedung'))."%'";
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
        if( !empty($this->input->post('nama_bangunan_gedung')) )
        {
            $where[] = " LOWER(nama_bangunan_gedung) LIKE '%".strtolower($this->input->post('nama_bangunan_gedung'))."%'";
        }
        if( !empty($this->input->post('letak')) )
        {
            $where[] = " LOWER(letak) LIKE '%".strtolower($this->input->post('letak'))."%'";
        }
        if( !empty($this->input->post('luastanah')) )
        {
            $where[] = " LOWER(luas_tanah) LIKE '%".strtolower($this->input->post('luastanah'))."%'";
        }
        if( !empty($this->input->post('luasbangunan')) )
        {
            $where[] = " LOWER(luas_bangunan) LIKE '%".strtolower($this->input->post('luasbangunan'))."%'";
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
        if( !empty($this->input->post('pln')) )
        {
            $where[] = " LOWER(pln) LIKE '%".strtolower($this->input->post('pln'))."%'";
        }
        if( !empty($this->input->post('pam')) )
        {
            $where[] = " LOWER(pam) LIKE '%".strtolower($this->input->post('pam'))."%'";
        }
        if( !empty($this->input->post('telp')) )
        {
            $where[] = " LOWER(telp) LIKE '%".strtolower($this->input->post('telp'))."%'";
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
        if( !empty($this->input->post('gambar_barang_img')) )
        {
            $where[] = " LOWER(gambar_barang_img) LIKE '%".strtolower($this->input->post('gambar_barang_img'))."%'";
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
                $letak                          = implode(',',$this->input->post('letak_'.$v));   
                $luas_tanah                     = implode(',',$this->input->post('luas_tanah_'.$v));
                $luas_bangunan                  = implode(',',$this->input->post('luas_bangunan_'.$v));
                $kontruksi                      = implode(',',$this->input->post('kontruksi_'.$v));
                $tingkat                        = implode(',',$this->input->post('tingkat_'.$v));
                $pondasi                        = implode(',',$this->input->post('pondasi_'.$v));
                $lantai                         = implode(',',$this->input->post('lantai_'.$v));
                $dinding                        = implode(',',$this->input->post('dinding_'.$v));
                $plafon                         = implode(',',$this->input->post('plafon_'.$v)); 
                $atap                           = implode(',',$this->input->post('atap_'.$v));  
                $tahun_perolehan                = implode(',',$this->input->post('tahun_perolehan_'.$v));
                $jumlah                         = implode(',',$this->input->post('jumlah_'.$v));
                $satuan                         = implode(',',$this->input->post('satuan_'.$v));
                $nilai_baru                     = implode(',',$this->input->post('nilai_baru_'.$v));
                $nilai_perolehan                = implode(',',$this->input->post('nilai_perolehan_'.$v));
                $gambar_img                     = implode(',',$this->input->post('gambar_barang_img_'.$v));
                $pegawai_id                     = implode(',',$this->input->post('pegawai_id_'.$v));
                $ruangan_id                     = implode(',',$this->input->post('ruangan_id_'.$v)); 
                $kondisi_id                     = implode(',',$this->input->post('kondisi_id_'.$v));    
                $bahan                          = implode(',',$this->input->post('bahan_'.$v));  
             

                $dataRincian[] = array(
                    $this->primary_key              => $id.$key,
                    $this->label                    => $kode_alat,
                    'kode_lokasi'                   => $kode_lokasi,
                    'shb_sub_sub_rincian_objek_id'  => $shb_sub_sub_rincian_objek_id,
                    'no_register'                   => $no_register,    
                    'nama_bangunan_gedung'          => $nama_barang,
                    'letak'                         => $letak,
                    'luas_tanah'                    => $luas_tanah,
                    'luas_bangunan'                 => $luas_bangunan,
                    'kontruksi'                     => $kontruksi,
                    'tingkat'                       => $tingkat,
                    'pondasi'                       => $pondasi,
                    'lantai'                        => $lantai,
                    'dinding'                       => $dinding,
                    'plafon'                        => $plafon,
                    'atap'                          => $atap,
                    'tahun_perolehan'               => $tahun_perolehan,
                    'jumlah'                        => $jumlah,    
                    'satuan'                        => $satuan,  
                    'nilai_baru'                    => $nilai_baru,  
                    'nilai_perolehan'               => $nilai_perolehan,
                    'gambar_barang_img'             => $gambar_img,
                    'pegawai_id'                    => $pegawai_id,
                    'ruangan_id'                    => $ruangan_id,
                    'kondisi_id'                    => $kondisi_id,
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


       public function insert_data($data)
    {
        $this->db->insert('data_bangunan_gedung', $data);
        return $this->db->affected_rows();
    }



}

/* End of file DataBangunanGedungModel.php */
/* Location: ./application/models/DataBangunanGedungModel.php */
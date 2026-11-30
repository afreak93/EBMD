<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class CekBarang extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'CekBarang';
        $this->areaUrl = site_url('CekBarang/');
        
        $this->load->model([
            'masterLokasiModel',
            'shbSubSubRincianObjekModel',
            'masterKondisiModel',
            'masterAsalUsulModel',
            'DwKibModel',
            'pegawaiModel',
            'masterRuanganModel',
            'masterStatusBarangModel',
            'dataAlatAngkutanModel',
            'dataAlatBengkelModel',
            'dataAlatBesarModel',
            'dataAlatKantorModel',
            'dataAlatStudioModel',
            'dataAlatLabModel',
            'dataKomputerModel',
            'dataAlatKeselamatanKerjaModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('CekBarang/vList');
    }

    public function getPage()
    {
        $Id = $this->input->post('Id');
        $row = $this->DwKibModel->getDwKibBbyID($Id);
        if ($row) 
        {
               switch ($row->kode_data) {
                case '13201':
                    $table = 'data_alat_besar';
                    $colom = 'kode_alat_besar';
                    $page  = 'vReadDataAlatBesar';
                    break;
                case '13202':
                    $table = 'data_alat_angkutan';
                    $colom = 'kode_alat_angkutan';
                    $page  = 'vReadDataAlatAngkutan';
                    break;
                case '13203':
                    $table = 'data_alat_bengkel';
                    $colom = 'kode_alat_bengkel';
                    $page  = 'vReadDataAlatBengkel';
                    break;
                case '13205':
                    $table = 'data_alat_kantor';
                    $colom = 'kode_alat_kantor';
                    $page  = 'vReadDataAlatKantor';
                    break;
                case '13206':
                    $table = 'data_alat_studio';
                    $colom = 'kode_alat_studio';
                    $page  = 'vReadDataAlatStudio';
                    break;
                case '13208':
                    $table = 'data_alat_lab';
                    $colom = 'kode_alat_lab';
                    $page  = 'vReadDataAlatLab';
                    break;
                case '13210':
                    $table = 'data_komputer';
                    $colom = 'kode_komputer';
                    $page  = 'vReadDataKomputer';
                    break;
                case '13215':
                    $table = 'data_alat_keselamatan_kerja';
                    $colom = 'kode_alat_keselamatan_kerja';
                    $page  = 'vReadDataAlatKeselamatanKerja';
                    break;

                default:
                    # code...
                    break;
            }
            $data['table'] = $table;
            $data['row'] = $this->DwKibModel->getDataByKodeData($table,$colom,$Id);
            $data['label'] = $this->DwKibModel->getDwKibBbyID($Id);
            $this->load->view('CekBarang/'.$page,$data);
        } 
        else 
        {
            show_error('Data tidak ditemukan');
        }
       
    }

      public function edit($table = '',$id = 0)
    {
        $this->cek_edit();

        
        switch ($table) {
             case 'data_alat_besar':
                $rowTable    = $this->dataAlatBesarModel->get($id);
                $colomNameId = 'id_data_alat_besar';
                $colomValId  = $rowTable->id_data_alat_besar;
                $page        = 'vEditDataAlatBesar';
                $action      = 'updateDataAlatBesar';
                break;
            case 'data_alat_bengkel':
                $rowTable    = $this->dataAlatBengkelModel->get($id);
                $colomNameId = 'id_data_alat_bengkel';
                $colomValId  = $rowTable->id_data_alat_bengkel;
                $page        = 'vEditDataAlatBengkel';
                $action      = 'updateDataAlatBengkel';
                break;
            case 'data_alat_angkutan':
                $rowTable    = $this->dataAlatAngkutanModel->get($id);
                $colomNameId = 'id_data_alat_angkutan';
                $colomValId  = $rowTable->id_data_alat_angkutan;
                $page        = 'vEditDataAlatAngkutan';
                $action      = 'updateDataAlatAngkutan';
                break;
            case 'data_alat_bengkel':
                $rowTable    = $this->dataAlatBengkelModel->get($id);
                $colomNameId = 'id_data_alat_bengkel';
                $colomValId  = $rowTable->id_data_alat_bengkel;
                $page        = 'vEditDataAlatBengkel';
                $action      = 'updateDataAlatBengkel';
                break;
            case 'data_alat_kantor':
                $rowTable    = $this->dataAlatKantorModel->get($id);
                $colomNameId = 'id_data_alat_kantor';
                $colomValId  = $rowTable->id_data_alat_kantor;
                $page        = 'vEditDataAlatKantor';
                $action      = 'updateDataAlatKantor';
                break;
            case 'data_alat_studio':
                $rowTable    = $this->dataAlatStudioModel->get($id);
                $colomNameId = 'id_data_alat_studio';
                $colomValId  = $rowTable->id_data_alat_studio;
                $page        = 'vEditDataAlatStudio';
                $action      = 'updateDataAlatStudio';
                break;
            case 'data_komputer':
                $rowTable    = $this->dataKomputerModel->get($id);
                $colomNameId = 'id_data_komputer';
                $colomValId  = $rowTable->id_data_komputer;
                $page        = 'vEditDataKomputer';
                $action      = 'updateDataKomputer';
                break;
            case 'data_alat_lab':
                $rowTable    = $this->dataAlatLabModel->get($id);
                $colomNameId = 'id_data_alat_lab';
                $colomValId  = $rowTable->id_data_alat_lab;
                $page        = 'vEditDataAlatLab';
                $action      = 'updateDataAlatLab';
                break;
            case 'data_alat_keselamatan_kerja':
                $rowTable    = $this->dataAlatKeselamatanKerjaModel->get($id);
                $colomNameId = 'id_data_alat_keselamatan_kerja';
                $colomValId  = $rowTable->id_data_alat_keselamatan_kerja;
                $page        = 'vEditDataAlatKeselamatanKerja';
                $action      = 'updateDataAlatKeselamatanKerja';
                break;
            
            default:
                # code...
                break;
        }
        $row = $rowTable;

        if ($row) 
        {
            $data['action'] = $this->areaUrl.$action;
            $data['row'] = $row;
            $data[$colomNameId] = $colomValId; 
            $this->template('CekBarang/'.$page,$data);
        } 
        else 
        {
            show_error('Data tidak ditemukan');
        }
    }  

     public function updateDataAlatBesar()
    {
        $this->cek_edit();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';

        $id = $this->input->post('id_data_alat_besar');
        $this->form_validation->set_rules('id_data_alat_besar','id data alat besar','required');
        $this->form_validation->set_rules('kode_alat_besar','kode alat besar','trim');
        $this->form_validation->set_rules('kode_lokasi','kode lokasi','trim');
        $this->form_validation->set_rules('shb_sub_sub_rincian_objek_id','shb sub sub rincian objek id','trim');
        $this->form_validation->set_rules('no_register','no register','trim');
        $this->form_validation->set_rules('nama_alat_besar','nama alat besar','trim');
        $this->form_validation->set_rules('merk','merk','trim');
        $this->form_validation->set_rules('tipe','tipe','trim');
        $this->form_validation->set_rules('tahun_pembuatan','tahun pembuatan','trim');
        $this->form_validation->set_rules('tahun_perolehan','tahun perolehan','trim');
        $this->form_validation->set_rules('jumlah','jumlah','trim');
        $this->form_validation->set_rules('satuan','satuan','trim');
        $this->form_validation->set_rules('kondisi_id','kondisi','trim');
        $this->form_validation->set_rules('asal_usul','asal usul','trim');
        $this->form_validation->set_rules('nilai_baru','nilai baru','trim');
        $this->form_validation->set_rules('nilai_perolehan','nilai perolehan','trim');
        $this->form_validation->set_rules('gambar_barang_img','gambar barang img','trim');
        $this->form_validation->set_rules('pegawai_id','pegawai id','trim');
        $this->form_validation->set_rules('ruangan_id','ruangan id','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $newId = getKey($this->jwt->user_id);
            if($this->input->post('kode_alat_besar')==''){
                $id_kode_alat=date('ymdhis').$newId;
            }else{
                $id_kode_alat=$this->input->post('kode_alat_besar');
            }
            $data = array(
                        'kode_alat_besar' => $id_kode_alat,
                        // 'kode_lokasi' => $this->input->post('kode_lokasi'),
                        // 'shb_sub_sub_rincian_objek_id' => $this->input->post('shb_sub_sub_rincian_objek_id'),
                        'no_register' => $this->input->post('no_register'),
                        'nama_alat_besar' => $this->input->post('nama_alat_besar'),
                        'merk' => $this->input->post('merk'),
                        'tipe' => $this->input->post('tipe'),
                        'tahun_pembuatan' => $this->input->post('tahun_pembuatan'),
                        'tahun_perolehan' => $this->input->post('tahun_perolehan'),
                        'jumlah' => $this->input->post('jumlah'),
                        'satuan' => $this->input->post('satuan'),
                        'kondisi_id' => $this->input->post('kondisi_id'),
                        'asal_usul' => $this->input->post('asal_usul'),
                        'nilai_baru' => $this->input->post('nilai_baru'),
                        'nilai_perolehan' => $this->input->post('nilai_perolehan'),
                        'pegawai_id' => $this->input->post('pegawai_id'),
                        'ruangan_id' => $this->input->post('ruangan_id'),
                        'status' => $this->input->post('status'),
                        'status_label' => $this->input->post('status_label'),
                        'qrcode'                       => $id_kode_alat.'.png',
                        'keterangan' => $this->input->post('keterangan')
                    );

            if (!empty($_FILES['image']['name']) ) 
            {
                $this->load->model('m_public_function');
                $upload_result = $this->m_public_function->doupload('data_alat_besar_gambar_barang');
                if ($upload_result['success']) 
                {
                    $data['gambar_barang_img'] = $upload_result['data']['file_name'];
                }
                else 
                {
                    $data['gambar_barang_img'] = '';
                    $res['message'] = $upload_result['message'];
                }
            }
        

            $row = $this->dataAlatBesarModel->get($id);
            if ($row) 
            {
                if ($this->dataAlatBesarModel->update($data, $id))
                {
                    if (!empty($_FILES['image']['name']) ) delete_image('data_alat_besar_gambar_barang/'.$row->gambar_barang_img);
                    $this->qr($id_kode_alat);
                    $res['url']     = $this->areaUrl;
                    $res['success'] = true;
                    $res['message'] = 'Ubah data berhasil';
                }
            } 
            else 
            {
                $res['success'] = false;
                $res['message'] = 'Data tidak ditemukan';
            }
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    } 


      public function updateDataAlatAngkutan()
    {
        $this->cek_edit();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';

        $id = $this->input->post('id_data_alat_angkutan');
        $this->form_validation->set_rules('id_data_alat_angkutan','id data alat angkutan','required');
        $this->form_validation->set_rules('kode_alat_angkutan','kode alat angkutan','trim');
        $this->form_validation->set_rules('kode_lokasi','kode lokasi','trim');
        $this->form_validation->set_rules('shb_sub_sub_rincian_objek_id','shb sub sub rincian objek id','trim');
        $this->form_validation->set_rules('nama_alat_angkutan','nama alat angkutan','trim');
        $this->form_validation->set_rules('merk','merk','trim');
        $this->form_validation->set_rules('tipe','tipe','trim');
        $this->form_validation->set_rules('kapasitas_mesin','kapasitas mesin','trim');
        $this->form_validation->set_rules('warna','warna','trim');
        $this->form_validation->set_rules('nomor_rangka','nomor rangka','trim');
        $this->form_validation->set_rules('nomor_mesin','nomor mesin','trim');
        $this->form_validation->set_rules('tahun_pembuatan','tahun pembuatan','trim');
        $this->form_validation->set_rules('tahun_perolehan','tahun perolehan','trim');
        $this->form_validation->set_rules('nomor_polisi','nomor polisi','trim');
        $this->form_validation->set_rules('nomor_bpkb','nomor bpkb','trim');
        if(!empty($this->input->post('tgl_bpkb')))
        $this->form_validation->set_rules('tgl_bpkb','tgl bpkb','trim|callback_check_date_format');
        $this->form_validation->set_rules('kondisi_id','kondisi','trim');
        $this->form_validation->set_rules('asal_usul','asal usul','trim');
        $this->form_validation->set_rules('niwlai_baru','nilai baru','trim|decimal');
        $this->form_validation->set_rules('nilai_perolehan','nilai perolehan','trim');
        $this->form_validation->set_rules('gambar_barang_img','gambar barang img','trim');
        $this->form_validation->set_rules('gambar_stnk_img','gambar stnk img','trim');
        $this->form_validation->set_rules('gambar_bpkb_img','gambar bpkb img','trim');
        $this->form_validation->set_rules('satuan','satuan','trim');
        $this->form_validation->set_rules('pegawai_id','pegawai id','trim');
        $this->form_validation->set_rules('ruangan_id','ruangan id','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $newId = getKey($this->jwt->user_id);
            if($this->input->post('kode_alat_angkutan')==''){
                $id_kode_alat=date('ymdhis').$newId;
            }else{
                $id_kode_alat=$this->input->post('kode_alat_angkutan');
            }
            $data = array(
                        'kode_alat_angkutan'           => $id_kode_alat,
                        // 'kode_lokasi'                  => $this->input->post('kode_lokasi'),
                        // 'shb_sub_sub_rincian_objek_id' => $this->input->post('shb_sub_sub_rincian_objek_id'),
                        'nama_alat_angkutan'           => $this->input->post('nama_alat_angkutan'),
                        'merk'                         => $this->input->post('merk'),
                        'tipe'                         => $this->input->post('tipe'),
                        'kapasitas_mesin'              => $this->input->post('kapasitas_mesin'),
                        'warna'                        => $this->input->post('warna'),
                        'nomor_rangka'                 => $this->input->post('nomor_rangka'),
                        'nomor_mesin'                  => $this->input->post('nomor_mesin'),
                        'tahun_pembuatan'              => $this->input->post('tahun_pembuatan'),
                        'tahun_perolehan'              => $this->input->post('tahun_perolehan'),
                        'nomor_polisi'                 => $this->input->post('nomor_polisi'),
                        'nomor_bpkb'                   => $this->input->post('nomor_bpkb'),
                        'tgl_bpkb'                     => sys_date($this->input->post('tgl_bpkb')),
                        'kondisi_id'                   => $this->input->post('kondisi_id'),
                        'asal_usul'                    => $this->input->post('asal_usul'),
                        'nilai_baru'                   => $this->input->post('nilai_baru'),
                        'nilai_perolehan'              => $this->input->post('nilai_perolehan'),
                        'satuan'                       => $this->input->post('satuan'),
                        'pegawai_id'                   => $this->input->post('pegawai_id'),
                        'ruangan_id'                   => $this->input->post('ruangan_id'),
                        'qrcode'                       => $id_kode_alat.'.png',
                        'status'                       => $this->input->post('status'),
                        'status_label' => $this->input->post('status_label'),
                        'keterangan' => $this->input->post('keterangan')
                    );

            

                if (!empty($_FILES['gambar_barang']['name']) ) 
            {
                
                $upload_result_barang = $this->douploadbarang('data_alat_angkutan_gambar_barang','gambar_barang');
                if (!empty($upload_result_barang)) 
                {
                    $data['gambar_barang_img'] = $upload_result_barang['nama_file'];
                } 
                else 
                {
                    $data['gambar_barang_img'] = '';
                    $res['message'] = $upload_result_barang['message'];
                }
            }
        

            if (!empty($_FILES['gambar_stnk']['name']) ) 
            {
                
                $upload_result_stnk = $this->douploadstnk('data_alat_angkutan_gambar_stnk','gambar_stnk');
                if (!empty($upload_result_stnk)) 
                {
                    $data['gambar_stnk_img'] = $upload_result_stnk['nama_file'];
                } 
                else 
                {
                    $data['gambar_stnk_img'] = '';
                    $res['message'] = $upload_result_stnk['message'];
                }
            }
        

            if (!empty($_FILES['gambar_bpkb']['name']) ) 
            {
                
                $upload_result_bpkb = $this->douploadbpkb('data_alat_angkutan_gambar_bpkb','gambar_bpkb');
                if (!empty($upload_result_bpkb)) 
                {
                    $data['gambar_bpkb_img'] = $upload_result_bpkb['nama_file'];
                } 
                else 
                {
                    $data['gambar_bpkb_img'] = '';
                    $res['message'] = $upload_result_bpkb['message'];
                }
            }
        

            $row = $this->dataAlatAngkutanModel->get($id);
            if ($row) 
            {
                if ($this->dataAlatAngkutanModel->update($data, $id))
                {
                    if (!empty($_FILES['image']['name']) ) delete_image('data_alat_angkutan_gambar_bpkb/'.$row->gambar_bpkb_img);
                    $this->qr($id_kode_alat);
                    $res['url']     = $this->areaUrl;
                    $res['success'] = true;
                    $res['message'] = 'Ubah data berhasil';
                }
            } 
            else 
            {
                $res['success'] = false;
                $res['message'] = 'Data tidak ditemukan';
            }
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }


     public function updateDataAlatBengkel()
    {
        $this->cek_edit();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';

        $id = $this->input->post('id_data_alat_bengkel');
        $this->form_validation->set_rules('id_data_alat_bengkel','id data alat bengkel','required');
        $this->form_validation->set_rules('kode_alat_bengkel','kode alat bengkel','trim');
        $this->form_validation->set_rules('kode_lokasi','kode lokasi','trim');
        $this->form_validation->set_rules('shb_sub_sub_rincian_objek_id','shb sub sub rincian objek id','trim');
        $this->form_validation->set_rules('no_register','no register','trim');
        $this->form_validation->set_rules('nama_alat_bengkel','nama alat bengkel','trim');
        $this->form_validation->set_rules('merk','merk','trim');
        $this->form_validation->set_rules('tipe','tipe','trim');
        $this->form_validation->set_rules('bahan','bahan','trim');
        $this->form_validation->set_rules('tahun_pembuatan','tahun pembuatan','trim');
        $this->form_validation->set_rules('tahun_perolehan','tahun perolehan','trim');
        $this->form_validation->set_rules('jumlah','jumlah','trim');
        $this->form_validation->set_rules('satuan','satuan','trim');
        $this->form_validation->set_rules('kondisi_id','kondisi','trim');
        $this->form_validation->set_rules('asal_usul','asal usul','trim');
        $this->form_validation->set_rules('nilai_baru','nilai baru','trim');
        $this->form_validation->set_rules('nilai_perolehan','nilai perolehan','trim');
        $this->form_validation->set_rules('gambar_barang_img','gambar barang img','trim');
        $this->form_validation->set_rules('pegawai_id','pegawai id','trim');
        $this->form_validation->set_rules('ruangan_id','ruangan id','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $newId = getKey($this->jwt->user_id);
            if($this->input->post('kode_alat_bengkel')==''){
                $id_kode_alat=date('ymdhis').$newId;
            }else{
                $id_kode_alat=$this->input->post('kode_alat_bengkel');
            }
            $data = array(
                        'kode_alat_bengkel' => $id_kode_alat,
                        // 'kode_lokasi' => $this->input->post('kode_lokasi'),
                        // 'shb_sub_sub_rincian_objek_id' => $this->input->post('shb_sub_sub_rincian_objek_id'),
                        'no_register' => $this->input->post('no_register'),
                        'nama_alat_bengkel' => $this->input->post('nama_alat_bengkel'),
                        'merk' => $this->input->post('merk'),
                        'tipe' => $this->input->post('tipe'),
                        'bahan' => $this->input->post('bahan'),
                        'tahun_pembuatan' => $this->input->post('tahun_pembuatan'),
                        'tahun_perolehan' => $this->input->post('tahun_perolehan'),
                        'jumlah' => $this->input->post('jumlah'),
                        'satuan' => $this->input->post('satuan'),
                        'kondisi_id' => $this->input->post('kondisi_id'),
                        'asal_usul' => $this->input->post('asal_usul'),
                        'nilai_baru' => $this->input->post('nilai_baru'),
                        'nilai_perolehan' => $this->input->post('nilai_perolehan'),
                        'pegawai_id' => $this->input->post('pegawai_id'),
                        'ruangan_id' => $this->input->post('ruangan_id'),
                        'status' => $this->input->post('status'),
                        'status_label' => $this->input->post('status_label'),
                        'qrcode'                       => $id_kode_alat.'.png',
                        'keterangan' => $this->input->post('keterangan')
                    );

            if (!empty($_FILES['image']['name']) ) 
            {
                $this->load->model('m_public_function');
                $upload_result = $this->m_public_function->doupload('data_alat_bengkel_gambar_barang');
                if ($upload_result['success']) 
                {
                    $data['gambar_barang_img'] = $upload_result['data']['file_name'];
                }
                else 
                {
                    $data['gambar_barang_img'] = '';
                    $res['message'] = $upload_result['message'];
                }
            }
        

            $row = $this->dataAlatBengkelModel->get($id);
            if ($row) 
            {
                if ($this->dataAlatBengkelModel->update($data, $id))
                {
                    if (!empty($_FILES['image']['name']) ) delete_image('data_alat_bengkel_gambar_barang/'.$row->gambar_barang_img);
                    $this->qr($id_kode_alat);
                    $res['url']     = $this->areaUrl;
                    $res['success'] = true;
                    $res['message'] = 'Ubah data berhasil';
                }
            } 
            else 
            {
                $res['success'] = false;
                $res['message'] = 'Data tidak ditemukan';
            }
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    } 

        public function updateDataAlatKantor()
    {
        $this->cek_edit();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';

        $id = $this->input->post('id_data_alat_kantor');
        $this->form_validation->set_rules('id_data_alat_kantor','id data alat kantor','required');
        $this->form_validation->set_rules('kode_alat_kantor','kode alat kantor','trim');
        $this->form_validation->set_rules('kode_lokasi','kode lokasi','trim');
        $this->form_validation->set_rules('shb_sub_sub_rincian_objek_id','shb sub sub rincian objek id','trim');
        $this->form_validation->set_rules('no_register','no register','trim');
        $this->form_validation->set_rules('nama_alat_kantor','nama alat kantor','trim');
        $this->form_validation->set_rules('merk','merk','trim');
        $this->form_validation->set_rules('tipe','tipe','trim');
        $this->form_validation->set_rules('bahan','bahan','trim');
        $this->form_validation->set_rules('tahun_pembuatan','tahun pembuatan','trim');
        $this->form_validation->set_rules('tahun_perolehan','tahun perolehan','trim');
        $this->form_validation->set_rules('jumlah','jumlah','trim');
        $this->form_validation->set_rules('satuan','satuan','trim');
        $this->form_validation->set_rules('kondisi','kondisi','trim');
        $this->form_validation->set_rules('asal_usul','asal usul','trim');
        $this->form_validation->set_rules('nilai_baru','nilai baru','trim');
        $this->form_validation->set_rules('nilai_perolehan','nilai perolehan','trim');
        $this->form_validation->set_rules('gambar_barang_img','gambar barang img','trim');
        $this->form_validation->set_rules('pegawai_id','pegawai id','trim');
        $this->form_validation->set_rules('ruangan_id','ruangan id','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $newId = getKey($this->jwt->user_id);
            if($this->input->post('kode_alat_kantor')==''){
                $id_kode_alat=date('ymdhis').$newId;
            }else{
                $id_kode_alat=$this->input->post('kode_alat_kantor');
            }
            $data = array(
                        'kode_alat_kantor' => $id_kode_alat,
                        // 'kode_lokasi' => $this->input->post('kode_lokasi'),
                        // 'shb_sub_sub_rincian_objek_id' => $this->input->post('shb_sub_sub_rincian_objek_id'),
                        'no_register' => $this->input->post('no_register'),
                        'nama_alat_kantor' => $this->input->post('nama_alat_kantor'),
                        'merk' => $this->input->post('merk'),
                        'tipe' => $this->input->post('tipe'),
                        'bahan' => $this->input->post('bahan'),
                        'tahun_pembuatan' => $this->input->post('tahun_pembuatan'),
                        'tahun_perolehan' => $this->input->post('tahun_perolehan'),
                        'jumlah' => $this->input->post('jumlah'),
                        'satuan' => $this->input->post('satuan'),
                        'kondisi_id' => $this->input->post('kondisi_id'),
                        'asal_usul' => $this->input->post('asal_usul'),
                        'nilai_baru' => $this->input->post('nilai_baru'),
                        'nilai_perolehan' => $this->input->post('nilai_perolehan'),
                        'pegawai_id' => $this->input->post('pegawai_id'),
                        'ruangan_id' => $this->input->post('ruangan_id'),
                        'status' => $this->input->post('status'),
                        'status_label' => $this->input->post('status_label'),
                        'qrcode'                       => $id_kode_alat.'.png',
                        'keterangan' => $this->input->post('keterangan')
                    );

            if (!empty($_FILES['image']['name']) ) 
            {
                $this->load->model('m_public_function');
                $upload_result = $this->m_public_function->doupload('data_alat_kantor_gambar_barang');
                if ($upload_result['success']) 
                {
                    $data['gambar_barang_img'] = $upload_result['data']['file_name'];
                }
                else 
                {
                    $data['gambar_barang_img'] = '';
                    $res['message'] = $upload_result['message'];
                }
            }
        

            $row = $this->dataAlatKantorModel->get($id);
            if ($row) 
            {
                if ($this->dataAlatKantorModel->update($data, $id))
                {
                    if (!empty($_FILES['image']['name']) ) delete_image('data_alat_kantor_gambar_barang/'.$row->gambar_barang_img);
                    $this->qr($id_kode_alat);
                    $res['url']     = $this->areaUrl;
                    $res['success'] = true;
                    $res['message'] = 'Ubah data berhasil';
                }
            } 
            else 
            {
                $res['success'] = false;
                $res['message'] = 'Data tidak ditemukan';
            }
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    } 

      public function updateDataAlatLab()
    {
        $this->cek_edit();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';

        $id = $this->input->post('id_data_alat_lab');
        $this->form_validation->set_rules('id_data_alat_lab','id data alat lab','required');
        $this->form_validation->set_rules('kode_alat_lab','kode alat lab','trim');
        $this->form_validation->set_rules('kode_lokasi','kode lokasi','trim');
        $this->form_validation->set_rules('shb_sub_sub_rincian_objek_id','shb sub sub rincian objek id','trim');
        $this->form_validation->set_rules('no_register','no register','trim');
        $this->form_validation->set_rules('nama_alat_lab','nama alat lab','trim');
        $this->form_validation->set_rules('merk','merk','trim');
        $this->form_validation->set_rules('tipe','tipe','trim');
        $this->form_validation->set_rules('bahan','bahan','trim');
        $this->form_validation->set_rules('tahun_pembuatan','tahun pembuatan','trim');
        $this->form_validation->set_rules('tahun_perolehan','tahun perolehan','trim');
        $this->form_validation->set_rules('jumlah','jumlah','trim');
        $this->form_validation->set_rules('satuan','satuan','trim');
        $this->form_validation->set_rules('asal_usul','asal usul','trim');
        $this->form_validation->set_rules('nilai_baru','nilai baru','trim');
        $this->form_validation->set_rules('nilai_perolehan','nilai perolehan','trim');
        $this->form_validation->set_rules('gambar_barang_img','gambar barang img','trim');
        $this->form_validation->set_rules('pegawai_id','pegawai id','trim');
        $this->form_validation->set_rules('ruangan_id','ruangan id','trim');
        $this->form_validation->set_rules('kondisi_id','kondisi id','trim');
        $this->form_validation->set_rules('keterangan','keterangan','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $newId = getKey($this->jwt->user_id);
            if($this->input->post('kode_alat_lab')==''){
                $id_kode_alat=date('ymdhis').$newId;
            }else{
                $id_kode_alat=$this->input->post('kode_alat_lab');
            }
            $data = array(
                        'kode_alat_lab' => $id_kode_alat,
                        // 'kode_lokasi' => $this->input->post('kode_lokasi'),
                        // 'shb_sub_sub_rincian_objek_id' => $this->input->post('shb_sub_sub_rincian_objek_id'),
                        'no_register' => $this->input->post('no_register'),
                        'nama_alat_lab' => $this->input->post('nama_alat_lab'),
                        'merk' => $this->input->post('merk'),
                        'tipe' => $this->input->post('tipe'),
                        'bahan' => $this->input->post('bahan'),
                        'tahun_pembuatan' => $this->input->post('tahun_pembuatan'),
                        'tahun_perolehan' => $this->input->post('tahun_perolehan'),
                        'jumlah' => $this->input->post('jumlah'),
                        'satuan' => $this->input->post('satuan'),
                        'asal_usul' => $this->input->post('asal_usul'),
                        'nilai_baru' => $this->input->post('nilai_baru'),
                        'nilai_perolehan' => $this->input->post('nilai_perolehan'),
                        'pegawai_id' => $this->input->post('pegawai_id'),
                        'ruangan_id' => $this->input->post('ruangan_id'),
                        'kondisi_id' => $this->input->post('kondisi_id'),
                        'keterangan' => $this->input->post('keterangan'),
                        'qrcode'                       => $id_kode_alat.'.png',
                        'status' => $this->input->post('status'),
                        'status_label' => $this->input->post('status_label'),
                    );

            if (!empty($_FILES['image']['name']) ) 
            {
                $this->load->model('m_public_function');
                $upload_result = $this->m_public_function->doupload('data_alat_lab_gambar_barang');
                if ($upload_result['success']) 
                {
                    $data['gambar_barang_img'] = $upload_result['data']['file_name'];
                }
                else 
                {
                    $data['gambar_barang_img'] = '';
                    $res['message'] = $upload_result['message'];
                }
            }
        

            $row = $this->dataAlatLabModel->get($id);
            if ($row) 
            {
                if ($this->dataAlatLabModel->update($data, $id))
                {
                    if (!empty($_FILES['image']['name']) ) delete_image('data_alat_lab_gambar_barang/'.$row->gambar_barang_img);
                    $this->qr($id_kode_alat);
                    $res['url']     = $this->areaUrl;
                    $res['success'] = true;
                    $res['message'] = 'Ubah data berhasil';
                }
            } 
            else 
            {
                $res['success'] = false;
                $res['message'] = 'Data tidak ditemukan';
            }
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    } 

      public function updateDataKomputer()
    {
        $this->cek_edit();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';

        $id = $this->input->post('id_data_komputer');
        $this->form_validation->set_rules('id_data_komputer','id data komputer','required');
        $this->form_validation->set_rules('kode_komputer','kode komputer','trim');
        $this->form_validation->set_rules('kode_lokasi','kode lokasi','trim');
        $this->form_validation->set_rules('shb_sub_sub_rincian_objek_id','shb sub sub rincian objek id','trim');
        $this->form_validation->set_rules('no_register','no register','trim');
        $this->form_validation->set_rules('nama_komputer','nama komputer','trim');
        $this->form_validation->set_rules('merk','merk','trim');
        $this->form_validation->set_rules('tipe','tipe','trim');
        $this->form_validation->set_rules('bahan','bahan','trim');
        $this->form_validation->set_rules('tahun_pembuatan','tahun pembuatan','trim');
        $this->form_validation->set_rules('tahun_perolehan','tahun perolehan','trim');
        $this->form_validation->set_rules('jumlah','jumlah','trim');
        $this->form_validation->set_rules('satuan','satuan','trim');
        $this->form_validation->set_rules('asal_usul','asal usul','trim');
        $this->form_validation->set_rules('nilai_baru','nilai baru','trim');
        $this->form_validation->set_rules('nilai_perolehan','nilai perolehan','trim');
        $this->form_validation->set_rules('gambar_komputer_img','gambar komputer img','trim');
        $this->form_validation->set_rules('pegawai_id','pegawai id','trim');
        $this->form_validation->set_rules('ruangan_id','ruangan id','trim');
        $this->form_validation->set_rules('kondisi_id','kondisi id','trim');
        $this->form_validation->set_rules('keterangan','keterangan','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $newId = getKey($this->jwt->user_id);
            if($this->input->post('kode_komputer')==''){
                $id_kode_alat=date('ymdhis').$newId;
            }else{
                $id_kode_alat=$this->input->post('kode_komputer');
            }
            $data = array(
                        'kode_komputer' => $id_kode_alat,
                        // 'kode_lokasi' => $this->input->post('kode_lokasi'),
                        // 'shb_sub_sub_rincian_objek_id' => $this->input->post('shb_sub_sub_rincian_objek_id'),
                        'no_register' => $this->input->post('no_register'),
                        'nama_komputer' => $this->input->post('nama_komputer'),
                        'merk' => $this->input->post('merk'),
                        'tipe' => $this->input->post('tipe'),
                        'bahan' => $this->input->post('bahan'),
                        'tahun_pembuatan' => $this->input->post('tahun_pembuatan'),
                        'tahun_perolehan' => $this->input->post('tahun_perolehan'),
                        'jumlah' => $this->input->post('jumlah'),
                        'satuan' => $this->input->post('satuan'),
                        'asal_usul' => $this->input->post('asal_usul'),
                        'nilai_baru' => $this->input->post('nilai_baru'),
                        'nilai_perolehan' => $this->input->post('nilai_perolehan'),
                        'pegawai_id' => $this->input->post('pegawai_id'),
                        'ruangan_id' => $this->input->post('ruangan_id'),
                        'kondisi_id' => $this->input->post('kondisi_id'),
                        'keterangan' => $this->input->post('keterangan'),
                        'qrcode'                       => $id_kode_alat.'.png',
                        'status' => $this->input->post('status'),
                        'status_label' => $this->input->post('status_label'),
                    );

            if (!empty($_FILES['image']['name']) ) 
            {
                $this->load->model('m_public_function');
                $upload_result = $this->m_public_function->doupload('data_komputer_gambar_komputer');
                if ($upload_result['success']) 
                {
                    $data['gambar_komputer_img'] = $upload_result['data']['file_name'];
                }
                else 
                {
                    $data['gambar_komputer_img'] = '';
                    $res['message'] = $upload_result['message'];
                }
            }
        

            $row = $this->dataKomputerModel->get($id);
            if ($row) 
            {
                if ($this->dataKomputerModel->update($data, $id))
                {
                    if (!empty($_FILES['image']['name']) ) delete_image('data_komputer_gambar_komputer/'.$row->gambar_komputer_img);
                    $this->qr($id_kode_alat);
                    $res['url']     = $this->areaUrl;
                    $res['success'] = true;
                    $res['message'] = 'Ubah data berhasil';
                }
            } 
            else 
            {
                $res['success'] = false;
                $res['message'] = 'Data tidak ditemukan';
            }
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    } 


      public function updateDataAlatStudio()
    {
        $this->cek_edit();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';

        $id = $this->input->post('id_data_alat_studio');
        $this->form_validation->set_rules('id_data_alat_studio','id data alat studio','required');
        $this->form_validation->set_rules('kode_alat_studio','kode alat studio','trim');
        $this->form_validation->set_rules('kode_lokasi','kode lokasi','trim');
        $this->form_validation->set_rules('shb_sub_sub_rincian_objek_id','shb sub sub rincian objek id','trim');
        $this->form_validation->set_rules('no_register','no register','trim');
        $this->form_validation->set_rules('nama_alat_studio','nama alat studio','trim');
        $this->form_validation->set_rules('merk','merk','trim');
        $this->form_validation->set_rules('tipe','tipe','trim');
        $this->form_validation->set_rules('bahan','bahan','trim');
        $this->form_validation->set_rules('tahun_pembuatan','tahun pembuatan','trim');
        $this->form_validation->set_rules('tahun_perolehan','tahun perolehan','trim');
        $this->form_validation->set_rules('jumlah','jumlah','trim');
        $this->form_validation->set_rules('satuan','satuan','trim');
        $this->form_validation->set_rules('asal_usul','asal usul','trim');
        $this->form_validation->set_rules('nilai_baru','nilai baru','trim');
        $this->form_validation->set_rules('nilai_perolehan','nilai perolehan','trim');
        $this->form_validation->set_rules('gambar_barang_img','gambar barang img','trim');
        $this->form_validation->set_rules('pegawai_id','pegawai id','trim');
        $this->form_validation->set_rules('ruangan_id','ruangan id','trim');
        $this->form_validation->set_rules('kondisi_id','kondisi id','trim');
        $this->form_validation->set_rules('keterangan','keterangan','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
             $newId = getKey($this->jwt->user_id);
            if($this->input->post('kode_alat_studio')==''){
                $id_kode_alat=date('ymdhis').$newId;
            }else{
                $id_kode_alat=$this->input->post('kode_alat_studio');
            }
            $data = array(
                        'kode_alat_studio' => $id_kode_alat,
                        // 'kode_lokasi' => $this->input->post('kode_lokasi'),
                        // 'shb_sub_sub_rincian_objek_id' => $this->input->post('shb_sub_sub_rincian_objek_id'),
                        'no_register' => $this->input->post('no_register'),
                        'nama_alat_studio' => $this->input->post('nama_alat_studio'),
                        'merk' => $this->input->post('merk'),
                        'tipe' => $this->input->post('tipe'),
                        'bahan' => $this->input->post('bahan'),
                        'tahun_pembuatan' => $this->input->post('tahun_pembuatan'),
                        'tahun_perolehan' => $this->input->post('tahun_perolehan'),
                        'jumlah' => $this->input->post('jumlah'),
                        'satuan' => $this->input->post('satuan'),
                        'asal_usul' => $this->input->post('asal_usul'),
                        'nilai_baru' => $this->input->post('nilai_baru'),
                        'nilai_perolehan' => $this->input->post('nilai_perolehan'),
                        'pegawai_id' => $this->input->post('pegawai_id'),
                        'ruangan_id' => $this->input->post('ruangan_id'),
                        'kondisi_id' => $this->input->post('kondisi_id'),
                        'keterangan' => $this->input->post('keterangan'),
                        'qrcode'                       => $id_kode_alat.'.png',
                        'status' => $this->input->post('status'),
                        'status_label' => $this->input->post('status_label'),
                    );

            if (!empty($_FILES['image']['name']) ) 
            {
                $this->load->model('m_public_function');
                $upload_result = $this->m_public_function->doupload('data_alat_studio_gambar_barang');
                if ($upload_result['success']) 
                {
                    $data['gambar_barang_img'] = $upload_result['data']['file_name'];
                }
                else 
                {
                    $data['gambar_barang_img'] = '';
                    $res['message'] = $upload_result['message'];
                }
            }
        

            $row = $this->dataAlatStudioModel->get($id);
            if ($row) 
            {
                if ($this->dataAlatStudioModel->update($data, $id))
                {
                    if (!empty($_FILES['image']['name']) ) delete_image('data_alat_studio_gambar_barang/'.$row->gambar_barang_img);
                    $this->qr($id_kode_alat);
                    $res['url']     = $this->areaUrl;
                    $res['success'] = true;
                    $res['message'] = 'Ubah data berhasil';
                }
            } 
            else 
            {
                $res['success'] = false;
                $res['message'] = 'Data tidak ditemukan';
            }
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    } 



      public function updateDataAlatKeselamatanKerja()
    {
        $this->cek_edit();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';

        $id = $this->input->post('id_data_alat_keselamatan_kerja');
        $this->form_validation->set_rules('id_data_alat_keselamatan_kerja','id data alat keselamatan kerja','required');
        $this->form_validation->set_rules('kode_alat_keselamatan_kerja','kode alat keselamatan kerja','trim');
        $this->form_validation->set_rules('kode_lokasi','kode lokasi','trim');
        $this->form_validation->set_rules('shb_sub_sub_rincian_objek_id','shb sub sub rincian objek id','trim');
        $this->form_validation->set_rules('no_register','no register','trim');
        $this->form_validation->set_rules('nama_alat_keselamatan_kerja','nama alat keselamatan kerja','trim');
        $this->form_validation->set_rules('merk','merk','trim');
        $this->form_validation->set_rules('tipe','tipe','trim');
        $this->form_validation->set_rules('bahan','bahan','trim');
        $this->form_validation->set_rules('tahun_pembuatan','tahun pembuatan','trim');
        $this->form_validation->set_rules('tahun_perolehan','tahun perolehan','trim');
        $this->form_validation->set_rules('jumlah','jumlah','trim');
        $this->form_validation->set_rules('satuan','satuan','trim');
        $this->form_validation->set_rules('asal_usul','asal usul','trim');
        $this->form_validation->set_rules('nilai_baru','nilai baru','trim');
        $this->form_validation->set_rules('nilai_perolehan','nilai perolehan','trim');
        $this->form_validation->set_rules('gambar_barang_img','gambar barang img','trim');
        $this->form_validation->set_rules('pegawai_id','pegawai id','trim');
        $this->form_validation->set_rules('ruangan_id','ruangan id','trim');
        $this->form_validation->set_rules('kondisi_id','kondisi id','trim');
        $this->form_validation->set_rules('keterangan','keterangan','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $newId = getKey($this->jwt->user_id);
            if($this->input->post('kode_alat_keselamatan_kerja')==''){
                $id_kode_alat=date('ymdhis').$newId;
            }else{
                $id_kode_alat=$this->input->post('kode_alat_keselamatan_kerja');
            }
            $data = array(
                        'kode_alat_keselamatan_kerja' => $id_kode_alat,
                        // 'kode_lokasi' => $this->input->post('kode_lokasi'),
                        // 'shb_sub_sub_rincian_objek_id' => $this->input->post('shb_sub_sub_rincian_objek_id'),
                        'no_register' => $this->input->post('no_register'),
                        'nama_alat_keselamatan_kerja' => $this->input->post('nama_alat_keselamatan_kerja'),
                        'merk' => $this->input->post('merk'),
                        'tipe' => $this->input->post('tipe'),
                        'bahan' => $this->input->post('bahan'),
                        'tahun_pembuatan' => $this->input->post('tahun_pembuatan'),
                        'tahun_perolehan' => $this->input->post('tahun_perolehan'),
                        'jumlah' => $this->input->post('jumlah'),
                        'satuan' => $this->input->post('satuan'),
                        'asal_usul' => $this->input->post('asal_usul'),
                        'nilai_baru' => $this->input->post('nilai_baru'),
                        'nilai_perolehan' => $this->input->post('nilai_perolehan'),
                        'pegawai_id' => $this->input->post('pegawai_id'),
                        'ruangan_id' => $this->input->post('ruangan_id'),
                        'kondisi_id' => $this->input->post('kondisi_id'),
                        'keterangan' => $this->input->post('keterangan'),
                        'qrcode'                       => $id_kode_alat.'.png',
                        'status' => $this->input->post('status'),
                        'status_label' => $this->input->post('status_label'),
                    );

            if (!empty($_FILES['image']['name']) ) 
            {
                $this->load->model('m_public_function');
                $upload_result = $this->m_public_function->doupload('data_alat_keselamatan_kerja_gambar_barang');
                if ($upload_result['success']) 
                {
                    $data['gambar_barang_img'] = $upload_result['data']['file_name'];
                }
                else 
                {
                    $data['gambar_barang_img'] = '';
                    $res['message'] = $upload_result['message'];
                }
            }
        

            $row = $this->dataAlatKeselamatanKerjaModel->get($id);
            if ($row) 
            {
                if ($this->dataAlatKeselamatanKerjaModel->update($data, $id))
                {
                    if (!empty($_FILES['image']['name']) ) delete_image('data_alat_keselamatan_kerja_gambar_barang/'.$row->gambar_barang_img);
                    $this->qr($id_kode_alat);
                    $res['url']     = $this->areaUrl;
                    $res['success'] = true;
                    $res['message'] = 'Ubah data berhasil';
                }
            } 
            else 
            {
                $res['success'] = false;
                $res['message'] = 'Data tidak ditemukan';
            }
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    } 






    private function douploadbarang($path,$name)
    {
        
         $config['upload_path'] = './uploads/data_alat_angkutan_gambar_barang/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg';
        // $config['max_size']  = '100';
        // $config['max_width']  = '1024';
        // $config['max_height']  = '768';

        $this->load->library('upload', $config);

        if ( ! $this->upload->do_upload($name))
        {
            $error = array('error' => $this->upload->display_errors());
            $result['message'] = $error['error'];
            return $result;
        }
        else
        {
            $data = array('upload_data' => $this->upload->data());
            
            $datafoto=$this->upload->data();
            $nm_file = 'barang'.time().$datafoto['orig_name'];
            copy('uploads/data_alat_angkutan_gambar_barang/'.$datafoto['orig_name'], 'uploads/data_alat_angkutan_gambar_barang/'.$nm_file);
            $target = 'uploads/data_alat_angkutan_gambar_stnk/'.$datafoto['orig_name'];
            if(file_exists($target)){
                unlink($target);
            }
           return $nm_file = array('nama_file'=>$nm_file);
        }


    }

     private function douploadstnk($path,$name)
    {
        $config['upload_path'] = './uploads/data_alat_angkutan_gambar_barang/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg';
        // $config['max_size']  = '100';
        // $config['max_width']  = '1024';
        // $config['max_height']  = '768';

        $this->load->library('upload', $config);

        if ( ! $this->upload->do_upload($name))
        {
            $error = array('error' => $this->upload->display_errors());
            $result['message'] = $error['error'];
            return $result;
        }
        else
        {
            $data = array('upload_data' => $this->upload->data());
            
            $datafoto=$this->upload->data();
            $nm_file = 'stnk'.time().$datafoto['orig_name'];
            copy('uploads/data_alat_angkutan_gambar_barang/'.$datafoto['orig_name'], 'uploads/data_alat_angkutan_gambar_barang/'.$nm_file);
            $target = 'uploads/data_alat_angkutan_gambar_barang/'.$datafoto['orig_name'];
            if(file_exists($target)){
                unlink($target);
            }
            return $nm_file = array('nama_file'=>$nm_file); 
        }
    }

     private function douploadbpkb($path,$name)
    {
        $config['upload_path'] = './uploads/data_alat_angkutan_gambar_barang/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg';
        // $config['max_size']  = '100';
        // $config['max_width']  = '1024';
        // $config['max_height']  = '768';

        $this->load->library('upload', $config);

        if ( ! $this->upload->do_upload($name))
        {
            $error = array('error' => $this->upload->display_errors());
            $result['message'] = $error['error'];
            return $result;
        }
        else
        {
            $data = array('upload_data' => $this->upload->data());
            
            $datafoto=$this->upload->data();
            $nm_file = 'bpkb'.time().$datafoto['orig_name'];
            copy('uploads/data_alat_angkutan_gambar_barang/'.$datafoto['orig_name'], 'uploads/data_alat_angkutan_gambar_barang/'.$nm_file);
            $target = 'uploads/data_alat_angkutan_gambar_barang/'.$datafoto['orig_name'];
            if(file_exists($target)){
                unlink($target);
            }
            return $nm_file = array('nama_file'=>$nm_file); 
        }
    }

     

        private function thumbnailbarang($targetFile,$raw_name='a',$file_ext)
    {
        $this->load->library('image_lib');
        
        $imageNewSize[] = array('width' => 300, 'height'=> 300, 'name'=> 'thumb');
        // $imageNewSize[] = array('width' => 200, 'height'=> 400, 'name'=> 'x2');
        foreach ($imageNewSize as $key => $value) {
            $config['image_library']   = 'gd2';
            $config['source_image']    = $targetFile;
            $config['new_image']       = $raw_name.'_'.$imageNewSize[$key]['name'].$file_ext;
            // $config['create_thumb'] = TRUE;
            $config['maintain_ratio']  = TRUE;
            $config['quality']         = 100;
            $config['width']           = $imageNewSize[$key]['width'];
            $config['height']          = $imageNewSize[$key]['height'];

            $this->image_lib->clear();
            $this->image_lib->initialize($config);

            if (!$this->image_lib->resize()) {
                return strip_tags($this->image_lib->display_errors());
            }
            return '';

        }
    }

        private function thumbnailstnk($targetFile,$raw_name='b',$file_ext)
    {
        $this->load->library('image_lib');
        
        $imageNewSize[] = array('width' => 300, 'height'=> 300, 'name'=> 'thumb');
        // $imageNewSize[] = array('width' => 200, 'height'=> 400, 'name'=> 'x2');
        foreach ($imageNewSize as $key => $value) {
            $config['image_library']   = 'gd2';
            $config['source_image']    = $targetFile;
            $config['new_image']       = $raw_name.'_'.$imageNewSize[$key]['name'].$file_ext;
            // $config['create_thumb'] = TRUE;
            $config['maintain_ratio']  = TRUE;
            $config['quality']         = 100;
            $config['width']           = $imageNewSize[$key]['width'];
            $config['height']          = $imageNewSize[$key]['height'];

            $this->image_lib->clear();
            $this->image_lib->initialize($config);

            if (!$this->image_lib->resize()) {
                return strip_tags($this->image_lib->display_errors());
            }
            return '';

        }
    }

        private function thumbnailbpkb($targetFile,$raw_name='c',$file_ext)
    {
        $this->load->library('image_lib');
        
        $imageNewSize[] = array('width' => 300, 'height'=> 300, 'name'=> 'thumb');
        // $imageNewSize[] = array('width' => 200, 'height'=> 400, 'name'=> 'x2');
        foreach ($imageNewSize as $key => $value) {
            $config['image_library']   = 'gd2';
            $config['source_image']    = $targetFile;
            $config['new_image']       = $raw_name.'_'.$imageNewSize[$key]['name'].$file_ext;
            // $config['create_thumb'] = TRUE;
            $config['maintain_ratio']  = TRUE;
            $config['quality']         = 100;
            $config['width']           = $imageNewSize[$key]['width'];
            $config['height']          = $imageNewSize[$key]['height'];

            $this->image_lib->clear();
            $this->image_lib->initialize($config);

            if (!$this->image_lib->resize()) {
                return strip_tags($this->image_lib->display_errors());
            }
            return '';

        }
    }

 



  
}

/* End of file CekBarang.php */
/* Location: ./application/controllers/CekBarang.php */
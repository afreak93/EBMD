<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class DataAlatAngkutan extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'DataAlatAngkutan';
        $this->areaUrl = site_url('dataAlatAngkutan/');
        
        $this->load->model([
            'dataAlatAngkutanModel',
            'masterLokasiModel',
            'pegawaiModel',
            'masterRuanganModel',
            'shbSubSubRincianObjekModel',
            'masterKondisiModel',
            'masterAsalUsulModel',
            'masterStatusBarangModel',
            'DwKibModel',
            'satkerModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('DataAlatAngkutan/vList');
    }

    public function getDatatable()
    {
        $this->cek_read();
        
        $customActionName = $this->input->post('customActionName');
        $records          = array();

        if ($customActionName == "destroy") 
        {
            $records=$this->destroy();
        }

        $records["data"] = array();

        $t = $this->dataAlatAngkutanModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {

                $id = $d->id_data_alat_angkutan;
                $disabled = '';
                if ($this->jwt->group_id != 1) {
                    $disabled = 'disabled';
                }

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" '.$disabled.'/> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
                    btnRead($id, $d->kode_alat_bantu),
                    $d->{$this->masterLokasiModel->label},
                    // $d->shb_sub_sub_rincian_objek_id,
                    $d->nama_alat_angkutan,
                    $d->merk,
                    $d->tipe,
                    $d->kapasitas_mesin,
                    $d->warna,
                    $d->nomor_rangka,
                    $d->nomor_mesin,
                    $d->tahun_pembuatan,
                    $d->tahun_perolehan,
                    $d->nomor_polisi,
                    $d->nomor_bpkb,
                    convertDate($d->tgl_bpkb),
                    $d->{$this->masterKondisiModel->label},
                    $d->asal_usul,
                    idr($d->nilai_baru),
                    idr($d->nilai_perolehan),
                    '<a data-fancybox="gallery" href="'. load_image("data_alat_angkutan_gambar_barang/".$d->gambar_barang_img) .'" target="_blank">
                        <img style="max-width: 50px; max-height: 50px;" src="'. load_image("data_alat_angkutan_gambar_barang/".$d->gambar_barang_img, "thumb") .'"  title="Klik untuk perbesar gambar" alt="image"> </a>',
                    '<a data-fancybox="gallery" href="'. load_image("data_alat_angkutan_gambar_barang/".$d->gambar_stnk_img) .'" target="_blank">
                        <img style="max-width: 50px; max-height: 50px;" src="'. load_image("data_alat_angkutan_gambar_barang/".$d->gambar_stnk_img, "thumb") .'"  title="Klik untuk perbesar gambar" alt="image"> </a>',
                    '<a data-fancybox="gallery" href="'. load_image("data_alat_angkutan_gambar_barang/".$d->gambar_bpkb_img) .'" target="_blank">
                        <img style="max-width: 50px; max-height: 50px;" src="'. load_image("data_alat_angkutan_gambar_barang/".$d->gambar_bpkb_img, "thumb") .'"  title="Klik untuk perbesar gambar" alt="image"> </a>',
                    $d->satuan,
                    $d->{$this->pegawaiModel->label},
                    $d->{$this->masterRuanganModel->label},
                    btnEditTable($id)
                );
            }
        }
        $records["draw"]            = $t['draw'];
        $records["recordsTotal"]    = $t['total_rows'];
        $records["recordsFiltered"] = $t['total_rows'];

        $this->output->set_content_type('application/json')->set_output(json_encode($records));
    }

    public function read($id=null)
    {
        $this->cek_read();

        $row = $this->dataAlatAngkutanModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['label'] = $this->DwKibModel->getDwKibBbyID($row->kode_alat_angkutan);
            $this->template('DataAlatAngkutan/vRead',$data);
        } 
        else 
        {
            show_error('Data tidak ditemukan');
        }
    }    


    public function create()
    {
        $this->cek_create();

        $data['action']    = $this->areaUrl.'store';
        $this->template('DataAlatAngkutan/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('kode_alat_angkutan','kode alat angkutan','trim');
        $this->form_validation->set_rules('kode_lokasi','kode lokasi','trim|required');
        $this->form_validation->set_rules('shb_sub_sub_rincian_objek_id','shb sub sub rincian objek id','trim|required');
        $this->form_validation->set_rules('nama_alat_angkutan','nama alat angkutan','trim|required');
        $this->form_validation->set_rules('merk','merk','trim|required');
        $this->form_validation->set_rules('tipe','tipe','trim|required');
        $this->form_validation->set_rules('kapasitas_mesin','kapasitas mesin','trim|required');
        $this->form_validation->set_rules('warna','warna','trim|required');
        $this->form_validation->set_rules('nomor_rangka','nomor rangka','trim|required');
        $this->form_validation->set_rules('nomor_mesin','nomor mesin','trim|required');
        $this->form_validation->set_rules('no_register','nomor register','trim|required');
        $this->form_validation->set_rules('tahun_pembuatan','tahun pembuatan','trim|required');
        $this->form_validation->set_rules('tahun_perolehan','tahun perolehan','trim|required');
        $this->form_validation->set_rules('nomor_polisi','nomor polisi','trim|required');
        $this->form_validation->set_rules('nomor_bpkb','nomor bpkb','trim|required');
        if(!empty($this->input->post('tgl_bpkb')))
        $this->form_validation->set_rules('tgl_bpkb','tgl bpkb','trim|callback_check_date_format');
        $this->form_validation->set_rules('kondisi_id','kondisi','trim|required');
        $this->form_validation->set_rules('asal_usul','asal usul','trim|required');
        $this->form_validation->set_rules('nilai_baru','nilai baru','trim|required');
        $this->form_validation->set_rules('nilai_perolehan','nilai perolehan','trim|required');
        $this->form_validation->set_rules('gambar_barang_img','gambar barang img','trim');
        $this->form_validation->set_rules('gambar_stnk_img','gambar stnk img','trim');
        $this->form_validation->set_rules('gambar_bpkb_img','gambar bpkb img','trim');
        $this->form_validation->set_rules('satuan','satuan','trim|required');
        $this->form_validation->set_rules('pegawai_id','pegawai id','trim');
        $this->form_validation->set_rules('ruangan','ruangan id','trim');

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
                        'id_data_alat_angkutan'     => $id_kode_alat,
                        'kode_alat_angkutan'        => $id_kode_alat,
                        'kode_lokasi'               => $this->input->post('kode_lokasi'),
                        'shb_sub_sub_rincian_objek_id' => $this->input->post('shb_sub_sub_rincian_objek_id'),
                        'nama_alat_angkutan'        => $this->input->post('nama_alat_angkutan'),
                        'merk'                      => $this->input->post('merk'),
                        'tipe'                      => $this->input->post('tipe'),
                        'kapasitas_mesin'           => $this->input->post('kapasitas_mesin'),
                        'warna'                     => $this->input->post('warna'),
                        'nomor_rangka'              => $this->input->post('nomor_rangka'),
                        'nomor_mesin'               => $this->input->post('nomor_mesin'),
                        'tahun_pembuatan'           => $this->input->post('tahun_pembuatan'),
                        'tahun_perolehan'           => $this->input->post('tahun_perolehan'),
                        'nomor_polisi'              => $this->input->post('nomor_polisi'),
                        'nomor_bpkb'                => $this->input->post('nomor_bpkb'),
                        'tgl_bpkb'                  => sys_date($this->input->post('tgl_bpkb')),
                        'jumlah'                    => $this->input->post('jumlah'),
                        'kondisi_id'                => $this->input->post('kondisi_id'),
                        'asal_usul'                 => $this->input->post('asal_usul'),
                        'nilai_baru'                => $this->input->post('nilai_baru'),
                        'nilai_perolehan'           => $this->input->post('nilai_perolehan'),
                        'satuan'                    => $this->input->post('satuan'),
                        'pegawai_id'                => $this->input->post('pegawai_id'),
                        'ruangan_id'                => $this->input->post('ruangan_id'),
                        'no_register'               => $this->input->post('no_register'),
                        'status' => $this->input->post('status'),
                        'qrcode'   => $id_kode_alat.'.png',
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

            $this->qr($id_kode_alat);
            
            if ($this->dataAlatAngkutanModel->insert_data($data))
            {
                $res['url']     = $this->areaUrl.'read/'.$id_kode_alat;
                $res['success'] = true;
                $res['message'] = 'Tambah data berhasil';
            }
        }
        
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }


    public function edit($id = 0)
    {
        $this->cek_edit();

        $data['action'] = $this->areaUrl.'update';
        $row = $this->dataAlatAngkutanModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_data_alat_angkutan'] = $row->id_data_alat_angkutan;
            $this->template('DataAlatAngkutan/vEdit',$data);
        } 
        else 
        {
            show_error('Data tidak ditemukan');
        }
    }   

    public function update()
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
        $this->form_validation->set_rules('tgl_stnk_tahunan','tgl stnk tahunan','trim|required');
        $this->form_validation->set_rules('tgl_stnk_lima_tahunan','tgl stnk 5 tahunan','trim|required');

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
                        'kode_lokasi'                  => $this->input->post('kode_lokasi'),
                        'shb_sub_sub_rincian_objek_id' => $this->input->post('shb_sub_sub_rincian_objek_id'),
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
                        'tgl_stnk_tahunan'             => sys_date($this->input->post('tgl_stnk_tahunan')),
                        'tgl_stnk_lima_tahunan'        => sys_date($this->input->post('tgl_stnk_lima_tahunan')),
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
                    $res['url']     = $this->areaUrl.'read/'.$id;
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


    public function destroy()
    {
        $this->cek_destroy();

        $ids = $this->input->post('id[]');
        foreach ($ids as $id) 
        {
            $row = $this->dataAlatAngkutanModel->get($id);

            if ($row) {
                $this->dataAlatAngkutanModel->delete($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }
    

    public function excel()
    {
        $col = 'A';
        $row = 1;
        //load our new PHPExcel library
        $this->load->library('excel');
        //activate worksheet number 1
        $this->excel->setActiveSheetIndex(0);
        //name the worksheet
        $this->excel->getActiveSheet()->setTitle('report worksheet');

        //set style
        $styleArray = array(
            'borders' => array(
                'allborders' => array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN,
                    // 'color' => array('argb' => 'FFFF0000'),
                ),
            ),
        );
        $this->excel->getActiveSheet()->getDefaultStyle()->applyFromArray($styleArray);
        $this->excel->getActiveSheet()->getRowDimension(1)->setRowHeight(25);
        $this->excel->getActiveSheet()->getStyle($row)->getFont()->setBold(true);

        //set header column
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Kode Alat Angkutan");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Kode Lokasi");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Shb Sub Sub Rincian Objek");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Nama Alat Angkutan");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Merk");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Tipe");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Kapasitas Mesin");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Warna");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Nomor Rangka");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Nomor Mesin");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Tahun Pembuatan");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Tahun Perolehan");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Nomor Polisi");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Nomor Bpkb");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Tgl Bpkb");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Kondisi");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Asal Usul");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Nilai Baru");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Nilai Perolehan");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Gambar Barang");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Gambar Stnk");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Gambar Bpkb");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Satuan");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Pegawai");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Ruangan");

        foreach (range('A', $col) as $col_id) {
            $this->excel->getActiveSheet()->getColumnDimension($col_id)->setWidth(20);
        }

        //set data
        foreach ($this->dataAlatAngkutanModel->get_all() as $data) {
            $col = 'A';
            $row++;
            
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->kode_alat_angkutan);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->kode_lokasi);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->shb_sub_sub_rincian_objek_id);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->nama_alat_angkutan);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->merk);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->tipe);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->kapasitas_mesin);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->warna);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->nomor_rangka);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->nomor_mesin);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->tahun_pembuatan);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->tahun_perolehan);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->nomor_polisi);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->nomor_bpkb);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->tgl_bpkb);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->kondisi);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->asal_usul);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->nilai_baru);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->nilai_perolehan);

            $filename = './'.'uploads/temp/'.$data->object_img;
            if (is_file($filename)  && file_exists($filename)) {
                $this->excel->getActiveSheet()->getRowDimension($row)->setRowHeight(100);
                $this->excel->getActiveSheet()->getColumnDimension($col)->setWidth(25);

                $objDrawing = new PHPExcel_Worksheet_Drawing();
                $objDrawing->setName($data->object_img);
                $objDrawing->setDescription($data->object_img);
                $objDrawing->setPath($filename);
                $objDrawing->setCoordinates($col++.$row);
                //setOffsetX works properly
                $objDrawing->setOffsetX(5);
                $objDrawing->setOffsetY(5);
                //set width, height
                $objDrawing->setWidth(100);
                $objDrawing->setHeight(100);
                $objDrawing->setWorksheet($this->excel->getActiveSheet());
            }
            

            $filename = './'.'uploads/temp/'.$data->object_img;
            if (is_file($filename)  && file_exists($filename)) {
                $this->excel->getActiveSheet()->getRowDimension($row)->setRowHeight(100);
                $this->excel->getActiveSheet()->getColumnDimension($col)->setWidth(25);

                $objDrawing = new PHPExcel_Worksheet_Drawing();
                $objDrawing->setName($data->object_img);
                $objDrawing->setDescription($data->object_img);
                $objDrawing->setPath($filename);
                $objDrawing->setCoordinates($col++.$row);
                //setOffsetX works properly
                $objDrawing->setOffsetX(5);
                $objDrawing->setOffsetY(5);
                //set width, height
                $objDrawing->setWidth(100);
                $objDrawing->setHeight(100);
                $objDrawing->setWorksheet($this->excel->getActiveSheet());
            }
            

            $filename = './'.'uploads/temp/'.$data->object_img;
            if (is_file($filename)  && file_exists($filename)) {
                $this->excel->getActiveSheet()->getRowDimension($row)->setRowHeight(100);
                $this->excel->getActiveSheet()->getColumnDimension($col)->setWidth(25);

                $objDrawing = new PHPExcel_Worksheet_Drawing();
                $objDrawing->setName($data->object_img);
                $objDrawing->setDescription($data->object_img);
                $objDrawing->setPath($filename);
                $objDrawing->setCoordinates($col++.$row);
                //setOffsetX works properly
                $objDrawing->setOffsetX(5);
                $objDrawing->setOffsetY(5);
                //set width, height
                $objDrawing->setWidth(100);
                $objDrawing->setHeight(100);
                $objDrawing->setWorksheet($this->excel->getActiveSheet());
            }
            
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->satuan);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->pegawai_id);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->ruangan_id);
        }
        $filename='report_DataAlatAngkutan.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="'.$filename.'"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache

        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    }

    public function word()
    {
        header("Content-type: application/vnd.ms-word");
        header("Content-Disposition: attachment;Filename=DataAlatAngkutan.doc");

        $data = array(
            'DataAlatAngkutan_data' => $this->dataAlatAngkutanModel->get_all(),
            'start' => 0
        );

        $this->load->view('DataAlatAngkutan/vDoc',$data);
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

        public function getRuanganLokasi()
    {
          $where = [];
        $q = "SELECT id_master_ruangan,nama_ruangan FROM master_ruangan";

            if ($this->input->post('kode_lokasi') != '' ){
                $where[] = " master_lokasi_id = "."'".$this->input->post('kode_lokasi')."' ";
            }

             if ( count($where) > 0 ) 
            {
                $where = implode(' AND ', $where);
                $q .= " WHERE $where"; 
            }


           $q .=     "ORDER BY id_master_ruangan ";

        $result = $this->db->query($q)->result();
        $res = array();
        if ($result) {
            foreach ($result as $k) {
                $res[] = array( 'id' => $k->id_master_ruangan , 'nama' => $k->nama_ruangan);
            }
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

    public function CetakDokumenModal()
    {
        $tipe        = $this->input->post('tipe');
        $referenceId = $this->input->post('referenceId');
        $data['success'] = false;
        if ($tipe == 'pakta') 
        {   $data['nama_dokumen'] = 'Pakta Integritas Pemegang Barang';
            $data['cetak']        = $this->areaUrl.'CetakDokumen/'.$referenceId;
            $this->load->view('ReportDokumen/FormCetakModal', $data);
        }
    }

       public function CetakDokumen($Id)
    {
        $obj = $this->dataAlatAngkutanModel->get($Id);
        $data['satkers']    = $this->satkerModel->get($obj->kode_lokasi);
        $data['pgb']        = $this->pegawaiModel->get($obj->pegawai_id);
        $data['obj']        = $obj;
        $this->load->view($this->title.'/PaktaIntegritas2025',$data);
    }



   


}

/* End of file DataAlatAngkutan.php */
/* Location: ./application/controllers/DataAlatAngkutan.php */
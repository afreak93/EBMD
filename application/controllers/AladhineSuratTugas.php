<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class AladhineSuratTugas extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'Surat Tugas';
        $this->areaUrl = site_url('aladhineSuratTugas/');
        
        $this->load->model([
            'aladhineSuratTugasModel',
            'aladhineSuratTugasPelaksanaModel',
			'pegawaiModel',
            'satkerModel',
            'aladhineUangRepresentasiModel',
            'aladhineUangHarianModel',
            'aladhineUangHarianSupirModel',
            'aladhineSuratTugasJadwalModel',
            'AladhineUangLemburModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('AladhineSuratTugas/vList');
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

        $t = $this->aladhineSuratTugasModel->getData();
        $i = $this->input->get_post('start') + 1;

     
        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_aladhine_surat_tugas;
                
                $disabled = ($d->status_spj == 1) ? 'disabled' : '';
                

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" '.$disabled.' /> <span></span> </label>';
                
                    $status = ($d->status_spj == 0 ) ? '<span class="badge badge-default">Proses</span>' : '<span class="badge badge-warning">SPJ</span>';
                    if($d->jenis_surat_tugas == 1){
                        $url_st = $this->areaUrl.'read/pengemudi/'.$id;
                    }elseif ($d->jenis_surat_tugas == 2) {
                         $url_st = $this->areaUrl.'read/pengawasan/'.$id;
                    }elseif ($d->jenis_surat_tugas == 3) {
                         $url_st = $this->areaUrl.'read/biasa/'.$id;
                    }elseif ($d->jenis_surat_tugas == 4) {
                         $url_st = $this->areaUrl.'read/diklat/'.$id;
                    }elseif ($d->jenis_surat_tugas == 5) {
                         $url_st = $this->areaUrl.'read/lembur/'.$id;
                    }elseif ($d->jenis_surat_tugas == 6) {
                         $url_st = $this->areaUrl.'read/honor/'.$id;
                    }
               
                $records["data"][] = array(
                    $checkbox,
                    anchor($url_st,$d->no_surat, array('title' => 'Klik untuk melihat')),
					convertDate($d->tgl_surat),
					$d->uraian_keperluan,
					$d->alamat_tujuan,
					$status
                );
            }
        }
        $records["draw"]            = $t['draw'];
        $records["recordsTotal"]    = $t['total_rows'];
        $records["recordsFiltered"] = $t['total_rows'];

        $this->output->set_content_type('application/json')->set_output(json_encode($records));
    }

        public function getDatatablePelaksana($SuratTugasId)
    {
        $this->cek_read();
        
        $customActionName = $this->input->post('customActionName');
        $records          = array();

        if ($customActionName == "destroy") 
        {
            $records=$this->destroyPelaksanaTugas();
        }

        $records["data"] = array();

        $st = $this->aladhineSuratTugasModel->get($SuratTugasId);
        $t = $this->aladhineSuratTugasModel->getDataPelaksana($SuratTugasId);

        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_aladhine_surat_tugas_pelaksana;
                $disabled = ($d->status_kordinator==1) ? 'disabled' : '';
              
                $btnDetailLembur = '<a href=javascript:void(0) onClick=tambah("pelaksanaLemburFormRekap",'.$id.')>'.$d->nama_pegawai.'</br>'.$d->nip.'</br>'.$d->jabatan.'</a>';

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" '.$disabled.' /> <span></span> </label>';
                if($st->jenis_surat_tugas == 2 ){
                    $records["data"][] = array(
                        $checkbox,
                        $d->nama_pegawai.'</br>'.$d->nip.'</br>'.$d->jabatan,
                        $d->nama,
                        $d->waktu_monitoring
                    );
                }elseif($st->jenis_surat_tugas == 5) {
                    $records["data"][] = array(
                        $checkbox,
                        $btnDetailLembur,
                        $d->waktu_monitoring
                    ); 
                }else{
                    $records["data"][] = array(
                        $checkbox,
                        $d->nama_pegawai.'</br>'.$d->nip.'</br>'.$d->jabatan,
                        $d->waktu_monitoring
                    );
                }

                
            }
        }
        $records["draw"]            = $t['draw'];
        $records["recordsTotal"]    = $t['total_rows'];
        $records["recordsFiltered"] = $t['total_rows'];

        $this->output->set_content_type('application/json')->set_output(json_encode($records));
    }

       

    public function read($jenis,$id)
    {
        $this->cek_read();

        $row = $this->aladhineSuratTugasModel->get($id);

        if ($row && $jenis=="pengemudi" && $row->jenis_surat_tugas==1) 
        {
            $data['row'] = $row;
            $this->template('AladhineSuratTugas/vReadPengemudi',$data);
        
        } elseif ($row && $jenis=="pengawasan" && $row->jenis_surat_tugas==2) {
            $data['row'] = $row;
            $this->template('AladhineSuratTugas/vReadPengawasan',$data);
        } elseif ($row && $jenis=="biasa" && $row->jenis_surat_tugas==3) {
            $data['row'] = $row;
            $this->template('AladhineSuratTugas/vReadBiasa',$data);
        } elseif ($row && $jenis=="diklat" && $row->jenis_surat_tugas==4) {
            $data['row'] = $row;
            $this->template('AladhineSuratTugas/vReadDiklat',$data);
        } elseif ($row && $jenis=="lembur" && $row->jenis_surat_tugas==5) {
            $data['row'] = $row;
            $this->template('AladhineSuratTugas/vReadLembur',$data);
        } elseif ($row && $jenis=="honor" && $row->jenis_surat_tugas==6) {
            $data['row'] = $row;
            $this->template('AladhineSuratTugas/vReadHonor',$data);
        }
        else 
        {
            show_error('Data tidak ditemukan');
        }
    }    


    public function create()
    {
        $segment = $this->uri->segment(3);
        $this->cek_create();
        $satker            = $this->satkerModel->get($this->jwt->wilayah_id);
        $ttd               = $this->pegawaiModel->get($satker->kepala_id);
        $data['no_surat']  = $this->aladhineSuratTugasModel->getNoSuratTugas();
        $data['ttd']       = $ttd;
        
        if($segment=="StPengawasan"){
            $data['action']    = $this->areaUrl.'storePengawasan';
            $this->template('AladhineSuratTugas/vCreateStPengawasan',$data);
        }elseif($segment == "StPengemudi"){
            $data['action']    = $this->areaUrl.'storePengemudi';
            $this->template('AladhineSuratTugas/vCreateStPengemudi',$data);
        } elseif($segment == "StBiasa"){
            $data['action']    = $this->areaUrl.'storeBiasa';
            $this->template('AladhineSuratTugas/vCreateStBiasa',$data);
        } elseif($segment == "StDiklat"){
            $data['action']    = $this->areaUrl.'storeDiklat';
            $this->template('AladhineSuratTugas/vCreateStDiklat',$data);
        } elseif($segment == "StLembur"){
            $data['action']    = $this->areaUrl.'storeLembur';
            $this->template('AladhineSuratTugas/vCreateStLembur',$data);
        } elseif($segment == "StHonor"){
            $data['action']    = $this->areaUrl.'storeHonor';
            $this->template('AladhineSuratTugas/vCreateStHonor',$data);
        }else 
        {
            show_error('Data tidak ditemukan');
        }
    }

    public function storePengawasan()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('no_surat','no surat','trim|required');
        $this->form_validation->set_rules('no_spd','no surat perjalanan dinas','trim|required');
		
        $this->form_validation->set_rules('tgl_surat','tgl surat','trim|callback_check_date_format|required');
        $this->form_validation->set_rules('uraian_keperluan','uraian keperluan','trim|required');
        $this->form_validation->set_rules('tgl_awal_pelaksanaan','tgl awal pelaksanaan','trim|callback_check_date_format|required');
        $this->form_validation->set_rules('tgl_akhir_pelaksanaan','tgl akhir pelaksanaan','trim|callback_check_date_format|required');
        $this->form_validation->set_rules('kordinator_pegawai_id','kordinator pegawai','trim|required');
        $this->form_validation->set_rules('peran_dalam_tim','Peran kordinator','trim|required');
        $this->form_validation->set_rules('jenis_perdin','jenis perdin','trim|required');
        $this->form_validation->set_rules('alamat_tujuan','alamat tujuan','trim|required');
        $this->form_validation->set_rules('tujuan','alamat tujuan','trim|required');
        $this->form_validation->set_rules('status_spj','status spj','trim');
        $this->form_validation->set_rules('pptk_id','pptk','trim|required');
        $this->form_validation->set_rules('kd_sub_kegiatan','Sub kegiatan','trim|required');
        $this->form_validation->set_rules('kd_rekening','kode rekening','trim|required');
        $this->form_validation->set_rules('alat_angkutan','Alat angkutan','trim|required');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $id= getKey($this->jwt->user_id);
            $satker        = $this->satkerModel->get($this->jwt->wilayah_id);
            $ttd           = $this->pegawaiModel->get($satker->kepala_id);
            $kordinator    = $this->pegawaiModel->get($this->input->post('kordinator_pegawai_id'));
            $data = array(
                        'id_aladhine_surat_tugas'=>$id,
                        'no_surat' => $this->input->post('no_surat'),
                        'no_surat_perjalanan_dinas' => $this->input->post('no_spd'),
                        'tgl_surat' => sys_date($this->input->post('tgl_surat')),
                        'uraian_keperluan' => $this->input->post('uraian_keperluan'),
                        'tgl_awal_pelaksanaan' => sys_date($this->input->post('tgl_awal_pelaksanaan')),
                        'tgl_akhir_pelaksanaan' => sys_date($this->input->post('tgl_akhir_pelaksanaan')),
                        'kordinator_pegawai_id' => $this->input->post('kordinator_pegawai_id'),
                        'alamat_tujuan' => $this->input->post('alamat_tujuan'),
                        'aladhine_uang_harian_id' => $this->input->post('tujuan'),
                        'satker_id' => $this->jwt->wilayah_id,
                        'pptk_id' => $this->input->post('pptk_id'),
                        'kd_sub_kegiatan' => $this->input->post('kd_sub_kegiatan'),
                        'kd_rekening' => $this->input->post('kd_rekening'),
                        'nama_ttd' => $ttd->nama_pegawai,
                        'nip_ttd' => $ttd->nip,
                        'jab_ttd' => $ttd->jabatan,
                        'pangkat_ttd' => $ttd->pangkat,
                        'gol_ttd' => $ttd->gol_ruang,
                        'alat_angkutan' => $this->input->post('alat_angkutan'),
                        'jenis_surat_tugas' => 2,
                        'created_by' => $this->jwt->user_id

                    );
            $data_surat_tugas_pelaksana = array(

                    'pegawai_id'              => $this->input->post('kordinator_pegawai_id'),
                    'peran_dalam_tim'         => $this->input->post('peran_dalam_tim'),
                    'aladhine_surat_tugas_id' => $id, 
                    'status_kordinator'       => 1
            );

            $dates = $this->getBetweenDates(sys_date($this->input->post('tgl_awal_pelaksanaan')),sys_date($this->input->post('tgl_akhir_pelaksanaan')));
            $uh = $this->aladhineUangHarianModel->get($this->input->post('tujuan'));
            $ur = $this->aladhineUangRepresentasiModel->get($kordinator->jenis_uang_representasi);
            if($kordinator->status_pegawai == 1){
                $uang_harian = $uh->luar_kota_pns;
            }else{
                $uang_harian = $uh->luar_kota_non_pns;
            }
             if($this->input->post('jenis_perdin') == 1){
                $uang_representasi = $ur->uang_harian_luar_kota;
            }else{
                $uang_representasi = $ur->uang_harian_dalam_kota;
            }
            foreach ($dates as $k => $v) {
                $data_surat_tugas_jadwal[]=array(
                    'aladhine_surat_tugas_id'   => $id, 
                    'pegawai_id'                => $this->input->post('kordinator_pegawai_id'),
                    'tgl_pelaksana'             => $v,
                    'kd_rekening'               => $this->input->post('kd_rekening'),
                    'uraian_rincian'            => 'Biaya perjalanan dinas',
                    'jumlah'                    => 1,
                    'satuan'                    => "OH",
                    'uang_harian'               => $uang_harian,
                    'uang_representasi'         => $uang_representasi
                ); 
            }

            if ($this->insert($data,$data_surat_tugas_jadwal, $data_surat_tugas_pelaksana))
            {
                
                $res['url']     = $this->areaUrl.'read/pengawasan/'.$id;
                $res['success'] = true;
                $res['message'] = 'Tambah data berhasil';
            }
        }
        
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

      public function storePengemudi()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('no_surat','no surat','trim|required');
        $this->form_validation->set_rules('no_spd','no surat perjalanan dinas','trim|required');
        
        $this->form_validation->set_rules('tgl_surat','tgl surat','trim|callback_check_date_format|required');
        $this->form_validation->set_rules('uraian_keperluan','uraian keperluan','trim|required');
        $this->form_validation->set_rules('tgl_awal_pelaksanaan','tgl awal pelaksanaan','trim|callback_check_date_format|required');
        $this->form_validation->set_rules('tgl_akhir_pelaksanaan','tgl akhir pelaksanaan','trim|callback_check_date_format|required');
        $this->form_validation->set_rules('kordinator_pegawai_id','pengemudi','trim|required');
        if($this->input->post('tujuan')==31){
            $this->form_validation->set_rules('jarak','Jarak per Km','trim|required');
        }
        
        $this->form_validation->set_rules('alamat_tujuan','alamat tujuan','trim|required');
        $this->form_validation->set_rules('tujuan','alamat tujuan','trim|required');
        $this->form_validation->set_rules('status_spj','status spj','trim');
        $this->form_validation->set_rules('pptk_id','pptk','trim|required');
        $this->form_validation->set_rules('kd_sub_kegiatan','Sub kegiatan','trim|required');
        $this->form_validation->set_rules('kd_rekening','kode rekening','trim|required');
        $this->form_validation->set_rules('alat_angkutan','Alat angkutan','trim|required');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $id= getKey($this->jwt->user_id);
            $satker        = $this->satkerModel->get($this->jwt->wilayah_id);
            $ttd           = $this->pegawaiModel->get($satker->kepala_id);
            $kordinator    = $this->pegawaiModel->get($this->input->post('kordinator_pegawai_id'));
            $data = array(
                        'id_aladhine_surat_tugas'=>$id,
                        'no_surat' => $this->input->post('no_surat'),
                        'no_surat_perjalanan_dinas' => $this->input->post('no_spd'),
                        'tgl_surat' => sys_date($this->input->post('tgl_surat')),
                        'uraian_keperluan' => $this->input->post('uraian_keperluan'),
                        'tgl_awal_pelaksanaan' => sys_date($this->input->post('tgl_awal_pelaksanaan')),
                        'tgl_akhir_pelaksanaan' => sys_date($this->input->post('tgl_akhir_pelaksanaan')),
                        'kordinator_pegawai_id' => $this->input->post('kordinator_pegawai_id'),
                        'alamat_tujuan' => $this->input->post('alamat_tujuan'),
                        'aladhine_uang_harian_id' => $this->input->post('tujuan'),
                        'satker_id' => $this->jwt->wilayah_id,
                        'pptk_id' => $this->input->post('pptk_id'),
                        'kd_sub_kegiatan' => $this->input->post('kd_sub_kegiatan'),
                        'kd_rekening' => $this->input->post('kd_rekening'),
                        'nama_ttd' => $ttd->nama_pegawai,
                        'nip_ttd' => $ttd->nip,
                        'jab_ttd' => $ttd->jabatan,
                        'pangkat_ttd' => $ttd->pangkat,
                        'gol_ttd' => $ttd->gol_ruang,
                        'alat_angkutan' => $this->input->post('alat_angkutan'),
                        'jenis_surat_tugas' => 1,
                        'created_by' => $this->jwt->user_id

                    );
            $data_surat_tugas_pelaksana = array(

                    'pegawai_id'              => $this->input->post('kordinator_pegawai_id'),
                    'peran_dalam_tim'         => $this->input->post('peran_dalam_tim'),
                    'aladhine_surat_tugas_id' => $id, 
                    'status_kordinator'       => 1
            );

            $dates = $this->getBetweenDates(sys_date($this->input->post('tgl_awal_pelaksanaan')),sys_date($this->input->post('tgl_akhir_pelaksanaan')));
            $uh = $this->aladhineUangHarianSupirModel->get($this->input->post('tujuan'));
            $ur = $this->aladhineUangRepresentasiModel->get($kordinator->jenis_uang_representasi);
            if($this->input->post('tujuan') == 31){
                $jumlah      = 1;
                $uang_harian = $this->input->post('jarak')*$uh->uang_harian;
            }else{
                $jumlah      = 1;
                $uang_harian = $uh->uang_harian;
            }
            
            foreach ($dates as $k => $v) {
                $data_surat_tugas_jadwal[]=array(
                    'aladhine_surat_tugas_id'   => $id, 
                    'pegawai_id'                => $this->input->post('kordinator_pegawai_id'),
                    'tgl_pelaksana'             => $v,
                    'kd_rekening'               => $this->input->post('kd_rekening'),
                    'uraian_rincian'            => 'Biaya perjalanan dinas',
                    'jumlah'                    => $jumlah,
                    'satuan'                    => "OH",
                    'uang_harian'               => $uang_harian,
                    'uang_representasi'         => 0
                ); 
            }

            if ($this->insert($data,$data_surat_tugas_jadwal, $data_surat_tugas_pelaksana))
            {
                
                $res['url']     = $this->areaUrl.'read/pengemudi/'.$id;
                $res['success'] = true;
                $res['message'] = 'Tambah data berhasil';
            }
        }
        
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

      public function storeBiasa()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('no_surat','no surat','trim|required');
        $this->form_validation->set_rules('no_spd','no surat perjalanan dinas','trim|required');
        
        $this->form_validation->set_rules('tgl_surat','tgl surat','trim|callback_check_date_format|required');
        $this->form_validation->set_rules('uraian_keperluan','uraian keperluan','trim|required');
        $this->form_validation->set_rules('tgl_awal_pelaksanaan','tgl awal pelaksanaan','trim|callback_check_date_format|required');
        $this->form_validation->set_rules('tgl_akhir_pelaksanaan','tgl akhir pelaksanaan','trim|callback_check_date_format|required');
        $this->form_validation->set_rules('kordinator_pegawai_id','kordinator pegawai','trim|required');
        $this->form_validation->set_rules('jenis_perdin','jenis perdin','trim|required');
        $this->form_validation->set_rules('alamat_tujuan','alamat tujuan','trim|required');
        $this->form_validation->set_rules('tujuan','alamat tujuan','trim|required');
        $this->form_validation->set_rules('status_spj','status spj','trim');
        $this->form_validation->set_rules('pptk_id','pptk','trim|required');
        $this->form_validation->set_rules('kd_sub_kegiatan','Sub kegiatan','trim|required');
        $this->form_validation->set_rules('kd_rekening','kode rekening','trim|required');
        $this->form_validation->set_rules('alat_angkutan','Alat angkutan','trim|required');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $id= getKey($this->jwt->user_id);
            $satker        = $this->satkerModel->get($this->jwt->wilayah_id);
            $ttd           = $this->pegawaiModel->get($satker->kepala_id);
            $kordinator    = $this->pegawaiModel->get($this->input->post('kordinator_pegawai_id'));
            $data = array(
                        'id_aladhine_surat_tugas'=>$id,
                        'no_surat' => $this->input->post('no_surat'),
                        'no_surat_perjalanan_dinas' => $this->input->post('no_spd'),
                        'tgl_surat' => sys_date($this->input->post('tgl_surat')),
                        'uraian_keperluan' => $this->input->post('uraian_keperluan'),
                        'tgl_awal_pelaksanaan' => sys_date($this->input->post('tgl_awal_pelaksanaan')),
                        'tgl_akhir_pelaksanaan' => sys_date($this->input->post('tgl_akhir_pelaksanaan')),
                        'kordinator_pegawai_id' => $this->input->post('kordinator_pegawai_id'),
                        'alamat_tujuan' => $this->input->post('alamat_tujuan'),
                        'aladhine_uang_harian_id' => $this->input->post('tujuan'),
                        'satker_id' => $this->jwt->wilayah_id,
                        'pptk_id' => $this->input->post('pptk_id'),
                        'kd_sub_kegiatan' => $this->input->post('kd_sub_kegiatan'),
                        'kd_rekening' => $this->input->post('kd_rekening'),
                        'nama_ttd' => $ttd->nama_pegawai,
                        'nip_ttd' => $ttd->nip,
                        'jab_ttd' => $ttd->jabatan,
                        'pangkat_ttd' => $ttd->pangkat,
                        'gol_ttd' => $ttd->gol_ruang,
                        'alat_angkutan' => $this->input->post('alat_angkutan'),
                        'jenis_surat_tugas' => 3,
                        'created_by' => $this->jwt->user_id

                    );
            $data_surat_tugas_pelaksana = array(

                    'pegawai_id'              => $this->input->post('kordinator_pegawai_id'),
                    'peran_dalam_tim'         => $this->input->post('peran_dalam_tim'),
                    'aladhine_surat_tugas_id' => $id, 
                    'status_kordinator'       => 1
            );

            $dates = $this->getBetweenDates(sys_date($this->input->post('tgl_awal_pelaksanaan')),sys_date($this->input->post('tgl_akhir_pelaksanaan')));
            $uh = $this->aladhineUangHarianModel->get($this->input->post('tujuan'));
            $ur = $this->aladhineUangRepresentasiModel->get($kordinator->jenis_uang_representasi);
            if($kordinator->status_pegawai == 1){
                $uang_harian = $uh->luar_kota_pns;
            }else{
                $uang_harian = $uh->luar_kota_non_pns;
            }
             if($this->input->post('jenis_perdin') == 1){
                $uang_representasi = $ur->uang_harian_luar_kota;
            }else{
                $uang_representasi = $ur->uang_harian_dalam_kota;
            }
            foreach ($dates as $k => $v) {
                $data_surat_tugas_jadwal[]=array(
                    'aladhine_surat_tugas_id'   => $id, 
                    'pegawai_id'                => $this->input->post('kordinator_pegawai_id'),
                    'tgl_pelaksana'             => $v,
                    'kd_rekening'               => $this->input->post('kd_rekening'),
                    'uraian_rincian'            => 'Biaya perjalanan dinas',
                    'jumlah'                    => 1,
                    'satuan'                    => "OH",
                    'uang_harian'               => $uang_harian,
                    'uang_representasi'         => $uang_representasi
                ); 
            }

            if ($this->insert($data,$data_surat_tugas_jadwal, $data_surat_tugas_pelaksana))
            {
                
                $res['url']     = $this->areaUrl.'read/biasa/'.$id;
                $res['success'] = true;
                $res['message'] = 'Tambah data berhasil';
            }
        }
        
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

       public function storeDiklat()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('no_surat','no surat','trim|required');
        $this->form_validation->set_rules('no_spd','no surat perjalanan dinas','trim|required');
        
        $this->form_validation->set_rules('tgl_surat','tgl surat','trim|callback_check_date_format|required');
        $this->form_validation->set_rules('uraian_keperluan','uraian keperluan','trim|required');
        $this->form_validation->set_rules('tgl_awal_pelaksanaan','tgl awal pelaksanaan','trim|callback_check_date_format|required');
        $this->form_validation->set_rules('tgl_akhir_pelaksanaan','tgl akhir pelaksanaan','trim|callback_check_date_format|required');
        $this->form_validation->set_rules('kordinator_pegawai_id','kordinator pegawai','trim|required');
        $this->form_validation->set_rules('jenis_perdin','jenis perdin','trim|required');
        $this->form_validation->set_rules('alamat_tujuan','alamat tujuan','trim|required');
        $this->form_validation->set_rules('tujuan','alamat tujuan','trim|required');
        $this->form_validation->set_rules('status_spj','status spj','trim');
        $this->form_validation->set_rules('pptk_id','pptk','trim|required');
        $this->form_validation->set_rules('kd_sub_kegiatan','Sub kegiatan','trim|required');
        $this->form_validation->set_rules('kd_rekening','kode rekening','trim|required');
        $this->form_validation->set_rules('alat_angkutan','Alat angkutan','trim|required');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $id= getKey($this->jwt->user_id);
            $satker        = $this->satkerModel->get($this->jwt->wilayah_id);
            $ttd           = $this->pegawaiModel->get($satker->kepala_id);
            $kordinator    = $this->pegawaiModel->get($this->input->post('kordinator_pegawai_id'));
            $data = array(
                        'id_aladhine_surat_tugas'=>$id,
                        'no_surat' => $this->input->post('no_surat'),
                        'no_surat_perjalanan_dinas' => $this->input->post('no_spd'),
                        'tgl_surat' => sys_date($this->input->post('tgl_surat')),
                        'uraian_keperluan' => $this->input->post('uraian_keperluan'),
                        'tgl_awal_pelaksanaan' => sys_date($this->input->post('tgl_awal_pelaksanaan')),
                        'tgl_akhir_pelaksanaan' => sys_date($this->input->post('tgl_akhir_pelaksanaan')),
                        'kordinator_pegawai_id' => $this->input->post('kordinator_pegawai_id'),
                        'alamat_tujuan' => $this->input->post('alamat_tujuan'),
                        'aladhine_uang_harian_id' => $this->input->post('tujuan'),
                        'satker_id' => $this->jwt->wilayah_id,
                        'pptk_id' => $this->input->post('pptk_id'),
                        'kd_sub_kegiatan' => $this->input->post('kd_sub_kegiatan'),
                        'kd_rekening' => $this->input->post('kd_rekening'),
                        'nama_ttd' => $ttd->nama_pegawai,
                        'nip_ttd' => $ttd->nip,
                        'jab_ttd' => $ttd->jabatan,
                        'pangkat_ttd' => $ttd->pangkat,
                        'gol_ttd' => $ttd->gol_ruang,
                        'alat_angkutan' => $this->input->post('alat_angkutan'),
                        'jenis_surat_tugas' => 4,
                        'created_by' => $this->jwt->user_id

                    );
            $data_surat_tugas_pelaksana = array(

                    'pegawai_id'              => $this->input->post('kordinator_pegawai_id'),
                    'peran_dalam_tim'         => $this->input->post('peran_dalam_tim'),
                    'aladhine_surat_tugas_id' => $id, 
                    'status_kordinator'       => 1
            );

            $dates = $this->getBetweenDates(sys_date($this->input->post('tgl_awal_pelaksanaan')),sys_date($this->input->post('tgl_akhir_pelaksanaan')));
            $uh = $this->aladhineUangHarianModel->get($this->input->post('tujuan'));
            $ur = $this->aladhineUangRepresentasiModel->get($kordinator->jenis_uang_representasi);
            if($kordinator->status_pegawai == 1){
                $uang_harian = $uh->diklat;
            }else{
                $uang_harian = $uh->diklat;
            }
             if($this->input->post('jenis_perdin') == 1){
                $uang_representasi = $ur->uang_harian_luar_kota;
            }else{
                $uang_representasi = $ur->uang_harian_dalam_kota;
            }
            foreach ($dates as $k => $v) {
                $data_surat_tugas_jadwal[]=array(
                    'aladhine_surat_tugas_id'   => $id, 
                    'pegawai_id'                => $this->input->post('kordinator_pegawai_id'),
                    'tgl_pelaksana'             => $v,
                    'kd_rekening'               => $this->input->post('kd_rekening'),
                    'uraian_rincian'            => 'Biaya diklat',
                    'jumlah'                    => 1,
                    'satuan'                    => "OH",
                    'uang_harian'               => $uang_harian,
                    'uang_representasi'         => $uang_representasi
                ); 
            }

            if ($this->insert($data,$data_surat_tugas_jadwal, $data_surat_tugas_pelaksana))
            {
                
                $res['url']     = $this->areaUrl.'read/diklat/'.$id;
                $res['success'] = true;
                $res['message'] = 'Tambah data berhasil';
            }
        }
        
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }


      public function storeLembur()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('no_surat','no surat','trim|required');
      
        
        $this->form_validation->set_rules('tgl_surat','tgl surat','trim|callback_check_date_format|required');
        $this->form_validation->set_rules('uraian_keperluan','uraian keperluan','trim|required');
        $this->form_validation->set_rules('tgl_awal_pelaksanaan','tgl awal pelaksanaan','trim|callback_check_date_format|required');
        $this->form_validation->set_rules('tgl_akhir_pelaksanaan','tgl akhir pelaksanaan','trim|callback_check_date_format|required');
        $this->form_validation->set_rules('kordinator_pegawai_id','kordinator pegawai','trim|required');
    
        $this->form_validation->set_rules('status_spj','status spj','trim');
        $this->form_validation->set_rules('pptk_id','pptk','trim|required');
        $this->form_validation->set_rules('kd_sub_kegiatan','Sub kegiatan','trim|required');
        $this->form_validation->set_rules('kd_rekening','kode rekening','trim|required');
    

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $id= getKey($this->jwt->user_id);
            $satker        = $this->satkerModel->get($this->jwt->wilayah_id);
            $ttd           = $this->pegawaiModel->get($satker->kepala_id);
            $kordinator    = $this->pegawaiModel->get($this->input->post('kordinator_pegawai_id'));
            $data = array(
                        'id_aladhine_surat_tugas'=>$id,
                        'no_surat' => $this->input->post('no_surat'),
                        'no_surat_perjalanan_dinas' => $this->input->post('no_spd'),
                        'tgl_surat' => sys_date($this->input->post('tgl_surat')),
                        'uraian_keperluan' => $this->input->post('uraian_keperluan'),
                        'tgl_awal_pelaksanaan' => sys_date($this->input->post('tgl_awal_pelaksanaan')),
                        'tgl_akhir_pelaksanaan' => sys_date($this->input->post('tgl_akhir_pelaksanaan')),
                        'kordinator_pegawai_id' => $this->input->post('kordinator_pegawai_id'),
                        'alamat_tujuan' => $this->input->post('alamat_tujuan'),
                        'aladhine_uang_harian_id' => $this->input->post('tujuan'),
                        'satker_id' => $this->jwt->wilayah_id,
                        'pptk_id' => $this->input->post('pptk_id'),
                        'kd_sub_kegiatan' => $this->input->post('kd_sub_kegiatan'),
                        'kd_rekening' => $this->input->post('kd_rekening'),
                        'nama_ttd' => $ttd->nama_pegawai,
                        'nip_ttd' => $ttd->nip,
                        'jab_ttd' => $ttd->jabatan,
                        'pangkat_ttd' => $ttd->pangkat,
                        'gol_ttd' => $ttd->gol_ruang,
                        'alat_angkutan' => $this->input->post('alat_angkutan'),
                        'jenis_surat_tugas' => 5,
                        'created_by' => $this->jwt->user_id

                    );
            $data_surat_tugas_pelaksana = array(

                    'pegawai_id'              => $this->input->post('kordinator_pegawai_id'),
                    'peran_dalam_tim'         => $this->input->post('peran_dalam_tim'),
                    'aladhine_surat_tugas_id' => $id, 
                    'status_kordinator'       => 1
            );

            $dates = $this->getBetweenDates(sys_date($this->input->post('tgl_awal_pelaksanaan')),sys_date($this->input->post('tgl_akhir_pelaksanaan')));
            $uh = $this->aladhineUangHarianModel->get($this->input->post('tujuan'));
            $ur = $this->aladhineUangRepresentasiModel->get($kordinator->jenis_uang_representasi);
            if($kordinator->status_pegawai == 1){
                $uang_harian = $uh->diklat;
            }else{
                $uang_harian = $uh->diklat;
            }
             if($this->input->post('jenis_perdin') == 1){
                $uang_representasi = $ur->uang_harian_luar_kota;
            }else{
                $uang_representasi = $ur->uang_harian_dalam_kota;
            }
            foreach ($dates as $k => $v) {
                $data_surat_tugas_jadwal[]=array(
                    'aladhine_surat_tugas_id'   => $id, 
                    'pegawai_id'                => $this->input->post('kordinator_pegawai_id'),
                    'tgl_pelaksana'             => $v,
                    'kd_rekening'               => $this->input->post('kd_rekening'),
                    'uraian_rincian'            => 'Biaya lembur',
                    'jumlah'                    => 1,
                    'satuan'                    => "OH",
                    'uang_harian'               => $uang_harian,
                    'uang_representasi'         => $uang_representasi
                ); 
            }

            if ($this->insert($data,$data_surat_tugas_jadwal, $data_surat_tugas_pelaksana))
            {
                
                $res['url']     = $this->areaUrl.'read/lembur/'.$id;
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
        $row = $this->aladhineSuratTugasModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_aladhine_surat_tugas'] = $row->id_aladhine_surat_tugas;
            $this->template('AladhineSuratTugas/vEdit',$data);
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

        $id = $this->input->post('id_aladhine_surat_tugas');
        $this->form_validation->set_rules('id_aladhine_surat_tugas','id aladhine surat tugas','required');
        $this->form_validation->set_rules('no_surat','no surat','trim');
		if(!empty($this->input->post('tgl_surat')))
        $this->form_validation->set_rules('tgl_surat','tgl surat','trim|callback_check_date_format');
        $this->form_validation->set_rules('uraian_keperluan','uraian keperluan','trim');
		if(!empty($this->input->post('tgl_awal_pelaksanaan')))
        $this->form_validation->set_rules('tgl_awal_pelaksanaan','tgl awal pelaksanaan','trim|callback_check_date_format');
		if(!empty($this->input->post('tgl_akhir_pelaksanaan')))
        $this->form_validation->set_rules('tgl_akhir_pelaksanaan','tgl akhir pelaksanaan','trim|callback_check_date_format');
        $this->form_validation->set_rules('kordinator_pegawai_id','kordinator pegawai id','trim');
        $this->form_validation->set_rules('alamat_tujuan','alamat tujuan','trim');
        $this->form_validation->set_rules('status_spj','status spj','trim');
        $this->form_validation->set_rules('satker_id','satker id','trim');
        $this->form_validation->set_rules('pptk_id','pptk id','trim');
        $this->form_validation->set_rules('kd_sub_kegiatan','kd sub kegiatan','trim');
        $this->form_validation->set_rules('kd_rekening','kd rekening','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'no_surat' => $this->input->post('no_surat'),
                        'tgl_surat' => sys_date($this->input->post('tgl_surat')),
                        'uraian_keperluan' => $this->input->post('uraian_keperluan'),
                        'tgl_awal_pelaksanaan' => sys_date($this->input->post('tgl_awal_pelaksanaan')),
                        'tgl_akhir_pelaksanaan' => sys_date($this->input->post('tgl_akhir_pelaksanaan')),
                        'kordinator_pegawai_id' => $this->input->post('kordinator_pegawai_id'),
                        'alamat_tujuan' => $this->input->post('alamat_tujuan'),
                        'status_spj' => $this->input->post('status_spj'),
                        'satker_id' => $this->input->post('satker_id'),
                        'pptk_id' => $this->input->post('pptk_id'),
                        'kd_sub_kegiatan' => $this->input->post('kd_sub_kegiatan'),
                        'kd_rekening' => $this->input->post('kd_rekening'),
                    );

            $row = $this->aladhineSuratTugasModel->get($id);
            if ($row) 
            {
                if ($this->aladhineSuratTugasModel->update($data, $id))
                {
                    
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


    public function destroy()
    {
        $this->cek_destroy();

        $ids = $this->input->post('id[]');
        foreach ($ids as $id) 
        {
            $row = $this->aladhineSuratTugasModel->get($id);

            if ($row) {
                $this->aladhineSuratTugasModel->delete($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }


     public function destroyPelaksanaTugas()
    {
        $this->cek_destroy();

        $ids = $this->input->post('id[]');
        foreach ($ids as $id) 
        {
            $row = $this->aladhineSuratTugasPelaksanaModel->get($id);

            if ($row) {
                $this->aladhineSuratTugasPelaksanaModel->delete($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }

  
    public function getKodeRekening()
    {
        $q = $this->db->get_where('anggaran_kegiatan',array('kd_subunit'=>$this->jwt->wilayah_id,'kd_sub_kegiatan'=>$this->input->post('kd_sub_kegiatan_id')))->result();
      
        $res = array();
        if ($q) {
            foreach ($q as $k) {
                $res[] = array( 'id' => $k->kd_rekening , 'nama' => '['.$k->kd_rekening.']'.' '.$k->nama_rekening);
            }
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

    public function getKodeRekeningLembur()
    {
        $q = $this->db->get_where('anggaran_kegiatan',array('kd_subunit'=>$this->jwt->wilayah_id,'kd_sub_kegiatan'=>$this->input->post('kd_sub_kegiatan_id'),'kd_rekening'=>'5.1.02.02.01.0071'))->result();
      
        $res = array();
        if ($q) {
            foreach ($q as $k) {
                $res[] = array( 'id' => $k->kd_rekening , 'nama' => '['.$k->kd_rekening.']'.' '.$k->nama_rekening);
            }
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

     public function getKategoriPerdin()
    {
        $q =$this->db->get('aladhine_kategori_uang_harian')->result();
      
        $res = array();
        if ($q) {
            foreach ($q as $k) {
                $res[] = array( 'id' => $k->id_aladhine_kategori_uang_harian , 'nama' => $k->keterangan);
            }
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

    public function getTujuan()
    {
        $q =$this->db->get_where('aladhine_uang_harian',['aladhine_kategori_uang_harian_id'=>$this->input->post('jenis_perdin_id')])->result();
      
        $res = array();
        if ($q) {
            foreach ($q as $k) {
                $res[] = array( 'id' => $k->id_aladhine_uang_harian , 'nama' => $k->wilayah);
            }
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

     public function getPegawai()
    {
        $res['success'] = false;
        $id = $this->input->post('pegawaiId');
        $b = $this->pegawaiModel->where('id_pegawai', $id)->get();
        if ( $b )
        {
            $uang_harian = ['uang_harian_luar_kota'=>$this->aladhineUangRepresentasiModel->get($b->jenis_uang_representasi)->{$this->aladhineUangRepresentasiModel->uang_harian_luar_kota},'uang_harian_dalam_kota'=>$this->aladhineUangRepresentasiModel->get($b->jenis_uang_representasi)->{$this->aladhineUangRepresentasiModel->uang_harian_dalam_kota}];
            $res['success'] = true;
            $res['status_pegawai'] = $b->status_pegawai;
            $res['uang_representasi'] = $uang_harian;
        }

        $this->output->set_content_type('application/json')->set_output(json_encode($res));
        
    }

    public function getUangHarian()
    {
        $res['success'] = false;
        $id = $this->input->post('uhId');
        $b = $this->aladhineUangHarianModel->where('id_aladhine_uang_harian', $id)->get();
        if ( $b )
        {
            $res['success'] = true;
            $res['uh'] = $b;
        }

        $this->output->set_content_type('application/json')->set_output(json_encode($res));
        
    }


      public function getPptk()
    {
        $q = $this->db->get_where('anggaran_kegiatan',array('kd_subunit'=>$this->jwt->wilayah_id,'kd_sub_kegiatan'=>$this->input->post('kd_sub_kegiatan_id'),'kd_rekening'=>$this->input->post('kd_rekening')))->row();
        $pptk = $this->db->get_where('anggaran_pptk',array('id_anggaran_pptk'=>$q->anggaran_pptk_id))->row();
      
        $res = array();
        if ($q) {
            // foreach ($q as $k) {
                $res[] = array( 'id' => $pptk->id_anggaran_pptk , 'nama' => $pptk->nip.' - '.$pptk->nama_pptk);
            // }
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

     public function formModal()
    {
       
        if($this->input->post('tipe') == 'JenisSuratTugas'){
            $this->load->view('AladhineSuratTugas/FormModalJenisSuratTugas');    
        }elseif($this->input->post('tipe') == 'pelaksanaPengemudi'){
            $data['st'] = $this->aladhineSuratTugasModel->get($this->input->post('referenceId')) ;
            $data['action']= $this->areaUrl.'storePelaksanaTugasPengemudi';
            $this->load->view('AladhineSuratTugas/FormModalPengemudi',$data);    
        }elseif ($this->input->post('tipe')=='pelaksanaPengawasan') {
            $data['st'] = $this->aladhineSuratTugasModel->get($this->input->post('referenceId')) ;
            $data['action']= $this->areaUrl.'storePelaksanaTugasPengawasan';
            $this->load->view('AladhineSuratTugas/FormModalPengawasan',$data);
        }elseif ($this->input->post('tipe')=='pelaksanaBiasa') {
            $data['st'] = $this->aladhineSuratTugasModel->get($this->input->post('referenceId')) ;
            $data['action']= $this->areaUrl.'storePelaksanaTugasBiasa';
            $this->load->view('AladhineSuratTugas/FormModalBiasa',$data);
        }elseif ($this->input->post('tipe')=='pelaksanaDiklat') {
            $data['st'] = $this->aladhineSuratTugasModel->get($this->input->post('referenceId')) ;
            $data['action']= $this->areaUrl.'storePelaksanaTugasDiklat';
            $this->load->view('AladhineSuratTugas/FormModalDiklat',$data);
        }elseif ($this->input->post('tipe')=='pelaksanaLembur') {
            $data['st'] = $this->aladhineSuratTugasModel->get($this->input->post('referenceId')) ;
            $data['action']= $this->areaUrl.'storePelaksanaTugasLembur';
            $this->load->view('AladhineSuratTugas/FormModalLembur',$data);
        }elseif ($this->input->post('tipe')=='pelaksanaLemburFormRekap') {
            $data['stId'] = $this->input->post('referenceId');
            $data['action']= $this->areaUrl.'storePelaksanaTugasLemburFormRekap';
            $this->load->view('AladhineSuratTugas/FormModalLemburFormRekap',$data);
        }
        
    }

     public function storePelaksanaTugasPengawasan()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
       
        $this->form_validation->set_rules('kordinator_pegawai_id','kordinator pegawai','trim|required');
        $this->form_validation->set_rules('peran_dalam_tim','Peran kordinator','trim|required');
 

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $id= $this->input->post('id_aladhine_surat_tugas');
            $data = [];
            $data_surat_tugas_pelaksana = array(

                    'pegawai_id'              => $this->input->post('kordinator_pegawai_id'),
                    'peran_dalam_tim'         => $this->input->post('peran_dalam_tim'),
                    'aladhine_surat_tugas_id' => $id, 
                    'status_kordinator'       => 2
            );

            $st = $this->aladhineSuratTugasModel->get($id);
            $dates = $this->getBetweenDates($st->tgl_awal_pelaksanaan,$st->tgl_akhir_pelaksanaan);
            $kordinator    = $this->pegawaiModel->get($this->input->post('kordinator_pegawai_id'));
            
            $uh = $this->aladhineUangHarianModel->get($st->aladhine_uang_harian_id);
            $ur = $this->aladhineUangRepresentasiModel->get($kordinator->jenis_uang_representasi);
            if($kordinator->status_pegawai == 1){
                $uang_harian = $uh->luar_kota_pns;
              
            }else{
                 $uang_harian = $uh->luar_kota_non_pns;
            }
             if($uh->aladhine_kategori_uang_harian_id == 1){
                $uang_representasi = $ur->uang_harian_luar_kota;
            }else{
                $uang_representasi = $ur->uang_harian_dalam_kota;
            }
            foreach ($dates as $k => $v) {
                $data_surat_tugas_jadwal[]=array(
                    'aladhine_surat_tugas_id'   => $id, 
                    'pegawai_id'                => $this->input->post('kordinator_pegawai_id'),
                    'tgl_pelaksana'             => $v,
                    'kd_rekening'               => $st->kd_rekening,
                    'uraian_rincian'            => 'Biaya perjalanan dinas',
                    'jumlah'                    => 1,
                    'satuan'                    => "OH",
                    'uang_harian'               => $uang_harian,
                    'uang_representasi'         => $uang_representasi
                ); 
            }

            if ($this->insert($data,$data_surat_tugas_jadwal, $data_surat_tugas_pelaksana))
            {
                
                $res['url']     = $this->areaUrl.'read/pengawasan/'.$id;
                $res['success'] = true;
                $res['message'] = 'Tambah data berhasil';
            }
        }
        
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

     public function storePelaksanaTugasPengemudi()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
       
        $this->form_validation->set_rules('kordinator_pegawai_id','nama pengemudi','trim|required');
    

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $id= $this->input->post('id_aladhine_surat_tugas');
            $data = [];
            $data_surat_tugas_pelaksana = array(

                    'pegawai_id'              => $this->input->post('kordinator_pegawai_id'),
                    'peran_dalam_tim'         => $this->input->post('peran_dalam_tim'),
                    'aladhine_surat_tugas_id' => $id, 
                    'status_kordinator'       => 2
            );

            $st = $this->aladhineSuratTugasModel->get($id);
            $dates = $this->getBetweenDates($st->tgl_awal_pelaksanaan,$st->tgl_akhir_pelaksanaan);
            $kordinator    = $this->pegawaiModel->get($this->input->post('kordinator_pegawai_id'));
            
            $uh = $this->aladhineUangHarianSupirModel->get($st->aladhine_uang_harian_id);
            
            if($st->aladhine_uang_harian_id == 31){
                $jumlah      = $this->input->post('jarak');
                $uang_harian = $uh->uang_harian;
            }else{
                $jumlah      = 1;
                $uang_harian = $uh->uang_harian;
            }
            foreach ($dates as $k => $v) {
                $data_surat_tugas_jadwal[]=array(
                    'aladhine_surat_tugas_id'   => $id, 
                    'pegawai_id'                => $this->input->post('kordinator_pegawai_id'),
                    'kd_rekening'               => $st->kd_rekening,
                    'uraian_rincian'            => 'Biaya perjalanan dinas',
                    'tgl_pelaksana'             => $v,
                    'jumlah'                    => $jumlah,
                    'satuan'                    => "OH",
                    'uang_harian'               => $uang_harian,
                    'uang_representasi'         => 0
                ); 
            }

            if ($this->insert($data,$data_surat_tugas_jadwal, $data_surat_tugas_pelaksana))
            {
                
                $res['url']     = $this->areaUrl.'read/pengemudi/'.$id;
                $res['success'] = true;
                $res['message'] = 'Tambah data berhasil';
            }
        }
        
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

       public function storePelaksanaTugasBiasa()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
       
        $this->form_validation->set_rules('kordinator_pegawai_id','kordinator pegawai','trim|required');
        
 

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $id= $this->input->post('id_aladhine_surat_tugas');
            $data = [];
            $data_surat_tugas_pelaksana = array(

                    'pegawai_id'              => $this->input->post('kordinator_pegawai_id'),
                    'peran_dalam_tim'         => $this->input->post('peran_dalam_tim'),
                    'aladhine_surat_tugas_id' => $id, 
                    'status_kordinator'       => 2
            );

            $st = $this->aladhineSuratTugasModel->get($id);
            $dates = $this->getBetweenDates($st->tgl_awal_pelaksanaan,$st->tgl_akhir_pelaksanaan);
            $kordinator    = $this->pegawaiModel->get($this->input->post('kordinator_pegawai_id'));
            
            $uh = $this->aladhineUangHarianModel->get($st->aladhine_uang_harian_id);
            $ur = $this->aladhineUangRepresentasiModel->get($kordinator->jenis_uang_representasi);
            if($kordinator->status_pegawai == 1){
                $uang_harian = $uh->luar_kota_pns;
              
            }else{
                 $uang_harian = $uh->luar_kota_non_pns;
            }
             if($uh->aladhine_kategori_uang_harian_id == 1){
                $uang_representasi = $ur->uang_harian_luar_kota;
            }else{
                $uang_representasi = $ur->uang_harian_dalam_kota;
            }
            foreach ($dates as $k => $v) {
                $data_surat_tugas_jadwal[]=array(
                    'aladhine_surat_tugas_id'   => $id, 
                    'pegawai_id'                => $this->input->post('kordinator_pegawai_id'),
                    'tgl_pelaksana'             => $v,
                    'kd_rekening'               => $st->kd_rekening,
                    'uraian_rincian'            => 'Biaya perjalanan dinas',
                    'jumlah'                    => 1,
                    'satuan'                    => "OH",
                    'uang_harian'               => $uang_harian,
                    'uang_representasi'         => $uang_representasi
                ); 
            }

            if ($this->insert($data,$data_surat_tugas_jadwal, $data_surat_tugas_pelaksana))
            {
                
                $res['url']     = $this->areaUrl.'read/biasa/'.$id;
                $res['success'] = true;
                $res['message'] = 'Tambah data berhasil';
            }
        }
        
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

         public function storePelaksanaTugasDiklat()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
       
        $this->form_validation->set_rules('kordinator_pegawai_id','kordinator pegawai','trim|required');
        
 

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $id= $this->input->post('id_aladhine_surat_tugas');
            $data = [];
            $data_surat_tugas_pelaksana = array(

                    'pegawai_id'              => $this->input->post('kordinator_pegawai_id'),
                    'peran_dalam_tim'         => $this->input->post('peran_dalam_tim'),
                    'aladhine_surat_tugas_id' => $id, 
                    'status_kordinator'       => 2
            );

            $st = $this->aladhineSuratTugasModel->get($id);
            $dates = $this->getBetweenDates($st->tgl_awal_pelaksanaan,$st->tgl_akhir_pelaksanaan);
            $kordinator    = $this->pegawaiModel->get($this->input->post('kordinator_pegawai_id'));
            
            $uh = $this->aladhineUangHarianModel->get($st->aladhine_uang_harian_id);
            $ur = $this->aladhineUangRepresentasiModel->get($kordinator->jenis_uang_representasi);
            if($kordinator->status_pegawai == 1){
                $uang_harian = $uh->diklat;
              
            }else{
                 $uang_harian = $uh->diklat;
            }
             if($uh->aladhine_kategori_uang_harian_id == 1){
                $uang_representasi = $ur->uang_harian_luar_kota;
            }else{
                $uang_representasi = $ur->uang_harian_dalam_kota;
            }
            foreach ($dates as $k => $v) {
                $data_surat_tugas_jadwal[]=array(
                    'aladhine_surat_tugas_id'   => $id, 
                    'pegawai_id'                => $this->input->post('kordinator_pegawai_id'),
                    'tgl_pelaksana'             => $v,
                    'kd_rekening'               => $st->kd_rekening,
                    'uraian_rincian'            => 'Biaya diklat',
                    'jumlah'                    => 1,
                    'satuan'                    => "OH",
                    'uang_harian'               => $uang_harian,
                    'uang_representasi'         => $uang_representasi
                ); 
            }

            if ($this->insert($data,$data_surat_tugas_jadwal, $data_surat_tugas_pelaksana))
            {
                
                $res['url']     = $this->areaUrl.'read/diklat/'.$id;
                $res['success'] = true;
                $res['message'] = 'Tambah data berhasil';
            }
        }
        
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }



         public function storePelaksanaTugasLembur()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
       
        $this->form_validation->set_rules('kordinator_pegawai_id','kordinator pegawai','trim|required');
        
 

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $id= $this->input->post('id_aladhine_surat_tugas');
            $data = [];
            $data_surat_tugas_pelaksana = array(

                    'pegawai_id'              => $this->input->post('kordinator_pegawai_id'),
                    'peran_dalam_tim'         => $this->input->post('peran_dalam_tim'),
                    'aladhine_surat_tugas_id' => $id, 
                    'status_kordinator'       => 2
            );

            $st = $this->aladhineSuratTugasModel->get($id);
            $dates = $this->getBetweenDates($st->tgl_awal_pelaksanaan,$st->tgl_akhir_pelaksanaan);
            $kordinator    = $this->pegawaiModel->get($this->input->post('kordinator_pegawai_id'));
            $uang_harian = $this->AladhineUangLemburModel->get($kordinator->uang_lembur)->{$this->AladhineUangLemburModel->jumlah_honor};

            foreach ($dates as $k => $v) {
                $data_surat_tugas_jadwal[]=array(
                    'aladhine_surat_tugas_id'   => $id, 
                    'pegawai_id'                => $this->input->post('kordinator_pegawai_id'),
                    'tgl_pelaksana'             => $v,
                    'kd_rekening'               => $st->kd_rekening,
                    'uraian_rincian'            => 'Biaya lembur',
                    'jumlah'                    => 1,
                    'satuan'                    => "OH",
                    'uang_harian'               => $uang_harian,
                    'uang_representasi'         => 0
                ); 
            }

            if ($this->insert($data,$data_surat_tugas_jadwal, $data_surat_tugas_pelaksana))
            {
                
                $res['url']     = $this->areaUrl.'read/lembur/'.$id;
                $res['success'] = true;
                $res['message'] = 'Tambah data berhasil';
            }
        }
        
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }



    public function CetakDokumenModal()
    {
        $tipe        = $this->input->post('tipe');
        $referenceId = $this->input->post('referenceId');
        $data['success'] = false;
        if ($tipe == 'SuratTugas') 
        {   $data['nama_dokumen'] = 'Surat Tugas';
            $data['cetak']        = $this->areaUrl.'CetakDokumen/'.$referenceId;
            $this->load->view('ReportDokumen/FormCetakModal', $data);
        }
    }

    public function CetakDokumen($suratTugasId)
    {
        $st = $this->aladhineSuratTugasModel->get($suratTugasId);
        $data['st'] =  $st;
        $data['pl'] = $this->aladhineSuratTugasModel->getDataPelaksanaSuratTugas($suratTugasId);
        $data['satkers'] = $this->satkerModel->get($st->satker_id);
        $this->load->view('ReportDokumen/SuratTugas',$data);
    }


      private function insert($data,$data_surat_tugas_jadwal,$data_surat_tugas_pelaksana)
    {
        $this->db->trans_start();
        $this->db->trans_strict(); 
        if(!empty($data)){
            $this->aladhineSuratTugasModel->insert_data($data);
        }
        $id=$this->aladhineSuratTugasPelaksanaModel->insert($data_surat_tugas_pelaksana);
        
        foreach ($data_surat_tugas_jadwal as $key) {
            $surat_tugas_jadwal[] = array(
               'aladhine_surat_tugas_pelaksana_id'  => $id,
               'aladhine_surat_tugas_id'            => $key['aladhine_surat_tugas_id'], 
               'pegawai_id'                         => $key['pegawai_id'],
               'tgl_pelaksana'                      => $key['tgl_pelaksana'],
               'kd_rekening'                        => $key['kd_rekening'],
               'uraian_rincian'                     => $key['uraian_rincian'],
               'jumlah'                             => $key['jumlah'],
               'satuan'                             => $key['satuan'],
               'uang_harian'                        => $key['uang_harian'],
               'uang_representasi'                  => $key['uang_representasi']
            );
        
        }

        $this->db->insert_batch('aladhine_surat_tugas_jadwal', $surat_tugas_jadwal);
        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE){
            return FALSE;
        }else{
            return TRUE;
        }
    }

      public function ddPegawai($suratTugasId = '')
    {
        

        $limit  = ($this->input->get('limit')) ? $this->input->get('limit') : 30 ;
        $page   = ($this->input->get('page')) ? $this->input->get('page') : 1 ;
        $page   = $page - 1;
        $barangId = [];
        $brgSP = $this->db->get_where('aladhine_surat_tugas_pelaksana',array('aladhine_surat_tugas_id'=>$suratTugasId))->result();
        foreach ($brgSP as $k) {
            $pegawaiId[]="'$k->pegawai_id'";
        }
        
        $id_pegawai  = implode(',',$pegawaiId);
       
        $where =array();
        $start =  ($page*$limit);
        $length = $limit;
        $q = "SELECT * FROM pegawai";    
         if ($this->input->get('q')) {
             $where[] = "(LOWER(nip) LIKE '%".strtolower($this->input->get('q'))."%' OR LOWER(nama_pegawai) LIKE '%".strtolower($this->input->get('q'))."%') ";
         }

         if( $brgSP ){
            $where[] = "id_pegawai not in ($id_pegawai)";
        }

        if ( count($where) > 0 ) 
        {
            $where = implode(' AND ', $where);
            $q .= " WHERE $where"; 
        }
            $q .= " ORDER BY id_pegawai";
            $q .= " LIMIT $start , $length ";
        $data_db = $this->db->query($q);

        $res     =array();
        if ($data_db) {
            foreach ($data_db->result() as $r) {
                $item=array();
                $item['id']    = $r->id_pegawai;
                $item['title'] = "[".$r->nip."]"." ".$r->nama_pegawai;
                $res[] = $item;
            }
        }
        $output["items"]=$res;
        $output["total_count"]=$this->db->query($q)->num_rows();
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

         public function ddSubKegiatan($lokasiId)
    {

        $limit  = ($this->input->get('limit')) ? $this->input->get('limit') : 30 ;
        $page   = ($this->input->get('page')) ? $this->input->get('page') : 1 ;
        $page   = $page - 1;
        $where =array();
        $start =  ($page*$limit);
        $length = $limit;
         $q = "SELECT * FROM view_anggaran_sub_kegiatan";    
         if($lokasiId <> 1){
             $where[] = "kd_subunit = '".strtolower($lokasiId)."'";
         }
         if($this->jwt->group_id === '999' || $this->jwt->group_id === '888' )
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
                $where[] = " view_anggaran_sub_kegiatan.anggaran_pptk_id IN ($id_pptk) ";
            }else{
                $where[] = " view_anggaran_sub_kegiatan.anggaran_pptk_id IN ('') ";
            }
        }
          
        if ($this->input->get('q')) {
            $where[] = "LOWER(nama_sub_kegiatan) LIKE '%".strtolower($this->input->get('q'))."%'";
        }
        
        if ( count($where) > 0 ) 
        {
            $where = implode(' AND ', $where);
            $q .= " WHERE $where"; 
        }
            $q .= " ORDER BY kd_sub_kegiatan";
            $q .= " LIMIT $start , $length ";
        $data_db = $this->db->query($q);

        $res     =array();
        if ($data_db) {
            foreach ($data_db->result() as $r) {
                $item=array();
                $item['id']    = $r->kd_sub_kegiatan;
                $item['title'] = $r->nama_sub_kegiatan;
                $res[] = $item;
            }
        }
        $output["items"]=$res;
        $output["total_count"]=$data_db->num_rows();
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }


         public function ddSubKegiatanLembur($lokasiId)
    {

        $limit  = ($this->input->get('limit')) ? $this->input->get('limit') : 30 ;
        $page   = ($this->input->get('page')) ? $this->input->get('page') : 1 ;
        $page   = $page - 1;
        $where =array();
        $start =  ($page*$limit);
        $length = $limit;
         $q = "SELECT * FROM (SELECT
    concat( `anggaran_kegiatan`.`satker_id`, '#', `anggaran_kegiatan`.`kd_kegiatan`, '#', `anggaran_kegiatan`.`kd_sub_kegiatan` ) AS `id`,
    `anggaran_kegiatan`.`kd_subunit` AS `kd_subunit`,
    `anggaran_kegiatan`.`kd_kegiatan` AS `kd_kegiatan`,
    concat( `anggaran_kegiatan`.`kd_kegiatan`, ' - ', `anggaran_kegiatan`.`nama_kegiatan` ) AS `nama_kegiatan`,
    `anggaran_kegiatan`.`kd_sub_kegiatan` AS `kd_sub_kegiatan`,
    concat( `anggaran_kegiatan`.`kd_sub_kegiatan`, ' - ', `anggaran_kegiatan`.`nama_sub_kegiatan` ) AS `nama_sub_kegiatan`,
    `anggaran_kegiatan`.`anggaran_pptk_id` AS `anggaran_pptk_id`,
    `anggaran_pptk`.`nip` AS `nip_pptk`,
    `anggaran_pptk`.`nama_pptk` AS `nama_pptk` 
FROM
    (
        `anggaran_kegiatan`
    LEFT JOIN `anggaran_pptk` ON ( `anggaran_kegiatan`.`anggaran_pptk_id` = `anggaran_pptk`.`id_anggaran_pptk` ))
    WHERE anggaran_kegiatan.kd_rekening ='5.1.02.02.01.0071' 
GROUP BY
    `anggaran_kegiatan`.`satker_id`,
    `anggaran_kegiatan`.`kd_kegiatan`,
    `anggaran_kegiatan`.`kd_sub_kegiatan` 
ORDER BY
    `anggaran_kegiatan`.`satker_id`,
    `anggaran_pptk`.`nip`,
    `anggaran_kegiatan`.`kd_kegiatan`,
    `anggaran_kegiatan`.`kd_sub_kegiatan`) view_anggaran_sub_kegiatan";    
         if($lokasiId <> 1){
             $where[] = "kd_subunit = '".strtolower($lokasiId)."'";
         }
         if($this->jwt->group_id === '999' || $this->jwt->group_id === '888' )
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
                $where[] = " view_anggaran_sub_kegiatan.anggaran_pptk_id IN ($id_pptk) ";
            }else{
                $where[] = " view_anggaran_sub_kegiatan.anggaran_pptk_id IN ('') ";
            }
        }
          
        if ($this->input->get('q')) {
            $where[] = "LOWER(nama_sub_kegiatan) LIKE '%".strtolower($this->input->get('q'))."%'";
        }
        
        if ( count($where) > 0 ) 
        {
            $where = implode(' AND ', $where);
            $q .= " WHERE $where"; 
        }
            $q .= " ORDER BY view_anggaran_sub_kegiatan.kd_sub_kegiatan";
            $q .= " LIMIT $start , $length ";
        $data_db = $this->db->query($q);

        $res     =array();
        if ($data_db) {
            foreach ($data_db->result() as $r) {
                $item=array();
                $item['id']    = $r->kd_sub_kegiatan;
                $item['title'] = $r->nama_sub_kegiatan;
                $res[] = $item;
            }
        }
        $output["items"]=$res;
        $output["total_count"]=$data_db->num_rows();
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }


    public function getSuratTugasJadwal()
    {
        $res['success'] = false;
        $pelaksanaId = $this->input->post('transaksiId');
            $r = $this->aladhineSuratTugasJadwalModel->where(['aladhine_surat_tugas_pelaksana_id'=>$pelaksanaId])->get_all();
            $res['success'] = true;
            $res['rincian'] = $r;

        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

    





    

}

/* End of file AladhineSuratTugas.php */
/* Location: ./application/controllers/AladhineSuratTugas.php */
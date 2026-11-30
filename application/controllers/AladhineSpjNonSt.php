<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class AladhineSpjNonSt extends MY_Controller
{

 

    function __construct()
    {
        parent::__construct();
        $this->title   = 'Surat Pertanggung Jawaban (SPJ)';
        $this->areaUrl = site_url('AladhineSpjNonSt/');
        
        $this->load->model([
            'AladhineSpjNonStModel',
		    'masterLokasiModel',
            'usersPptkModel',
            'satkerModel',
            'pegawaiModel',
            'anggaranPptkModel',
            'AladhineSpjNotaDinasModel',
            'masterRekananModel',
            'aladhineNoSuratIrbanModel',
            'aladhineSpjNonStTujuanModel',
            'aladhineSpjNonStRincianModel',
            'aladhineSpjNonStRincianBastModel',
            'aladhineSpjNonStPotonganPajakModel',
            'aladhineSpjNonStBastPenandatanganModel'

        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();

        
        $this->template('AladhineSpjNonSt/vList');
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

        $t = $this->AladhineSpjNonStModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_aladhine_spj;
                $disabled = '';
                if(in_array($d->status_terima,[2,3])){
                    $disabled = 'disabled'; 
                }
              

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" '.$disabled.' /> <span></span> </label>';
               
                if($d->status_terima == 1){
                    $btnVer = '<button class="btn btn-xs btn-outline btn-circle green setujui" data-url="'.$this->areaUrl.'verifikasi_Spj/'.$id.'" data-title="Kirim SPJ"><i class="fa fa-check"></i></button>'; 
                    $status = '<span class="badge badge-default">Proses</span>';
                }elseif ($d->status_terima == 2) {
                    $btnVer = '<button class="btn btn-xs btn-outline btn-circle red setujui" data-url="'.$this->areaUrl.'verifikasi_batal_Spj/'.$id.'" data-title="Batal SPJ"><i class="fa fa-close"></i></button>'; 
                    $status = '<span class="badge badge-warning">Terkirim</span>';

                }elseif ($d->status_terima == 3) {
                    $btnVer = ''; 
                    $status = '<span class="badge badge-success">NPD</span>';

                }else{
                    $btnVer = ''; 
                    $status = '<span class="badge badge-success">Selesai</span>';
                }

                $records["data"][] = array(
                    $checkbox,
                    btnRead($id,$d->uraian_spj),
                    convertDate($d->tgl_spj),
					$status,
                    $btnVer
                );
            }
        }
        $records["draw"]            = $t['draw'];
        $records["recordsTotal"]    = $t['total_rows'];
        $records["recordsFiltered"] = $t['total_rows'];

        $this->output->set_content_type('application/json')->set_output(json_encode($records));
    }

     public function getDatatableSpjJadwal($spjId)
    {
        $this->cek_read();
        
        $customActionName = $this->input->post('customActionName');
        $records          = array();

        if ($customActionName == "destroy") 
        {
            $records=$this->destroy();
        }

        $records["data"] = array();

        $t = $this->AladhineSpjNonStJadwalModel->getData($spjId);
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_aladhine_spj_jadwal;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
              
                    $d->nama_penerima,
                    $d->npwp,
                    $d->nama_bank,
                    $d->no_rek_bank,
                    tglid($d->tgl_pelaksana),
                    $d->jumlah,
                    $d->satuan,
                    idr($d->uang_harian),
                    idr($d->uang_representasi)
                );
            }
        }
        $records["draw"]            = $t['draw'];
        $records["recordsTotal"]    = $t['total_rows'];
        $records["recordsFiltered"] = $t['total_rows'];

        $this->output->set_content_type('application/json')->set_output(json_encode($records));
    }

     public function getDatatableOneWay($spjId)
    {
        $this->cek_read();
        
        $customActionName = $this->input->post('customActionName');
        $records          = array();

        if ($customActionName == "destroy") 
        {
            $records=$this->destroyOneWay();
        }

        $records["data"] = array();

        $t = $this->AladhineSpjNonStJadwalOneWayModel->getData($spjId);
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_aladhine_spj_jadwal_one_way;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
                    $d->nama_penerima,
                    $d->uraian_rincian,
                    idr($d->uang_harian),
               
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

        $row = $this->AladhineSpjNonStModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['action'] = $this->areaUrl.'storeOneWay';
            $this->template('AladhineSpjNonSt/vRead',$data);
        } 
        else 
        {
            show_error('Data tidak ditemukan');
        }
    }    


    public function create()
    {

        $this->cek_create();
        $satker            = $this->satkerModel->get($this->jwt->wilayah_id);
        $ttd               = $this->pegawaiModel->get($satker->bendahara_id);
        $data['ttd']       = $ttd;
        $data['no_spj']    = $this->AladhineSpjNonStModel->getNoSpj();
        $data['rowpptk']    = $this->usersPptkModel->where(['pegawai_id'=>$this->jwt->email])->get();
        $data['action']   = $this->areaUrl.'store';
        $this->template('AladhineSpjNonSt/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
      
        $this->form_validation->set_rules('kata_kunci_spj','kata kunci spj','trim|required');
        $this->form_validation->set_rules('rincianId[]','pelaksana','trim|required');
        $this->form_validation->set_rules('uraian_spj','uraian spj','trim|required');
        $this->form_validation->set_rules('tgl_spj','tgl spj','trim|callback_check_date_format|required');
        $this->form_validation->set_rules('kode_lokasi','lokasi','trim|required');
        $this->form_validation->set_rules('nama_bendahara','nama bendahara','trim');
        $this->form_validation->set_rules('nip_bendahara','nip bendahara','trim');
        $this->form_validation->set_rules('pangkat_bendahara','pangkat bendahara','trim');
        $this->form_validation->set_rules('golongan_bendahara','golongan bendahara','trim');

      

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $id= getKey($this->jwt->user_id);
            $satker       = $this->satkerModel->get($this->jwt->wilayah_id);
            $satkerpb       = $this->masterLokasiModel->get($this->jwt->wilayah_id);
            $ttd          = $this->pegawaiModel->get($satker->bendahara_id);
            $ttdpa        = $this->pegawaiModel->get($satker->kepala_id);
            $ttdpb        = $this->pegawaiModel->get($satkerpb->pengurus_barang_id);
            $pptk        = $this->anggaranPptkModel->get($this->input->post('pptk_id'));
            $ttdpptk     = $this->pegawaiModel->get($pptk->pegawai_id);
            $nspj        = $this->aladhineNoSuratIrbanModel->get($this->input->post('kode_lokasi'));
            $no_spj_bku  = '900/'.'............./SPJ.'.substr(sys_date($this->input->post('tgl_spj')),5,2).'/'.$nspj->no_surat_irban.'/'.substr(sys_date($this->input->post('tgl_spj')),0,4); 
            $pelaksana = $this->input->post('rincianId');
            $no_nota_dinas = $this->input->post('no_nota_dinas');
            $ttdpelapor     = $this->pegawaiModel->get($this->input->post('pelapor'));
            $pnrm = $this->masterRekananModel->get($this->input->post('rekanan'));
            $data = array(
                        'id_aladhine_spj'               => $id,
                        'aladhine_surat_tugas_id'       => $this->input->post('aladhine_surat_tugas_id'),
                        'uraian_spj'                    => $this->input->post('uraian_spj'),
                        'kata_kunci_spj'                => $this->input->post('kata_kunci_spj'),
                        'tgl_spj'                       => sys_date($this->input->post('tgl_spj')),
                        'no_spj'                        => $id,
                        'no_spj_bku'                    => $no_spj_bku,
                        'nama_bendahara'                => $ttd->nama_pegawai,
                        'nip_bendahara'                 => $ttd->nip,
                        'pangkat_bendahara'             => $ttd->pangkat,
                        'golongan_bendahara'            => $ttd->gol_ruang,
                        'nama_pptk'                     => $ttdpptk->nama_pegawai,
                        'nip_pptk'                      => $ttdpptk->nip,
                        'pangkat_pptk'                  => $ttdpptk->pangkat,
                        'golongan_pptk'                 => $ttdpptk->gol_ruang,
                        'satker_id'                     => $this->jwt->wilayah_id,
                        'kd_sub_kegiatan'               => $this->input->post('kd_sub_kegiatan'),
                        'kd_rekening'                   => '',
                        'pptk_id'                       => $this->input->post('pptk_id'),
                        'jenis_spj'                     => 'SpjNonSt',
                        'status_terima'                 => '1',
                        'created_by'                    => $this->jwt->user_id
                    );
            $tujuan = array(
                
                    'aladhine_spj_id'                   => $id,
                    'master_rekanan_id'                 => $pnrm->id_master_rekanan,
                    'nama_penerima'                     => $pnrm->nama_rekanan,
                    'npwp'                              => $pnrm->npwp,
                    'nama_rek_bank'                     => $pnrm->nama_rek_bank,
                    'no_rek_bank'                       => $pnrm->no_rek_bank
            );

            $penandatangan = array(
                'aladhine_spj_id'           => $id,
                'nip_pb'                    => $ttdpb->nip,
                'nama_pb'                   => $ttdpb->nama_pegawai,
                'gol_pb'                    => $ttdpb->gol_ruang,
                'pangkat_pb'                => $ttdpb->pangkat,
                'jab_pb'                    => $ttdpb->jabatan,
                'nip_pptk'                  => $ttdpptk->nip,
                'nama_pptk'                 => $ttdpptk->nama_pegawai,
                'gol_pptk'                  => $ttdpptk->gol_ruang,
                'pangkat_pptk'              => $ttdpptk->pangkat,
                'jab_pptk'                  => $ttdpptk->jabatan,
                'nip_pa'                    => $ttdpa->nip,
                'nama_pa'                   => $ttdpa->nama_pegawai,
                'gol_pa'                    => $ttdpa->gol_ruang,
                'pangkat_pa'                => $ttdpa->pangkat,
                'jab_pa'                    => $ttdpa->jabatan

            );

            $rincianId      = $this->input->post('rincianId');
            $dataRincian = array();
                    foreach ($rincianId as $key => $v) {
                        $kd_rekening      = implode(',',$this->input->post('kd_rekening_'.$v));
                        $nama_rekening    = implode(',',$this->input->post('nama_rekening_'.$v));
                        $jml_pembayaran   = implode(',',$this->input->post('jml_pembayaran_'.$v));    

                        $dataRincian[] = array(
                                'aladhine_spj_id'      => $id,
                                'kd_rekening'          => $kd_rekening,
                                'uraian'               => $nama_rekening,
                                'jumlah'               => $jml_pembayaran,
                            );  
                     }
            if ($this->insert($id,$data,$dataRincian,$tujuan,$penandatangan))
            {
                $res['url']     = $this->areaUrl.'read/'.$id;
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
        $row = $this->AladhineSpjNonStModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_aladhine_spj'] = $row->id_aladhine_spj;
            $this->template('AladhineSpjNonSt/vEdit',$data);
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

        $id = $this->input->post('id_aladhine_spj');
        $this->form_validation->set_rules('id_aladhine_spj','id aladhine spj','required');
        $this->form_validation->set_rules('aladhine_surat_tugas_id','aladhine surat tugas id','trim');
        $this->form_validation->set_rules('uraian_spj','uraian spj','trim');
		if(!empty($this->input->post('tgl_spj')))
        $this->form_validation->set_rules('tgl_spj','tgl spj','trim|callback_check_date_format');
        $this->form_validation->set_rules('no_spj','no spj','trim');
        $this->form_validation->set_rules('nama_bendahara','nama bendahara','trim');
        $this->form_validation->set_rules('nip_bendahara','nip bendahara','trim');
        $this->form_validation->set_rules('pangkat_bendahara','pangkat bendahara','trim');
        $this->form_validation->set_rules('golongan_bendahara','golongan bendahara','trim');
        $this->form_validation->set_rules('status_terima','status terima','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'aladhine_surat_tugas_id' => $this->input->post('aladhine_surat_tugas_id'),
                        'uraian_spj' => $this->input->post('uraian_spj'),
                        'tgl_spj' => sys_date($this->input->post('tgl_spj')),
                        'no_spj' => $this->input->post('no_spj'),
                        'nama_bendahara' => $this->input->post('nama_bendahara'),
                        'nip_bendahara' => $this->input->post('nip_bendahara'),
                        'pangkat_bendahara' => $this->input->post('pangkat_bendahara'),
                        'golongan_bendahara' => $this->input->post('golongan_bendahara'),
                        'status_terima' => $this->input->post('status_terima'),
                    );

            $row = $this->AladhineSpjNonStModel->get($id);
            if ($row) 
            {
                if ($this->AladhineSpjNonStModel->update($data, $id))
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
            $row = $this->AladhineSpjNonStModel->get($id);

            if ($row) {
                $this->AladhineSpjNonStModel->delete_data($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }

 


    public function getKodeRekeningRincian()
    {
        $res['success'] = false;
        $suratTugasId = $this->input->post('transaksiId');
        
        $r = $this->db->get_where('anggaran_kegiatan',array('kd_subunit'=>$this->jwt->wilayah_id,'kd_sub_kegiatan'=>$this->input->post('kd_sub_kegiatan_id')))->result();
           
              
         
            $res['success'] = true;
            $res['rincian'] = $r;
        

        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }


      private function insert($spjId,$data,$dataRincian,$tujuan,$penandatangan)
    {
        $this->db->trans_start();
        $this->db->trans_strict(); 
        if(!empty($data)){
            $this->AladhineSpjNonStModel->insert_data($data);
        }
         $this->aladhineSpjNonStTujuanModel->insert($tujuan);
         $this->db->insert_batch('aladhine_spj_non_st_rincian', $dataRincian);
         $this->db->insert('aladhine_spj_non_st_bast_penandatangan', $penandatangan);
        

    

        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE){
            return FALSE;
        }else{
            return TRUE;
        }
    }

     public function CetakDokumenModal()
    {
        $tipe        = $this->input->post('tipe');
        $referenceId = $this->input->post('referenceId');
        $data['success'] = false;
        if ($tipe == 'SPJ') 
        {   $data['nama_dokumen'] = 'Surat Pertanggung Jawaban';
            $data['cetak']        = $this->areaUrl.'CetakDokumen/'.$referenceId;
            $this->load->view('ReportDokumen/FormCetakModal', $data);
        }
    }

       public function CetakDokumen($spjId)
    {
        $spj                = $this->AladhineSpjNonStModel->getSPJ($spjId);
        $pptk               = $this->anggaranPptkModel->get($spj->pptk_id);
        $data['pptk']       = $this->pegawaiModel->get($pptk->pegawai_id);
        $data['spj']        = $spj;
        $data['jumlah']     = $this->AladhineSpjNonStModel->getSpjJumlah($spjId)->jumlah;
        $data['bulan']      = $spj->bulan;
        $data['satkers']    = $this->satkerModel->get($spj->satker_id);
        $data['lokasi']     = $this->masterLokasiModel->get($spj->satker_id);
        $data['penandatangan']        = $this->aladhineSpjNonStBastPenandatanganModel->where('aladhine_spj_id',$spjId)->get();
        $data['rincian']    = $this->aladhineSpjNonStRincianModel->getRincianBast($spjId);
        $this->load->view('ReportDokumen/SuratPertanggungJawabanNonSt',$data);
    }


     public function destroySpjJadwalPelaksana()
    {
        $res['success'] = false;
        $res['message'] = 'Gagal hapus data';

        $transaksiId = $this->AladhineSpjNonStJadwalModel->get($this->input->post('referenceId'));
        if ($transaksiId) 
        {
           $deltransaksi = $this->AladhineSpjNonStJadwalModel->delete($transaksiId->id_aladhine_spj_jadwal);
           
            if ($deltransaksi) {
                $res['success'] = true;
                $res['message'] = 'Transaksi berhasil dihapus';
            }else{
                $res['success'] = false;
                $res['message'] = 'Transaksi gagal dihapus';
            }
        }
        else
        {
            $res['message'] = 'Data transaksi tidak ditemukan';
        }

        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

    public function val_kata($string,$filter){
        foreach ($filter as $banned) {
            if(stristr($string, $banned)){
                return false;
            }
        }
        return true;
    }




     public function verifikasi_Spj($id)
    {
       
        $row = $this->AladhineSpjNonStModel->where(['id_aladhine_spj'=>$id])->update(['status_terima'=>2]);
        if($row == true){
            $res['success'] = true;
        }else{
             $res['success'] = false;
        }
      
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

        public function verifikasi_batal_Spj($id)
    {
       
        $row = $this->AladhineSpjNonStModel->where(['id_aladhine_spj'=>$id])->update(['status_terima'=>1]);
        if($row == true){
            $res['success'] = true;
        }else{
             $res['success'] = false;
        }
      
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }


    public function getPelapor()
    {
        $stId=$this->input->post('stId');
        $q =$this->db->query(" SELECT pegawai.id_pegawai,pegawai.nama_pegawai FROM pegawai WHERE id_pegawai IN (
SELECT pegawai_id FROM aladhine_surat_tugas_pelaksana WHERE aladhine_surat_tugas_pelaksana.aladhine_surat_tugas_id = '$stId'
) ")->result();
      
        $res = array();
        if ($q) {
            foreach ($q as $k) {
                $res[] = array( 'id' => $k->id_pegawai , 'nama' => $k->nama_pegawai);
            }
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }


       public function getKodeSubKegiatan()
    {
        $key = explode('#', $this->input->post('kd_sub_kegiatan_id'));
        $q   = $this->db->group_by('kd_sub_kegiatan')->get_where('anggaran_kegiatan',array('kd_subunit'=>$this->jwt->wilayah_id,'kd_sub_kegiatan'=>$key[0]))->result();
      
        $res = array();
        if ($q) {
            foreach ($q as $k) {
                $res[] = array( 'id' => $k->kd_sub_kegiatan , 'nama' => $k->nama_sub_kegiatan);
            }
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

      public function getPptk()
    {
        $q = $this->db->group_by('kd_sub_kegiatan')->get_where('anggaran_kegiatan',array('kd_subunit'=>$this->jwt->wilayah_id,'kd_sub_kegiatan'=>$this->input->post('kd_sub_kegiatan_id')))->row();
        $pptk = $this->db->get_where('anggaran_pptk',array('id_anggaran_pptk'=>$q->anggaran_pptk_id))->row();
      
        $res = array();
        if ($q) {
            // foreach ($q as $k) {
                $res[] = array( 'id' => $pptk->id_anggaran_pptk , 'nama' => $pptk->nip.' - '.$pptk->nama_pptk);
            // }
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }


    public function getPageRincianRekening()
    {
        if ( $spj = $this->AladhineSpjNonStModel->where('id_aladhine_spj', $this->input->post('spjId'))->get() ) 
        {
            $rincian = $this->aladhineSpjNonStRincianModel->where('aladhine_spj_id',$this->input->post('spjId'))->get_all();
            $potongan = $this->aladhineSpjNonStPotonganPajakModel->getPotongan($this->input->post('spjId'));
            $data['spj'] = $spj;
            $data['rincian'] = $rincian;
            $data['pot']     = $potongan;
            $this->load->view('AladhineSpjNonSt/vRincianRekening', $data, FALSE);
        }
    }

        public function getPageRincianBast()
    {
        if ( $spj = $this->AladhineSpjNonStModel->where('id_aladhine_spj', $this->input->post('spjId'))->get() ) 
        {
            $rincian = $this->aladhineSpjNonStRincianBastModel->getRincian($this->input->post('spjId'));
            $data['spj'] = $spj;
            $data['rincianBast'] = $rincian;
            $this->load->view('AladhineSpjNonSt/vRincianBast', $data, FALSE);
        }
    }


    public function formPotongan()
    {
        $tipe        = $this->input->post('tipe');
        $referenceId = $this->input->post('referenceId');

        $data['success'] = false;
   
        if ($tipe == 'potongan') 
        {
            $rincId       = $referenceId;
            if ($r = $this->aladhineSpjNonStRincianModel->get($rincId) ) 
            {

                $data['rincId']        = $rincId;
                $data['success']       = true;
                $data['action']        = $this->areaUrl.'storePotongan';
             

                $pajaks = $this->aladhineSpjNonStPotonganPajakModel->getListPotongan($rincId);
                $pajak_dd = array();
                foreach ($pajaks as $p) {
                    $pajak_dd[$p->id_master_rekening_pajak] = $p->kd_rekening_pajak.' - '. $p->nama_rekening_pajak;
                }
                $data['pajak_dd'] = $pajak_dd;
            }
            else
            {
                $data['message'] = 'Referensi salah';
            }

            $this->load->view('AladhineSpjNonSt/vPotonganModal', $data);

        }elseif($this->input->post('tipe') == 'oneway'){
            $id = $this->input->post('referenceId');
            $row = $this->AladhineSpjNonStModel->get($id);
            if ($row) 
            {
                $data['row'] = $row;
                $data['rek'] = $this->aladhineSpjNonStRincianModel->getRekening($id);
                $data['action'] = $this->areaUrl.'storeRincianBast';
                $this->load->view('AladhineSpjNonSt/formModalRincBast',$data);
            } 
            else 
            {
                show_error('Data tidak ditemukan');
            }  
        }


    }

     public function storePotongan()
    {
        $res['success'] = FALSE;
        $res['message'] = 'Gagal menambah data';

        
        $this->form_validation->set_rules('pajakId','','trim|required');
        $this->form_validation->set_rules('idBillingPajak','','trim|required');

        $this->form_validation->set_rules('jumlahPotongan','','trim|numeric|required');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            if ($r = $this->aladhineSpjNonStRincianModel->get($this->input->post('rincId'))) 
            {

                
    
                    $data = array(
                        
                        'aladhine_spj_non_st_rincian_id'    => $this->input->post('rincId'),
                        'KdRekening'   => $this->input->post('pajakId'),
                        'IdBillingPajak'        => $this->input->post('idBillingPajak'),
                        'JumlahPotongan'        => $this->input->post('jumlahPotongan')
                    );
    
                    $this->aladhineSpjNonStPotonganPajakModel->insert($data);
    
                    $res['success'] = TRUE;
                    $res['message'] = 'Berhasil menambah Pajak / Potongan';

                
                
            } 
            else 
            {
                $res['message']     = 'Tujuan tidak benar';
                $res['description'] = 'ppbTransfer tidak ditemukan';
            }
        }


        $this->output->set_content_type('application/json')->set_output(json_encode($res));
        
    }


          public function storeRincianBast()
    {
        $this->cek_create();
        $res['success'] = FALSE;
        $res['message'] = 'Gagal menyimpan data';
        $this->form_validation->set_rules('kd_rekening','Kode rekening','trim|required');
        $rincianId      = $this->input->post('rincianId');
        $kd_rekening       = $this->input->post('kd_rekening');
        $pisah_kdr         = explode('#', $kd_rekening);
     


        if ($this->form_validation->run() == FALSE ) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $row = $this->aladhineSpjNonStRincianModel->get($pisah_kdr[0]);
            if ($row) 
            {

                    
                    $dataRincian = array();
                    foreach ($rincianId as $key => $v) {
                        $nama_barang    = implode(',',$this->input->post('jenispesanan_'.$v));
                        $harga          = implode(',',$this->input->post('jmlharga_'.$v));
                        $jumlah         = implode(',',$this->input->post('jmlqty_'.$v));
                        $satuan         = implode(',',$this->input->post('satuan_'.$v));
                        $subtotal       = implode(',',$this->input->post('subjmlpesanan_'.$v));    

                        $dataRincian[] = array(
                                'aladhine_spj_non_st_rincian_id'    => $pisah_kdr[0],
                                'nama_barang'                       => $nama_barang,
                                'harga'                             => $harga,
                                'jumlah'                            => $jumlah,
                                'satuan'                            => $satuan,
                                'subtotal'                          => $subtotal,
                                
                            );  
                     }
                       
                    
                $status =  $this->db->insert_batch('aladhine_spj_non_st_rincian_bast', $dataRincian);
                    if( $status ){
                        $res['url']     = $this->areaUrl.'read/'.$this->input->post('spj_id');
                        $res['success'] = true;
                        $res['message'] = 'Tambah data berhasil';
                    }else{
                        
                        $res['success'] = false;
                        $res['message'] = 'Data gagal ditambahkan';
                    }
            }
            else 
            {
                $res['message'] = 'Data SPJ tidak ditemukan';
            }
        }

        $this->output->set_content_type('application/json')->set_output(json_encode($res));
        
    }

       public function destroyRincianBast()
    {
        $this->cek_destroy();

         if ($this->input->post('tipe') == 'bast') 
            {
                $row = $this->aladhineSpjNonStRincianBastModel->get( $this->input->post('referenceId') );

                if ( $row ) 
                {
                    $this->aladhineSpjNonStRincianBastModel->delete( $row->id_aladhine_spj_non_st_rincian_bast );
                    $res['success'] = true;
                    $res['message'] = 'Rincian bast berhasil dihapus';
                }                    
            }
        
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

      public function destroyPotongan()
    {
        $this->cek_destroy();

         if ($this->input->post('tipe') == 'potongan') 
            {
                $row = $this->aladhineSpjNonStPotonganPajakModel->get( $this->input->post('referenceId') );

                if ( $row ) 
                {
                    $this->aladhineSpjNonStPotonganPajakModel->delete( $row->id_aladhine_spj_non_st_potongan_pajak );
                    $res['success'] = true;
                    $res['message'] = 'Rincian bast berhasil dihapus';
                }                    
            }
        
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }








    

}

/* End of file AladhineSpjNonSt.php */
/* Location: ./application/controllers/AladhineSpjNonSt.php */
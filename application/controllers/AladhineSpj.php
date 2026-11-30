<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class AladhineSpj extends MY_Controller
{

 

    function __construct()
    {
        parent::__construct();
        $this->title   = 'Surat Pertanggung Jawaban (SPJ)';
        $this->areaUrl = site_url('aladhineSpj/');
        
        $this->load->model([
            'aladhineSpjModel',
			'aladhineSuratTugasModel',
            'aladhineSpjJadwalModel',
            'usersPptkModel',
            'satkerModel',
            'pegawaiModel',
            'anggaranPptkModel',
            'aladhineSpjNotaDinasModel',
            'aladhineSpjJadwalOneWayModel',
            'masterRekananModel',
            'aladhineNoSuratIrbanModel',
            'aladhineSpjLaporanPerdinModel'

        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();

        
        $this->template('AladhineSpj/vList');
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

        $t = $this->aladhineSpjModel->getData();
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
                    $d->{$this->aladhineSuratTugasModel->label},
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
            $records=$this->destroyJadwal();
        }

        $records["data"] = array();

        $t = $this->aladhineSpjJadwalModel->getData($spjId);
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

        $t = $this->aladhineSpjJadwalOneWayModel->getData($spjId);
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

        $row = $this->aladhineSpjModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['penerima'] = $this->aladhineSpjJadwalModel->getPesertaSpj($id);
            $data['penerimaRekanan'] = $this->aladhineSpjJadwalModel->getPesertaRekanan();
            $data['action'] = $this->areaUrl.'storeOneWay';
            $this->template('AladhineSpj/vRead',$data);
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
        $data['no_spj']    = $this->aladhineSpjModel->getNoSpj();
        $data['rowpptk']    = $this->usersPptkModel->where(['pegawai_id'=>$this->jwt->email])->get();
        $data['action']   = $this->areaUrl.'store';
        $this->template('AladhineSpj/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        $stcek           = $this->aladhineSuratTugasModel->get($this->input->post('aladhine_surat_tugas_id'));
        if($stcek->jenis_surat_tugas != 1){
            $this->form_validation->set_rules('hadir_dalam_pertemuan','hadir dalam pertemuan','trim|required');
            $this->form_validation->set_rules('petunjuk','petunjuk / arahan yang diberikan','trim|required');
            $this->form_validation->set_rules('masalah','masalah / temuan','trim|required');
            $this->form_validation->set_rules('saran_tindakan','saran tindakan','trim|required');
            $this->form_validation->set_rules('lain_lain','lain - lain ','trim|required');
            $this->form_validation->set_rules('pelapor','Pelapor ','trim|required');
        }
        $this->form_validation->set_rules('aladhine_surat_tugas_id','surat tugas','trim|required');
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
            $ttd          = $this->pegawaiModel->get($satker->bendahara_id);
            $st           = $this->aladhineSuratTugasModel->get($this->input->post('aladhine_surat_tugas_id'));
            $pptk        = $this->anggaranPptkModel->get($st->pptk_id);
            $ttdpptk     = $this->pegawaiModel->get($pptk->pegawai_id);
            $nspj        = $this->aladhineNoSuratIrbanModel->get($this->input->post('kode_lokasi'));
            $no_spj_bku  = '900/'.'............./SPJ.'.substr(sys_date($this->input->post('tgl_spj')),5,2).'/'.$nspj->no_surat_irban.'/'.substr(sys_date($this->input->post('tgl_spj')),0,4); 
            $pelaksana = $this->input->post('rincianId');
            $no_nota_dinas = $this->input->post('no_nota_dinas');
            $ttdpelapor     = $this->pegawaiModel->get($this->input->post('pelapor'));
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
                        'satker_id'                     => $st->satker_id,
                        'bidang_id'                     => $this->input->post('kode_lokasi'),
                        'kd_sub_kegiatan'               => $st->kd_sub_kegiatan,
                        'kd_rekening'                   => $st->kd_rekening,
                        'pptk_id'                       => $st->pptk_id,
                        'status_terima'                 => '1',
                        'jenis_spj'                     => 'SpjSt',
                        'created_by'                    => $this->jwt->user_id
                    );
            $lapdin = array(
                    'id_aladhine_spj_laporan_perdin'    => $id,
                    'hadir_dalam_pertemuan'             => $this->input->post('hadir_dalam_pertemuan'),
                    'petunjuk'                          => $this->input->post('petunjuk'),
                    'masalah'                           => $this->input->post('masalah'),
                    'saran_tindakan'                    => $this->input->post('saran_tindakan'),
                    'lain_lain'                         => $this->input->post('lain_lain'),
                    'pegawai_id_pelapor'                => $ttdpelapor->id_pegawai,
                    'nama_pelapor'                      => $ttdpelapor->nama_pegawai,
                    'nip_pelapor'                       => $ttdpelapor->nip,
                    'pangkat_pelapor'                   => $ttdpelapor->pangkat,
                    'golongan_pelapor'                  => $ttdpelapor->gol_ruang,
                    'created_by'                        => $this->jwt->user_id
            );
            if ($this->insert($st->id_aladhine_surat_tugas,$id,$data,$pelaksana,$lapdin))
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
        $row = $this->aladhineSpjModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_aladhine_spj'] = $row->id_aladhine_spj;
            $this->template('AladhineSpj/vEdit',$data);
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

            $row = $this->aladhineSpjModel->get($id);
            if ($row) 
            {
                if ($this->aladhineSpjModel->update($data, $id))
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
            $row = $this->aladhineSpjModel->get($id);

            if ($row) {
                $this->aladhineSpjModel->delete_data($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }

    public function destroyOneWay()
    {
        $this->cek_destroy();

        $ids = $this->input->post('id[]');
        foreach ($ids as $id) 
        {
            $row = $this->aladhineSpjJadwalOneWayModel->get($id);

            if ($row) {
                $this->aladhineSpjJadwalOneWayModel->delete($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }

     public function destroyJadwal()
    {
        $this->cek_destroy();

        $ids = $this->input->post('id[]');
        foreach ($ids as $id) 
        {
            $row = $this->aladhineSpjJadwalModel->get($id);

            if ($row) {
                $this->aladhineSpjJadwalModel->delete($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }




    public function getSuratTugasJadwal()
    {
        $res['success'] = false;
        $suratTugasId = $this->input->post('transaksiId');
        
        
            $q=$this->db->query("
              SELECT
    aladhine_surat_tugas_jadwal.id_aladhine_surat_tugas_jadwal,
    aladhine_surat_tugas_jadwal.aladhine_surat_tugas_id,
    aladhine_surat_tugas_jadwal.uang_harian AS uh_st,
    aladhine_surat_tugas_jadwal.uang_representasi AS ur_st,
    pegawai.nip,
    pegawai.id_pegawai,
    pegawai.nama_pegawai,
    date_format( aladhine_surat_tugas_jadwal.tgl_pelaksana, '%d-%m-%Y' ) AS tgl_pelaksana_surat_tugas,
    aladhine_jadwal_libur.tgl_libur,
    aladhine_jadwal_libur.keterangan,
    spj_surat_tugas_jadwal.id_aladhine_spj_jadwal,
    spj_surat_tugas_jadwal.no_spj AS no_spj,
    spj_surat_tugas_jadwal.uang_harian AS uh_spj,
    spj_surat_tugas_jadwal.tgl_pelaksana AS tgl_pelaksana_spj,
    spj_surat_tugas_jadwal.status_terima 
FROM
    `aladhine_surat_tugas_jadwal`
    LEFT JOIN (
    SELECT
        aladhine_spj.no_spj,
        aladhine_spj.status_terima,
        aladhine_spj_jadwal.id_aladhine_spj_jadwal,
        aladhine_spj_jadwal.pegawai_id,
        aladhine_spj_jadwal.tgl_pelaksana,
        aladhine_spj_jadwal.aladhine_spj_id,
        aladhine_spj_jadwal.uang_harian,
        aladhine_spj_jadwal.uang_representasi 
    FROM
        aladhine_spj_jadwal
        INNER JOIN aladhine_spj ON aladhine_spj_jadwal.aladhine_spj_id = aladhine_spj.id_aladhine_spj 
    ) AS spj_surat_tugas_jadwal ON ( spj_surat_tugas_jadwal.pegawai_id = aladhine_surat_tugas_jadwal.pegawai_id AND spj_surat_tugas_jadwal.tgl_pelaksana = aladhine_surat_tugas_jadwal.tgl_pelaksana )
    LEFT JOIN pegawai ON pegawai.id_pegawai = aladhine_surat_tugas_jadwal.pegawai_id
    LEFT JOIN aladhine_jadwal_libur ON aladhine_jadwal_libur.tgl_libur = aladhine_surat_tugas_jadwal.tgl_pelaksana 
WHERE
    aladhine_surat_tugas_jadwal.aladhine_surat_tugas_id = '$suratTugasId' 
ORDER BY 
pegawai.id_pegawai,
aladhine_surat_tugas_jadwal.tgl_pelaksana 
                  
                ")->result();

            $r = $q;

            $st= $this->aladhineSuratTugasModel->get($suratTugasId);
         
            $res['success'] = true;
            $res['st'] = $st;
            $res['rincian'] = $r;
        

        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

      public function ddSuratTugas($wilayahId = '')
    {
        

        $limit  = ($this->input->get('limit')) ? $this->input->get('limit') : 30 ;
        $page   = ($this->input->get('page')) ? $this->input->get('page') : 1 ;
        $page   = $page - 1;
        if(!empty($pptkId)){   
            $id_pptk  = implode(',',$pptkId);
        }
       
        $where =array();
        $start =  ($page*$limit);
        $length = $limit;
        $q = "SELECT aladhine_surat_tugas.id_aladhine_surat_tugas AS id, CONCAT( aladhine_surat_tugas.no_surat, ' ', anggaran_kegiatan.kd_sub_kegiatan, ' ', anggaran_kegiatan.nama_sub_kegiatan ) AS no_surat FROM aladhine_surat_tugas";
        $q .= " LEFT JOIN anggaran_kegiatan ON anggaran_kegiatan.kd_sub_kegiatan = aladhine_surat_tugas.kd_sub_kegiatan AND anggaran_kegiatan.kd_rekening=aladhine_surat_tugas.kd_rekening AND anggaran_kegiatan.satker_id=aladhine_surat_tugas.satker_id ";    
         if ($this->input->get('q')) {
             $where[] = "(LOWER(aladhine_surat_tugas.no_surat) LIKE '%".strtolower($this->input->get('q'))."%' OR LOWER(anggaran_kegiatan.nama_sub_kegiatan) LIKE '%".strtolower($this->input->get('q'))."%' OR LOWER(anggaran_kegiatan.kd_sub_kegiatan) LIKE '%".strtolower($this->input->get('q'))."%') ";
         }

         $where[] = " aladhine_surat_tugas.satker_id ='".$this->jwt->wilayah_id."'";
         $where[] = " aladhine_surat_tugas.status_spj ='0'";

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
                $where[] = " aladhine_surat_tugas.pptk_id IN ($id_pptk) ";
            }else{
                $where[] = " aladhine_surat_tugas.pptk_id IN ('') ";
            }
        }

       

        if ( count($where) > 0 ) 
        {
            $where = implode(' AND ', $where);
            $q .= " WHERE $where"; 
        }
            $q .= " ORDER BY aladhine_surat_tugas.id_aladhine_surat_tugas";
            $q .= " LIMIT $start , $length ";
        $data_db = $this->db->query($q);

        $res     =array();
        if ($data_db) {
            foreach ($data_db->result() as $r) {
                $item=array();
                $item['id']    = $r->id;
                $item['title'] = $r->no_surat;
                $res[] = $item;
            }
        }
        $output["items"]=$res;
        $output["total_count"]=$this->db->query($q)->num_rows();
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

      private function insert($stId,$spjId,$data,$pelaksana,$lapdin)
    {
        $this->db->trans_start();
        $this->db->trans_strict(); 
        if(!empty($data)){
            $this->aladhineSpjModel->insert_data($data);
            $this->aladhineSpjLaporanPerdinModel->insert_data($lapdin);
        }
        

        foreach ($pelaksana as $k => $v) {
           $id[] = $v;
        }
        $condId = implode(',',$id);

        $q = "INSERT INTO aladhine_spj_jadwal (aladhine_spj_id,pegawai_id,nama_penerima,nip_penerima,jabatan_penerima,pangkat_penerima,golongan_penerima,peran_dalam_tim,npwp,nama_bank,no_rek_bank,tipe_pelaksana,tgl_pelaksana,kd_rekening,uraian_rincian,jumlah,satuan,uang_harian,uang_representasi,created_by)
            SELECT

                $spjId AS aladhine_spj_id,
                aladhine_surat_tugas_jadwal.pegawai_id,
                pegawai.nama_pegawai as nama_penerima,
                pegawai.nip as nip_penerima,
                pegawai.jabatan as jabatan_penerima,
                pegawai.pangkat as pangkat_penerima,
                pegawai.gol_ruang as golongan_penerima,
                aladhine_surat_tugas_pelaksana.peran_dalam_tim,
                pegawai.npwp,
                pegawai.nama_bank,
                pegawai.no_rek_bank,
                '1' as tipe_pelaksana,
                aladhine_surat_tugas_jadwal.tgl_pelaksana,
                aladhine_surat_tugas_jadwal.kd_rekening,
                aladhine_surat_tugas_jadwal.uraian_rincian,
                aladhine_surat_tugas_jadwal.jumlah,
                aladhine_surat_tugas_jadwal.satuan,
                aladhine_surat_tugas_jadwal.uang_harian,
                aladhine_surat_tugas_jadwal.uang_representasi,
                '' AS created_by
                
            FROM
                `aladhine_surat_tugas_jadwal`
                INNER join aladhine_surat_tugas_pelaksana ON aladhine_surat_tugas_pelaksana.id_aladhine_surat_tugas_pelaksana=aladhine_surat_tugas_jadwal.aladhine_surat_tugas_pelaksana_id
                LEFT JOIN pegawai ON pegawai.id_pegawai = aladhine_surat_tugas_jadwal.pegawai_id 
            WHERE
                id_aladhine_surat_tugas_jadwal IN ($condId)";

        $this->db->query($q);

        $this->aladhineSuratTugasModel->where(['id_aladhine_surat_tugas'=>$stId])->update(['status_spj'=>1]);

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
        $spj                = $this->aladhineSpjModel->getSuratTugas($spjId);
        $pptk               = $this->anggaranPptkModel->get($spj->pptk_id);
        $data['pptk']       = $this->pegawaiModel->get($pptk->pegawai_id);
        $data['spj']        = $spj;
        $data['bulan']      = $spj->bulan;
        $data['pl']         = $this->aladhineSpjJadwalModel->getPelaksana($spjId);
        $data['peserta']    = $this->aladhineSpjJadwalModel->getPeserta($spjId);
        $data['pesertaNP']  = $this->aladhineSpjJadwalModel->getPesertaNoPelapor($spjId);
        $data['plr']        = $this->aladhineSpjJadwalModel->getPelaksanaRincian($spjId);
        $data['satkers']    = $this->satkerModel->get($spj->satker_id);
        $data['lapdin']     = $this->aladhineSpjLaporanPerdinModel->get($spjId);
        $this->load->view('ReportDokumen/SuratPertanggungJawaban',$data);
    }


     public function destroySpjJadwalPelaksana()
    {
        $res['success'] = false;
        $res['message'] = 'Gagal hapus data';

        $transaksiId = $this->aladhineSpjJadwalModel->get($this->input->post('referenceId'));
        if ($transaksiId) 
        {
           $deltransaksi = $this->aladhineSpjJadwalModel->delete($transaksiId->id_aladhine_spj_jadwal);
           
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

      public function storeOneWay()
    {
        $this->cek_create();
        $res['success'] = FALSE;
        $res['message'] = 'Gagal menyimpan data';
        $this->form_validation->set_rules('penerima','','trim|required');
        $rincianId      = $this->input->post('rincianId');
        foreach ($rincianId as $key => $v) {
            $uraian[] = implode(' ',$this->input->post('jenispesanan_'.$v)); 
        }
        $uraian_kata = implode(' ',$uraian);
        

        $filter = array('dinas','jalan');

    

        if (($this->form_validation->run() == FALSE) || (!$this->val_kata($uraian_kata,$filter))) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $row = $this->aladhineSpjModel->get($this->input->post('spj_id'));
            if ($row) 
            {

                    
                    $penerima       = $this->input->post('penerima');
                    $pisah_penerima = explode('#', $penerima);
                    if($pisah_penerima[0]==1){
                        $pnrm = $this->pegawaiModel->get($pisah_penerima[1]);
                        $pegawai_id = $pnrm->id_pegawai;
                        $nama_penerima = $pnrm->nama_pegawai;
                        $npwp           = $pnrm->npwp;
                        $nama_bank      = $pnrm->nama_bank;
                        $no_rek_bank    = $pnrm->no_rek_bank;
                    }else{
                        $pnrm = $this->masterRekananModel->get($pisah_penerima[1]);
                        $pegawai_id = $pnrm->id_master_rekanan;
                        $nama_penerima = $pnrm->nama_rekanan;
                        $npwp           = $pnrm->npwp;
                        $nama_bank      = $pnrm->nama_rek_bank;
                        $no_rek_bank    = $pnrm->no_rek_bank;
                    }
                    $dataRincian = array();
                    foreach ($rincianId as $key => $v) {
                        $nama_pesanan = implode(',',$this->input->post('jenispesanan_'.$v));
                        $harga        = implode(',',$this->input->post('jmlharga_'.$v));
                        $jumlah         = 1;
                        $subtotal         = implode(',',$this->input->post('subjmlpesanan_'.$v));    

                        $dataRincian[] = array(
                                'aladhine_spj_id'      => $row->id_aladhine_spj,
                                'kd_rekening'          => $row->kd_rekening,
                                'pegawai_id'           => $pegawai_id,
                                'nama_penerima'        => $nama_penerima,
                                'uraian_rincian'       => $nama_pesanan,
                                'jumlah'               => $jumlah,
                                'uang_harian'          => $harga,
                                'satuan'               => 'OH',
                                'urutan'               => 2,
                                'npwp'                 => $npwp,
                                'nama_bank'            => $nama_bank,
                                'no_rek_bank'          => $no_rek_bank,

                            );  
                     }
                       
                    
                $status =  $this->db->insert_batch('aladhine_spj_jadwal_one_way', $dataRincian);
                    if( $status ){
                        $res['url']     = $this->areaUrl.'read/'.$row->id_aladhine_spj;
                        $res['success'] = true;
                        $res['message'] = 'Tambah data berhasil';
                    }else{
                        $res['url']     = $this->areaUrl.'read/'.$row->id_aladhine_spj;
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


     public function formModal()
    {
       
        if($this->input->post('tipe') == 'oneway'){
            $id = $this->input->post('referenceId');
            $row = $this->aladhineSpjModel->get($id);
            if ($row) 
            {
                $data['row'] = $row;
                $data['penerima'] = $this->aladhineSpjJadwalModel->getPesertaSpj($id);
                $data['penerimaRekanan'] = $this->aladhineSpjJadwalModel->getPesertaRekanan();
                $data['action'] = $this->areaUrl.'storeOneWay';
                $this->load->view('AladhineSpj/formModalOneWay',$data);
            } 
            else 
            {
                show_error('Data tidak ditemukan');
            }  
        }
    }

     public function verifikasi_Spj($id)
    {
       
        $row = $this->aladhineSpjModel->where(['id_aladhine_spj'=>$id])->update(['status_terima'=>2]);
        if($row == true){
            $res['success'] = true;
        }else{
             $res['success'] = false;
        }
      
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

        public function verifikasi_batal_Spj($id)
    {
       
        $row = $this->aladhineSpjModel->where(['id_aladhine_spj'=>$id])->update(['status_terima'=>1]);
        if($row == true){
            $res['success'] = true;
        }else{
             $res['success'] = false;
        }
      
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }


    public function getPelapor($stId=null)
    {
        $stId=$stId;
        $q =$this->db->query(" SELECT pegawai.id_pegawai,pegawai.nama_pegawai FROM pegawai WHERE id_pegawai IN (
SELECT pegawai_id FROM aladhine_surat_tugas_pelaksana WHERE aladhine_surat_tugas_pelaksana.aladhine_surat_tugas_id = '$stId'
) ");

        if ($q->result()) {
            foreach ($q->result() as $r) {
                $item=array();
                $item['id']    = $r->id_pegawai;
                $item['title'] = $r->nama_pegawai;
                $res[] = $item;
            }
        }
        $output["items"]=$res;
        $output["total_count"]=$q->num_rows();
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
      
    }

      public function LaporanPerdin()
    {
        $data['stId'] = $this->input->post('stId');
        $this->load->view('AladhineSpj/vLapPerdin',$data);
        
    }

     public function TabelPerdin()
    {
        $data['stId'] = $this->input->post('stId');
        $this->load->view('AladhineSpj/vTabelPerdin',$data);
        
    }





    

}

/* End of file AladhineSpj.php */
/* Location: ./application/controllers/AladhineSpj.php */
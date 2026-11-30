<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class AladhineSpjNotaDinas extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'SPJ Nota Dinas';
        $this->areaUrl = site_url('aladhineSpjNotaDinas/');
        
        $this->load->model([
            'aladhineSpjNotaDinasModel',
            'usersPptkModel',
            'anggaranPptkModel',
            'aladhineSpjModel',
            'pegawaiModel',
            'satkerModel',
            'aladhineNoSuratIrbanModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('AladhineSpjNotaDinas/vList');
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

        $t = $this->aladhineSpjNotaDinasModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_aladhine_spj_nota_dinas;

                $disabled = '';
                if(in_array($d->status_nota_dinas,[1,2,3])){
                    $disabled = 'disabled'; 
                }
              

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" '.$disabled.' /> <span></span> </label>';

                if($d->status_nota_dinas == 0){
                    $btnVer = '<button class="btn btn-xs btn-outline btn-circle green setujui" data-url="'.$this->areaUrl.'verifikasi_Npd/'.$id.'" data-title="Kirim NPD"><i class="fa fa-check"></i></button>'; 
                    $status = '<span class="badge badge-default">Proses</span>';
                }elseif ($d->status_nota_dinas == 1) {
                    $btnVer = ''; 
                    $status = '<span class="badge badge-warning">Terkirim</span>';

                }elseif ($d->status_nota_dinas == 2) {
                    $btnVer = ''; 
                    $status = '<span class="badge badge-info">Verifikasi</span>';

                }else{
                    $btnVer = ''; 
                    $status = '<span class="badge badge-success">Selesai</span>';
                }

                $cetak ='<button class="btn green btn-outline btn-circle btn-xs" id="btn-add-tujuan" onClick=cetak("NotaDinas","'.$id.'") title="Cetak nota dinas" ><i class="fa fa-lg fa-print"></i></button>';

                $records["data"][] = array(
                    $checkbox,
					btnRead($id, $d->no_nota_dinas),
					tglid($d->tgl_nota_dinas),
					$d->kd_sub_kegiatan.' '.$d->nama_sub_kegiatan,
					$status,
                    $cetak,
                    $btnVer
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

        $row = $this->aladhineSpjNotaDinasModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $this->template('AladhineSpjNotaDinas/vRead',$data);
        } 
        else 
        {
            show_error('Data tidak ditemukan');
        }
    }    


    public function create()
    {
        $this->cek_create();
        $data['rowpptk']    = $this->usersPptkModel->where(['pegawai_id'=>$this->jwt->email])->get();
        $data['action']    = $this->areaUrl.'store';
        $this->template('AladhineSpjNotaDinas/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        $this->form_validation->set_rules('no_nota_dinas','no_nota_dinas','trim|required|is_unique[aladhine_spj_nota_dinas.no_nota_dinas]');
        $this->form_validation->set_rules('kode_lokasi','lokasi','trim|required');
        $this->form_validation->set_rules('satker_id','satker id','trim');
        $this->form_validation->set_rules('kd_sub_kegiatan','kd sub kegiatan','trim');
        $this->form_validation->set_rules('pptk_id','pptk id','trim');
        $this->form_validation->set_rules('rincianId[]','Spj','trim|required');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $satker        = $this->satkerModel->get($this->jwt->wilayah_id);
            $ttdpa         = $this->pegawaiModel->get($satker->kepala_id);
            $idNotaDinas   = getKey($this->jwt->user_id);
            $idPptk=$this->jwt->wilayah_id.'#'.substr($this->input->post('kd_sub_kegiatan_id'),0,12).'#'.$this->input->post('kd_sub_kegiatan_id');
    
            $pptk_id       = $this->anggaranPptkModel->getKegiatanByPptk($idPptk);
            $pptk          = $this->anggaranPptkModel->get($pptk_id->anggaran_pptk_id);
            $ttdpptk       = $this->pegawaiModel->get($pptk->pegawai_id);
            $rincianId     = $this->input->post('rincianId');
             foreach ($rincianId as $key => $v) {
                $dataRincian[] = array(
                    'aladhine_spj_nota_dinas_id' => $idNotaDinas,
                    'aladhine_spj_id'      => $v,
                    'created_by' => $this->jwt->user_id
                ); 
             }
            
         
            $data = array(
                        'id_aladhine_spj_nota_dinas' => $idNotaDinas,
                        'no_nota_dinas'              => $this->input->post('no_nota_dinas'),
                        'satker_id'                  => $this->jwt->wilayah_id,
                        'kd_sub_kegiatan'            => $this->input->post('kd_sub_kegiatan_id'),
                        'pptk_id'                    => $pptk_id->anggaran_pptk_id,
                        'tgl_nota_dinas'             => sys_date($this->input->post('tgl_nota_dinas')),
                        'nama_pptk'                  => $ttdpptk->nama_pegawai,
                        'nip_pptk'                   => $ttdpptk->nip,
                        'pangkat_pptk'               => $ttdpptk->pangkat,
                        'golongan_pptk'              => $ttdpptk->gol_ruang,
                        'jabatan_pptk'               => $ttdpptk->jabatan,
                        'nama_pa'                    => $ttdpa->nama_pegawai,
                        'nip_pa'                     => $ttdpa->nip,
                        'pangkat_pa'                 => $ttdpa->pangkat,
                        'golongan_pa'                => $ttdpa->gol_ruang,
                        'jabatan_pa'                 => $ttdpa->jabatan,
                        'wilayah_pptk'               => $pptk->nama_wilayah,
                        'created_by' => $this->jwt->user_id
                    );
            if ($this->insert($rincianId,$data,$dataRincian))
            {
                $res['url']     = $this->areaUrl;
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
        $row = $this->aladhineSpjNotaDinasModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_aladhine_spj_nota_dinas'] = $row->id_aladhine_spj_nota_dinas;
            $this->template('AladhineSpjNotaDinas/vEdit',$data);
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

        $id = $this->input->post('id_aladhine_spj_nota_dinas');
        $this->form_validation->set_rules('id_aladhine_spj_nota_dinas','id aladhine spj nota dinas','required');
        $this->form_validation->set_rules('no_nota_dinas','no nota dinas','trim');
        $this->form_validation->set_rules('tinggi_tanda_tangan','Tinggi TTD','trim');
   

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'no_nota_dinas' => $this->input->post('no_nota_dinas'),
                        'tinggi_tanda_tangan' => $this->input->post('tinggi_tanda_tangan')
                    );

            $row = $this->aladhineSpjNotaDinasModel->get($id);
            if ($row) 
            {
                if ($this->aladhineSpjNotaDinasModel->update($data, $id))
                {
                    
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
            $row = $this->aladhineSpjNotaDinasModel->get($id);

            if ($row) {
                $this->aladhineSpjNotaDinasModel->delete_data($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }

          public function ddSubKegiatan($lokasiId)
    {

        $limit  = ($this->input->get('limit')) ? $this->input->get('limit') : 30 ;
        $page   = ($this->input->get('page')) ? $this->input->get('page') : 1 ;
        $page   = $page - 1;
        $where =array();
        $start =  ($page*$limit);
        $length = $limit;
         $q = "SELECT DISTINCT(anggaran_kegiatan.kd_sub_kegiatan),nama_sub_kegiatan  FROM  aladhine_spj 
INNER JOIN anggaran_kegiatan ON aladhine_spj.satker_id = anggaran_kegiatan.satker_id AND aladhine_spj.kd_sub_kegiatan=anggaran_kegiatan.kd_sub_kegiatan"; 
    $where[] = "status_terima = '2'";   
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
                $where[] = " anggaran_kegiatan.anggaran_pptk_id IN ($id_pptk) ";
            }else{
                $where[] = " anggaran_kegiatan.anggaran_pptk_id IN ('') ";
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

        public function getOperator()
    {
        $q = $this->db->query("SELECT DISTINCT
                ( users.id ),
                users.username 
            FROM
                `aladhine_spj`
                INNER JOIN users ON users.id = aladhine_spj.created_by
            WHERE
            aladhine_spj.satker_id='".$this->jwt->wilayah_id."'
            AND aladhine_spj.kd_sub_kegiatan='".$this->input->post('operator_id')."'")->result();
      
        $res = array();
        if ($q) {
            foreach ($q as $k) {
                $res[] = array( 'id' => $k->id , 'nama' => $k->username );
            }
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }


    public function getSPJ()
    {
        $res['success'] = false;
        $where     = array();
        $kd_sub_kegiatan_Id = $this->input->post('transaksiId'); 

        $operator_Id = $this->input->post('operatorId');   

        if(!empty($kd_sub_kegiatan_Id)){
        $q=
        "SELECT
                id_aladhine_spj,
                no_spj,
                CONCAT(kd_sub_kegiatan,' ',kd_rekening) as kd_sub_kegiatan,
                uraian_spj,
                GROUP_CONCAT(
                    '<br>',
                CONCAT( pegawai_id, ' ', nama_penerima, ' = ', '<b>',subtotal,'</b>')) AS keterangan,
                created_by 
            FROM
                (
                SELECT
                    id_aladhine_spj,
                    no_spj,
                    satker_id,
                    kd_sub_kegiatan,
                    kd_rekening,
                    uraian_spj,
                    pegawai_id,
                    nama_penerima,
                    FORMAT( SUM( subtotal ), 2, 'id_ID' ) AS subtotal,
                    created_by,
                    status_terima 
                FROM
                    (
                    SELECT
                        id_aladhine_spj,
                        no_spj,
                        satker_id,
                        kd_sub_kegiatan,
                        aladhine_spj.kd_rekening,
                        uraian_spj,
                        pegawai_id,
                        nama_penerima,
                        (
                            jumlah *(
                                uang_harian + uang_representasi 
                            )) AS subtotal,
                            aladhine_spj.created_by,
                            aladhine_spj.status_terima 
                    FROM
                        aladhine_spj
                        JOIN aladhine_spj_jadwal ON aladhine_spj_jadwal.aladhine_spj_id = aladhine_spj.id_aladhine_spj 

                        UNION ALL
                    SELECT
                        id_aladhine_spj,
                        no_spj,
                        satker_id,
                        kd_sub_kegiatan,
                        aladhine_spj.kd_rekening,
                        uraian_spj,
                        pegawai_id,
                        nama_penerima,
                        uang_harian AS subtotal,
                        aladhine_spj.created_by,
                        aladhine_spj.status_terima 
                    FROM
                        aladhine_spj
                        JOIN aladhine_spj_jadwal_one_way ON aladhine_spj_jadwal_one_way.aladhine_spj_id = aladhine_spj.id_aladhine_spj 
                    ) X 
                GROUP BY
                    X.id_aladhine_spj,
                    X.pegawai_id 
                ) Y";
        $where[] = "  Y.satker_id = '".$this->jwt->wilayah_id. "'";
        $where[] = "  Y.status_terima = '2'";

        if( !empty($this->input->post('transaksiId')) )
        {
            $where[] = "  Y.kd_sub_kegiatan = '". $this->input->post('transaksiId') . "'";
        }
        if( !empty($this->input->post('operatorId')) )
        {
            $where[] = " Y.created_by = '". $this->input->post('operatorId') . "'";
        }  

        $q .= " ";

        if ( count($where) > 0 ) 
        {
            $where = implode(' AND ', $where);
            $q .= " WHERE $where"; 
        }

        $q .= " 
            GROUP BY
                Y.id_aladhine_spj";
        $qj = $this->db->query($q)->result();
        

            if(!empty($qj)){
                $spj=$qj;
            }else{
                $where     = array();
                $qn = " SELECT id_aladhine_spj,no_spj,GROUP_CONCAT(' ',CONCAT(aladhine_spj.kd_sub_kegiatan,' ',aladhine_spj_non_st_rincian.kd_rekening)) AS kd_sub_kegiatan,uraian_spj, CONCAT(master_rekanan_id,' ',nama_penerima,' = ',FORMAT(SUM(aladhine_spj_non_st_rincian.jumlah), 2,'id_ID')) AS keterangan FROM aladhine_spj 
                INNER JOIN aladhine_spj_non_st_rincian ON aladhine_spj_non_st_rincian.aladhine_spj_id = aladhine_spj.id_aladhine_spj
                INNER JOIN aladhine_spj_non_st_tujuan ON aladhine_spj_non_st_tujuan.aladhine_spj_id =  aladhine_spj.id_aladhine_spj ";
                $where[] = "  aladhine_spj.satker_id = '".$this->jwt->wilayah_id. "'";
                $where[] = "  aladhine_spj.status_terima = '2'";

                if( !empty($this->input->post('transaksiId')) )
                {
                    $where[] = "  aladhine_spj.kd_sub_kegiatan = '". $this->input->post('transaksiId') . "'";
                }
                if( !empty($this->input->post('operatorId')) )
                {
                    $where[] = " aladhine_spj.created_by = '". $this->input->post('operatorId') . "'";
                }  

                $qn .= " ";

                if ( count($where) > 0 ) 
                {
                    $where = implode(' AND ', $where);
                    $qn .= " WHERE $where"; 
                }

                 $qn .= " GROUP BY aladhine_spj.id_aladhine_spj";

                
                $qnj = $this->db->query($qn)->result();
                $spj=$qnj;
            }
        }else{
            $spj=[];
        }

        $res['success'] = true;
        $res['spj'] = $spj;        

        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

        private function insert($rincianId,$data,$dataRincian)
    {
        $this->db->trans_start();
        $this->db->trans_strict(); 
        if(!empty($data)){
            $this->aladhineSpjNotaDinasModel->insert_data($data);
        }
        $this->db->insert_batch('aladhine_spj_nota_dinas_detail', $dataRincian);
         foreach ($rincianId as $id) 
        {
            $row = $this->aladhineSpjModel->get($id);

            if ($row) {
                $this->aladhineSpjModel->where(['id_aladhine_spj'=>$id])->update(['status_terima'=>3]);
            }
        }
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
        if ($tipe == 'NotaDinas') 
        {   $data['nama_dokumen'] = 'Nota Dinas';
            $data['cetak']        = $this->areaUrl.'CetakDokumen/'.$referenceId;
            $this->load->view('ReportDokumen/FormCetakModal', $data);
        }
    }

        public function CetakDokumen($ndId)
    {
        $nd                = $this->aladhineSpjNotaDinasModel->get($ndId);
        $pptk               = $this->anggaranPptkModel->get($nd->pptk_id);
        $data['pptk']       = $this->pegawaiModel->get($pptk->pegawai_id);
        $data['nd']         = $nd;
        $data['satkers']    = $this->satkerModel->get($nd->satker_id);
        if(!empty($this->aladhineSpjNotaDinasModel->getRincianNotaDinas($ndId))){
            $data['rinc']       = $this->aladhineSpjNotaDinasModel->getRincianNotaDinas($ndId);
            $data['kegiatan']   = $this->aladhineSpjNotaDinasModel->getSubKegiatan($ndId);
            $data['spd']        = $this->aladhineSpjNotaDinasModel->getSpd($ndId);
            $data['sppptk']     = $this->aladhineSpjNotaDinasModel->getSpPptk($ndId);
        }else{
            $data['rinc']       = $this->aladhineSpjNotaDinasModel->getRincianNotaDinasNonSt($ndId);
            $data['kegiatan']   = $this->aladhineSpjNotaDinasModel->getSubKegiatan($ndId);
            $data['spd']        = $this->aladhineSpjNotaDinasModel->getSpdNonSt($ndId);
            $data['sppptk']     = $this->aladhineSpjNotaDinasModel->getSpPptkNonSt($ndId);
        }
        $this->load->view('ReportDokumen/NotaDinas',$data);
    }

     public function verifikasi_Npd($id)
    {
       
        $row = $this->aladhineSpjNotaDinasModel->where(['id_aladhine_spj_nota_dinas'=>$id])->update(['status_nota_dinas'=>1]);
        if($row == true){
            $res['success'] = true;
        }else{
             $res['success'] = false;
        }
      
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

        public function verifikasi_batal_Npd($id)
    {
       
        $row = $this->aladhineSpjNotaDinasModel->where(['id_aladhine_spj_nota_dinas'=>$id])->update(['status_nota_dinas'=>0]);
        if($row == true){
            $res['success'] = true;
        }else{
             $res['success'] = false;
        }
      
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }






    

}

/* End of file AladhineSpjNotaDinas.php */
/* Location: ./application/controllers/AladhineSpjNotaDinas.php */
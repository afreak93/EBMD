<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class DataTuguTitikKontrol extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'DataTuguTitikKontrol';
        $this->areaUrl = site_url('dataTuguTitikKontrol/');
        
        $this->load->model([
            'dataTuguTitikKontrolModel',
			'masterLokasiModel',
			'shbSubSubRincianObjekModel',
			'pegawaiModel',
			'masterRuanganModel',
			'masterKondisiModel',
            'masterAsalUsulModel',
            'masterStatusBarangModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('DataTuguTitikKontrol/vList');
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

        $t = $this->dataTuguTitikKontrolModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_data_tugu_titik_kontrol;
                $disabled = '';
                if ($this->jwt->group_id != 1) {
                    $disabled = 'disabled';
                }

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" '.$disabled.' /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
					btnRead($id, $d->kode_alat_bantu),
					$d->kode_tugu_titik_kontrol,
					$d->{$this->masterLokasiModel->label},
					$d->{$this->shbSubSubRincianObjekModel->label},
					$d->no_register,
					$d->nama_tugu_titik_kontrol,
					$d->letak,
					$d->luas_tanah,
					$d->luas_bangunan,
					$d->kontruksi,
					$d->tingkat,
					$d->pondasi,
					$d->lantai,
					$d->dinding,
					$d->plafon,
					$d->atap,
					$d->tahun_pembuatan,
					$d->tahun_perolehan,
					$d->jumlah,
					$d->satuan,
					$d->asal_usul,
					idr($d->nilai_baru),
					idr($d->nilai_perolehan),
					'<a data-fancybox="gallery" href="'. load_image("data_tugu_titik_kontrol_gambar/".$d->gambar_tugu_img) .'" target="_blank">
                        <img style="max-width: 50px; max-height: 50px;" src="'. load_image("data_tugu_titik_kontrol_gambar/".$d->gambar_tugu_img, "thumb") .'"  title="Klik untuk perbesar gambar" alt="image"> </a>',
					$d->qrcode,
					$d->{$this->pegawaiModel->label},
					$d->{$this->masterRuanganModel->label},
					$d->{$this->masterKondisiModel->label},
					$d->keterangan,
					$d->status,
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

        $row = $this->dataTuguTitikKontrolModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $this->template('DataTuguTitikKontrol/vRead',$data);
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
        $this->template('DataTuguTitikKontrol/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('kode_alat_bantu','kode alat bantu','trim');
        $this->form_validation->set_rules('kode_tugu_titik_kontrol','kode tugu titik kontrol','trim');
        $this->form_validation->set_rules('kode_lokasi','kode lokasi','trim');
        $this->form_validation->set_rules('shb_sub_sub_rincian_objek_id','shb sub sub rincian objek id','trim');
        $this->form_validation->set_rules('no_register','no register','trim');
        $this->form_validation->set_rules('nama_tugu_titik_kontrol','nama tugu titik kontrol','trim');
        $this->form_validation->set_rules('letak','letak','trim');
        $this->form_validation->set_rules('luas_tanah','luas tanah','trim');
        $this->form_validation->set_rules('luas_bangunan','luas bangunan','trim');
        $this->form_validation->set_rules('kontruksi','kontruksi','trim');
        $this->form_validation->set_rules('tingkat','tingkat','trim');
        $this->form_validation->set_rules('pondasi','pondasi','trim');
        $this->form_validation->set_rules('lantai','lantai','trim');
        $this->form_validation->set_rules('dinding','dinding','trim');
        $this->form_validation->set_rules('plafon','plafon','trim');
        $this->form_validation->set_rules('atap','atap','trim');
        $this->form_validation->set_rules('tahun_pembuatan','tahun pembuatan','trim');
        $this->form_validation->set_rules('tahun_perolehan','tahun perolehan','trim');
        $this->form_validation->set_rules('jumlah','jumlah','trim');
        $this->form_validation->set_rules('satuan','satuan','trim');
        $this->form_validation->set_rules('asal_usul','asal usul','trim');
        $this->form_validation->set_rules('nilai_baru','nilai baru','trim');
        $this->form_validation->set_rules('nilai_perolehan','nilai perolehan','trim');
        $this->form_validation->set_rules('gambar_img','gambar img','trim');
        $this->form_validation->set_rules('qrcode','qrcode','trim');
        $this->form_validation->set_rules('pegawai_id','pegawai id','trim');
        $this->form_validation->set_rules('ruangan_id','ruangan id','trim');
        $this->form_validation->set_rules('kondisi_id','kondisi id','trim');
        $this->form_validation->set_rules('keterangan','keterangan','trim');
        $this->form_validation->set_rules('status','status','trim|required');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $newId = getKey($this->jwt->user_id);
            if($this->input->post('kode_tugu_titik_kontrol')==''){
                $id_kode_alat=date('ymdhis').$newId;
            }else{
                $id_kode_alat=$this->input->post('kode_tugu_titik_kontrol');
            }
            $data = array(
                        'id_data_tugu_titik_kontrol' => $id_kode_alat,
                        'kode_alat_bantu' => $this->input->post('kode_alat_bantu'),
                        'kode_tugu_titik_kontrol' => $id_kode_alat,
                        'kode_lokasi' => $this->input->post('kode_lokasi'),
                        'shb_sub_sub_rincian_objek_id' => $this->input->post('shb_sub_sub_rincian_objek_id'),
                        'no_register' => $this->input->post('no_register'),
                        'nama_tugu_titik_kontrol' => $this->input->post('nama_tugu_titik_kontrol'),
                        'letak' => $this->input->post('letak'),
                        'luas_tanah' => $this->input->post('luas_tanah'),
                        'luas_bangunan' => $this->input->post('luas_bangunan'),
                        'kontruksi' => $this->input->post('kontruksi'),
                        'tingkat' => $this->input->post('tingkat'),
                        'pondasi' => $this->input->post('pondasi'),
                        'lantai' => $this->input->post('lantai'),
                        'dinding' => $this->input->post('dinding'),
                        'plafon' => $this->input->post('plafon'),
                        'atap' => $this->input->post('atap'),
                        'tahun_pembuatan' => $this->input->post('tahun_pembuatan'),
                        'tahun_perolehan' => $this->input->post('tahun_perolehan'),
                        'jumlah' => $this->input->post('jumlah'),
                        'satuan' => $this->input->post('satuan'),
                        'asal_usul' => $this->input->post('asal_usul'),
                        'nilai_baru' => $this->input->post('nilai_baru'),
                        'nilai_perolehan' => $this->input->post('nilai_perolehan'),
                        'status' => $this->input->post('status'),
                        'qrcode'   => $id_kode_alat.'.png',
                        'pegawai_id' => $this->input->post('pegawai_id'),
                        'ruangan_id' => $this->input->post('ruangan'),
                        'kondisi_id' => $this->input->post('kondisi_id'),
                        'keterangan' => $this->input->post('keterangan'),
                        
                    );

            if (!empty($_FILES['image']['name']) ) 
            {
                $this->load->model('m_public_function');
                $upload_result = $this->m_public_function->doupload('data_tugu_titik_kontrol_gambar');
                if ($upload_result['success']) 
                {
                    $data['gambar_tugu_img'] = $upload_result['data']['file_name'];
                } 
                else 
                {
                    $data['gambar_tugu_img'] = '';
                    $res['message'] = $upload_result['message'];
                }
            }
        
            if ($this->dataTuguTitikKontrolModel->insert_data($data))
            {
                $this->qr($id_kode_alat);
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
        $row = $this->dataTuguTitikKontrolModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_data_tugu_titik_kontrol'] = $row->id_data_tugu_titik_kontrol;
            $this->template('DataTuguTitikKontrol/vEdit',$data);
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

        $id = $this->input->post('id_data_tugu_titik_kontrol');
        $this->form_validation->set_rules('id_data_tugu_titik_kontrol','id data tugu titik kontrol','required');
        $this->form_validation->set_rules('kode_alat_bantu','kode alat bantu','trim');
        $this->form_validation->set_rules('kode_tugu_titik_kontrol','kode tugu titik kontrol','trim');
        $this->form_validation->set_rules('kode_lokasi','kode lokasi','trim');
        $this->form_validation->set_rules('shb_sub_sub_rincian_objek_id','shb sub sub rincian objek id','trim');
        $this->form_validation->set_rules('no_register','no register','trim');
        $this->form_validation->set_rules('nama_tugu_titik_kontrol','nama tugu titik kontrol','trim');
        $this->form_validation->set_rules('letak','letak','trim');
        $this->form_validation->set_rules('luas_tanah','luas tanah','trim');
        $this->form_validation->set_rules('luas_bangunan','luas bangunan','trim');
        $this->form_validation->set_rules('kontruksi','kontruksi','trim');
        $this->form_validation->set_rules('tingkat','tingkat','trim');
        $this->form_validation->set_rules('pondasi','pondasi','trim');
        $this->form_validation->set_rules('lantai','lantai','trim');
        $this->form_validation->set_rules('dinding','dinding','trim');
        $this->form_validation->set_rules('plafon','plafon','trim');
        $this->form_validation->set_rules('atap','atap','trim');
        $this->form_validation->set_rules('tahun_pembuatan','tahun pembuatan','trim');
        $this->form_validation->set_rules('tahun_perolehan','tahun perolehan','trim');
        $this->form_validation->set_rules('jumlah','jumlah','trim');
        $this->form_validation->set_rules('satuan','satuan','trim');
        $this->form_validation->set_rules('asal_usul','asal usul','trim');
        $this->form_validation->set_rules('nilai_baru','nilai baru','trim');
        $this->form_validation->set_rules('nilai_perolehan','nilai perolehan','trim');
        $this->form_validation->set_rules('gambar_img','gambar img','trim');
        $this->form_validation->set_rules('qrcode','qrcode','trim');
        $this->form_validation->set_rules('pegawai_id','pegawai id','trim');
        $this->form_validation->set_rules('ruangan_id','ruangan id','trim');
        $this->form_validation->set_rules('kondisi_id','kondisi id','trim');
        $this->form_validation->set_rules('keterangan','keterangan','trim');
        $this->form_validation->set_rules('status','status','trim|required');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $newId = getKey($this->jwt->user_id);
            if($this->input->post('kode_tugu_titik_kontrol')==''){
                $id_kode_alat=date('ymdhis').$newId;
            }else{
                $id_kode_alat=$this->input->post('kode_tugu_titik_kontrol');
            }
            $data = array(
                        'kode_alat_bantu' => $this->input->post('kode_alat_bantu'),
                        'kode_tugu_titik_kontrol' => $id_kode_alat,
                        'kode_lokasi' => $this->input->post('kode_lokasi'),
                        'shb_sub_sub_rincian_objek_id' => $this->input->post('shb_sub_sub_rincian_objek_id'),
                        'no_register' => $this->input->post('no_register'),
                        'nama_tugu_titik_kontrol' => $this->input->post('nama_tugu_titik_kontrol'),
                        'letak' => $this->input->post('letak'),
                        'luas_tanah' => $this->input->post('luas_tanah'),
                        'luas_bangunan' => $this->input->post('luas_bangunan'),
                        'kontruksi' => $this->input->post('kontruksi'),
                        'tingkat' => $this->input->post('tingkat'),
                        'pondasi' => $this->input->post('pondasi'),
                        'lantai' => $this->input->post('lantai'),
                        'dinding' => $this->input->post('dinding'),
                        'plafon' => $this->input->post('plafon'),
                        'atap' => $this->input->post('atap'),
                        'tahun_pembuatan' => $this->input->post('tahun_pembuatan'),
                        'tahun_perolehan' => $this->input->post('tahun_perolehan'),
                        'jumlah' => $this->input->post('jumlah'),
                        'satuan' => $this->input->post('satuan'),
                        'asal_usul' => $this->input->post('asal_usul'),
                        'nilai_baru' => $this->input->post('nilai_baru'),
                        'nilai_perolehan' => $this->input->post('nilai_perolehan'),
                        'qrcode' => $this->input->post('qrcode'),
                        'pegawai_id' => $this->input->post('pegawai_id'),
                        'ruangan_id' => $this->input->post('ruangan'),
                        'kondisi_id' => $this->input->post('kondisi_id'),
                        'keterangan' => $this->input->post('keterangan'),
                        'status' => $this->input->post('status'),
                    );

            if (!empty($_FILES['image']['name']) ) 
            {
                $this->load->model('m_public_function');
                $upload_result = $this->m_public_function->doupload('data_tugu_titik_kontrol_gambar');
                if ($upload_result['success']) 
                {
                    $data['gambar_img'] = $upload_result['data']['file_name'];
                }
                else 
                {
                    $data['gambar_img'] = '';
                    $res['message'] = $upload_result['message'];
                }
            }
        

            $row = $this->dataTuguTitikKontrolModel->get($id);
            if ($row) 
            {
                if ($this->dataTuguTitikKontrolModel->update($data, $id))
                {
                    if (!empty($_FILES['image']['name']) ) delete_image('data_tugu_titik_kontrol_gambar/'.$row->gambar_img);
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
            $row = $this->dataTuguTitikKontrolModel->get($id);

            if ($row) {
                $this->dataTuguTitikKontrolModel->delete($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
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
    

}

/* End of file DataTuguTitikKontrol.php */
/* Location: ./application/controllers/DataTuguTitikKontrol.php */
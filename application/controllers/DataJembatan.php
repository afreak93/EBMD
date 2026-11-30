<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class DataJembatan extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'DataJembatan';
        $this->areaUrl = site_url('dataJembatan/');
        
        $this->load->model([
            'dataJembatanModel',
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
        
        $this->template('DataJembatan/vList');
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

        $t = $this->dataJembatanModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_data_jembatan;
                $disabled = '';
                if ($this->jwt->group_id != 1) {
                    $disabled = 'disabled';
                }

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" '.$disabled.' /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
					btnRead($id, $d->kode_alat_bantu),
					$d->kode_jembatan,
					$d->{$this->masterLokasiModel->label},
					$d->{$this->shbSubSubRincianObjekModel->label},
					$d->no_register,
					$d->nama_jembatan,
					$d->letak,
					$d->panjang,
					$d->tahun_pembuatan,
					$d->tahun_perolehan,
					$d->jumlah,
					$d->satuan,
					$d->asal_usul,
					idr($d->nilai_baru),
					idr($d->nilai_perolehan),
					'<a data-fancybox="gallery" href="'. load_image("data_jembatan_gambar_jembatan/".$d->gambar_jembatan_img) .'" target="_blank">
                        <img style="max-width: 50px; max-height: 50px;" src="'. load_image("data_jembatan_gambar_jembatan/".$d->gambar_jembatan_img, "thumb") .'"  title="Klik untuk perbesar gambar" alt="image"> </a>',
					$d->{$this->pegawaiModel->label},
					$d->{$this->masterRuanganModel->label},
					$d->{$this->masterKondisiModel->label},
					$d->status,
					$d->keterangan,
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

        $row = $this->dataJembatanModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $this->template('DataJembatan/vRead',$data);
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
        $this->template('DataJembatan/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('kode_alat_bantu','kode alat bantu','trim');
        $this->form_validation->set_rules('kode_jembatan','kode jembatan','trim');
        $this->form_validation->set_rules('kode_lokasi','kode lokasi','trim');
        $this->form_validation->set_rules('shb_sub_sub_rincian_objek_id','shb sub sub rincian objek id','trim');
        $this->form_validation->set_rules('no_register','no register','trim');
        $this->form_validation->set_rules('nama_jembatan','nama jembatan','trim');
        $this->form_validation->set_rules('letak','letak','trim');
        $this->form_validation->set_rules('panjang','panjang','trim');
        $this->form_validation->set_rules('tahun_pembuatan','tahun pembuatan','trim');
        $this->form_validation->set_rules('tahun_perolehan','tahun perolehan','trim');
        $this->form_validation->set_rules('jumlah','jumlah','trim');
        $this->form_validation->set_rules('satuan','satuan','trim');
        $this->form_validation->set_rules('asal_usul','asal usul','trim');
        $this->form_validation->set_rules('nilai_baru','nilai baru','trim');
        $this->form_validation->set_rules('nilai_perolehan','nilai perolehan','trim');
        $this->form_validation->set_rules('gambar_jembatan_img','gambar jembatan img','trim');
        $this->form_validation->set_rules('pegawai_id','pegawai id','trim');
        $this->form_validation->set_rules('ruangan_id','ruangan id','trim');
        $this->form_validation->set_rules('kondisi_id','kondisi id','trim');
        $this->form_validation->set_rules('status','status','trim|required');
        $this->form_validation->set_rules('keterangan','keterangan','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $newId = getKey($this->jwt->user_id);
            if($this->input->post('kode_jembatan')==''){
                $id_kode_alat=date('ymdhis').$newId;
            }else{
                $id_kode_alat=$this->input->post('kode_jembatan');
            }
            $data = array(
                        'id_data_jembatan' => $id_kode_alat,
                        'kode_alat_bantu' => $id_kode_alat,
                        'kode_jembatan' => $id_kode_alat,
                        'kode_lokasi' => $this->input->post('kode_lokasi'),
                        'shb_sub_sub_rincian_objek_id' => $this->input->post('shb_sub_sub_rincian_objek_id'),
                        'no_register' => $this->input->post('no_register'),
                        'nama_jembatan' => $this->input->post('nama_jembatan'),
                        'letak' => $this->input->post('letak'),
                        'panjang' => $this->input->post('panjang'),
                        'tahun_pembuatan' => $this->input->post('tahun_pembuatan'),
                        'tahun_perolehan' => $this->input->post('tahun_perolehan'),
                        'jumlah' => $this->input->post('jumlah'),
                        'satuan' => $this->input->post('satuan'),
                        'asal_usul' => $this->input->post('asal_usul'),
                        'nilai_baru' => $this->input->post('nilai_baru'),
                        'nilai_perolehan' => $this->input->post('nilai_perolehan'),
                        'pegawai_id' => $this->input->post('pegawai_id'),
                        'ruangan_id' => $this->input->post('ruangan'),
                        'kondisi_id' => $this->input->post('kondisi_id'),
                        'status' => $this->input->post('status'),
                        'keterangan' => $this->input->post('keterangan'),
                    );

            if (!empty($_FILES['image']['name']) ) 
            {
                $this->load->model('m_public_function');
                $upload_result = $this->m_public_function->doupload('data_jembatan_gambar_jembatan');
                if ($upload_result['success']) 
                {
                    $data['gambar_jembatan_img'] = $upload_result['data']['file_name'];
                } 
                else 
                {
                    $data['gambar_jembatan_img'] = '';
                    $res['message'] = $upload_result['message'];
                }
            }
        
            if ($this->dataJembatanModel->insert_data($data))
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
        $row = $this->dataJembatanModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_data_jembatan'] = $row->id_data_jembatan;
            $this->template('DataJembatan/vEdit',$data);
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

        $id = $this->input->post('id_data_jembatan');
        $this->form_validation->set_rules('id_data_jembatan','id data jembatan','required');
        $this->form_validation->set_rules('kode_alat_bantu','kode alat bantu','trim');
        $this->form_validation->set_rules('kode_jembatan','kode jembatan','trim');
        $this->form_validation->set_rules('kode_lokasi','kode lokasi','trim');
        $this->form_validation->set_rules('shb_sub_sub_rincian_objek_id','shb sub sub rincian objek id','trim');
        $this->form_validation->set_rules('no_register','no register','trim');
        $this->form_validation->set_rules('nama_jembatan','nama jembatan','trim');
        $this->form_validation->set_rules('letak','letak','trim');
        $this->form_validation->set_rules('panjang','panjang','trim');
        $this->form_validation->set_rules('tahun_pembuatan','tahun pembuatan','trim');
        $this->form_validation->set_rules('tahun_perolehan','tahun perolehan','trim');
        $this->form_validation->set_rules('jumlah','jumlah','trim');
        $this->form_validation->set_rules('satuan','satuan','trim');
        $this->form_validation->set_rules('asal_usul','asal usul','trim');
        $this->form_validation->set_rules('nilai_baru','nilai baru','trim');
        $this->form_validation->set_rules('nilai_perolehan','nilai perolehan','trim');
        $this->form_validation->set_rules('gambar_jembatan_img','gambar jembatan img','trim');
        $this->form_validation->set_rules('pegawai_id','pegawai id','trim');
        $this->form_validation->set_rules('ruangan_id','ruangan id','trim');
        $this->form_validation->set_rules('kondisi_id','kondisi id','trim');
        $this->form_validation->set_rules('status','status','trim|required');
        $this->form_validation->set_rules('keterangan','keterangan','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'kode_alat_bantu' => $this->input->post('kode_alat_bantu'),
                        'kode_jembatan' => $this->input->post('kode_jembatan'),
                        'kode_lokasi' => $this->input->post('kode_lokasi'),
                        'shb_sub_sub_rincian_objek_id' => $this->input->post('shb_sub_sub_rincian_objek_id'),
                        'no_register' => $this->input->post('no_register'),
                        'nama_jembatan' => $this->input->post('nama_jembatan'),
                        'letak' => $this->input->post('letak'),
                        'panjang' => $this->input->post('panjang'),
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
                        'status' => $this->input->post('status'),
                        'keterangan' => $this->input->post('keterangan'),
                        'status' => $this->input->post('status')
                    );

            if (!empty($_FILES['image']['name']) ) 
            {
                $this->load->model('m_public_function');
                $upload_result = $this->m_public_function->doupload('data_jembatan_gambar_jembatan');
                if ($upload_result['success']) 
                {
                    $data['gambar_jembatan_img'] = $upload_result['data']['file_name'];
                }
                else 
                {
                    $data['gambar_jembatan_img'] = '';
                    $res['message'] = $upload_result['message'];
                }
            }
        

            $row = $this->dataJembatanModel->get($id);
            if ($row) 
            {
                if ($this->dataJembatanModel->update($data, $id))
                {
                    if (!empty($_FILES['image']['name']) ) delete_image('data_jembatan_gambar_jembatan/'.$row->gambar_jembatan_img);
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
            $row = $this->dataJembatanModel->get($id);

            if ($row) {
                $this->dataJembatanModel->delete($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }
    

}

/* End of file DataJembatan.php */
/* Location: ./application/controllers/DataJembatan.php */
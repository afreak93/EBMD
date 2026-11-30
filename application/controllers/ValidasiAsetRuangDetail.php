<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class ValidasiAsetRuangDetail extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'ValidasiAsetRuangDetail';
        $this->areaUrl = site_url('validasiAsetRuangDetail/');
        
        $this->load->model([
            'validasiAsetRuangDetailModel',
			'validasiAsetRuangModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('ValidasiAsetRuangDetail/vList');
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

        $t = $this->validasiAsetRuangDetailModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_validasi_aset_ruang_detail;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
					btnRead($id, $d->{$this->validasiAsetRuangModel->label}),
					$d->qrcode_aset,
					$d->kondisi,
					$d->ada,
					$d->keterangan,
					$d->foto,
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

        $row = $this->validasiAsetRuangDetailModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $this->template('ValidasiAsetRuangDetail/vRead',$data);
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
        $this->template('ValidasiAsetRuangDetail/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('validasi_aset_ruang_id','validasi aset ruang id','trim');
        $this->form_validation->set_rules('qrcode_aset','qrcode aset','trim');
        $this->form_validation->set_rules('kondisi','kondisi','trim');
        $this->form_validation->set_rules('ada','ada','trim');
        $this->form_validation->set_rules('keterangan','keterangan','trim');
        $this->form_validation->set_rules('foto','foto','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'validasi_aset_ruang_id' => $this->input->post('validasi_aset_ruang_id'),
                        'qrcode_aset' => $this->input->post('qrcode_aset'),
                        'kondisi' => $this->input->post('kondisi'),
                        'ada' => $this->input->post('ada'),
                        'keterangan' => $this->input->post('keterangan'),
                        'foto' => $this->input->post('foto'),
                    );
            if ($this->validasiAsetRuangDetailModel->insert($data))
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
        $row = $this->validasiAsetRuangDetailModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_validasi_aset_ruang_detail'] = $row->id_validasi_aset_ruang_detail;
            $this->template('ValidasiAsetRuangDetail/vEdit',$data);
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

        $id = $this->input->post('id_validasi_aset_ruang_detail');
        $this->form_validation->set_rules('id_validasi_aset_ruang_detail','id validasi aset ruang detail','required');
        $this->form_validation->set_rules('validasi_aset_ruang_id','validasi aset ruang id','trim');
        $this->form_validation->set_rules('qrcode_aset','qrcode aset','trim');
        $this->form_validation->set_rules('kondisi','kondisi','trim');
        $this->form_validation->set_rules('ada','ada','trim');
        $this->form_validation->set_rules('keterangan','keterangan','trim');
        $this->form_validation->set_rules('foto','foto','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'validasi_aset_ruang_id' => $this->input->post('validasi_aset_ruang_id'),
                        'qrcode_aset' => $this->input->post('qrcode_aset'),
                        'kondisi' => $this->input->post('kondisi'),
                        'ada' => $this->input->post('ada'),
                        'keterangan' => $this->input->post('keterangan'),
                        'foto' => $this->input->post('foto'),
                    );

            $row = $this->validasiAsetRuangDetailModel->get($id);
            if ($row) 
            {
                if ($this->validasiAsetRuangDetailModel->update($data, $id))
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
            $row = $this->validasiAsetRuangDetailModel->get($id);

            if ($row) {
                $this->validasiAsetRuangDetailModel->delete($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }
    

}

/* End of file ValidasiAsetRuangDetail.php */
/* Location: ./application/controllers/ValidasiAsetRuangDetail.php */
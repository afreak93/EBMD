<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class AladhineSpjNonStTujuan extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'AladhineSpjNonStTujuan';
        $this->areaUrl = site_url('aladhineSpjNonStTujuan/');
        
        $this->load->model([
            'aladhineSpjNonStTujuanModel',
			'aladhineSpjModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('AladhineSpjNonStTujuan/vList');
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

        $t = $this->aladhineSpjNonStTujuanModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_aladhine_spj_non_st_tujuan;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
					btnRead($id, $d->{$this->aladhineSpjModel->label}),
					$d->master_rekanan_id,
					$d->nama_penerima,
					$d->npwp,
					$d->nama_rek_bank,
					$d->no_rek_bank,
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

        $row = $this->aladhineSpjNonStTujuanModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $this->template('AladhineSpjNonStTujuan/vRead',$data);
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
        $this->template('AladhineSpjNonStTujuan/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('aladhine_spj_id','aladhine spj id','trim');
        $this->form_validation->set_rules('master_rekanan_id','master rekanan id','trim');
        $this->form_validation->set_rules('nama_penerima','nama penerima','trim');
        $this->form_validation->set_rules('npwp','npwp','trim');
        $this->form_validation->set_rules('nama_rek_bank','nama rek bank','trim');
        $this->form_validation->set_rules('no_rek_bank','no rek bank','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'aladhine_spj_id' => $this->input->post('aladhine_spj_id'),
                        'master_rekanan_id' => $this->input->post('master_rekanan_id'),
                        'nama_penerima' => $this->input->post('nama_penerima'),
                        'npwp' => $this->input->post('npwp'),
                        'nama_rek_bank' => $this->input->post('nama_rek_bank'),
                        'no_rek_bank' => $this->input->post('no_rek_bank'),
                    );
            if ($this->aladhineSpjNonStTujuanModel->insert($data))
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
        $row = $this->aladhineSpjNonStTujuanModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_aladhine_spj_non_st_tujuan'] = $row->id_aladhine_spj_non_st_tujuan;
            $this->template('AladhineSpjNonStTujuan/vEdit',$data);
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

        $id = $this->input->post('id_aladhine_spj_non_st_tujuan');
        $this->form_validation->set_rules('id_aladhine_spj_non_st_tujuan','id aladhine spj non st tujuan','required');
        $this->form_validation->set_rules('aladhine_spj_id','aladhine spj id','trim');
        $this->form_validation->set_rules('master_rekanan_id','master rekanan id','trim');
        $this->form_validation->set_rules('nama_penerima','nama penerima','trim');
        $this->form_validation->set_rules('npwp','npwp','trim');
        $this->form_validation->set_rules('nama_rek_bank','nama rek bank','trim');
        $this->form_validation->set_rules('no_rek_bank','no rek bank','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'aladhine_spj_id' => $this->input->post('aladhine_spj_id'),
                        'master_rekanan_id' => $this->input->post('master_rekanan_id'),
                        'nama_penerima' => $this->input->post('nama_penerima'),
                        'npwp' => $this->input->post('npwp'),
                        'nama_rek_bank' => $this->input->post('nama_rek_bank'),
                        'no_rek_bank' => $this->input->post('no_rek_bank'),
                    );

            $row = $this->aladhineSpjNonStTujuanModel->get($id);
            if ($row) 
            {
                if ($this->aladhineSpjNonStTujuanModel->update($data, $id))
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
            $row = $this->aladhineSpjNonStTujuanModel->get($id);

            if ($row) {
                $this->aladhineSpjNonStTujuanModel->delete($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }
    

}

/* End of file AladhineSpjNonStTujuan.php */
/* Location: ./application/controllers/AladhineSpjNonStTujuan.php */
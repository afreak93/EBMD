<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class AladhineSpjNonStRincian extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'AladhineSpjNonStRincian';
        $this->areaUrl = site_url('aladhineSpjNonStRincian/');
        
        $this->load->model([
            'aladhineSpjNonStRincianModel',
			'aladhineSpjModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('AladhineSpjNonStRincian/vList');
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

        $t = $this->aladhineSpjNonStRincianModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_aladhine_spj_non_st_rincian;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
					btnRead($id, $d->{$this->aladhineSpjModel->label}),
					$d->kd_rekening,
					$d->uraian,
					$d->jumlah,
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

        $row = $this->aladhineSpjNonStRincianModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $this->template('AladhineSpjNonStRincian/vRead',$data);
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
        $this->template('AladhineSpjNonStRincian/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('aladhine_spj_id','aladhine spj id','trim');
        $this->form_validation->set_rules('kd_rekening','kd rekening','trim');
        $this->form_validation->set_rules('uraian','uraian','trim');
        $this->form_validation->set_rules('jumlah','jumlah','trim|integer');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'aladhine_spj_id' => $this->input->post('aladhine_spj_id'),
                        'kd_rekening' => $this->input->post('kd_rekening'),
                        'uraian' => $this->input->post('uraian'),
                        'jumlah' => $this->input->post('jumlah'),
                    );
            if ($this->aladhineSpjNonStRincianModel->insert($data))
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
        $row = $this->aladhineSpjNonStRincianModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_aladhine_spj_non_st_rincian'] = $row->id_aladhine_spj_non_st_rincian;
            $this->template('AladhineSpjNonStRincian/vEdit',$data);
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

        $id = $this->input->post('id_aladhine_spj_non_st_rincian');
        $this->form_validation->set_rules('id_aladhine_spj_non_st_rincian','id aladhine spj non st rincian','required');
        $this->form_validation->set_rules('aladhine_spj_id','aladhine spj id','trim');
        $this->form_validation->set_rules('kd_rekening','kd rekening','trim');
        $this->form_validation->set_rules('uraian','uraian','trim');
        $this->form_validation->set_rules('jumlah','jumlah','trim|integer');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'aladhine_spj_id' => $this->input->post('aladhine_spj_id'),
                        'kd_rekening' => $this->input->post('kd_rekening'),
                        'uraian' => $this->input->post('uraian'),
                        'jumlah' => $this->input->post('jumlah'),
                    );

            $row = $this->aladhineSpjNonStRincianModel->get($id);
            if ($row) 
            {
                if ($this->aladhineSpjNonStRincianModel->update($data, $id))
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
            $row = $this->aladhineSpjNonStRincianModel->get($id);

            if ($row) {
                $this->aladhineSpjNonStRincianModel->delete($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }
    

}

/* End of file AladhineSpjNonStRincian.php */
/* Location: ./application/controllers/AladhineSpjNonStRincian.php */
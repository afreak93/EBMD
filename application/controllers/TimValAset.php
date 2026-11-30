<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class TimValAset extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'TimValAset';
        $this->areaUrl = site_url('timValAset/');
        
        $this->load->model([
            'timValAsetModel',
			'masterLokasiModel',
			'pegawaiModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('TimValAset/vList');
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

        $t = $this->timValAsetModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_tim_val_aset;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
					btnRead($id, $d->{$this->masterLokasiModel->label}),
					$d->{$this->pegawaiModel->label},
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

        $row = $this->timValAsetModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $this->template('TimValAset/vRead',$data);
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
        $this->template('TimValAset/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('master_lokasi_id','master lokasi id','trim');
        $this->form_validation->set_rules('pegawai_id','pegawai id','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'master_lokasi_id' => $this->input->post('master_lokasi_id'),
                        'pegawai_id' => $this->input->post('pegawai_id'),
                    );
            if ($this->timValAsetModel->insert($data))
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
        $row = $this->timValAsetModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_tim_val_aset'] = $row->id_tim_val_aset;
            $this->template('TimValAset/vEdit',$data);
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

        $id = $this->input->post('id_tim_val_aset');
        $this->form_validation->set_rules('id_tim_val_aset','id tim val aset','required');
        $this->form_validation->set_rules('master_lokasi_id','master lokasi id','trim');
        $this->form_validation->set_rules('pegawai_id','pegawai id','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'master_lokasi_id' => $this->input->post('master_lokasi_id'),
                        'pegawai_id' => $this->input->post('pegawai_id'),
                    );

            $row = $this->timValAsetModel->get($id);
            if ($row) 
            {
                if ($this->timValAsetModel->update($data, $id))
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
            $row = $this->timValAsetModel->get($id);

            if ($row) {
                $this->timValAsetModel->delete($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }
    

}

/* End of file TimValAset.php */
/* Location: ./application/controllers/TimValAset.php */
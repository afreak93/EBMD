<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class Satker extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'Satker';
        $this->areaUrl = site_url('satker/');
        
        $this->load->model([
            'satkerModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('Satker/vList');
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

        $t = $this->satkerModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_satker;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
					btnRead($id, $d->kode_sipd),
					$d->nama_satker,
					$d->is_satker_pemkab,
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

        $row = $this->satkerModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $this->template('Satker/vRead',$data);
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
        $this->template('Satker/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('kode_sipd','kode sipd','trim');
        $this->form_validation->set_rules('nama_satker','nama satker','trim');
        $this->form_validation->set_rules('is_satker_pemkab','is satker pemkab','trim|required');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'kode_sipd' => $this->input->post('kode_sipd'),
                        'nama_satker' => $this->input->post('nama_satker'),
                        'is_satker_pemkab' => $this->input->post('is_satker_pemkab'),
                    );
            if ($this->satkerModel->insert($data))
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
        $row = $this->satkerModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_satker'] = $row->id_satker;
            $this->template('Satker/vEdit',$data);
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

        $id = $this->input->post('id_satker');
        $this->form_validation->set_rules('id_satker','id satker','required');
        $this->form_validation->set_rules('kode_sipd','kode sipd','trim');
        $this->form_validation->set_rules('nama_satker','nama satker','trim');
        $this->form_validation->set_rules('is_satker_pemkab','is satker pemkab','trim|required');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'kode_sipd' => $this->input->post('kode_sipd'),
                        'nama_satker' => $this->input->post('nama_satker'),
                        'is_satker_pemkab' => $this->input->post('is_satker_pemkab'),
                    );

            $row = $this->satkerModel->get($id);
            if ($row) 
            {
                if ($this->satkerModel->update($data, $id))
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
            $row = $this->satkerModel->get($id);

            if ($row) {
                $this->satkerModel->delete($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }
    

}

/* End of file Satker.php */
/* Location: ./application/controllers/Satker.php */
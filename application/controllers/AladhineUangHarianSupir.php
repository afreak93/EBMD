<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class AladhineUangHarianSupir extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'Uang Harian Supir';
        $this->areaUrl = site_url('aladhineUangHarianSupir/');
        
        $this->load->model([
            'aladhineUangHarianSupirModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('AladhineUangHarianSupir/vList');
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

        $t = $this->aladhineUangHarianSupirModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_aladhine_uang_harian_supir;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
					btnRead($id, $d->wilayah),
					idr($d->uang_harian),
					idr($d->uang_tambahan),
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

        $row = $this->aladhineUangHarianSupirModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $this->template('AladhineUangHarianSupir/vRead',$data);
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
        $this->template('AladhineUangHarianSupir/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('wilayah','wilayah','trim');
        $this->form_validation->set_rules('uang_harian','uang harian','trim|integer');
        $this->form_validation->set_rules('uang_tambahan','uang tambahan','trim|integer');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'wilayah' => $this->input->post('wilayah'),
                        'uang_harian' => $this->input->post('uang_harian'),
                        'uang_tambahan' => $this->input->post('uang_tambahan'),
                    );
            if ($this->aladhineUangHarianSupirModel->insert($data))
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
        $row = $this->aladhineUangHarianSupirModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_aladhine_uang_harian_supir'] = $row->id_aladhine_uang_harian_supir;
            $this->template('AladhineUangHarianSupir/vEdit',$data);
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

        $id = $this->input->post('id_aladhine_uang_harian_supir');
        $this->form_validation->set_rules('id_aladhine_uang_harian_supir','id aladhine uang harian supir','required');
        $this->form_validation->set_rules('wilayah','wilayah','trim');
        $this->form_validation->set_rules('uang_harian','uang harian','trim|integer');
        $this->form_validation->set_rules('uang_tambahan','uang tambahan','trim|integer');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'wilayah' => $this->input->post('wilayah'),
                        'uang_harian' => $this->input->post('uang_harian'),
                        'uang_tambahan' => $this->input->post('uang_tambahan'),
                    );

            $row = $this->aladhineUangHarianSupirModel->get($id);
            if ($row) 
            {
                if ($this->aladhineUangHarianSupirModel->update($data, $id))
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
            $row = $this->aladhineUangHarianSupirModel->get($id);

            if ($row) {
                $this->aladhineUangHarianSupirModel->delete($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }
    

}

/* End of file AladhineUangHarianSupir.php */
/* Location: ./application/controllers/AladhineUangHarianSupir.php */
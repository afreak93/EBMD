<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class AladhineJadwalLibur extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'AladhineJadwalLibur';
        $this->areaUrl = site_url('aladhineJadwalLibur/');
        
        $this->load->model([
            'aladhineJadwalLiburModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('AladhineJadwalLibur/vList');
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

        $t = $this->aladhineJadwalLiburModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_aladhine_jadwal_libur;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
					btnRead($id, $d->tgl_libur),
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

        $row = $this->aladhineJadwalLiburModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $this->template('AladhineJadwalLibur/vRead',$data);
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
        $this->template('AladhineJadwalLibur/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
		if(!empty($this->input->post('tgl_libur')))
        $this->form_validation->set_rules('tgl_libur','tgl libur','trim|callback_check_date_format');
        $this->form_validation->set_rules('keterangan','keterangan','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'tgl_libur' => sys_date($this->input->post('tgl_libur')),
                        'keterangan' => $this->input->post('keterangan'),
                    );
            if ($this->aladhineJadwalLiburModel->insert($data))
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
        $row = $this->aladhineJadwalLiburModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_aladhine_jadwal_libur'] = $row->id_aladhine_jadwal_libur;
            $this->template('AladhineJadwalLibur/vEdit',$data);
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

        $id = $this->input->post('id_aladhine_jadwal_libur');
        $this->form_validation->set_rules('id_aladhine_jadwal_libur','id aladhine jadwal libur','required');
		if(!empty($this->input->post('tgl_libur')))
        $this->form_validation->set_rules('tgl_libur','tgl libur','trim|callback_check_date_format');
        $this->form_validation->set_rules('keterangan','keterangan','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'tgl_libur' => sys_date($this->input->post('tgl_libur')),
                        'keterangan' => $this->input->post('keterangan'),
                    );

            $row = $this->aladhineJadwalLiburModel->get($id);
            if ($row) 
            {
                if ($this->aladhineJadwalLiburModel->update($data, $id))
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
            $row = $this->aladhineJadwalLiburModel->get($id);

            if ($row) {
                $this->aladhineJadwalLiburModel->delete($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }
    

}

/* End of file AladhineJadwalLibur.php */
/* Location: ./application/controllers/AladhineJadwalLibur.php */
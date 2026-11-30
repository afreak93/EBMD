<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class MasterDataAset extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'MasterDataAset';
        $this->areaUrl = site_url('masterDataAset/');
        
        $this->load->model([
            'masterDataAsetModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('MasterDataAset/vList');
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

        $t = $this->masterDataAsetModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_master_data_aset;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
					btnRead($id, $d->kode_data),
					$d->nama_data_aset,
					$d->tipe_data,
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

        $row = $this->masterDataAsetModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $this->template('MasterDataAset/vRead',$data);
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
        $this->template('MasterDataAset/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('kode_data','kode data','trim');
        $this->form_validation->set_rules('nama_data_aset','nama data aset','trim');
        $this->form_validation->set_rules('tipe_data','tipe data','trim');
        $this->form_validation->set_rules('keterangan','keterangan','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'kode_data' => $this->input->post('kode_data'),
                        'nama_data_aset' => $this->input->post('nama_data_aset'),
                        'tipe_data' => $this->input->post('tipe_data'),
                        'keterangan' => $this->input->post('keterangan'),
                    );
            if ($this->masterDataAsetModel->insert($data))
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
        $row = $this->masterDataAsetModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_master_data_aset'] = $row->id_master_data_aset;
            $this->template('MasterDataAset/vEdit',$data);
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

        $id = $this->input->post('id_master_data_aset');
        $this->form_validation->set_rules('id_master_data_aset','id master data aset','required');
        $this->form_validation->set_rules('kode_data','kode data','trim');
        $this->form_validation->set_rules('nama_data_aset','nama data aset','trim');
        $this->form_validation->set_rules('tipe_data','tipe data','trim');
        $this->form_validation->set_rules('keterangan','keterangan','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'kode_data' => $this->input->post('kode_data'),
                        'nama_data_aset' => $this->input->post('nama_data_aset'),
                        'tipe_data' => $this->input->post('tipe_data'),
                        'keterangan' => $this->input->post('keterangan'),
                    );

            $row = $this->masterDataAsetModel->get($id);
            if ($row) 
            {
                if ($this->masterDataAsetModel->update($data, $id))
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
            $row = $this->masterDataAsetModel->get($id);

            if ($row) {
                $this->masterDataAsetModel->delete($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }
    

}

/* End of file MasterDataAset.php */
/* Location: ./application/controllers/MasterDataAset.php */
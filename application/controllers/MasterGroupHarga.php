<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class MasterGroupHarga extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'Group Harga';
        $this->areaUrl = site_url('masterGroupHarga/');
        
        $this->load->model([
            'masterGroupHargaModel'
        ]);

        $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('MasterGroupHarga/vList');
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

        $t = $this->masterGroupHargaModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_master_group_harga;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
					btnRead($id, $d->nm_group_harga),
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

        $row = $this->masterGroupHargaModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $this->template('MasterGroupHarga/vRead',$data);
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
        $this->template('MasterGroupHarga/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('nm_group_harga','nm group harga','trim|required');
        $this->form_validation->set_rules('keterangan','keterangan','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'nm_group_harga' => $this->input->post('nm_group_harga'),
                        'keterangan' => $this->input->post('keterangan'),
                    );
            if ($this->masterGroupHargaModel->insert($data))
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
        $row = $this->masterGroupHargaModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_master_group_harga'] = $row->id_master_group_harga;
            $this->template('MasterGroupHarga/vEdit',$data);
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

        $id = $this->input->post('id_master_group_harga');
        $this->form_validation->set_rules('id_master_group_harga','id master group harga','required');
        $this->form_validation->set_rules('nm_group_harga','nm group harga','trim|required');
        $this->form_validation->set_rules('keterangan','keterangan','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'nm_group_harga' => $this->input->post('nm_group_harga'),
                        'keterangan' => $this->input->post('keterangan'),
                    );

            $row = $this->masterGroupHargaModel->get($id);
            if ($row) 
            {
                if ($this->masterGroupHargaModel->update($data, $id))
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
            $row = $this->masterGroupHargaModel->get($id);

            if ($row) {
                $this->masterGroupHargaModel->delete($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }
    

}

/* End of file MasterGroupHarga.php */
/* Location: ./application/controllers/MasterGroupHarga.php */
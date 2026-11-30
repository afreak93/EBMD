<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class MasterBarangSuplier extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'MasterBarangSuplier';
        $this->areaUrl = site_url('masterBarangSuplier/');
        
        $this->load->model([
            'masterBarangSuplierModel',
			'masterBarangModel',
			'masterSuplierModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('MasterBarangSuplier/vList');
    }

    public function getDatatable($id='')
    {
        $this->cek_read();
        
        $customActionName = $this->input->post('customActionName');
        $records          = array();

        if ($customActionName == "destroy") 
        {
            $records=$this->destroy();
        }

        $records["data"] = array();

        $t = $this->masterBarangSuplierModel->getData($id);
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_master_barang_suplier;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
					$d->{$this->masterBarangModel->label},
					$d->{$this->masterBarangModel->nm_barang},
					idr($d->harga),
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

        $row = $this->masterBarangSuplierModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $this->template('MasterBarangSuplier/vRead',$data);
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
        $this->template('MasterBarangSuplier/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('master_barang_id','master barang id','trim|required');
        $this->form_validation->set_rules('master_suplier_id','master suplier id','trim|required');
        $this->form_validation->set_rules('harga','harga','trim|required|integer');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'master_barang_id' => $this->input->post('master_barang_id'),
                        'master_suplier_id' => $this->input->post('master_suplier_id'),
                        'harga' => $this->input->post('harga'),
                    );
            if ($this->masterBarangSuplierModel->insert($data))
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
        $row = $this->masterBarangSuplierModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_master_barang_suplier'] = $row->id_master_barang_suplier;
            $this->template('MasterBarangSuplier/vEdit',$data);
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

        $id = $this->input->post('id_master_barang_suplier');
        $this->form_validation->set_rules('id_master_barang_suplier','id master barang suplier','required');
        $this->form_validation->set_rules('master_barang_id','master barang id','trim|required');
        $this->form_validation->set_rules('master_suplier_id','master suplier id','trim|required');
        $this->form_validation->set_rules('harga','harga','trim|required|integer');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'master_barang_id' => $this->input->post('master_barang_id'),
                        'master_suplier_id' => $this->input->post('master_suplier_id'),
                        'harga' => $this->input->post('harga'),
                    );

            $row = $this->masterBarangSuplierModel->get($id);
            if ($row) 
            {
                if ($this->masterBarangSuplierModel->update($data, $id))
                {
                    
                    $res['url']     = site_url('masterSuplier/read/'.$this->input->post('master_suplier_id'));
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
            $row = $this->masterBarangSuplierModel->get($id);

            if ($row) {
                $this->masterBarangSuplierModel->delete($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }
    

}

/* End of file MasterBarangSuplier.php */
/* Location: ./application/controllers/MasterBarangSuplier.php */
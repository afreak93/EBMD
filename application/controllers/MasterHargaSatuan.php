<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class MasterHargaSatuan extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'Harga Barang';
        $this->areaUrl = site_url('masterHargaSatuan/');
        
        $this->load->model([
            'masterHargaSatuanModel',
			'masterBarangModel',
			'satuanModel',
			'masterGroupHargaModel'
        ]);

        $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('MasterHargaSatuan/vList');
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

        $t = $this->masterHargaSatuanModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_master_harga_satuan;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
					btnRead($id, $d->{$this->masterBarangModel->label}),
                    $d->{$this->masterBarangModel->nm_barang},
					$d->{$this->satuanModel->label},
					$d->{$this->masterGroupHargaModel->label},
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

        $row = $this->masterHargaSatuanModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $this->template('MasterHargaSatuan/vRead',$data);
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
        $this->template('MasterHargaSatuan/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('master_barang_id','master barang id','trim|required');
        $this->form_validation->set_rules('satuan_id','satuan id','trim|required');
        $this->form_validation->set_rules('master_group_id','master group id','trim|required');
        $this->form_validation->set_rules('harga','harga','trim|required|integer');

        $cekHargaBarang=$this->masterHargaSatuanModel->cekHargaBarang($this->input->post('master_barang_id'),$this->input->post('satuan_id'),$this->input->post('master_group_id'));
        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        }elseif ($cekHargaBarang) {
            $res['message'] = 'Harga barang sudah terdaftar';
        } 
        else 
        {
            $data = array(
                        'master_barang_id' => $this->input->post('master_barang_id'),
                        'satuan_id' => $this->input->post('satuan_id'),
                        'master_group_id' => $this->input->post('master_group_id'),
                        'harga' => $this->input->post('harga'),
                    );
            if ($this->masterHargaSatuanModel->insert($data))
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
        $row = $this->masterHargaSatuanModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_master_harga_satuan'] = $row->id_master_harga_satuan;
            $this->template('MasterHargaSatuan/vEdit',$data);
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

        $id = $this->input->post('id_master_harga_satuan');
        $this->form_validation->set_rules('id_master_harga_satuan','id master harga satuan','required');
        $this->form_validation->set_rules('master_barang_id','master barang id','trim|required');
        $this->form_validation->set_rules('satuan_id','satuan id','trim|required');
        $this->form_validation->set_rules('master_group_id','master group id','trim|required');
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
                        'satuan_id' => $this->input->post('satuan_id'),
                        'master_group_id' => $this->input->post('master_group_id'),
                        'harga' => $this->input->post('harga'),
                    );

            $row = $this->masterHargaSatuanModel->get($id);
            if ($row) 
            {
                if ($this->masterHargaSatuanModel->update($data, $id))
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
            $row = $this->masterHargaSatuanModel->get($id);

            if ($row) {
                $this->masterHargaSatuanModel->delete($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }
    

}

/* End of file MasterHargaSatuan.php */
/* Location: ./application/controllers/MasterHargaSatuan.php */
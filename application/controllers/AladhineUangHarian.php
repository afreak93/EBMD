<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class AladhineUangHarian extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'Uang Harian';
        $this->areaUrl = site_url('aladhineUangHarian/');
        
        $this->load->model([
            'aladhineUangHarianModel',
			'aladhineKategoriUangHarianModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('AladhineUangHarian/vList');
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

        $t = $this->aladhineUangHarianModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_aladhine_uang_harian;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
					btnRead($id, $d->wilayah),
					idr($d->luar_kota_pns),
					idr($d->luar_kota_non_pns),
					idr($d->dalam_kota),
					idr($d->diklat),
					$d->{$this->aladhineKategoriUangHarianModel->label},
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

        $row = $this->aladhineUangHarianModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $this->template('AladhineUangHarian/vRead',$data);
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
        $this->template('AladhineUangHarian/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('wilayah','wilayah','trim');
        $this->form_validation->set_rules('luar_kota_pns','luar kota pns','trim|integer');
        $this->form_validation->set_rules('luar_kota_non_pns','luar kota non pns','trim|integer');
        $this->form_validation->set_rules('dalam_kota','dalam kota','trim|integer');
        $this->form_validation->set_rules('diklat','diklat','trim|integer');
        $this->form_validation->set_rules('aladhine_kategori_uang_harian_id','aladhine kategori uang harian id','trim|integer');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'wilayah' => $this->input->post('wilayah'),
                        'luar_kota_pns' => $this->input->post('luar_kota_pns'),
                        'luar_kota_non_pns' => $this->input->post('luar_kota_non_pns'),
                        'dalam_kota' => $this->input->post('dalam_kota'),
                        'diklat' => $this->input->post('diklat'),
                        'aladhine_kategori_uang_harian_id' => $this->input->post('aladhine_kategori_uang_harian_id'),
                    );
            if ($this->aladhineUangHarianModel->insert($data))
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
        $row = $this->aladhineUangHarianModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_aladhine_uang_harian'] = $row->id_aladhine_uang_harian;
            $this->template('AladhineUangHarian/vEdit',$data);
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

        $id = $this->input->post('id_aladhine_uang_harian');
        $this->form_validation->set_rules('id_aladhine_uang_harian','id aladhine uang harian','required');
        $this->form_validation->set_rules('wilayah','wilayah','trim');
        $this->form_validation->set_rules('luar_kota_pns','luar kota pns','trim|integer');
        $this->form_validation->set_rules('luar_kota_non_pns','luar kota non pns','trim|integer');
        $this->form_validation->set_rules('dalam_kota','dalam kota','trim|integer');
        $this->form_validation->set_rules('diklat','diklat','trim|integer');
        $this->form_validation->set_rules('aladhine_kategori_uang_harian_id','aladhine kategori uang harian id','trim|integer');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'wilayah' => $this->input->post('wilayah'),
                        'luar_kota_pns' => $this->input->post('luar_kota_pns'),
                        'luar_kota_non_pns' => $this->input->post('luar_kota_non_pns'),
                        'dalam_kota' => $this->input->post('dalam_kota'),
                        'diklat' => $this->input->post('diklat'),
                        'aladhine_kategori_uang_harian_id' => $this->input->post('aladhine_kategori_uang_harian_id'),
                    );

            $row = $this->aladhineUangHarianModel->get($id);
            if ($row) 
            {
                if ($this->aladhineUangHarianModel->update($data, $id))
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
            $row = $this->aladhineUangHarianModel->get($id);

            if ($row) {
                $this->aladhineUangHarianModel->delete($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }
    

}

/* End of file AladhineUangHarian.php */
/* Location: ./application/controllers/AladhineUangHarian.php */
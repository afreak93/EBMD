<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class AladhineSpjNonStBastPenandatangan extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'AladhineSpjNonStBastPenandatangan';
        $this->areaUrl = site_url('aladhineSpjNonStBastPenandatangan/');
        
        $this->load->model([
            'aladhineSpjNonStBastPenandatanganModel',
			'aladhineSpjModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('AladhineSpjNonStBastPenandatangan/vList');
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

        $t = $this->aladhineSpjNonStBastPenandatanganModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_aladhine_spj_non_st_bast_penandatangan;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
					btnRead($id, $d->{$this->aladhineSpjModel->label}),
					$d->nip_pb,
					$d->nama_pb,
					$d->gol_pb,
					$d->pangkat_pb,
					$d->jab_pb,
					$d->nip_pptk,
					$d->nama_pptk,
					$d->gol_pptk,
					$d->pangkat_pptk,
					$d->jab_pptk,
					$d->nip_pa,
					$d->nama_pa,
					$d->gol_pa,
					$d->pangkat_pa,
					$d->jab_pa,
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

        $row = $this->aladhineSpjNonStBastPenandatanganModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $this->template('AladhineSpjNonStBastPenandatangan/vRead',$data);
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
        $this->template('AladhineSpjNonStBastPenandatangan/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('aladhine_spj_id','aladhine spj id','trim');
        $this->form_validation->set_rules('nip_pb','nip pb','trim');
        $this->form_validation->set_rules('nama_pb','nama pb','trim');
        $this->form_validation->set_rules('gol_pb','gol pb','trim');
        $this->form_validation->set_rules('pangkat_pb','pangkat pb','trim');
        $this->form_validation->set_rules('jab_pb','jab pb','trim');
        $this->form_validation->set_rules('nip_pptk','nip pptk','trim');
        $this->form_validation->set_rules('nama_pptk','nama pptk','trim');
        $this->form_validation->set_rules('gol_pptk','gol pptk','trim');
        $this->form_validation->set_rules('pangkat_pptk','pangkat pptk','trim');
        $this->form_validation->set_rules('jab_pptk','jab pptk','trim');
        $this->form_validation->set_rules('nip_pa','nip pa','trim');
        $this->form_validation->set_rules('nama_pa','nama pa','trim');
        $this->form_validation->set_rules('gol_pa','gol pa','trim');
        $this->form_validation->set_rules('pangkat_pa','pangkat pa','trim');
        $this->form_validation->set_rules('jab_pa','jab pa','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'aladhine_spj_id' => $this->input->post('aladhine_spj_id'),
                        'nip_pb' => $this->input->post('nip_pb'),
                        'nama_pb' => $this->input->post('nama_pb'),
                        'gol_pb' => $this->input->post('gol_pb'),
                        'pangkat_pb' => $this->input->post('pangkat_pb'),
                        'jab_pb' => $this->input->post('jab_pb'),
                        'nip_pptk' => $this->input->post('nip_pptk'),
                        'nama_pptk' => $this->input->post('nama_pptk'),
                        'gol_pptk' => $this->input->post('gol_pptk'),
                        'pangkat_pptk' => $this->input->post('pangkat_pptk'),
                        'jab_pptk' => $this->input->post('jab_pptk'),
                        'nip_pa' => $this->input->post('nip_pa'),
                        'nama_pa' => $this->input->post('nama_pa'),
                        'gol_pa' => $this->input->post('gol_pa'),
                        'pangkat_pa' => $this->input->post('pangkat_pa'),
                        'jab_pa' => $this->input->post('jab_pa'),
                    );
            if ($this->aladhineSpjNonStBastPenandatanganModel->insert($data))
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
        $row = $this->aladhineSpjNonStBastPenandatanganModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_aladhine_spj_non_st_bast_penandatangan'] = $row->id_aladhine_spj_non_st_bast_penandatangan;
            $this->template('AladhineSpjNonStBastPenandatangan/vEdit',$data);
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

        $id = $this->input->post('id_aladhine_spj_non_st_bast_penandatangan');
        $this->form_validation->set_rules('id_aladhine_spj_non_st_bast_penandatangan','id aladhine spj non st bast penandatangan','required');
        $this->form_validation->set_rules('aladhine_spj_id','aladhine spj id','trim');
        $this->form_validation->set_rules('nip_pb','nip pb','trim');
        $this->form_validation->set_rules('nama_pb','nama pb','trim');
        $this->form_validation->set_rules('gol_pb','gol pb','trim');
        $this->form_validation->set_rules('pangkat_pb','pangkat pb','trim');
        $this->form_validation->set_rules('jab_pb','jab pb','trim');
        $this->form_validation->set_rules('nip_pptk','nip pptk','trim');
        $this->form_validation->set_rules('nama_pptk','nama pptk','trim');
        $this->form_validation->set_rules('gol_pptk','gol pptk','trim');
        $this->form_validation->set_rules('pangkat_pptk','pangkat pptk','trim');
        $this->form_validation->set_rules('jab_pptk','jab pptk','trim');
        $this->form_validation->set_rules('nip_pa','nip pa','trim');
        $this->form_validation->set_rules('nama_pa','nama pa','trim');
        $this->form_validation->set_rules('gol_pa','gol pa','trim');
        $this->form_validation->set_rules('pangkat_pa','pangkat pa','trim');
        $this->form_validation->set_rules('jab_pa','jab pa','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'aladhine_spj_id' => $this->input->post('aladhine_spj_id'),
                        'nip_pb' => $this->input->post('nip_pb'),
                        'nama_pb' => $this->input->post('nama_pb'),
                        'gol_pb' => $this->input->post('gol_pb'),
                        'pangkat_pb' => $this->input->post('pangkat_pb'),
                        'jab_pb' => $this->input->post('jab_pb'),
                        'nip_pptk' => $this->input->post('nip_pptk'),
                        'nama_pptk' => $this->input->post('nama_pptk'),
                        'gol_pptk' => $this->input->post('gol_pptk'),
                        'pangkat_pptk' => $this->input->post('pangkat_pptk'),
                        'jab_pptk' => $this->input->post('jab_pptk'),
                        'nip_pa' => $this->input->post('nip_pa'),
                        'nama_pa' => $this->input->post('nama_pa'),
                        'gol_pa' => $this->input->post('gol_pa'),
                        'pangkat_pa' => $this->input->post('pangkat_pa'),
                        'jab_pa' => $this->input->post('jab_pa'),
                    );

            $row = $this->aladhineSpjNonStBastPenandatanganModel->get($id);
            if ($row) 
            {
                if ($this->aladhineSpjNonStBastPenandatanganModel->update($data, $id))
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
            $row = $this->aladhineSpjNonStBastPenandatanganModel->get($id);

            if ($row) {
                $this->aladhineSpjNonStBastPenandatanganModel->delete($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }
    

}

/* End of file AladhineSpjNonStBastPenandatangan.php */
/* Location: ./application/controllers/AladhineSpjNonStBastPenandatangan.php */
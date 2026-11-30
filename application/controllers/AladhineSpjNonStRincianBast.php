<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class AladhineSpjNonStRincianBast extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'AladhineSpjNonStRincianBast';
        $this->areaUrl = site_url('aladhineSpjNonStRincianBast/');
        
        $this->load->model([
            'aladhineSpjNonStRincianBastModel',
			'aladhineSpjNonStRincianModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('AladhineSpjNonStRincianBast/vList');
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

        $t = $this->aladhineSpjNonStRincianBastModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_aladhine_spj_non_st_rincian_bast;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
					btnRead($id, $d->{$this->aladhineSpjNonStRincianModel->label}),
					$d->nama_barang,
					$d->harga,
					$d->jumlah,
					$d->satuan,
					$d->subtotal,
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

        $row = $this->aladhineSpjNonStRincianBastModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $this->template('AladhineSpjNonStRincianBast/vRead',$data);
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
        $this->template('AladhineSpjNonStRincianBast/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('aladhine_spj_non_st_rincian_id','aladhine spj non st rincian id','trim');
        $this->form_validation->set_rules('nama_barang','nama barang','trim');
        $this->form_validation->set_rules('harga','harga','trim|integer');
        $this->form_validation->set_rules('jumlah','jumlah','trim|integer');
        $this->form_validation->set_rules('satuan','satuan','trim');
        $this->form_validation->set_rules('subtotal','subtotal','trim|integer');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'aladhine_spj_non_st_rincian_id' => $this->input->post('aladhine_spj_non_st_rincian_id'),
                        'nama_barang' => $this->input->post('nama_barang'),
                        'harga' => $this->input->post('harga'),
                        'jumlah' => $this->input->post('jumlah'),
                        'satuan' => $this->input->post('satuan'),
                        'subtotal' => $this->input->post('subtotal'),
                    );
            if ($this->aladhineSpjNonStRincianBastModel->insert($data))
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
        $row = $this->aladhineSpjNonStRincianBastModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_aladhine_spj_non_st_rincian_bast'] = $row->id_aladhine_spj_non_st_rincian_bast;
            $this->template('AladhineSpjNonStRincianBast/vEdit',$data);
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

        $id = $this->input->post('id_aladhine_spj_non_st_rincian_bast');
        $this->form_validation->set_rules('id_aladhine_spj_non_st_rincian_bast','id aladhine spj non st rincian bast','required');
        $this->form_validation->set_rules('aladhine_spj_non_st_rincian_id','aladhine spj non st rincian id','trim');
        $this->form_validation->set_rules('nama_barang','nama barang','trim');
        $this->form_validation->set_rules('harga','harga','trim|integer');
        $this->form_validation->set_rules('jumlah','jumlah','trim|integer');
        $this->form_validation->set_rules('satuan','satuan','trim');
        $this->form_validation->set_rules('subtotal','subtotal','trim|integer');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'aladhine_spj_non_st_rincian_id' => $this->input->post('aladhine_spj_non_st_rincian_id'),
                        'nama_barang' => $this->input->post('nama_barang'),
                        'harga' => $this->input->post('harga'),
                        'jumlah' => $this->input->post('jumlah'),
                        'satuan' => $this->input->post('satuan'),
                        'subtotal' => $this->input->post('subtotal'),
                    );

            $row = $this->aladhineSpjNonStRincianBastModel->get($id);
            if ($row) 
            {
                if ($this->aladhineSpjNonStRincianBastModel->update($data, $id))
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
            $row = $this->aladhineSpjNonStRincianBastModel->get($id);

            if ($row) {
                $this->aladhineSpjNonStRincianBastModel->delete($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }
    

}

/* End of file AladhineSpjNonStRincianBast.php */
/* Location: ./application/controllers/AladhineSpjNonStRincianBast.php */
<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class PemeliharaanJenis extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'PemeliharaanJenis';
        $this->areaUrl = site_url('pemeliharaanJenis/');
        
        $this->load->model([
            'pemeliharaanJenisModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('PemeliharaanJenis/vList');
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

        $t = $this->pemeliharaanJenisModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_pemeliharaan_jenis;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
					btnRead($id, $d->nama_pemeliharaan_jenis),
					$d->waktu_perhari,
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

        $row = $this->pemeliharaanJenisModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $this->template('PemeliharaanJenis/vRead',$data);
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
        $this->template('PemeliharaanJenis/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('nama_pemeliharaan_jenis','nama pemeliharaan jenis','trim|required');
        $this->form_validation->set_rules('waktu_perhari','waktu perhari','trim|integer');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'nama_pemeliharaan_jenis' => $this->input->post('nama_pemeliharaan_jenis'),
                        'waktu_perhari' => $this->input->post('waktu_perhari'),
                    );
            if ($this->pemeliharaanJenisModel->insert($data))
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
        $row = $this->pemeliharaanJenisModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_pemeliharaan_jenis'] = $row->id_pemeliharaan_jenis;
            $this->template('PemeliharaanJenis/vEdit',$data);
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

        $id = $this->input->post('id_pemeliharaan_jenis');
        $this->form_validation->set_rules('id_pemeliharaan_jenis','id pemeliharaan jenis','required');
        $this->form_validation->set_rules('nama_pemeliharaan_jenis','nama pemeliharaan jenis','trim|required');
        $this->form_validation->set_rules('waktu_perhari','waktu perhari','trim|integer');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'nama_pemeliharaan_jenis' => $this->input->post('nama_pemeliharaan_jenis'),
                        'waktu_perhari' => $this->input->post('waktu_perhari'),
                    );

            $row = $this->pemeliharaanJenisModel->get($id);
            if ($row) 
            {
                if ($this->pemeliharaanJenisModel->update($data, $id))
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
            $row = $this->pemeliharaanJenisModel->get($id);

            if ($row) {
                $this->pemeliharaanJenisModel->delete($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }
    

}

/* End of file PemeliharaanJenis.php */
/* Location: ./application/controllers/PemeliharaanJenis.php */
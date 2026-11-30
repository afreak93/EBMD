<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class VTransaksiParon extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'VTransaksiParon';
        $this->areaUrl = site_url('vTransaksiParon/');
        
        $this->load->model([
            'vTransaksiParonModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('VTransaksiParon/vList');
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

        $t = $this->vTransaksiParonModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
					btnRead($id, $d->id_master_peternak),
					$d->nama_peternak,
					$d->id_master_kandang,
					$d->nama_kandang,
					$d->id_kandang_produksi,
					$d->tgl_produksi,
					$d->tgl_panen,
					$d->status_produksi,
					$d->modal,
					$d->panen,
					$d->keuntungan,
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

        $row = $this->vTransaksiParonModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $this->template('VTransaksiParon/vRead',$data);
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
        $this->template('VTransaksiParon/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('id_master_peternak','id master peternak','trim');
        $this->form_validation->set_rules('nama_peternak','nama peternak','trim');
        $this->form_validation->set_rules('id_master_kandang','id master kandang','trim|required');
        $this->form_validation->set_rules('nama_kandang','nama kandang','trim');
        $this->form_validation->set_rules('id_kandang_produksi','id kandang produksi','trim|required');
		if(!empty($this->input->post('tgl_produksi')))
        $this->form_validation->set_rules('tgl_produksi','tgl produksi','trim|callback_check_date_format');
		if(!empty($this->input->post('tgl_panen')))
        $this->form_validation->set_rules('tgl_panen','tgl panen','trim|callback_check_date_format');
        $this->form_validation->set_rules('status_produksi','status produksi','trim|required');
        $this->form_validation->set_rules('modal','modal','trim|integer');
        $this->form_validation->set_rules('panen','panen','trim|integer');
        $this->form_validation->set_rules('keuntungan','keuntungan','trim|required|integer');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'id_master_peternak' => $this->input->post('id_master_peternak'),
                        'nama_peternak' => $this->input->post('nama_peternak'),
                        'id_master_kandang' => $this->input->post('id_master_kandang'),
                        'nama_kandang' => $this->input->post('nama_kandang'),
                        'id_kandang_produksi' => $this->input->post('id_kandang_produksi'),
                        'tgl_produksi' => sys_date($this->input->post('tgl_produksi')),
                        'tgl_panen' => sys_date($this->input->post('tgl_panen')),
                        'status_produksi' => $this->input->post('status_produksi'),
                        'modal' => $this->input->post('modal'),
                        'panen' => $this->input->post('panen'),
                        'keuntungan' => $this->input->post('keuntungan'),
                    );
            if ($this->vTransaksiParonModel->insert($data))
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
        $row = $this->vTransaksiParonModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data[''] = $row->;
            $this->template('VTransaksiParon/vEdit',$data);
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

        $id = $this->input->post('');
        $this->form_validation->set_rules('','','required');
        $this->form_validation->set_rules('id_master_peternak','id master peternak','trim');
        $this->form_validation->set_rules('nama_peternak','nama peternak','trim');
        $this->form_validation->set_rules('id_master_kandang','id master kandang','trim|required');
        $this->form_validation->set_rules('nama_kandang','nama kandang','trim');
        $this->form_validation->set_rules('id_kandang_produksi','id kandang produksi','trim|required');
		if(!empty($this->input->post('tgl_produksi')))
        $this->form_validation->set_rules('tgl_produksi','tgl produksi','trim|callback_check_date_format');
		if(!empty($this->input->post('tgl_panen')))
        $this->form_validation->set_rules('tgl_panen','tgl panen','trim|callback_check_date_format');
        $this->form_validation->set_rules('status_produksi','status produksi','trim|required');
        $this->form_validation->set_rules('modal','modal','trim|integer');
        $this->form_validation->set_rules('panen','panen','trim|integer');
        $this->form_validation->set_rules('keuntungan','keuntungan','trim|required|integer');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'id_master_peternak' => $this->input->post('id_master_peternak'),
                        'nama_peternak' => $this->input->post('nama_peternak'),
                        'id_master_kandang' => $this->input->post('id_master_kandang'),
                        'nama_kandang' => $this->input->post('nama_kandang'),
                        'id_kandang_produksi' => $this->input->post('id_kandang_produksi'),
                        'tgl_produksi' => sys_date($this->input->post('tgl_produksi')),
                        'tgl_panen' => sys_date($this->input->post('tgl_panen')),
                        'status_produksi' => $this->input->post('status_produksi'),
                        'modal' => $this->input->post('modal'),
                        'panen' => $this->input->post('panen'),
                        'keuntungan' => $this->input->post('keuntungan'),
                    );

            $row = $this->vTransaksiParonModel->get($id);
            if ($row) 
            {
                if ($this->vTransaksiParonModel->update($data, $id))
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
            $row = $this->vTransaksiParonModel->get($id);

            if ($row) {
                $this->vTransaksiParonModel->delete($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }
    

}

/* End of file VTransaksiParon.php */
/* Location: ./application/controllers/VTransaksiParon.php */
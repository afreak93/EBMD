<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class MasterPelanggan extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'Pelanggan';
        $this->areaUrl = site_url('masterPelanggan/');
        
        $this->load->model([
            'masterPelangganModel',
			'masterGroupHargaModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('MasterPelanggan/vList');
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

        $t = $this->masterPelangganModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_master_pelanggan;
                $disabled = 'disabled';

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" '.$disabled.' /> <span></span> </label>';
                 $btnChk = '<button class="btn btn-outline btn-circle red btn-xs utama" data-url="'.$this->areaUrl.'utamaPilih/'.$d->id_master_pelanggan.'" title="Jadikan pelanggan utama"><i class="fa fa-close"></i></button';
                $btnPlh = '<span class="badge badge-success"> Utama</span>';
                $status = ($d->utama=='selected') ? $btnPlh : $btnChk;

                $records["data"][] = array(
                    $checkbox,
					btnRead($id, $d->nik),
					$d->nama,
					$d->alamat,
					$d->telepon,
					$d->{$this->masterGroupHargaModel->label},
                    $status,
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

        $row = $this->masterPelangganModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $this->template('MasterPelanggan/vRead',$data);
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
        $this->template('MasterPelanggan/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('nik','nik','trim');
        $this->form_validation->set_rules('nama','nama','trim');
        $this->form_validation->set_rules('alamat','alamat','trim');
        $this->form_validation->set_rules('telepon','telepon','trim');
        $this->form_validation->set_rules('master_group_harga_id','master group harga id','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $cekData = $this->{'masterPelangganModel'}->count_rows();
            $utama = ($cekData > 0) ? '': 'selected';
            $data = array(
                        'nik' => $this->input->post('nik'),
                        'nama' => $this->input->post('nama'),
                        'alamat' => $this->input->post('alamat'),
                        'telepon' => $this->input->post('telepon'),
                        'master_group_harga_id' => $this->input->post('master_group_harga_id'),
                        'utama' => $utama
                    );
            if ($this->masterPelangganModel->insert($data))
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
        $row = $this->masterPelangganModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_master_pelanggan'] = $row->id_master_pelanggan;
            $this->template('MasterPelanggan/vEdit',$data);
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

        $id = $this->input->post('id_master_pelanggan');
        $this->form_validation->set_rules('id_master_pelanggan','id master pelanggan','required');
        $this->form_validation->set_rules('nik','nik','trim');
        $this->form_validation->set_rules('nama','nama','trim');
        $this->form_validation->set_rules('alamat','alamat','trim');
        $this->form_validation->set_rules('telepon','telepon','trim');
        $this->form_validation->set_rules('master_group_harga_id','master group harga id','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'nik' => $this->input->post('nik'),
                        'nama' => $this->input->post('nama'),
                        'alamat' => $this->input->post('alamat'),
                        'telepon' => $this->input->post('telepon'),
                        'master_group_harga_id' => $this->input->post('master_group_harga_id'),
                    );

            $row = $this->masterPelangganModel->get($id);
            if ($row) 
            {
                if ($this->masterPelangganModel->update($data, $id))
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
            $row = $this->masterPelangganModel->get($id);

            if ($row) {
                $this->masterPelangganModel->delete($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }
     public function utamaPilih($id)
    {
       $utama = $this->masterPelangganModel->get($id);
       $alldata = array(
            "utama" => ''
        );
       $data = array(
            "utama" => 'selected'
        );
       if($utama){
            if($this->masterPelangganModel->update($alldata)){
                $this->masterPelangganModel->update($data,$id);
                $res['success'] = true;
            }else{
                $res['success'] = false;
            }
       }else{
         $res['success'] = false;
       }
     
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }
    

}

/* End of file MasterPelanggan.php */
/* Location: ./application/controllers/MasterPelanggan.php */
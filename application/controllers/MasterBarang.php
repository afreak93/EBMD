<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class MasterBarang extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'Produk';
        $this->areaUrl = site_url('masterBarang/');
        
        $this->load->model([
            'masterBarangModel'
        ]);
        $this->load->library('barcode');

        // $this->cekGroup(1,2);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('MasterBarang/vList');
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

        $t = $this->masterBarangModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_master_barang;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" disabled /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
					btnRead($id, $d->kd_sku),
					$d->nm_barang,
                    idr($d->harga_pembelian),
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

        $row = $this->masterBarangModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['barcode'] = $this->barcode->generate($row->kd_sku);
            $this->template('MasterBarang/vRead',$data);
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
        $this->template('MasterBarang/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        $this->form_validation->set_rules('kd_sku','kd_sku','trim|required|is_unique[master_barang.kd_sku]');
        $this->form_validation->set_rules('nm_barang','nm barang','trim|required');
        $this->form_validation->set_rules('harga_pembelian','harga pembelian','trim|required');
        $this->form_validation->set_rules('keterangan','keterangan','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'kd_sku'            => $this->input->post('kd_sku'),
                        'nm_barang'         => $this->input->post('nm_barang'),
                        'harga_pembelian'   => str_replace('.','', $this->input->post('harga_pembelian')),
                        'keterangan'        => $this->input->post('keterangan')
                    );
            if ($this->masterBarangModel->insert($data))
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
        $row = $this->masterBarangModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_master_barang'] = $row->id_master_barang;
            $this->template('MasterBarang/vEdit',$data);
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

        $id = $this->input->post('id_master_barang');
        $this->form_validation->set_rules('id_master_barang','id master barang','required');
        $this->form_validation->set_rules('kd_sku','kd sku','trim');
        $this->form_validation->set_rules('nm_barang','nm barang','trim|required');
        $this->form_validation->set_rules('harga_pembelian','harga pembelian','trim|required');
        $this->form_validation->set_rules('keterangan','keterangan','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'kd_sku'           => $this->input->post('kd_sku'),
                        'nm_barang'        => $this->input->post('nm_barang'),
                        'harga_pembelian'  => $this->input->post('harga_pembelian'),
                        'keterangan'       => $this->input->post('keterangan'),
                    );

            $row = $this->masterBarangModel->get($id);
            if ($row) 
            {
                if ($this->masterBarangModel->update($data, $id))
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
            $row = $this->masterBarangModel->get($id);

            if ($row) {
                $this->masterBarangModel->delete($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }

    public function cek_kode_sku()
    {
        $kode = $this->input->post('kode');
        $exists = $this->masterBarangModel->where('kd_sku',$kode)->get();
        $res['exists'] = $exists;
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }
    
    public function cetakBarcode($kode)
    {
        header('Content-Type: image/png');
        echo $this->barcode->generate($kode);
    }
    

}

/* End of file MasterBarang.php */
/* Location: ./application/controllers/MasterBarang.php */
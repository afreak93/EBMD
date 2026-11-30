<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class TrxMutasiKode extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'TrxMutasiKode';
        $this->areaUrl = site_url('trxMutasiKode/');
        
        $this->load->model([
            'trxMutasiKodeModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('TrxMutasiKode/vList');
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

        $t = $this->trxMutasiKodeModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_trx_mutasi_kode;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
					btnRead($id, $d->tgl_transaksi),
					$d->trx_id_lama,
					$d->trx_id_baru,
					$d->nama_barang,
					$d->trx_tabel_lama,
					$d->trx_tabel_baru,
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

        $row = $this->trxMutasiKodeModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $this->template('TrxMutasiKode/vRead',$data);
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
        $this->template('TrxMutasiKode/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
		if(!empty($this->input->post('tgl_transaksi')))
        $this->form_validation->set_rules('tgl_transaksi','tgl transaksi','trim|callback_check_date_format');
        $this->form_validation->set_rules('trx_id_lama','trx id lama','trim');
        $this->form_validation->set_rules('trx_id_baru','trx id baru','trim');
        $this->form_validation->set_rules('nama_barang','nama barang','trim');
        $this->form_validation->set_rules('trx_tabel_lama','trx tabel lama','trim');
        $this->form_validation->set_rules('trx_tabel_baru','trx tabel baru','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'tgl_transaksi' => sys_date($this->input->post('tgl_transaksi')),
                        'trx_id_lama' => $this->input->post('trx_id_lama'),
                        'trx_id_baru' => $this->input->post('trx_id_baru'),
                        'nama_barang' => $this->input->post('nama_barang'),
                        'trx_tabel_lama' => $this->input->post('trx_tabel_lama'),
                        'trx_tabel_baru' => $this->input->post('trx_tabel_baru'),
                    );
            if ($this->trxMutasiKodeModel->insert($data))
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
        $row = $this->trxMutasiKodeModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_trx_mutasi_kode'] = $row->id_trx_mutasi_kode;
            $this->template('TrxMutasiKode/vEdit',$data);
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

        $id = $this->input->post('id_trx_mutasi_kode');
        $this->form_validation->set_rules('id_trx_mutasi_kode','id trx mutasi kode','required');
		if(!empty($this->input->post('tgl_transaksi')))
        $this->form_validation->set_rules('tgl_transaksi','tgl transaksi','trim|callback_check_date_format');
        $this->form_validation->set_rules('trx_id_lama','trx id lama','trim');
        $this->form_validation->set_rules('trx_id_baru','trx id baru','trim');
        $this->form_validation->set_rules('nama_barang','nama barang','trim');
        $this->form_validation->set_rules('trx_tabel_lama','trx tabel lama','trim');
        $this->form_validation->set_rules('trx_tabel_baru','trx tabel baru','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'tgl_transaksi' => sys_date($this->input->post('tgl_transaksi')),
                        'trx_id_lama' => $this->input->post('trx_id_lama'),
                        'trx_id_baru' => $this->input->post('trx_id_baru'),
                        'nama_barang' => $this->input->post('nama_barang'),
                        'trx_tabel_lama' => $this->input->post('trx_tabel_lama'),
                        'trx_tabel_baru' => $this->input->post('trx_tabel_baru'),
                    );

            $row = $this->trxMutasiKodeModel->get($id);
            if ($row) 
            {
                if ($this->trxMutasiKodeModel->update($data, $id))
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
            $row = $this->trxMutasiKodeModel->get($id);

            if ($row) {
                $this->trxMutasiKodeModel->delete($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }
    

}

/* End of file TrxMutasiKode.php */
/* Location: ./application/controllers/TrxMutasiKode.php */
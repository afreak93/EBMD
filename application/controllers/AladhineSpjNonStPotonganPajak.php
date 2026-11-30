<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class AladhineSpjNonStPotonganPajak extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'AladhineSpjNonStPotonganPajak';
        $this->areaUrl = site_url('aladhineSpjNonStPotonganPajak/');
        
        $this->load->model([
            'aladhineSpjNonStPotonganPajakModel',
			'aladhineSpjNonStRincianModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('AladhineSpjNonStPotonganPajak/vList');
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

        $t = $this->aladhineSpjNonStPotonganPajakModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_aladhine_spj_non_st_potongan_pajak;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
					btnRead($id, $d->{$this->aladhineSpjNonStRincianModel->label}),
					$d->IdBillingPajak,
					$d->tgl_pembayaran,
					$d->ntpn,
					$d->npwp,
					$d->JumlahPotonganKpp,
					$d->MataAnggaran,
					$d->KdRekening,
					$d->Uraian,
					$d->JnsPotongan,
					$d->JumlahPotongan,
					$d->status_jurnal,
					$d->status_cair,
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

        $row = $this->aladhineSpjNonStPotonganPajakModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $this->template('AladhineSpjNonStPotonganPajak/vRead',$data);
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
        $this->template('AladhineSpjNonStPotonganPajak/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('aladhine_spj_non_st_rincian_id','aladhine spj non st rincian id','trim');
        $this->form_validation->set_rules('IdBillingPajak','IdBillingPajak','trim');
		if(!empty($this->input->post('tgl_pembayaran')))
        $this->form_validation->set_rules('tgl_pembayaran','tgl pembayaran','trim|callback_check_date_format');
        $this->form_validation->set_rules('ntpn','ntpn','trim');
        $this->form_validation->set_rules('npwp','npwp','trim');
        $this->form_validation->set_rules('JumlahPotonganKpp','JumlahPotonganKpp','trim|integer');
        $this->form_validation->set_rules('MataAnggaran','MataAnggaran','trim');
        $this->form_validation->set_rules('KdRekening','KdRekening','trim');
        $this->form_validation->set_rules('Uraian','Uraian','trim');
        $this->form_validation->set_rules('JnsPotongan','JnsPotongan','trim');
        $this->form_validation->set_rules('JumlahPotongan','JumlahPotongan','trim|integer');
        $this->form_validation->set_rules('status_jurnal','status jurnal','trim|integer');
        $this->form_validation->set_rules('status_cair','status cair','trim|integer');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'aladhine_spj_non_st_rincian_id' => $this->input->post('aladhine_spj_non_st_rincian_id'),
                        'IdBillingPajak' => $this->input->post('IdBillingPajak'),
                        'tgl_pembayaran' => sys_date($this->input->post('tgl_pembayaran')),
                        'ntpn' => $this->input->post('ntpn'),
                        'npwp' => $this->input->post('npwp'),
                        'JumlahPotonganKpp' => $this->input->post('JumlahPotonganKpp'),
                        'MataAnggaran' => $this->input->post('MataAnggaran'),
                        'KdRekening' => $this->input->post('KdRekening'),
                        'Uraian' => $this->input->post('Uraian'),
                        'JnsPotongan' => $this->input->post('JnsPotongan'),
                        'JumlahPotongan' => $this->input->post('JumlahPotongan'),
                        'status_jurnal' => $this->input->post('status_jurnal'),
                        'status_cair' => $this->input->post('status_cair'),
                    );
            if ($this->aladhineSpjNonStPotonganPajakModel->insert($data))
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
        $row = $this->aladhineSpjNonStPotonganPajakModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_aladhine_spj_non_st_potongan_pajak'] = $row->id_aladhine_spj_non_st_potongan_pajak;
            $this->template('AladhineSpjNonStPotonganPajak/vEdit',$data);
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

        $id = $this->input->post('id_aladhine_spj_non_st_potongan_pajak');
        $this->form_validation->set_rules('id_aladhine_spj_non_st_potongan_pajak','id aladhine spj non st potongan pajak','required');
        $this->form_validation->set_rules('aladhine_spj_non_st_rincian_id','aladhine spj non st rincian id','trim');
        $this->form_validation->set_rules('IdBillingPajak','IdBillingPajak','trim');
		if(!empty($this->input->post('tgl_pembayaran')))
        $this->form_validation->set_rules('tgl_pembayaran','tgl pembayaran','trim|callback_check_date_format');
        $this->form_validation->set_rules('ntpn','ntpn','trim');
        $this->form_validation->set_rules('npwp','npwp','trim');
        $this->form_validation->set_rules('JumlahPotonganKpp','JumlahPotonganKpp','trim|integer');
        $this->form_validation->set_rules('MataAnggaran','MataAnggaran','trim');
        $this->form_validation->set_rules('KdRekening','KdRekening','trim');
        $this->form_validation->set_rules('Uraian','Uraian','trim');
        $this->form_validation->set_rules('JnsPotongan','JnsPotongan','trim');
        $this->form_validation->set_rules('JumlahPotongan','JumlahPotongan','trim|integer');
        $this->form_validation->set_rules('status_jurnal','status jurnal','trim|integer');
        $this->form_validation->set_rules('status_cair','status cair','trim|integer');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'aladhine_spj_non_st_rincian_id' => $this->input->post('aladhine_spj_non_st_rincian_id'),
                        'IdBillingPajak' => $this->input->post('IdBillingPajak'),
                        'tgl_pembayaran' => sys_date($this->input->post('tgl_pembayaran')),
                        'ntpn' => $this->input->post('ntpn'),
                        'npwp' => $this->input->post('npwp'),
                        'JumlahPotonganKpp' => $this->input->post('JumlahPotonganKpp'),
                        'MataAnggaran' => $this->input->post('MataAnggaran'),
                        'KdRekening' => $this->input->post('KdRekening'),
                        'Uraian' => $this->input->post('Uraian'),
                        'JnsPotongan' => $this->input->post('JnsPotongan'),
                        'JumlahPotongan' => $this->input->post('JumlahPotongan'),
                        'status_jurnal' => $this->input->post('status_jurnal'),
                        'status_cair' => $this->input->post('status_cair'),
                    );

            $row = $this->aladhineSpjNonStPotonganPajakModel->get($id);
            if ($row) 
            {
                if ($this->aladhineSpjNonStPotonganPajakModel->update($data, $id))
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
            $row = $this->aladhineSpjNonStPotonganPajakModel->get($id);

            if ($row) {
                $this->aladhineSpjNonStPotonganPajakModel->delete($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }
    

}

/* End of file AladhineSpjNonStPotonganPajak.php */
/* Location: ./application/controllers/AladhineSpjNonStPotonganPajak.php */
<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class PemeliharaanPengajuan extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'PemeliharaanPengajuan';
        $this->areaUrl = site_url('pemeliharaanPengajuan/');
        
        $this->load->model([
            'pemeliharaanPengajuanModel',
			'dataAlatAngkutanModel',
			'pemeliharaanJenisModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('PemeliharaanPengajuan/vList');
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

        $t = $this->pemeliharaanPengajuanModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {

                $disabled = '';
                if (in_array($d->status_pengajuan, [1,2])) {
                    $disabled = 'disabled';
                }
                $id = $d->id_pemeliharaan_pengajuan;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" '.$disabled.'/> <span></span> </label>';
                if($d->status_pengajuan == '0'){
                    $status_pengajuan='Dalam proses';
                }elseif($d->status_pengajuan == '1'){
                    $status_pengajuan='Disetujui';
                }else{
                    $status_pengajuan='Selesai';
                }
                $btnEditTable = ($d->status_pengajuan == '0') ? btnEditTable($id) : '';

                $records["data"][] = array(
                    $checkbox,
                    convertDate($d->tgl_pengajuan),
					btnRead($id, $d->no_pengajuan),
					$d->{$this->dataAlatAngkutanModel->nomor_polisi},
					$d->{$this->pemeliharaanJenisModel->label},
					
					$d->uraian,
					$status_pengajuan,
                    $btnEditTable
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

        $row = $this->pemeliharaanPengajuanModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $this->template('PemeliharaanPengajuan/vRead',$data);
        } 
        else 
        {
            show_error('Data tidak ditemukan');
        }
    }    


    public function create()
    {
        $this->cek_create();

        $data['no_pengajuan']  = $this->pemeliharaanPengajuanModel->getNoPengajuan();
        $data['action']    = $this->areaUrl.'store';
        $this->template('PemeliharaanPengajuan/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('no_pengajuan','no pengajuan','trim');
        $this->form_validation->set_rules('kendaraan_id','kendaraan id','trim|required');
        $this->form_validation->set_rules('pemeliharaan_jenis_id','pemeliharaan jenis id','trim|required|integer');
        $this->form_validation->set_rules('tgl_pengajuan','tgl pengajuan','trim|required|callback_check_date_format');
        $this->form_validation->set_rules('uraian','uraian','trim|required');
        $this->form_validation->set_rules('status_pengajuan','status pengajuan','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $id= getKey($this->jwt->user_id);
            $data = array(
                        'id_pemeliharaan_pengajuan' => $id,
                        'no_pengajuan' => $this->input->post('pengajuan_no1').$this->input->post('pengajuan_no2'),
                        'kendaraan_id' => $this->input->post('kendaraan_id'),
                        'pemeliharaan_jenis_id' => $this->input->post('pemeliharaan_jenis_id'),
                        'tgl_pengajuan' => sys_date($this->input->post('tgl_pengajuan')),
                        'uraian' => $this->input->post('uraian'),
                        'status_pengajuan' => '0',
                    );
            if ($this->pemeliharaanPengajuanModel->insert_data($data))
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
        $row = $this->pemeliharaanPengajuanModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_pemeliharaan_pengajuan'] = $row->id_pemeliharaan_pengajuan;
            $this->template('PemeliharaanPengajuan/vEdit',$data);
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

        $id = $this->input->post('id_pemeliharaan_pengajuan');
        $this->form_validation->set_rules('id_pemeliharaan_pengajuan','id pemeliharaan pengajuan','required');
        $this->form_validation->set_rules('no_pengajuan','no pengajuan','trim');
        $this->form_validation->set_rules('kendaraan_id','kendaraan id','trim|required');
        $this->form_validation->set_rules('pemeliharaan_jenis_id','pemeliharaan jenis id','trim|required|integer');
        $this->form_validation->set_rules('tgl_pengajuan','tgl pengajuan','trim|required|callback_check_date_format');
        $this->form_validation->set_rules('uraian','uraian','trim|required');
        $this->form_validation->set_rules('status_pengajuan','status pengajuan','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'no_pengajuan' => $this->input->post('no_pengajuan'),
                        'kendaraan_id' => $this->input->post('kendaraan_id'),
                        'pemeliharaan_jenis_id' => $this->input->post('pemeliharaan_jenis_id'),
                        'tgl_pengajuan' => sys_date($this->input->post('tgl_pengajuan')),
                        'uraian' => $this->input->post('uraian'),
                        
                    );

            $row = $this->pemeliharaanPengajuanModel->get($id);
            if ($row) 
            {
                if ($this->pemeliharaanPengajuanModel->update($data, $id))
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
            $row = $this->pemeliharaanPengajuanModel->get($id);

            if ($row) {
                $this->pemeliharaanPengajuanModel->delete($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }
    

}

/* End of file PemeliharaanPengajuan.php */
/* Location: ./application/controllers/PemeliharaanPengajuan.php */
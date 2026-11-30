<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class ValidasiPengajuan extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'Validasi Pengajuan';
        $this->areaUrl = site_url('validasiPengajuan/');
        
        $this->load->model([
            'validasiPengajuanModel',
            'pemeliharaanPengajuanModel',
			'dataAlatAngkutanModel',
			'pemeliharaanJenisModel',
            'pemeliharaanTransaksiModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('ValidasiPengajuan/vList');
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

        $t = $this->validasiPengajuanModel->getData();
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
                 $btnSetuju =  '<button class="btn btn-xs btn-outline btn-circle blue setujui" data-url="'.$this->areaUrl.'Persetujuan/'.$d->id_pemeliharaan_pengajuan.'" data-title="'.$d->{$this->dataAlatAngkutanModel->nomor_polisi}.'"><i class="glyphicon glyphicon-ok"></i></button>' ;

                $records["data"][] = array(
                    $checkbox,
                    convertDate($d->tgl_pengajuan),
					btnRead($id, $d->no_pengajuan),
					$d->{$this->dataAlatAngkutanModel->nomor_polisi},
					$d->{$this->pemeliharaanJenisModel->label},
					
					$d->uraian,
					$status_pengajuan,
                    $btnSetuju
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
            $this->template('ValidasiPengajuan/vRead',$data);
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

      public function Persetujuan($id)
    {
        $p = $this->pemeliharaanPengajuanModel->get($id);
        if($p){
            $data = array('status_pengajuan' => '1');
            $setuju = $this->pemeliharaanPengajuanModel->update($data,$id);
            if($setuju){
                $res['success'] = true;
                $res['message'] = 'Transaksi berhasil disetujui';    
            }else{
                $res['success'] = false;
                $res['message'] = 'Transaksi gagal disetujui';    
            }
            
        }else{
            $res['success'] = false;
            $res['message'] = 'Transaksi tidak ditemukan';
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($res));

    }

    public function historiTransaksi($value='')
    {
        $kendaraanId= $this->input->post('referenceId');
        $data['jenis']      = $this->pemeliharaanJenisModel->get_all();
        $transaksi          = $this->pemeliharaanTransaksiModel->where('transaksi_kendaraan_id',$kendaraanId)->order_by('transaksi_pemeliharaan_jenis_id')->get_all();
        if(!empty($transaksi)){
            foreach ($transaksi as $key) {
                $t[]=$key->transaksi_pemeliharaan_jenis_id;
            }
        }else{
            $t=[];
        }
        
        $data['t']          = array_unique($t);
        $data['transaksi']  = $transaksi;
        $this->load->view('ValidasiPengajuan/vHistori',$data);
    }
    

}

/* End of file PemeliharaanPengajuan.php */
/* Location: ./application/controllers/PemeliharaanPengajuan.php */
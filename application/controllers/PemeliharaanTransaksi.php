<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class PemeliharaanTransaksi extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'Transaksi Pemeliharaan';
        $this->areaUrl = site_url('pemeliharaanTransaksi/');
        
        $this->load->model([
            'pemeliharaanTransaksiModel',
			'pemeliharaanPengajuanModel',
			'dataAlatAngkutanModel',
			'pemeliharaanJenisModel',

        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('PemeliharaanTransaksi/vList');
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

        $t = $this->pemeliharaanTransaksiModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_pemeliharaan_transaksi;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
                    convertDate($d->tgl_transaksi),
					btnRead($id, $d->{$this->pemeliharaanPengajuanModel->label}),
                    $d->no_polisi,
					$d->{$this->pemeliharaanJenisModel->label},
					$d->uraian,
					idr($d->jumlah),
					
					'<a data-fancybox="gallery" href="'. load_image("pemeliharaan_transaksi_bukti_transaksi/".$d->bukti_transaksi_img) .'" target="_blank">
                        <img style="max-width: 50px; max-height: 50px;" src="'. load_image("pemeliharaan_transaksi_bukti_transaksi/".$d->bukti_transaksi_img, "thumb") .'"  title="Klik untuk perbesar gambar" alt="image"> </a>'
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

        $row = $this->pemeliharaanTransaksiModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $this->template('PemeliharaanTransaksi/vRead',$data);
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
        $this->template('PemeliharaanTransaksi/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('pemeliharaan_pengajuan_id','pemeliharaan pengajuan id','trim|required');
        $this->form_validation->set_rules('transaksi_kendaraan_id','transaksi kendaraan id','trim|required');
        $this->form_validation->set_rules('transaksi_pemeliharaan_jenis_id','transaksi pemeliharaan jenis id','trim|required|integer');
        $this->form_validation->set_rules('tgl_transaksi','tgl transaksi','trim|required|callback_check_date_format');
        $this->form_validation->set_rules('uraian','uraian','trim|required');
        $this->form_validation->set_rules('jumlah','jumlah','trim|required|integer');
        $this->form_validation->set_rules('no_polisi','no polisi','trim|required');
        // $this->form_validation->set_rules('bukti_transaksi_img','bukti transaksi img','trim|required');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $id= getKey($this->jwt->user_id);
            $data = array(
                        'id_pemeliharaan_transaksi'         => $id,
                        'pemeliharaan_pengajuan_id'         => $this->input->post('pemeliharaan_pengajuan_id'),
                        'transaksi_kendaraan_id'            => $this->input->post('transaksi_kendaraan_id'),
                        'transaksi_pemeliharaan_jenis_id'   => $this->input->post('transaksi_pemeliharaan_jenis_id'),
                        'tgl_transaksi'                     => sys_date($this->input->post('tgl_transaksi')),
                        'uraian'                            => $this->input->post('uraian'),
                        'jumlah'                            => $this->input->post('jumlah'),
                        'no_polisi'                         => $this->input->post('no_polisi'),
                    );

            if (!empty($_FILES['image']['name']) ) 
            {
                $this->load->model('m_public_function');
                $upload_result = $this->m_public_function->doupload('pemeliharaan_transaksi_bukti_transaksi');
                if ($upload_result['success']) 
                {
                    $data['bukti_transaksi_img'] = $upload_result['data']['file_name'];
                } 
                else 
                {
                    $data['bukti_transaksi_img'] = '';
                    $res['message'] = $upload_result['message'];
                }
            }
        
            if ($this->pemeliharaanTransaksiModel->insert_data($data))
            {
                $dataPengajuan = array('status_pengajuan'=>'2');
                $this->pemeliharaanPengajuanModel->update($dataPengajuan,$this->input->post('pemeliharaan_pengajuan_id'));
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
        $row = $this->pemeliharaanTransaksiModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_pemeliharaan_transaksi'] = $row->id_pemeliharaan_transaksi;
            $this->template('PemeliharaanTransaksi/vEdit',$data);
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

        $id = $this->input->post('id_pemeliharaan_transaksi');
        $this->form_validation->set_rules('id_pemeliharaan_transaksi','id pemeliharaan transaksi','required');
        $this->form_validation->set_rules('pemeliharaan_pengajuan_id','pemeliharaan pengajuan id','trim|required');
        $this->form_validation->set_rules('transaksi_kendaraan_id','transaksi kendaraan id','trim|required');
        $this->form_validation->set_rules('transaksi_pemeliharaan_jenis_id','transaksi pemeliharaan jenis id','trim|required|integer');
        $this->form_validation->set_rules('tgl_transaksi','tgl transaksi','trim|required|callback_check_date_format');
        $this->form_validation->set_rules('uraian','uraian','trim|required');
        $this->form_validation->set_rules('jumlah','jumlah','trim|required|integer');
        $this->form_validation->set_rules('no_polisi','no polisi','trim|required');
        $this->form_validation->set_rules('bukti_transaksi_img','bukti transaksi img','trim|required');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'pemeliharaan_pengajuan_id' => $this->input->post('pemeliharaan_pengajuan_id'),
                        'transaksi_kendaraan_id' => $this->input->post('transaksi_kendaraan_id'),
                        'transaksi_pemeliharaan_jenis_id' => $this->input->post('transaksi_pemeliharaan_jenis_id'),
                        'tgl_transaksi' => sys_date($this->input->post('tgl_transaksi')),
                        'uraian' => $this->input->post('uraian'),
                        'jumlah' => $this->input->post('jumlah'),
                        'no_polisi' => $this->input->post('no_polisi'),
                    );

            if (!empty($_FILES['image']['name']) ) 
            {
                $this->load->model('m_public_function');
                $upload_result = $this->m_public_function->doupload('pemeliharaan_transaksi_bukti_transaksi');
                if ($upload_result['success']) 
                {
                    $data['bukti_transaksi_img'] = $upload_result['data']['file_name'];
                }
                else 
                {
                    $data['bukti_transaksi_img'] = '';
                    $res['message'] = $upload_result['message'];
                }
            }
        

            $row = $this->pemeliharaanTransaksiModel->get($id);
            if ($row) 
            {
                if ($this->pemeliharaanTransaksiModel->update($data, $id))
                {
                    if (!empty($_FILES['image']['name']) ) delete_image('pemeliharaan_transaksi_bukti_transaksi/'.$row->bukti_transaksi_img);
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
            $row = $this->pemeliharaanTransaksiModel->get($id);

            if ($row) {
                $this->pemeliharaanTransaksiModel->delete($id);
                $dataPengajuan = array('status_pengajuan'=>'1');
                $this->pemeliharaanPengajuanModel->update($dataPengajuan,$row->pemeliharaan_pengajuan_id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }

    public function dd($m='')
    {

        $this->load->model($m);
        $limit  = ($this->input->get('limit')) ? $this->input->get('limit') : 30 ;
        $page   = ($this->input->get('page')) ? $this->input->get('page') : 1 ;
        $page   = $page - 1;
        if ($this->input->get('q')) {
            $this->db->like($this->$m->label, $this->input->get('q'));
        }
        $this->db->limit($limit,($page*$limit));
        $data_db =$this->{$m}->where('status_pengajuan','1')->order_by('created_at', 'desc')->get_all();
        $res     =array();
        if ($data_db) {
            foreach ($data_db as $r) {
                $item=array();
                $item['id']    = $r->{$this->$m->primary_key};
                $item['title'] = $r->{$this->$m->label};
                $res[] = $item;
            }
        }
        $output["items"]=$res;
        $output["total_count"]=$this->{$m}->count_rows();
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

     public function getPengajuan()
    {
        $res['success'] = false;
        $id = $this->input->post('pemeliharaan_pengajuan_id');
        $b = $this->pemeliharaanPengajuanModel->get($id);
        if ( $b )
        {
            $res['success'] = true;
            $res['pengajuan'] = $b;
            $res['pengajuandetail'] = array(
                'nomor_polisi'=>$this->dataAlatAngkutanModel->get($b->kendaraan_id)->{$this->dataAlatAngkutanModel->nomor_polisi},'id_pemeliharaan_jenis'=>$this->pemeliharaanJenisModel->get($b->pemeliharaan_jenis_id)->{$this->pemeliharaanJenisModel->label});
        }

        $this->output->set_content_type('application/json')->set_output(json_encode($res));
        
    }

    

}

/* End of file PemeliharaanTransaksi.php */
/* Location: ./application/controllers/PemeliharaanTransaksi.php */
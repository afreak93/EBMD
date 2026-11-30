<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class VStokBarang extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'Stok barang per item';
        $this->areaUrl = site_url('VStokBarang/');
        
        $this->load->model([
            'vStokBarangModel',
            'TransaksiModel',
            'TransaksiDetailModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('VStokBarang/vList');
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

        $t = $this->vStokBarangModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
               
            if($this->jwt->group_id == 1){
                $bertambah = '<button class="btn btn-xs btn-outline btn-circle green penyesuaianStok" data-url="'.$this->areaUrl.'formModal/bertambah/'.$d->id_master_barang.'"  title="Tambah stok" ><i class="fa fa-plus"></i> Bertambah</button>';

                $berkurang = '<button class="btn btn-xs btn-outline btn-circle red penyesuaianStok" data-url="'.$this->areaUrl.'formModal/berkurang/'.$d->id_master_barang.'"  title="Kurangi Stok" ><i class="fa fa-minus"></i>Berkurang</button>';
            }else{
                $bertambah = '';
                $berkurang = '';
            }


                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="" /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
					$d->id_master_barang,
					$d->kd_sku,
					$d->nm_barang,
					$d->stokbarang,
                    $berkurang.' '.$bertambah
                );
            }
        }
        $records["draw"]            = $t['draw'];
        $records["recordsTotal"]    = $t['total_rows'];
        $records["recordsFiltered"] = $t['total_rows'];

        $this->output->set_content_type('application/json')->set_output(json_encode($records));
    }

    public function formModal($penyesuaian,$barangId)
    {
        $ketpenyesuaian = ($penyesuaian == 'bertambah') ? 'Penambahan' : 'Pengurangan';
        $data['penyesuaian'] = $ketpenyesuaian;
        $data['operan']      = $penyesuaian;
        $data['action']    = $this->areaUrl.'storePenyesuaian';
        $data['barang'] = $this->vStokBarangModel->get($barangId);
        $this->load->view('VStokBarang/StokModal',$data);
    }

    public function storePenyesuaian()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('id_master_barang','master barang id','trim|required');
        $this->form_validation->set_rules('nama_barang','nama_barang','trim|required');
        $this->form_validation->set_rules('stok_barang','stok_barang','trim|required|integer');
        $this->form_validation->set_rules('stok_sekarang','stok_sekarang','trim|required');
        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $id_transaksi = getKey($this->jwt->user_id);
            $data = array(
                        'id_transaksi'      => $id_transaksi ,
                        'no_transaksi'      => $id_transaksi,
                        'tgl_transaksi'     => date('Y-m-d H:i:s'),
                        'total'             => '0',
                        'type_transaksi_id' => '6',
                        'created_at'        => date('Y-m-d H:i:s'),
                        'created_by'        => $this->jwt->user_id,
                        'updated_at'        => '',
                        'updated_by'        => ''
                    );
            $nol='0';
            if($this->input->post('operan')=='bertambah'){
                $jml_debet = $this->input->post('stok_barang');
                $jml_kredit = $nol;
            }else{
                $jml_debet = $nol;
                $jml_kredit = $this->input->post('stok_barang');
            }
            $datadetail = array(
                        'transaksi_id'      => $id_transaksi,
                        'master_barang_id'  => $this->input->post('id_master_barang'),
                        'nm_barang'         => $this->input->post('nama_barang'),
                        'harga_debet'       => doubleval($nol),
                        'jml_debet'         => $jml_debet,
                        'subtotal_debet'    => doubleval($nol),
                        'harga_kredit'      => doubleval($nol),
                        'jml_kredit'        => $jml_kredit,
                        'subtotal_kredit'   => doubleval($nol),
                        'created_at'        => date('Y-m-d H:i:s'),
                        'created_by'        => $this->jwt->user_id,
                        'updated_at'        => '',
                        'updated_by'        => ''
                    );


            if ($this->TransaksiModel->insert_data($data))
            {
                if($this->TransaksiDetailModel->insert_data($datadetail)){
                
                $res['success'] = true;
                $res['message'] = 'Tambah data berhasil';
                 }
            }
        }
        
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }
     public function cetak()
    {       
        $data['stok'] = $this->vStokBarangModel->get_all();
        $this->load->view('report/stok_barang',$data);
    }


 


    


    

}

/* End of file VStokBarang.php */
/* Location: ./application/controllers/VStokBarang.php */
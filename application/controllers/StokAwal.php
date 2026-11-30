<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class StokAwal extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'Stok Awal Barang';
        $this->areaUrl = site_url('StokAwal/');
        
        $this->load->model([
            'masterHargaSatuanModel',
			'masterBarangModel',
			'satuanModel',
			'masterGroupHargaModel',
            'StokAwalModel',
            'TransaksiModel',
            'TransaksiDetailModel'
        ]);

        $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('StokAwal/vList');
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

        $t = $this->StokAwalModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_transaksi;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
					$d->kd_sku,
                    $d->nm_barang,
					idr($d->harga),
					$d->stok_awal,
					idr($d->sub_total),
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

        $row = $this->masterHargaSatuanModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $this->template('MasterHargaSatuan/vRead',$data);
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
        $this->template('StokAwal/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('master_barang_id','master barang id','trim|required');
        $this->form_validation->set_rules('harga','harga','trim|required|integer');
        $this->form_validation->set_rules('stokawal','stokawal','trim|required|integer');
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
                        'total'             => $this->input->post('harga')*$this->input->post('stokawal'),
                        'type_transaksi_id' =>'1'
                    );
            
            $master_barang_id   = $this->input->post('master_barang_id');
            $master_barang_nama = $this->input->post('nm_barang');
            $nol='0';
            $datadetail = array(
                        'transaksi_id'      => $id_transaksi,
                        'master_barang_id'  => $master_barang_id,
                        'nm_barang'         => $master_barang_nama,
                        'harga_debet'       => $this->input->post('harga'),
                        'jml_debet'         => $this->input->post('stokawal'),
                        'subtotal_debet'    => $this->input->post('harga')*$this->input->post('stokawal'),
                        'harga_kredit'      => doubleval($nol),
                        'jml_kredit'        => doubleval($nol),
                        'subtotal_kredit'   => doubleval($nol)
                    );


            if ($this->TransaksiModel->insert_data($data))
            {
                if($this->TransaksiDetailModel->insert_data($datadetail)){
                $res['url']     = $this->areaUrl;
                $res['success'] = true;
                $res['message'] = 'Tambah data berhasil';
                 }
            }
        }
        
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }


    public function edit($id = 0)
    {
        $this->cek_edit();

        $data['action'] = $this->areaUrl.'update';
        $row = $this->masterHargaSatuanModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_master_harga_satuan'] = $row->id_master_harga_satuan;
            $this->template('MasterHargaSatuan/vEdit',$data);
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

        $id = $this->input->post('id_master_harga_satuan');
        $this->form_validation->set_rules('id_master_harga_satuan','id master harga satuan','required');
        $this->form_validation->set_rules('master_barang_id','master barang id','trim|required');
        $this->form_validation->set_rules('satuan_id','satuan id','trim|required');
        $this->form_validation->set_rules('master_group_id','master group id','trim|required');
        $this->form_validation->set_rules('harga','harga','trim|required|integer');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'master_barang_id' => $this->input->post('master_barang_id'),
                        'satuan_id' => $this->input->post('satuan_id'),
                        'master_group_id' => $this->input->post('master_group_id'),
                        'harga' => $this->input->post('harga'),
                    );

            $row = $this->masterHargaSatuanModel->get($id);
            if ($row) 
            {
                if ($this->masterHargaSatuanModel->update($data, $id))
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
            $row = $this->TransaksiModel->get($id);

            if ($row) {
                $this->TransaksiModel->delete($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }

 

    public function ddHargaBarang($m='')
    {
        $stokAwal = $this->StokAwalModel->cekStokAwalBarang();
        $idBarang = [];
        if($stokAwal){
            foreach ($stokAwal as $k) {
                $idBarang[] = "'$k->id_master_barang'"; 
            }
        }
        $barangId = implode(',',$idBarang);

        $limit  = ($this->input->get('limit')) ? $this->input->get('limit') : 30 ;
        $page   = ($this->input->get('page')) ? $this->input->get('page') : 1 ;
        $page   = $page - 1;
       
        $where =array();
        $start =  ($page*$limit);
        $length = $limit;
        $q = "SELECT * FROM master_barang";
        if($stokAwal){
            $where[] = "id_master_barang not in (".$barangId.")";
        }
         if ($this->input->get('q')) {
             $where[] = "(LOWER(kd_sku) LIKE '%".strtolower($this->input->get('q'))."%' OR LOWER(nm_barang) LIKE '%".strtolower($this->input->get('q'))."%')";
         }

        if ( count($where) > 0 ) 
        {
            $where = implode(' AND ', $where);
            $q .= " WHERE $where"; 
        }
            $q .= " ORDER BY id_master_barang";
            $q .= " LIMIT $start , $length ";
        $data_db = $this->db->query($q)->result();

        $res     =array();
        if ($data_db) {
            foreach ($data_db as $r) {
                $item=array();
                $item['id']    = $r->id_master_barang."#".$r->nm_barang;
                $item['title'] = "[".$r->kd_sku."]"."-".$r->nm_barang;
                $res[] = $item;
            }
        }
        $output["items"]=$res;
        $output["total_count"]=$this->{$m}->count_rows();
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function cetak()
    {
       
        $this->load->view('report/stok_barang');
    }

    public function getbarangbyID()
    {
        $res['success'] = false;
        $idbarang = $this->input->post('transaksiId');
        $b = $this->masterBarangModel->where('kd_sku',$idbarang)->get();
       
        if ( $b )
        {
            $res['success'] = true;
            $res['barang'] = $b;
        }

        $this->output->set_content_type('application/json')->set_output(json_encode($res));
        
    }

    

}

/* End of file MasterHargaSatuan.php */
/* Location: ./application/controllers/MasterHargaSatuan.php */
<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class Penjualan extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'Barang Keluar';
        $this->areaUrl = site_url('penjualan/');
        $this->areaUrlSampah = site_url('penjualan/sampah');
        
        $this->load->model([
            'penjualanModel',
            'MasterPelangganModel',
            'transaksiModel',
            'TransaksiTypeDetailModel',
            'TransaksiHutangModel',
            'TransaksiPengembalianModel',
            'TransaksiDetailModel',
            'AkunJurnalModel',
            'SettingTokoModel',
            'MasterHapusTransaksiModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function create()
    {
        $this->cek_read();
        
        $this->template('Penjualan/vList');
    }



        public function index()
    {
        $this->cek_create();
        $data['toko']               = $this->SettingTokoModel->get('1');
        $data['grouppelanggan'] = $this->MasterPelangganModel->getGroupPelanggan();
        $data['pelanggan']      = $this->MasterPelangganModel->get_all();
        $data['ttlpenjualan']   = $this->transaksiModel->getCountPenjualan();
        $data['action']         = $this->areaUrl.'store';
        $this->template('Penjualan/vCreate',$data);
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

        $t = $this->penjualanModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $operator = $this->usersModel->get($d->created_by)->{$this->usersModel->label};
                $id = $d->id_transaksi;
                $disabled = '';
                $tglNow= date('Y-m-d');
                if ($this->jwt->group_id != 1 && $d->tgl_transaksi < $tglNow ) {
                    $disabled = 'disabled';
                }


                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" '.$disabled.'/> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
                    btnRead($id, $d->id_transaksi),
                    $d->no_transaksi,
                    $d->tgl_transaksi,
                    idr($d->total),
                    $d->nama,
                    $d->alamat,
                    $operator,
                   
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

        $row = $this->penjualanModel->where(array('id_transaksi'=>$id))->get();

        if ($row) 
        {
            $data['row'] = $row;
             $data['pembelian'] = $this->TransaksiDetailModel->where(array('transaksi_id'=>$id))->get_all();
            $this->template('Penjualan/vRead',$data);
        } 
        else 
        {
            show_error('Data tidak ditemukan');
        }
    }    



    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('tgl_pembelian','tgl transaksi','trim');
        $this->form_validation->set_rules('ttl_pembelian','total','trim|required');
        $this->form_validation->set_rules('pelanggan_id','nm pelanggan','trim|required');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            if(str_replace('.','',$this->input->post('jmlblnj')) >= $this->input->post('ttl_pembelian')){
                $tglJatuhTempo = ($this->input->post('pricing')=='true') ? $this->JatuhTempo() : reFormatTanggal($this->input->post('tgl_pembelian')); 
                $tunai = ($this->input->post('pricing')=='true') ? '0':'1';
                $id= getKey($this->jwt->user_id);
                $rincianId = $this->input->post('rincianId');
                $dataRincian = array();
                foreach ($rincianId as $key => $v) {
                    $master_barang_id = implode(',',$this->input->post('id_barang_'.$v));
                    $nm_barang        = implode(',',$this->input->post('nm_barang_'.$v));
                    $harga_id         = implode(',',$this->input->post('harga_'.$v));
                    $diskon           = implode(',',$this->input->post('diskon_'.$v));
                    $harga_pembelian  = implode(',',$this->input->post('harga_pembelian_'.$v));
                    $hargajualdiskon  = implode(',',$this->input->post('hargajualdiskon_'.$v));
                    $jml_pengembalian = implode(',',$this->input->post('jml_'.$v));
                    $subtotal         = implode(',',$this->input->post('subtotal_'.$v));    

                    $dataRincian[] = array(
                            'transaksi_id'      => $id,
                            'master_barang_id'  =>  $master_barang_id,
                            'nm_barang'         =>  $nm_barang,
                            'harga_kredit'      =>  $harga_id,    
                            'jml_kredit'        =>  $jml_pengembalian,
                            'subtotal_kredit'   =>  $subtotal,
                            'created_at'        => date('Y-m-d H:i:s'),
                            'created_by'        => $this->jwt->user_id    
                        );  
                      $dataLaba[] = array(
                            'transaksi_id'      => $id,
                            'master_barang_id'  =>  $master_barang_id,
                            'nm_barang'         =>  $nm_barang,
                            'harga_beli'        =>  $harga_pembelian,  
                            'harga_jual'        =>  $harga_id,  
                            'diskon'            =>  $diskon, 
                            'harga_jual_akhir'  =>  $hargajualdiskon,    
                            'jumlah'            =>  $jml_pengembalian,
                            'created_at'        => date('Y-m-d H:i:s'),
                            'created_by'        => $this->jwt->user_id    
                        );  
                 }
                $data = array(
                    'id_transaksi'      => $id,
                    'no_transaksi'      => $id,
                    'tgl_transaksi'     => reFormatTanggal($this->input->post('tgl_pembelian')),
                    'total'             => $this->input->post('ttl_pembelian'),
                    'bayar'             => str_replace('.','',$this->input->post('jmlblnj')),
                    'kembali'           => str_replace('.','',$this->input->post('kembali')),
                    'type_transaksi_id' => '3',
                    'tgl_jatuh_tempo'   =>  $tglJatuhTempo,
                    'tunai'             => $tunai,
                    'created_at'        => date('Y-m-d H:i:s'),
                    'created_by'        => $this->jwt->user_id
                );
                $datatypetransaksidetail = array(
                    'transaksi_id'      => $id,
                    'objek_transaksi'   =>$this->input->post('pelanggan_id'),
                    'created_at'        => date('Y-m-d H:i:s'),
                    'created_by'        => $this->jwt->user_id

                );
                $id_transaksi_hutang = $this->getId();
                $nextId = $id_transaksi_hutang+1;
                $datahutang = array(
                    'id_transaksi_hutang'       => $id_transaksi_hutang,
                    'transaksi_id'              => $id,
                    'jenis_transaksi_hutang'    => 'HutangPenjualan',
                    'tgl_transaksi'             => reFormatTanggal($this->input->post('tgl_pembelian')),
                    'jml_kredit'                => $this->input->post('ttl_pembelian'),
                    'created_at'                => date('Y-m-d H:i:s'),
                    'created_by'                => $this->jwt->user_id
                );

                if ($this->transaksiModel->insert_data($data))
                {
                    $this->TransaksiTypeDetailModel->insert($datatypetransaksidetail);
                    $this->db->insert_batch('transaksi_detail', $dataRincian);
                    $this->db->insert_batch('transaksi_detail_laba', $dataLaba);
                    $this->transaksiModel->updateLastHistoriTransaksi($id,$this->input->post('pelanggan_id'));
                    if($this->input->post('pricing')=='true'){
                        // $this->TransaksiHutangModel->insert_data($datahutang);
                        // $this->updateId($nextId);
                    }else{
                        $this->AkunJurnalModel->JurnalPenjualanCass($id,null,reFormatTanggal($this->input->post('tgl_pembelian')),$this->input->post('ttl_pembelian'),$this->input->post('uraian'));

                    }
                    $res['url']     = $this->areaUrl.'print/'.$id;
                    $res['success'] = true;
                    $res['message'] = 'Tambah data berhasil';
                }
            }else{
                $res['success'] = false;
                $res['message'] = 'Anda kurang bayar';
            }
        }
        
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }


    public function edit($id = 0)
    {
        $this->cek_edit();

        $data['action'] = $this->areaUrl.'update';
        $row = $this->penjualanModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data[''] = $row->id_transaksi;
            $this->template('Penjualan/vEdit',$data);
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
        $this->form_validation->set_rules('id_transaksi','id transaksi','trim|required');
        $this->form_validation->set_rules('no_transaksi','no transaksi','trim');
        $this->form_validation->set_rules('tgl_transaksi','tgl transaksi','trim');
        $this->form_validation->set_rules('total','total','trim');
        $this->form_validation->set_rules('nama','nama','trim');
        $this->form_validation->set_rules('alamat','alamat','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'id_transaksi' => $this->input->post('id_transaksi'),
                        'no_transaksi' => $this->input->post('no_transaksi'),
                        'tgl_transaksi' => $this->input->post('tgl_transaksi'),
                        'total' => $this->input->post('total'),
                        'nama' => $this->input->post('nama'),
                        'alamat' => $this->input->post('alamat'),
                    );

            $row = $this->penjualanModel->get($id);
            if ($row) 
            {
                if ($this->penjualanModel->update($data, $id))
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
            $row = $this->transaksiModel->get($id);
            $rowrefid = $this->TransaksiPengembalianModel->where(array('ref_transaksi_id'=>$id))->get();

            if ($row) {
                 if($rowrefid){
                    $this->transaksiModel->masterHapus($id);
                    $this->TransaksiDetailModel->masterHapus($id);
                    $this->TransaksiTypeDetailModel->masterHapus($id);
                    $this->AkunJurnalModel->delete_transaksi('id_trx',$id);
                    $this->transaksiModel->delete($id);
                    $this->transaksiModel->delete($rowrefid->transaksi_id);
                    
                }else{
                    $this->transaksiModel->masterHapus($id);
                    $this->TransaksiDetailModel->masterHapus($id);
                    $this->TransaksiTypeDetailModel->masterHapus($id);
                    $this->AkunJurnalModel->delete_transaksi('id_trx',$id);
                    $this->AkunJurnalModel->delete_transaksi('sub_id_trx',$id);
                    $this->transaksiModel->delete($id);
                   

                }
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }

    public function getpelangganbyID()
    {
        $res['success'] = false;
        $id = $this->input->post('pelangganId');
        $b = $this->MasterPelangganModel->where('id_master_pelanggan', $id)->get();
        if ( $b )
        {
            $res['success'] = true;
            $res['pelanggan'] = $b;
            $cekHistori = $this->transaksiModel->getLastTransaksi($b->histori_transaksi_id);
            if($cekHistori){
                $res['lasttransaksi'] = $this->transaksiModel->getLastTransaksi($b->histori_transaksi_id);    
            }else{
                $res['lasttransaksi'] = $this->transaksiModel->getLostLastTransaksi($id);    
            }
            
        }

        $this->output->set_content_type('application/json')->set_output(json_encode($res));
        
    }

     public function getbarangbyID()
    {
        $res['success'] = false;
        $idbarang = $this->input->post('transaksiId');
        $idgroup  = $this->input->post('groupId');
        $q = "SELECT
                master_barang.*,
                master_harga_satuan.harga,
                v_stok_barang.stokbarang 
            FROM
                `master_harga_satuan`
                INNER JOIN master_barang ON master_barang.id_master_barang = master_harga_satuan.master_barang_id
                INNER JOIN v_stok_barang ON v_stok_barang.id_master_barang = master_barang.id_master_barang 
            WHERE
                master_barang.id_master_barang = '$idbarang' 
                AND master_harga_satuan.master_group_id = '$idgroup'";
        $b = $this->db->query($q)->row();
        if ( $b )
        {
            $res['success'] = true;
            $res['barang'] = $b;
        }

        $this->output->set_content_type('application/json')->set_output(json_encode($res));
        
    }

        public function dd($m='')
    {
        
        $this->load->model($m);
        $limit  = ($this->input->get('limit')) ? $this->input->get('limit') : 30 ;
        $page   = ($this->input->get('page')) ? $this->input->get('page') : 1 ;
        $page   = $page - 1;
       
        $where =array();
        $start =  ($page*$limit);
        $length = $limit;
        $q = "SELECT * FROM master_barang";    
         if ($this->input->get('q')) {
             $where[] = "(LOWER(kd_sku) LIKE '%".strtolower($this->input->get('q'))."%' OR LOWER(nm_barang) LIKE '%".strtolower($this->input->get('q'))."%') ";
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
                $item['id']    = $r->id_master_barang;
                $item['title'] = "[".$r->kd_sku."]"."-".$r->nm_barang;
                $res[] = $item;
            }
        }
        $output["items"]=$res;
        $output["total_count"]=$this->{$m}->count_rows();
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

       public function print($transaksiId)
    {
        // $this->load->view('report/print_nota_a4');
        $data['toko']               = $this->SettingTokoModel->get('1');
        $data['pelanggan']          = $this->MasterPelangganModel->getPelangganbyTransaksi($transaksiId);
        $data['transaksi_detail']   = $this->TransaksiDetailModel->get_all_transaksi($transaksiId);
        $data['transaksiwa']        = $this->transaksiModel->getLastTransaksi($transaksiId);
        $data['transaksi']          = $this->transaksiModel->get($transaksiId);
        $this->template('report/nota',$data);
    }
    
    
    public function printread($transaksiId)
    {
        // $this->load->view('report/print_nota_a4');
        $data['toko']               = $this->SettingTokoModel->get('1');
        $data['pelanggan']          = $this->MasterPelangganModel->getPelangganbyTransaksi($transaksiId);
        $data['transaksi_detail']   = $this->TransaksiDetailModel->get_all_transaksi($transaksiId);
        $data['transaksi']          = $this->transaksiModel->get($transaksiId);
        $data['transaksiwa']        = $this->transaksiModel->getLastTransaksi($transaksiId);
        $data['id_transaksi']       = $transaksiId;
        $this->template('report/notaread',$data);
    }

    public function printreadmobile($transaksiId)
    {
        
        $data['toko']               = $this->SettingTokoModel->get('1');
        $data['pelanggan']          = $this->MasterPelangganModel->getPelangganbyTransaksi($transaksiId);
        $data['transaksi_detail']   = $this->TransaksiDetailModel->get_all_transaksi($transaksiId);
        $data['transaksi']          = $this->transaksiModel->get($transaksiId);
        $data['id_transaksi']       = $transaksiId;
        // $this->template('report/notaread',$data);
        $this->load->view('report/nota58',$data);
    }


    public function sampah()
    {
        $this->cek_read();
        
        $this->template('Penjualan/vListSampah');
    }

      public function getDatatableSampah()
    {
        $this->cek_read();
        
        $customActionName = $this->input->post('customActionName');
        $records          = array();

        if ($customActionName == "destroy") 
        {
            $records=$this->destroySampah();
        }

        $records["data"] = array();

        $t = $this->penjualanModel->getDataSampah();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $operator = $this->usersModel->get($d->created_by)->{$this->usersModel->label};
                $id = $d->id_transaksi;
                $disabled = '';
                $tglNow= date('Y-m-d');
                if ($this->jwt->group_id != 1 ) {
                    $disabled = 'disabled';
                }


                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" '.$disabled.'/> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
                    $d->created_at,
                    $d->no_transaksi,
                    $d->tgl_transaksi,
                    idr($d->total),
                    $d->nama,
                    $d->alamat,
                    $operator,
                    $d->detail_barang,
                   
                );
            }
        }
        $records["draw"]            = $t['draw'];
        $records["recordsTotal"]    = $t['total_rows'];
        $records["recordsFiltered"] = $t['total_rows'];

        $this->output->set_content_type('application/json')->set_output(json_encode($records));
    }


    public function destroySampah()
    {
        $this->cek_destroy();

        $ids = $this->input->post('id[]');
        foreach ($ids as $id) 
        {
            $row = $this->MasterHapusTransaksiModel->get($id);
            if ($row) {
                $this->MasterHapusTransaksiModel->delete($id);
            }
        }
        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }




    

}

/* End of file Penjualan.php */
/* Location: ./application/controllers/Penjualan.php */
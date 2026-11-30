<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class Pembelian extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'Barang Masuk';
        $this->areaUrl = site_url('pembelian/');
        
        $this->load->model([
            'pembelianModel',
            'transaksiModel',
            'MasterBarangModel',
            'MasterSuplierModel',
            'TransaksiTypeDetailModel',
            'TransaksiHutangModel',
            'TransaksiPengembalianModel',
            'TransaksiDetailModel',
            'bebanModel'
        ]);

        // $this->cekGroup(1,2);
        
    }

    public function create()
    {
        $this->cek_read();
        
        $this->template('Pembelian/vList');
    }

    public function index()
    {
        $this->cek_create();
        $data['suplier']        = $this->MasterSuplierModel->get_all();
        $data['ttlpembelian']   = $this->transaksiModel->getCountPembelian();
        $data['action']         = $this->areaUrl.'store';
        $data['actionPerubahan']= $this->areaUrl.'storePerubahanHarga';
        $this->template('Pembelian/vCreate',$data);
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

        $t = $this->pembelianModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_transaksi;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
					btnRead($id, $d->no_transaksi),
					$d->tgl_transaksi,
					idr($d->total),
					$d->nm_suplier,
					$d->alamat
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

        $row = $this->pembelianModel->where(array('id_transaksi'=>$id))->get();

        if ($row) 
        {
            $data['action']     = $this->areaUrl.'storeBebanPembelian';
            $data['row'] = $row;
            $data['pembelian'] = $this->TransaksiDetailModel->where(array('transaksi_id'=>$id))->get_all();
            $this->template('Pembelian/vRead',$data);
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
        $this->form_validation->set_rules('idsuplier','nm suplier','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $tglJatuhTempo = ($this->input->post('pricing')=='true') ? $this->JatuhTempo() : reFormatTanggal($this->input->post('tgl_pembelian')); 
            $id= getKey($this->jwt->user_id);
            $rincianId = $this->input->post('rincianId');
            $dataRincian = array();
            foreach ($rincianId as $key => $v) {
                $master_barang_id = implode(',',$this->input->post('id_barang_'.$v));
                $nm_barang        = implode(',',$this->input->post('nm_barang_'.$v));
                $harga_id         = implode(',',$this->input->post('harga_'.$v));
                $jml_pengembalian = implode(',',$this->input->post('jml_'.$v));
                $subtotal         = implode(',',$this->input->post('subtotal_'.$v));    

                $dataRincian[] = array(
                        'transaksi_id'      => $id,
                        'master_barang_id'  =>  $master_barang_id,
                        'nm_barang'         =>  $nm_barang,
                        'harga_debet'      =>  $harga_id,    
                        'jml_debet'        =>  $jml_pengembalian,
                        'subtotal_debet'   =>  $subtotal,
                        'created_at'        => date('Y-m-d H:i:s'),
                        'created_by'        => $this->jwt->user_id    
                    );  
             }
            $data = array(
                'id_transaksi'      => $id,
                'no_transaksi'      => $id,
                'tgl_transaksi'     => reFormatTanggal($this->input->post('tgl_pembelian')),
                'total'             => $this->input->post('ttl_pembelian'),
                'type_transaksi_id' => '2',
                'tgl_jatuh_tempo'   =>  $tglJatuhTempo,
                'created_at'        => date('Y-m-d H:i:s'),
                'created_by'        => $this->jwt->user_id
            );
            $datatypetransaksidetail = array(
                'transaksi_id'      => $id,
                'objek_transaksi'   =>$this->input->post('idsuplier'),
                'created_at'        => date('Y-m-d H:i:s'),
                'created_by'        => $this->jwt->user_id

            );
            $id_transaksi_hutang = $this->getId();
            $nextId = $id_transaksi_hutang+1;
            $datahutang = array(
                'id_transaksi_hutang'       => $id_transaksi_hutang,
                'transaksi_id'              => $id,
                'jenis_transaksi_hutang'    => 'HutangPembelian',
                'tgl_transaksi'             => reFormatTanggal($this->input->post('tgl_pembelian')),
                'jml_debet'                 => $this->input->post('ttl_pembelian'),
                'created_at'                => date('Y-m-d H:i:s'),
                'created_by'                => $this->jwt->user_id
            );

            if ($this->transaksiModel->insert_data($data))
            {
                $this->TransaksiTypeDetailModel->insert($datatypetransaksidetail);
                $this->db->insert_batch('transaksi_detail', $dataRincian);
                if($this->input->post('pricing')=='true'){
                    $this->TransaksiHutangModel->insert_data($datahutang);
                    $this->updateId($nextId);
                }
                $res['url']     = $this->areaUrl;
                $res['success'] = true;
                $res['message'] = 'Tambah data berhasil';
            }
        }
        
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

    public function storeBebanPembelian()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('keterangan','keterangan','trim|required');
        $this->form_validation->set_rules('jumlah','jumlah','trim|required|integer');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $idBeban = $this->getId();
            $nextId = $idBeban+1;
            $data = array(
                        'id_beban'          => $idBeban,
                        'keterangan'        => $this->input->post('keterangan'),
                        'id_trx'            => $this->input->post('id_trx'),
                        'type_beban'        => 'BebanPembelian',
                        'tgl_transaksi'     => $this->input->post('tgl_transaksi'),
                        'jumlah'            => $this->input->post('jumlah'),
                        'created_at'        => date('Y-m-d H:i:s'),
                        'created_by'        =>  $this->jwt->user_id
                    );
            if ($this->bebanModel->insert_data($data))
            {
                // $res['url']     = site_url('pembelian/read/'.$this->input->post('id_trx'));
                $this->updateId($nextId);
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
        $row = $this->pembelianModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data[''] = $row->id_transaksi;
            $this->template('Pembelian/vEdit',$data);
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
        $this->form_validation->set_rules('nm_suplier','nm suplier','trim');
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
                        'nm_suplier' => $this->input->post('nm_suplier'),
                        'alamat' => $this->input->post('alamat'),
                    );

            $row = $this->pembelianModel->get($id);
            if ($row) 
            {
                if ($this->pembelianModel->update($data, $id))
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
                    $this->transaksiModel->delete($id);
                    $this->transaksiModel->delete($rowrefid->transaksi_id);
                    $this->bebanModel->where(['id_trx'=>$id])->delete();
                }else{
                    $this->transaksiModel->delete($id);
                    $this->bebanModel->where(['id_trx'=>$id])->delete();    
                }
                
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }

       public function dd($m='')
    {
        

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

       public function getbelibyID()
    {
        $res['success'] = false;
        $id = $this->input->post('transaksiId');
        $suplierId = $this->input->post('suplierId');
        $q = "SELECT
                    master_barang.id_master_barang,
                    master_barang.nm_barang,
                    master_barang_suplier.harga 
                FROM
                    `master_barang_suplier`
                    INNER JOIN master_barang ON master_barang.id_master_barang = master_barang_suplier.master_barang_id 
                WHERE
                    master_barang_suplier.master_barang_id = '$id' 
                    AND master_barang_suplier.master_suplier_id = '$suplierId'";
        $b = $this->db->query($q)->row();
        if ( $b )
        {
            $res['success'] = true;
            $res['barang'] = $b;
        }

        $this->output->set_content_type('application/json')->set_output(json_encode($res));
        
    }

         public function getsuplierbyID()
    {
        $res['success'] = false;
        $id = $this->input->post('suplierId');
        $b = $this->MasterSuplierModel->where('id_master_suplier', $id)->get();
        if ( $b )
        {
            $res['success'] = true;
            $res['suplier'] = $b;
        }

        $this->output->set_content_type('application/json')->set_output(json_encode($res));
        
    }

     public function storePerubahanHarga()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('master_suplier_id','master_suplier_id','trim|required');
        $this->form_validation->set_rules('master_barang_id','master_barang_id','trim|required');
        $this->form_validation->set_rules('hargaperubahan','harga_perubahan','trim|required');
        $master_suplier_id  = $this->input->post('master_suplier_id');
        $master_barang_id   = $this->input->post('master_barang_id');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            
            $hargaSuplier = array(
                       'harga' => $this->input->post('hargaperubahan')
                    );
            $hargaBarang = array(
                       'harga_pembelian' => $this->input->post('hargaperubahan')
                    );

            if ($this->pembelianModel->UpdatePerubahanHarga($hargaSuplier,$hargaBarang,$master_suplier_id,$master_barang_id))
            {
                // $res['url']     = site_url('pembelian/read/'.$this->input->post('id_trx'));
              
                $res['success'] = true;
                $res['message'] = 'Tambah data berhasil';
            }
        }
        
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

    

}

/* End of file Pembelian.php */
/* Location: ./application/controllers/Pembelian.php */
<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class ReturPenjualan extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'Pengembalian barang keluar dari pelanggan';
        $this->areaUrl = site_url('returPenjualan/');
        
        $this->load->model([
            'returPenjualanModel',
            'transaksiModel',
            'TransaksiPengembalianModel',
            'TransaksiHutangModel',
            'AkunJurnalModel'
        ]);

      
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('ReturPenjualan/vList');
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

        $t = $this->returPenjualanModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_transaksi;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';
                 $btnDetailJual = '<a href=javascript:void(0) onClick=readDetail("'.$d->id_transaksi.'")>'.$d->no_transaksi.'</a>';

                $records["data"][] = array(
                    $checkbox,
                    // btnRead($id, $d->no_transaksi),
                    $btnDetailJual,
                    $d->nota_penjualan,
                    convertDate($d->tgl_transaksi),
                    idr($d->total),
                    $d->nama,
                    $d->alamat,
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

        $row = $this->returPenjualanModel->get_id($id);

        if ($row) 
        {
            $transaksi = $this->returPenjualanModel->getTransaksiId($row->id_transaksi);
            $data['row'] = $row;
            $data['pembelian'] = $this->returPenjualanModel->getDetailTransaksi($transaksi->ref_transaksi_id);
            $data['pengembalian'] = $this->returPenjualanModel->getDetailTransaksi($transaksi->transaksi_id);

            $this->template('ReturPenjualan/vRead',$data);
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
        $this->template('ReturPenjualan/vCreate',$data);
    }

    public function store()
    {
      
        $this->cek_create();


         $res['success'] = false;
         $res['message'] = 'Simpan data gagal';

        $transaksiId = explode('#',$this->input->post('transaksi_id'));
        $rincianId = $this->input->post('rincianId');
        $dataRincian = array();
        $total = array();
        $id = getKey($this->jwt->user_id);
        foreach ($rincianId as $key => $v) {
            $master_barang_id = implode(',',$this->input->post('id_barang_'.$v));
            $nm_barang        = implode(',',$this->input->post('nm_barang_'.$v));
            $harga_id         = implode(',',$this->input->post('harga_'.$v));
            $jml_pengembalian = implode(',',$this->input->post('jml_pengembalian_'.$v));
            $subtotal         = $harga_id*$jml_pengembalian;
            $total[]          = $harga_id*$jml_pengembalian;
          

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
            'id_transaksi'      =>  $id,
            'no_transaksi'      =>  $id,
            'tgl_transaksi'     =>  reFormatTanggal($this->input->post('tgl_pengembalian')),
            'total'             =>  array_sum($total),
            'type_transaksi_id' => '5',
            'status_pengembalian'=> '1',
            'created_at'        => date('Y-m-d H:i:s'),
            'created_by'        => $this->jwt->user_id
        );
        $datapengembalian = array(
            'transaksi_id'      => $id,
            'ref_transaksi_id'  => $transaksiId[0],
            'keterangan'        => $this->input->post('keterangan'),
            'created_at'        => date('Y-m-d H:i:s'),
            'created_by'        => $this->jwt->user_id
        );
        $datatransaksitypedetail = array(
            'transaksi_id'      => $id,
            'objek_transaksi'   => $transaksiId[1],
            'created_at'        => date('Y-m-d H:i:s'),
            'created_by'        => $this->jwt->user_id, 
        );
        $dataref = array(
            'status_pengembalian' => 1
        );

        $dataarrayJurnal = [[
                'id_trx'        => $id,
                'sub_id_trx'    => $transaksiId[0],
                'tgl_transaksi' => reFormatTanggal($this->input->post('tgl_pengembalian')),
                'uraian'        => 'Pengembalian '.$transaksiId[0].' '.$this->input->post('keterangan'),
                'account'       => 'Kas',
                'debet'         => '0',
                'kredit'        => array_sum($total),
                'status'        => '1',
                'created_at'    => date('Y-m-d H:i:s'),
                'created_by'    => $this->jwt->user_id

            ],[
                'id_trx'        => $id,
                'sub_id_trx'    => $transaksiId[0],
                'tgl_transaksi' => reFormatTanggal($this->input->post('tgl_pengembalian')),
                'uraian'        => 'Pengembalian '.$transaksiId[0].' '.$this->input->post('keterangan'),
                'account'       => 'Penjualan',
                'debet'         => array_sum($total),
                'kredit'        => '0', 
                'status'        => '1',
                'created_at'    => date('Y-m-d H:i:s'),
                'created_by'    => $this->jwt->user_id               
            ]];
        
        $cekHutang=$this->TransaksiHutangModel->where('transaksi_id',$transaksiId[0])->where('jml_kredit !=','0')->get();
       // print_r($cekHutang);exit();

        $this->db->trans_start();
        $this->db->insert('transaksi', $data);
        $this->db->insert_batch('transaksi_detail', $dataRincian);
        $this->db->insert('transaksi_pengembalian', $datapengembalian);
        $this->db->insert('transaksi_type_detail', $datatransaksitypedetail);
        if(!$cekHutang){
            $this->db->insert_batch('akun_jurnal', $dataarrayJurnal);
        }
        $this->db->trans_complete();
        $this->transaksiModel->update($dataref, $transaksiId[0]);
        
        if($cekHutang){
            $this->TransaksiHutangModel->PengurangHutang($transaksiId[0],array_sum($total));
        }
        // var_dump($dataRincian);
     
        // $dataRincian = array();
        // foreach ($rincianId as $k => $v) 
        // {
           
    
        //         $jumlah     = implode( ',',$this->input->post('jml_pengembalian_'.$v));
        //         $totalPengembalianArray[] = implode( ',',$this->input->post('jml_pengembalian_'.$v));
        //         $totalPengembalian = array_sum($totalPengembalianArray);
        //         $spd        = implode(',',$this->input->post('spd_id_'.$v));
        //         $dpa_dpa_id = implode(',',$this->input->post('dpa_dpa_id_'.$v));
        //         $sikd_rek_rincian_obj_id = implode(',',$this->input->post('sikd_rek_rincian_obj_id_'.$v));
        //         $kd_rekening = implode(',',$this->input->post('kd_rekening_'.$v));
        //         $trx_belanja_id = implode(',',$this->input->post('trx_belanja_id_'.$v));
        //         $trx_blnj_rincian_id = implode(',',$this->input->post('trx_blnj_rincian_id_'.$v));
        //         $master_barang_id = implode(',',$this->input->post('id_barang_'.$v));
        //         $id = getKey($this->jwt->user_id);
             
        //         $dataRincian[] = array(
        //             'transaksi_id'      => $id,
        //             'master_barang_id'  =>  $master_barang_id,    
        //         );  
            
                
        // }
        //         $datapengembalian = array(
        //             'transaksi_id'      => $id,
        //             'ref_transaksi_id'  => $this->input->post('transaksi_id'),
        //             'keterangan'        => $this->input->post('keterangan')
        //         );
        //         $data = array(
        //             'id_transaksi'  =>  $id,
        //             'no_transaksi'  =>  $id,
        //             'tgl_transaksi' =>  reFormatTanggal($this->input->post('tgl_pengembalian')),
        //         );
        //  $this->db->insert('transaksi', $data);
        //  $this->db->insert('transaksi_pengembalian', $datapengembalian);
       

        
        if ($this->db->trans_status() === FALSE){
            $res['url']     = $this->areaUrl;
            $res['success'] = false;
            $res['message'] = 'Transaksi Gagal';
        }else{
            $res['url']     = $this->areaUrl;
            $res['success'] = true;
            $res['message'] = 'Tambah data berhasil';
        }
    

          

            
        
        
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }


    public function edit($id = 0)
    {
        $this->cek_edit();

        $data['action'] = $this->areaUrl.'update';
        $row = $this->returPenjualanModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data[''] = $row->id_transaksi;
            $this->template('ReturPenjualan/vEdit',$data);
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

            $row = $this->returPenjualanModel->get($id);
            if ($row) 
            {
                if ($this->returPenjualanModel->update($data, $id))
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
            $rowrefid = $this->TransaksiPengembalianModel->where(array('transaksi_id'=>$id))->get();

            if ($row) {
                $data= array(
                    'status_pengembalian'=>'0'
                );

                $cekHutang=$this->TransaksiHutangModel->where('transaksi_id',$rowrefid->ref_transaksi_id)->get();
                if($cekHutang){
                    $this->TransaksiHutangModel->PenambahHutang($rowrefid->ref_transaksi_id,$row->total);
                }
                if($this->transaksiModel->batal_pengembalian($data,$rowrefid->ref_transaksi_id)){
                    $this->transaksiModel->delete($id);
                    $this->AkunJurnalModel->delete_transaksi('id_trx',$id);    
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
        $q = "SELECT * FROM transaksi";
        $q .= " INNER JOIN transaksi_type_detail ON transaksi_type_detail.transaksi_id = transaksi.id_transaksi ";
        $q .= " INNER JOIN master_pelanggan ON master_pelanggan.id_master_pelanggan = transaksi_type_detail.objek_transaksi ";
          $where[] = " type_transaksi_id='3' ";
          $where[] = " status_pengembalian='0' ";
          $where[] = " jns_trx ='0' ";
        
         if ($this->input->get('q')) {
             $where[] = "(LOWER(no_transaksi) LIKE '%".strtolower($this->input->get('q'))."%' OR LOWER(nama) LIKE '%".strtolower($this->input->get('q'))."%') ";
         }

        if ( count($where) > 0 ) 
        {
            $where = implode(' AND ', $where);
            $q .= " WHERE $where"; 
        }
            $q .= " ORDER BY id_transaksi";
            $q .= " LIMIT $start , $length ";
        $data_db = $this->db->query($q)->result();

        $res     =array();
        if ($data_db) {
            foreach ($data_db as $r) {
                $item=array();
                $item['id']    = $r->id_transaksi."#".$r->id_master_pelanggan;
                $item['title'] = "[".$r->no_transaksi."]"."-".$r->nama;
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
        $transaksiId = explode('#',$this->input->post('transaksiId'));
        $id = $transaksiId[0];
        
        $b = $this->transaksiModel->where('id_transaksi', $id)->get();
        if ( $b )
        {
            $q=$this->db->query("
                    SELECT
                    id_transaksi_detail,
                    transaksi_id,
                    master_barang_id,
                    v_stok_barang.nm_barang as nm_barang,
                    harga_kredit AS harga_beli,
                    jml_kredit AS jml_beli,
                    stokbarang 
                FROM
                    transaksi_detail
                    INNER JOIN transaksi ON transaksi.id_transaksi = transaksi_detail.transaksi_id
                    INNER JOIN v_stok_barang ON v_stok_barang.id_master_barang = transaksi_detail.master_barang_id 
                WHERE
                    transaksi.id_transaksi = '$id'
                ORDER BY master_barang_id
                ")->result();

            $r = $q;
         
            $res['success'] = true;
            $res['belanja'] = $b;
            $res['rincian'] = $r;
        }

        $this->output->set_content_type('application/json')->set_output(json_encode($res));
        
        
    }
    
     public function viewDetailReturPenjualan()
    {
        $id = $this->input->post('referenceId');
        $row = $this->returPenjualanModel->get_id($id);

        if ($row) 
        {
            $transaksi = $this->returPenjualanModel->getTransaksiId($row->id_transaksi);
            $data['row'] = $row;
            $data['pembelian'] = $this->returPenjualanModel->getDetailTransaksi($transaksi->ref_transaksi_id);
            $data['pengembalian'] = $this->returPenjualanModel->getDetailTransaksi($transaksi->transaksi_id);

            $this->load->view('ReturPenjualan/vReadModal', $data);
           
        } else 
        {
            show_error('Data tidak ditemukan');
        }
       
    }


    

}

/* End of file ReturPenjualan.php */
/* Location: ./application/controllers/ReturPenjualan.php */
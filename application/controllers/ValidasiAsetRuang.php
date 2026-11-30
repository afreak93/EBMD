<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class ValidasiAsetRuang extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'ValidasiAsetRuang';
        $this->areaUrl = site_url('validasiAsetRuang/');
        
        $this->load->model([
            'validasiAsetRuangModel',
            'masterRuanganModel',
            'masterLokasiModel',
            'pegawaiModel',
            'validasiAsetRuangDetailModel',
            'validasiAsetRuangDetailLainnyaModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('ValidasiAsetRuang/vList');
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

        $t = $this->validasiAsetRuangModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_validasi_aset_ruang;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';
                $barcode = '<a href="'.$this->areaUrl.'barcode/'.$id.'" target="_blank" class="btn btn-outline btn-sm"><i class="fa fa-barcode"></i> Barcode</a>';
                $rfid = '<a href="'.$this->areaUrl.'rfid/'.$id.'" target="_blank" class="btn btn-outline btn-sm"><i class="fa fa-code-fork"></i> RFID</a>';

                $records["data"][] = array(
                    $checkbox,
					tglid($d->tanggal_validasi),
					$this->masterRuanganModel->get($d->master_ruangan_id)->{$this->masterRuanganModel->label},
					$this->pegawaiModel->get($d->petugas_ruang_id)->{$this->pegawaiModel->label},
                    $this->pegawaiModel->get($d->pengurus_barang_id)->{$this->pegawaiModel->label},
					$d->status_validasi,
                    $barcode.' '.$rfid
                );
            }
        }
        $records["draw"]            = $t['draw'];
        $records["recordsTotal"]    = $t['total_rows'];
        $records["recordsFiltered"] = $t['total_rows'];

        $this->output->set_content_type('application/json')->set_output(json_encode($records));
    }

    public function barcode($id=null)
    {
        $this->cek_read();

        $row = $this->validasiAsetRuangModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $this->template('ValidasiAsetRuang/vRead',$data);
        } 
        else 
        {
            show_error('Data tidak ditemukan');
        }
    }    

    public function rfid($id=null)
    {
        $this->cek_read();

        $row = $this->validasiAsetRuangModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $this->template('ValidasiAsetRuang/vRFID',$data);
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
        $this->template('ValidasiAsetRuang/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
		if(!empty($this->input->post('tanggal_validasi')))
        $this->form_validation->set_rules('tanggal_validasi','tanggal validasi','trim|callback_check_date_format');
        $this->form_validation->set_rules('ruangan','master ruangan id','trim');
        $this->form_validation->set_rules('petugas_id','petugas id','trim');
        $this->form_validation->set_rules('status_validasi','status validasi','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $petugas_ruang_id = $this->masterRuanganModel->get($this->input->post('ruangan'));
            $pengurus_barang_id = $this->masterLokasiModel->get($this->jwt->wilayah_id);
            $data = array(
                        'tanggal_validasi'      => sys_date($this->input->post('tanggal_validasi')),
                        'master_ruangan_id'     => $this->input->post('ruangan'),
                        'petugas_ruang_id'      => $petugas_ruang_id->penanggung_jawab,
                        'pengurus_barang_id'    => $pengurus_barang_id->pengurus_barang_id,
                    );
            if ($id=$this->validasiAsetRuangModel->insert($data))
            {
                $this->db->query("INSERT INTO validasi_aset_ruang_detail (
                        validasi_aset_ruang_id,
                        kode_data,
                        nama_data,
                        shb_sub_sub_rincian_objek_id,
                        nama_shb_sub_sub_rincian_objek,
                        no_register,
                        merk,
                        tipe,
                        tahun_perolehan,
                        nilai_baru,
                        keterangan,
                        gambar,
                        qrcode,
                        kondisi
                    )
                    SELECT
                        " . $this->db->escape($id) .  " AS validasi_aset_ruang_id,
                        kode_data,
                        nama_data,
                        shb_sub_sub_rincian_objek_id,
                        nama_shb_sub_sub_rincian_objek,
                        no_register,
                        merk,
                        tipe,
                        tahun_perolehan,
                        nilai_baru,
                        keterangan,
                        gambar,
                        qrcode,
                        CASE
                        WHEN tidak_dapat_ditelusuri_nilai > 0 THEN 'tidak_dapat_ditelusuri'
                        WHEN rusak_berat_nilai > 0 THEN 'rusak_berat'
                        WHEN rusak_ringan_nilai > 0 THEN 'rusak_ringan'
                        WHEN baik_nilai > 0 THEN 'baik'
                        ELSE 'tidak_diketahui'
                    END AS kondisi
                    FROM dw_kib_b
                    WHERE id_master_ruangan = " . $this->db->escape($this->input->post('ruangan')) .  "
                    ORDER BY kode_data, tahun_perolehan, no_register;
                    ");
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
        $row = $this->validasiAsetRuangModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_validasi_aset_ruang'] = $row->id_validasi_aset_ruang;
            $this->template('ValidasiAsetRuang/vEdit',$data);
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

        $id = $this->input->post('id_validasi_aset_ruang');
        $this->form_validation->set_rules('id_validasi_aset_ruang','id validasi aset ruang','required');
		if(!empty($this->input->post('tanggal_validasi')))
        $this->form_validation->set_rules('tanggal_validasi','tanggal validasi','trim|callback_check_date_format');
        $this->form_validation->set_rules('master_ruangan_id','master ruangan id','trim');
        $this->form_validation->set_rules('petugas_id','petugas id','trim');
        $this->form_validation->set_rules('status_validasi','status validasi','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'tanggal_validasi' => sys_date($this->input->post('tanggal_validasi')),
                        'master_ruangan_id' => $this->input->post('master_ruangan_id'),
                        'petugas_id' => $this->input->post('petugas_id'),
                        'status_validasi' => $this->input->post('status_validasi'),
                    );

            $row = $this->validasiAsetRuangModel->get($id);
            if ($row) 
            {
                if ($this->validasiAsetRuangModel->update($data, $id))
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
            $row = $this->validasiAsetRuangModel->get($id);

            if ($row) {
                $this->validasiAsetRuangModel->delete($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }

     public function getRuanganLokasi()
    {
        $where = [];
        $q = "SELECT id_master_ruangan,nama_ruangan FROM master_ruangan";

            if ($this->input->post('kode_lokasi') != '' ){
                $where[] = " master_lokasi_id = "."'".$this->input->post('kode_lokasi')."' ";
            }
             if ( count($where) > 0 ) 
            {
                $where = implode(' AND ', $where);
                $q .= " WHERE $where"; 
            }


           $q .=     "ORDER BY id_master_ruangan ";

        $result = $this->db->query($q)->result();
        $res = array();
        if ($result) {
            foreach ($result as $k) {
                $res[] = array( 'id' => $k->id_master_ruangan , 'nama' => $k->nama_ruangan);
            }
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

    public function getDataDetailCek()
    {
         $ruang_cek_id = $this->input->post('Id');
         $data['ruang_cek_id'] = $ruang_cek_id;
         $data['rowdata'] = $this->validasiAsetRuangDetailModel->where('validasi_aset_ruang_id',$ruang_cek_id)->get_all();
         $data['rowdatalain'] = $this->validasiAsetRuangDetailLainnyaModel->where('validasi_aset_ruang_id',$ruang_cek_id)->get_all();
         $this->load->view('ValidasiAsetRuang/vEdit',$data);

    }

    public function updateAdaByBarcode()
    {
        $this->output->set_content_type('application/json');

        $kode = $this->input->post('kode');
        $id_validasi = $this->input->post('id_validasi');

        if (!$kode || !$id_validasi) {
            echo json_encode(['success' => false, 'message' => 'Data tidak lengkap.']);
            return;
        }
        $row = $this->validasiAsetRuangDetailModel->like('qrcode', $kode)->where('validasi_aset_ruang_id', $id_validasi)->get();
        if($row){
                $this->db->where('id_validasi_aset_ruang_detail', $row->id_validasi_aset_ruang_detail);
                $updated = $this->db->update('validasi_aset_ruang_detail', ['kondisi_ada' => 1]);
            if ($updated) {
                    echo json_encode(['success' => true]);
            }else{
                    echo json_encode(['success' => false]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Data tidak ditemukan atau sudah diupdate.']);
        }
    }

    public function excel() {
        $id_validasi = $this->input->post('id_validasi');
        if (isset($_FILES["file"]["name"])) {
            $file_tmp = $_FILES['file']['tmp_name'];
            $object = PHPExcel_IOFactory::load($file_tmp);

            $data       = [];
            $datalain   = [];
            foreach ($object->getWorksheetIterator() as $worksheet) {
                $highestRow = $worksheet->getHighestRow();
                $highestColumn = $worksheet->getHighestColumn();

                for ($row = 2; $row <= $highestRow; $row++) {
                    $epchex = $worksheet->getCellByColumnAndRow(2, $row)->getValue();
                    $epc    = $this->hexToDecimalBcmath($epchex);


                    $rowArray = $this->validasiAsetRuangDetailModel
                        ->like('qrcode', $epc)
                        ->where('validasi_aset_ruang_id', $id_validasi)
                        ->get();

                    if($rowArray){    
                        $data[] = $rowArray;
                    }else{
                        $rowLainArray = $this->validasiAsetRuangDetailLainnyaModel
                        ->like('qrcode', $epc)
                        ->where('validasi_aset_ruang_id', $id_validasi)
                        ->get();
                        if(!$rowLainArray){
                            $datalain[] = [
                                'validasi_aset_ruang_id' => $id_validasi,
                                'qrcode'                 => 'qrbarang/'.$epc.'.png',
                                'created_at'             => date('Y-m-d H:i:s'),
                                'created_by'             => $this->jwt->user_id
                            ];    
                            
                        }
                        
                        
                    }
                    
                }

            }


            $updated = $this->_uploadRfid($data,$datalain);

            if($updated){
                $res['url']     = $this->areaUrl . 'rfid/' . $id_validasi;
                $res['success'] = true;
                $res['message'] = 'Data berhasil diupload';
            } else {
                $res['success'] = false;
                $res['message'] = 'Data gagal diupload';
            }

            $this->output->set_content_type('application/json')->set_output(json_encode($res));
        }

    }

        private function _uploadRfid($datas,$datalains)
        {
            
            $this->db->trans_start();
            $this->db->trans_strict(); 
            
            if(!empty($datas)){
                foreach ($datas as $r) {
                    $this->db->where('id_validasi_aset_ruang_detail', $r->id_validasi_aset_ruang_detail);
                    $this->db->update('validasi_aset_ruang_detail', ['kondisi_ada' => 1]);
                }
            }

            if(!empty($datalains)){
                $this->db->insert_batch('validasi_aset_ruang_detail_lainnya', $datalains);
            }

            $this->db->trans_complete();
            if ($this->db->trans_status() === FALSE){
                return FALSE;
            }else{
                return TRUE;
            }
        }

        private function hexToDecimalBcmath($hex)
        {
            $dec = '0';
            $len = strlen($hex);
            for ($i = 0; $i < $len; $i++) {
                $current = hexdec($hex[$i]);
                $dec = bcmul($dec, '16');
                $dec = bcadd($dec, $current);
            }
            return $dec;
        }


    public function viewDetailLainnya()
    {
        $id = $this->input->post('referenceId');
        $row = $this->validasiAsetRuangDetailLainnyaModel->where('validasi_aset_ruang_id',$id)->get_all();

        if ($row) 
        {
    
            $data['aset_lainnya'] = $this->validasiAsetRuangDetailLainnyaModel->get_aset_lainnya($id);
            $this->load->view('ValidasiAsetRuang/vModal', $data);
           
        } else 
        {
             echo json_encode([
                'status' => 'error',
                'message' => 'Data tidak ditemukan'
            ]);
        }
       
    }






    

}

/* End of file ValidasiAsetRuang.php */
/* Location: ./application/controllers/ValidasiAsetRuang.php */
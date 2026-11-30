<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class DataBangunanAir extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'DataBangunanAir';
        $this->areaUrl = site_url('dataBangunanAir/');
        
        $this->load->model([
            'dataBangunanAirModel',
			'masterLokasiModel',
			'shbSubSubRincianObjekModel',
			'pegawaiModel',
			'masterRuanganModel',
			'masterKondisiModel',
            'masterAsalUsulModel',
            'masterStatusBarangModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('DataBangunanAir/vList');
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

        $t = $this->dataBangunanAirModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_data_bangunan_air;
                $disabled = '';
                if ($this->jwt->group_id != 1) {
                    $disabled = 'disabled';
                }

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" '.$disabled.' /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
					btnRead($id, $d->kode_bangunan_air),
					$d->{$this->masterLokasiModel->label},
					$d->{$this->shbSubSubRincianObjekModel->label},
					$d->no_register,
					$d->nama_bangunan_air,
					$d->letak,
					$d->kontruksi,
					$d->bahan,
					$d->panjang,
					$d->lebar,
					$d->tinggi,
					$d->tahun_pembuatan,
					$d->tahun_perolehan,
					$d->jumlah,
					$d->satuan,
					$d->asal_usul,
					idr($d->nilai_baru),
					idr($d->nilai_perolehan),
					'<a data-fancybox="gallery" href="'. load_image("data_bangunan_air_gambar_barang/".$d->gambar_barang_img) .'" target="_blank">
                        <img style="max-width: 50px; max-height: 50px;" src="'. load_image("data_bangunan_air_gambar_barang/".$d->gambar_barang_img, "thumb") .'"  title="Klik untuk perbesar gambar" alt="image"> </a>',
					$d->{$this->pegawaiModel->label},
					$d->{$this->masterRuanganModel->label},
					$d->{$this->masterKondisiModel->label},
					$d->keterangan,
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

        $row = $this->dataBangunanAirModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $this->template('DataBangunanAir/vRead',$data);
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
        $this->template('DataBangunanAir/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('kode_bangunan_air','kode bangunan air','trim');
        $this->form_validation->set_rules('kode_lokasi','kode lokasi','trim');
        $this->form_validation->set_rules('shb_sub_sub_rincian_objek_id','shb sub sub rincian objek id','trim');
        $this->form_validation->set_rules('no_register','no register','trim');
        $this->form_validation->set_rules('nama_bangunan_air','nama bangunan air','trim');
        $this->form_validation->set_rules('letak','letak','trim');
        $this->form_validation->set_rules('kontruksi','kontruksi','trim');
        $this->form_validation->set_rules('bahan','bahan','trim');
        $this->form_validation->set_rules('panjang','panjang','trim');
        $this->form_validation->set_rules('lebar','lebar','trim');
        $this->form_validation->set_rules('tinggi','tinggi','trim');
        $this->form_validation->set_rules('tahun_pembuatan','tahun pembuatan','trim');
        $this->form_validation->set_rules('tahun_perolehan','tahun perolehan','trim');
        $this->form_validation->set_rules('jumlah','jumlah','trim');
        $this->form_validation->set_rules('satuan','satuan','trim');
        $this->form_validation->set_rules('asal_usul','asal usul','trim');
        $this->form_validation->set_rules('nilai_baru','nilai baru','trim');
        $this->form_validation->set_rules('nilai_perolehan','nilai perolehan','trim');
        $this->form_validation->set_rules('gambar_barang_img','gambar barang img','trim');
        $this->form_validation->set_rules('pegawai_id','pegawai id','trim');
        $this->form_validation->set_rules('ruangan_id','ruangan id','trim');
        $this->form_validation->set_rules('kondisi_id','kondisi id','trim');
        $this->form_validation->set_rules('keterangan','keterangan','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $newId = getKey($this->jwt->user_id);
            if($this->input->post('kode_bangunan_air')==''){
                $id_kode_alat=date('ymdhis').$newId;
            }else{
                $id_kode_alat=$this->input->post('kode_bangunan_air');
            }
            $data = array(
                        'id_data_bangunan_air' => $id_kode_alat,
                        'kode_bangunan_air' => $id_kode_alat,
                        'kode_lokasi' => $this->input->post('kode_lokasi'),
                        'shb_sub_sub_rincian_objek_id' => $this->input->post('shb_sub_sub_rincian_objek_id'),
                        'no_register' => $this->input->post('no_register'),
                        'nama_bangunan_air' => $this->input->post('nama_bangunan_air'),
                        'letak' => $this->input->post('letak'),
                        'kontruksi' => $this->input->post('kontruksi'),
                        'bahan' => $this->input->post('bahan'),
                        'panjang' => $this->input->post('panjang'),
                        'lebar' => $this->input->post('lebar'),
                        'tinggi' => $this->input->post('tinggi'),
                        'tahun_pembuatan' => $this->input->post('tahun_pembuatan'),
                        'tahun_perolehan' => $this->input->post('tahun_perolehan'),
                        'jumlah' => $this->input->post('jumlah'),
                        'satuan' => $this->input->post('satuan'),
                        'asal_usul' => $this->input->post('asal_usul'),
                        'nilai_baru' => $this->input->post('nilai_baru'),
                        'nilai_perolehan' => $this->input->post('nilai_perolehan'),
                        'pegawai_id' => $this->input->post('pegawai_id'),
                        'ruangan_id' => $this->input->post('ruangan'),
                        'kondisi_id' => $this->input->post('kondisi_id'),
                        'status' => $this->input->post('status'),
                        'qrcode'   => $id_kode_alat.'.png',
                        'keterangan' => $this->input->post('keterangan'),
                    );

            if (!empty($_FILES['image']['name']) ) 
            {
                $this->load->model('m_public_function');
                $upload_result = $this->m_public_function->doupload('data_bangunan_air_gambar_barang');
                if ($upload_result['success']) 
                {
                    $data['gambar_barang_img'] = $upload_result['data']['file_name'];
                } 
                else 
                {
                    $data['gambar_barang_img'] = '';
                    $res['message'] = $upload_result['message'];
                }
            }
        
            if ($this->dataBangunanAirModel->insert_data($data))
            {
                $this->qr($id_kode_alat);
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
        $row = $this->dataBangunanAirModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_data_bangunan_air'] = $row->id_data_bangunan_air;
            $this->template('DataBangunanAir/vEdit',$data);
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

        $id = $this->input->post('id_data_bangunan_air');
        $this->form_validation->set_rules('id_data_bangunan_air','id data bangunan air','required');
        $this->form_validation->set_rules('kode_bangunan_air','kode bangunan air','trim');
        $this->form_validation->set_rules('kode_lokasi','kode lokasi','trim');
        $this->form_validation->set_rules('shb_sub_sub_rincian_objek_id','shb sub sub rincian objek id','trim');
        $this->form_validation->set_rules('no_register','no register','trim');
        $this->form_validation->set_rules('nama_bangunan_air','nama bangunan air','trim');
        $this->form_validation->set_rules('letak','letak','trim');
        $this->form_validation->set_rules('kontruksi','kontruksi','trim');
        $this->form_validation->set_rules('bahan','bahan','trim');
        $this->form_validation->set_rules('panjang','panjang','trim');
        $this->form_validation->set_rules('lebar','lebar','trim');
        $this->form_validation->set_rules('tinggi','tinggi','trim');
        $this->form_validation->set_rules('tahun_pembuatan','tahun pembuatan','trim');
        $this->form_validation->set_rules('tahun_perolehan','tahun perolehan','trim');
        $this->form_validation->set_rules('jumlah','jumlah','trim');
        $this->form_validation->set_rules('satuan','satuan','trim');
        $this->form_validation->set_rules('asal_usul','asal usul','trim');
        $this->form_validation->set_rules('nilai_baru','nilai baru','trim');
        $this->form_validation->set_rules('nilai_perolehan','nilai perolehan','trim');
        $this->form_validation->set_rules('gambar_barang_img','gambar barang img','trim');
        $this->form_validation->set_rules('pegawai_id','pegawai id','trim');
        $this->form_validation->set_rules('ruangan_id','ruangan id','trim');
        $this->form_validation->set_rules('kondisi_id','kondisi id','trim');
        $this->form_validation->set_rules('keterangan','keterangan','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $newId = getKey($this->jwt->user_id);
            if($this->input->post('kode_bangunan_air')==''){
                $id_kode_alat=date('ymdhis').$newId;
            }else{
                $id_kode_alat=$this->input->post('kode_bangunan_air');
            }
            $data = array(
                        'kode_bangunan_air' => $id_kode_alat,
                        'kode_lokasi' => $this->input->post('kode_lokasi'),
                        'shb_sub_sub_rincian_objek_id' => $this->input->post('shb_sub_sub_rincian_objek_id'),
                        'no_register' => $this->input->post('no_register'),
                        'nama_bangunan_air' => $this->input->post('nama_bangunan_air'),
                        'letak' => $this->input->post('letak'),
                        'kontruksi' => $this->input->post('kontruksi'),
                        'bahan' => $this->input->post('bahan'),
                        'panjang' => $this->input->post('panjang'),
                        'lebar' => $this->input->post('lebar'),
                        'tinggi' => $this->input->post('tinggi'),
                        'tahun_pembuatan' => $this->input->post('tahun_pembuatan'),
                        'tahun_perolehan' => $this->input->post('tahun_perolehan'),
                        'jumlah' => $this->input->post('jumlah'),
                        'satuan' => $this->input->post('satuan'),
                        'asal_usul' => $this->input->post('asal_usul'),
                        'nilai_baru' => $this->input->post('nilai_baru'),
                        'nilai_perolehan' => $this->input->post('nilai_perolehan'),
                        'pegawai_id' => $this->input->post('pegawai_id'),
                        'ruangan_id' => $this->input->post('ruangan_id'),
                        'kondisi_id' => $this->input->post('kondisi_id'),
                        'keterangan' => $this->input->post('keterangan'),
                        'qrcode'                       => $id_kode_alat.'.png',
                        'status' => $this->input->post('status')
                    );

            if (!empty($_FILES['image']['name']) ) 
            {
                $this->load->model('m_public_function');
                $upload_result = $this->m_public_function->doupload('data_bangunan_air_gambar_barang');
                if ($upload_result['success']) 
                {
                    $data['gambar_barang_img'] = $upload_result['data']['file_name'];
                }
                else 
                {
                    $data['gambar_barang_img'] = '';
                    $res['message'] = $upload_result['message'];
                }
            }
        

            $row = $this->dataBangunanAirModel->get($id);
            if ($row) 
            {
                if ($this->dataBangunanAirModel->update($data, $id))
                {
                    if (!empty($_FILES['image']['name']) ) delete_image('data_bangunan_air_gambar_barang/'.$row->gambar_barang_img);
                    $this->qr($id_kode_alat);
                    $res['url']     = $this->areaUrl.'read/'.$id;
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
            $row = $this->dataBangunanAirModel->get($id);

            if ($row) {
                $this->dataBangunanAirModel->delete($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }
    

    public function excel()
    {
        $col = 'A';
        $row = 1;
        //load our new PHPExcel library
        $this->load->library('excel');
        //activate worksheet number 1
        $this->excel->setActiveSheetIndex(0);
        //name the worksheet
        $this->excel->getActiveSheet()->setTitle('report worksheet');

        //set style
        $styleArray = array(
            'borders' => array(
                'allborders' => array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN,
                    // 'color' => array('argb' => 'FFFF0000'),
                ),
            ),
        );
        $this->excel->getActiveSheet()->getDefaultStyle()->applyFromArray($styleArray);
        $this->excel->getActiveSheet()->getRowDimension(1)->setRowHeight(25);
        $this->excel->getActiveSheet()->getStyle($row)->getFont()->setBold(true);

        //set header column
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Kode Bangunan Air");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Kode Lokasi");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Shb Sub Sub Rincian Objek");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "No Register");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Nama Bangunan Air");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Letak");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Kontruksi");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Bahan");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Panjang");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Lebar");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Tinggi");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Tahun Pembuatan");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Tahun Perolehan");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Jumlah");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Satuan");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Asal Usul");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Nilai Baru");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Nilai Perolehan");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Gambar Barang");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Pegawai");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Ruangan");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Kondisi");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Keterangan");

        foreach (range('A', $col) as $col_id) {
            $this->excel->getActiveSheet()->getColumnDimension($col_id)->setWidth(20);
        }

        //set data
        foreach ($this->dataBangunanAirModel->get_all() as $data) {
            $col = 'A';
            $row++;
            
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->kode_bangunan_air);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->kode_lokasi);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->shb_sub_sub_rincian_objek_id);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->no_register);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->nama_bangunan_air);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->letak);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->kontruksi);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->bahan);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->panjang);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->lebar);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->tinggi);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->tahun_pembuatan);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->tahun_perolehan);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->jumlah);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->satuan);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->asal_usul);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->nilai_baru);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->nilai_perolehan);

            $filename = './'.'uploads/temp/'.$data->object_img;
            if (is_file($filename)  && file_exists($filename)) {
                $this->excel->getActiveSheet()->getRowDimension($row)->setRowHeight(100);
                $this->excel->getActiveSheet()->getColumnDimension($col)->setWidth(25);

                $objDrawing = new PHPExcel_Worksheet_Drawing();
                $objDrawing->setName($data->object_img);
                $objDrawing->setDescription($data->object_img);
                $objDrawing->setPath($filename);
                $objDrawing->setCoordinates($col++.$row);
                //setOffsetX works properly
                $objDrawing->setOffsetX(5);
                $objDrawing->setOffsetY(5);
                //set width, height
                $objDrawing->setWidth(100);
                $objDrawing->setHeight(100);
                $objDrawing->setWorksheet($this->excel->getActiveSheet());
            }
            
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->pegawai_id);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->ruangan_id);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->kondisi_id);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->keterangan);
        }
        $filename='report_DataBangunanAir.xls'; //save our workbook as this file name
        header('Content-Type: application/vnd.ms-excel'); //mime type
        header('Content-Disposition: attachment;filename="'.$filename.'"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache

        //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
        //if you want to save it as .XLSX Excel 2007 format
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        //force user to download the Excel file without writing it to server's HD
        $objWriter->save('php://output');
    }

    public function word()
    {
        header("Content-type: application/vnd.ms-word");
        header("Content-Disposition: attachment;Filename=DataBangunanAir.doc");

        $data = array(
            'DataBangunanAir_data' => $this->dataBangunanAirModel->get_all(),
            'start' => 0
        );

        $this->load->view('DataBangunanAir/vDoc',$data);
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

}

/* End of file DataBangunanAir.php */
/* Location: ./application/controllers/DataBangunanAir.php */
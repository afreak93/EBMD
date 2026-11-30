<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class MasterRuangan extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'MasterRuangan';
        $this->areaUrl = site_url('masterRuangan/');
        
        $this->load->model([
            'masterRuanganModel',
			'masterLokasiModel',
            'pegawaiModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('MasterRuangan/vList');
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

        $t = $this->masterRuanganModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_master_ruangan;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
					btnRead($id, $d->nama_ruangan),
                    $d->{$this->masterLokasiModel->label},
                    $d->{$this->pegawaiModel->label},
					$d->keterangan,
					'<a data-fancybox="gallery" href="'.load_image("master_ruangan_gambar_ruangan/".$d->gambar_ruangan_img) .'" target="_blank">
                        <img style="max-width: 50px; max-height: 50px;" src="'. load_image("master_ruangan_gambar_ruangan/".$d->gambar_ruangan_img, "thumb") .'"  title="Klik untuk perbesar gambar" alt="image"> </a>',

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

        $row = $this->masterRuanganModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $this->template('MasterRuangan/vRead',$data);
        } 
        else 
        {
            show_error('Data tidak ditemukan');
        }
    }    


    public function create()
    {
        $this->cek_create();
        $data['lokasiId']  = $this->jwt->wilayah_id;
        $data['action']    = $this->areaUrl.'store';
        $this->template('MasterRuangan/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('nama_ruangan','nama ruangan','trim|required');
        $this->form_validation->set_rules('keterangan','keterangan','trim');
        $this->form_validation->set_rules('gambar_img','gambar img','trim');
        $this->form_validation->set_rules('master_lokasi_id','Lokasi','trim|required');
        $this->form_validation->set_rules('penanggung_jawab','Penanggung Jawab','trim|required');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $id= getKey($this->jwt->user_id);
            $data = array(
                        'id_master_ruangan' => $id,
                        'nama_ruangan'      => $this->input->post('nama_ruangan'),
                        'keterangan'        => $this->input->post('keterangan'),
                        'master_lokasi_id'  => $this->input->post('master_lokasi_id'),
                        'penanggung_jawab'  => $this->input->post('penanggung_jawab'),
                    );

            if (!empty($_FILES['image']['name']) ) 
            {
                $this->load->model('m_public_function');
                $upload_result = $this->m_public_function->doupload('master_ruangan_gambar_ruangan');
                if ($upload_result['success']) 
                {
                    $data['gambar_ruangan_img'] = $upload_result['data']['file_name'];
                } 
                else 
                {
                    $data['gambar_ruangan_img'] = '';
                    $res['message'] = $upload_result['message'];
                }
            }
        
            if ($this->masterRuanganModel->insert_data($data))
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
        $row = $this->masterRuanganModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_master_ruangan'] = $row->id_master_ruangan;
            $data['lokasiId']  = $this->jwt->wilayah_id;
            $this->template('MasterRuangan/vEdit',$data);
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

        $id = $this->input->post('id_master_ruangan');
        $this->form_validation->set_rules('id_master_ruangan','id master ruangan','required');
        $this->form_validation->set_rules('nama_ruangan','nama ruangan','trim');
        $this->form_validation->set_rules('keterangan','keterangan','trim');
        $this->form_validation->set_rules('gambar_img','gambar img','trim');
        $this->form_validation->set_rules('master_lokasi_id','master lokasi id','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'nama_ruangan' => $this->input->post('nama_ruangan'),
                        'keterangan' => $this->input->post('keterangan'),
                        'master_lokasi_id' => $this->input->post('master_lokasi_id'),
                        'penanggung_jawab' => $this->input->post('penanggung_jawab'),
                    );

            if (!empty($_FILES['image']['name']) ) 
            {
                $this->load->model('m_public_function');
                $upload_result = $this->m_public_function->doupload('master_ruangan_gambar_ruangan');
                if ($upload_result['success']) 
                {
                    $data['gambar_ruangan_img'] = $upload_result['data']['file_name'];
                }
                else 
                {
                    $data['gambar_ruangan_img'] = '';
                    $res['message'] = $upload_result['message'];
                }
            }
        

            $row = $this->masterRuanganModel->get($id);
            if ($row) 
            {
                if ($this->masterRuanganModel->update($data, $id))
                {
                    if (!empty($_FILES['image']['name']) ) delete_image('master_ruangan_gambar_ruangan/'.$row->gambar_ruangan_img);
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
            $row = $this->masterRuanganModel->get($id);

            if ($row) {
                $this->masterRuanganModel->delete($id);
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
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Nama Ruangan");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Keterangan");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Gambar");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Master Lokasi");

        foreach (range('A', $col) as $col_id) {
            $this->excel->getActiveSheet()->getColumnDimension($col_id)->setWidth(20);
        }

        //set data
        foreach ($this->masterRuanganModel->get_all() as $data) {
            $col = 'A';
            $row++;
            
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->nama_ruangan);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->keterangan);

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
            
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->master_lokasi_id);
        }
        $filename='report_MasterRuangan.xls'; //save our workbook as this file name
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
        header("Content-Disposition: attachment;Filename=MasterRuangan.doc");

        $data = array(
            'MasterRuangan_data' => $this->masterRuanganModel->get_all(),
            'start' => 0
        );

        $this->load->view('MasterRuangan/vDoc',$data);
    }


   

}

/* End of file MasterRuangan.php */
/* Location: ./application/controllers/MasterRuangan.php */
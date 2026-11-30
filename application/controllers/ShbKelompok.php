<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class ShbKelompok extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'ShbKelompok';
        $this->areaUrl = site_url('shbKelompok/');
        
        $this->load->model([
            'shbKelompokModel',
			'shbAkunModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('ShbKelompok/vList');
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

        $t = $this->shbKelompokModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_shb_kelompok;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
					btnRead($id, $d->kd_shb_kelompok),
					$d->nama_shb_kelompok,
					$d->{$this->shbAkunModel->label},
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

        $row = $this->shbKelompokModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $this->template('ShbKelompok/vRead',$data);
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
        $this->template('ShbKelompok/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('kd_shb_kelompok','kd shb kelompok','trim');
        $this->form_validation->set_rules('nama_shb_kelompok','nama shb kelompok','trim');
        $this->form_validation->set_rules('shb_akun_id','shb akun id','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'kd_shb_kelompok' => $this->input->post('kd_shb_kelompok'),
                        'nama_shb_kelompok' => $this->input->post('nama_shb_kelompok'),
                        'shb_akun_id' => $this->input->post('shb_akun_id'),
                    );
            if ($this->shbKelompokModel->insert($data))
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
        $row = $this->shbKelompokModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_shb_kelompok'] = $row->id_shb_kelompok;
            $this->template('ShbKelompok/vEdit',$data);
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

        $id = $this->input->post('id_shb_kelompok');
        $this->form_validation->set_rules('id_shb_kelompok','id shb kelompok','required');
        $this->form_validation->set_rules('kd_shb_kelompok','kd shb kelompok','trim');
        $this->form_validation->set_rules('nama_shb_kelompok','nama shb kelompok','trim');
        $this->form_validation->set_rules('shb_akun_id','shb akun id','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'kd_shb_kelompok' => $this->input->post('kd_shb_kelompok'),
                        'nama_shb_kelompok' => $this->input->post('nama_shb_kelompok'),
                        'shb_akun_id' => $this->input->post('shb_akun_id'),
                    );

            $row = $this->shbKelompokModel->get($id);
            if ($row) 
            {
                if ($this->shbKelompokModel->update($data, $id))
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
            $row = $this->shbKelompokModel->get($id);

            if ($row) {
                $this->shbKelompokModel->delete($id);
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
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Kd Shb Kelompok");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Nama Shb Kelompok");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Shb Akun");

        foreach (range('A', $col) as $col_id) {
            $this->excel->getActiveSheet()->getColumnDimension($col_id)->setWidth(20);
        }

        //set data
        foreach ($this->shbKelompokModel->get_all() as $data) {
            $col = 'A';
            $row++;
            
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->kd_shb_kelompok);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->nama_shb_kelompok);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->shb_akun_id);
        }
        $filename='report_ShbKelompok.xls'; //save our workbook as this file name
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
        header("Content-Disposition: attachment;Filename=ShbKelompok.doc");

        $data = array(
            'ShbKelompok_data' => $this->shbKelompokModel->get_all(),
            'start' => 0
        );

        $this->load->view('ShbKelompok/vDoc',$data);
    }

}

/* End of file ShbKelompok.php */
/* Location: ./application/controllers/ShbKelompok.php */
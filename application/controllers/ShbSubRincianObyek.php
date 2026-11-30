<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class ShbSubRincianObyek extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'ShbSubRincianObyek';
        $this->areaUrl = site_url('shbSubRincianObyek/');
        
        $this->load->model([
            'shbSubRincianObyekModel',
			'shbRincianObjekModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('ShbSubRincianObyek/vList');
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

        $t = $this->shbSubRincianObyekModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_shb_sub_rincian_obyek;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
					btnRead($id, $d->kd_shb_sub_rincian_obyek),
					$d->nama_shb_sub_rincian_obyek,
					$d->{$this->shbRincianObjekModel->label},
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

        $row = $this->shbSubRincianObyekModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $this->template('ShbSubRincianObyek/vRead',$data);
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
        $this->template('ShbSubRincianObyek/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('kd_shb_sub_rincian_obyek','kd shb sub rincian obyek','trim');
        $this->form_validation->set_rules('nama_shb_sub_rincian_obyek','nama shb sub rincian obyek','trim');
        $this->form_validation->set_rules('shb_rincian_objek_id','shb rincian objek id','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'kd_shb_sub_rincian_obyek' => $this->input->post('kd_shb_sub_rincian_obyek'),
                        'nama_shb_sub_rincian_obyek' => $this->input->post('nama_shb_sub_rincian_obyek'),
                        'shb_rincian_objek_id' => $this->input->post('shb_rincian_objek_id'),
                    );
            if ($this->shbSubRincianObyekModel->insert($data))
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
        $row = $this->shbSubRincianObyekModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_shb_sub_rincian_obyek'] = $row->id_shb_sub_rincian_obyek;
            $this->template('ShbSubRincianObyek/vEdit',$data);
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

        $id = $this->input->post('id_shb_sub_rincian_obyek');
        $this->form_validation->set_rules('id_shb_sub_rincian_obyek','id shb sub rincian obyek','required');
        $this->form_validation->set_rules('kd_shb_sub_rincian_obyek','kd shb sub rincian obyek','trim');
        $this->form_validation->set_rules('nama_shb_sub_rincian_obyek','nama shb sub rincian obyek','trim');
        $this->form_validation->set_rules('shb_rincian_objek_id','shb rincian objek id','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'kd_shb_sub_rincian_obyek' => $this->input->post('kd_shb_sub_rincian_obyek'),
                        'nama_shb_sub_rincian_obyek' => $this->input->post('nama_shb_sub_rincian_obyek'),
                        'shb_rincian_objek_id' => $this->input->post('shb_rincian_objek_id'),
                    );

            $row = $this->shbSubRincianObyekModel->get($id);
            if ($row) 
            {
                if ($this->shbSubRincianObyekModel->update($data, $id))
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
            $row = $this->shbSubRincianObyekModel->get($id);

            if ($row) {
                $this->shbSubRincianObyekModel->delete($id);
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
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Kd Shb Sub Rincian Obyek");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Nama Shb Sub Rincian Obyek");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Shb Rincian Objek");

        foreach (range('A', $col) as $col_id) {
            $this->excel->getActiveSheet()->getColumnDimension($col_id)->setWidth(20);
        }

        //set data
        foreach ($this->shbSubRincianObyekModel->get_all() as $data) {
            $col = 'A';
            $row++;
            
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->kd_shb_sub_rincian_obyek);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->nama_shb_sub_rincian_obyek);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->shb_rincian_objek_id);
        }
        $filename='report_ShbSubRincianObyek.xls'; //save our workbook as this file name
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
        header("Content-Disposition: attachment;Filename=ShbSubRincianObyek.doc");

        $data = array(
            'ShbSubRincianObyek_data' => $this->shbSubRincianObyekModel->get_all(),
            'start' => 0
        );

        $this->load->view('ShbSubRincianObyek/vDoc',$data);
    }

}

/* End of file ShbSubRincianObyek.php */
/* Location: ./application/controllers/ShbSubRincianObyek.php */
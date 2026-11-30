<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class Pegawai extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'Pegawai';
        $this->areaUrl = site_url('pegawai/');
        
        $this->load->model([
            'pegawaiModel',
            'masterLokasiModel',
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('Pegawai/vList');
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

        $t = $this->pegawaiModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_pegawai;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
					btnRead($id, $d->nip),
					$d->nama_pegawai,
					$d->gol_ruang,
					$d->jabatan,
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

        $row = $this->pegawaiModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $this->template('Pegawai/vRead',$data);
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
        $this->template('Pegawai/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('nip','nip','trim');
        $this->form_validation->set_rules('nama_pegawai','nama pegawai','trim');
        $this->form_validation->set_rules('gol_ruang','gol ruang','trim');
        $this->form_validation->set_rules('jabatan','jabatan','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $id_pegawai = getKey($this->jwt->user_id);
            $data = array(
                        'id_pegawai'        => $id_pegawai,
                        'nip'               => str_replace('.',' ',$this->input->post('nip')),
                        'nama_pegawai'      => $this->input->post('nama_pegawai'),
                        'gol_ruang'         => $this->input->post('gol_ruang'),
                        'jabatan'           => $this->input->post('jabatan'),
                        'pendidikan'        => $this->input->post('pendidikan'),
                        'master_lokasi_id'  => $this->input->post('kode_lokasi'),
                        'jenis_kelamin'     => $this->input->post('jenis_kelamin'),
                        'tgl_lahir'         => sys_date($this->input->post('tgl_lahir')),
                        'telepon'           => $this->input->post('telepon'),
                        'pangkat'           => $this->input->post('pangkat'),
                        'jabatan'           => $this->input->post('jabatan'),
                        'eselon'           => $this->input->post('eselon'),
                        'alamat'            => $this->input->post('alamat')
                    );
            if ($this->pegawaiModel->insert_data($data))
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
        $row = $this->pegawaiModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_pegawai'] = $row->id_pegawai;
            $this->template('Pegawai/vEdit',$data);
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

        $id = $this->input->post('id_pegawai');
        $this->form_validation->set_rules('id_pegawai','id pegawai','required');
        $this->form_validation->set_rules('nip','nip','trim');
        $this->form_validation->set_rules('nama_pegawai','nama pegawai','trim');
        $this->form_validation->set_rules('gol_ruang','gol ruang','trim');
        $this->form_validation->set_rules('jabatan','jabatan','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
           

            $data = array(
                        'id_pegawai'        => $id,
                        'nip'               => str_replace('.',' ',$this->input->post('nip')),
                        'nama_pegawai'      => $this->input->post('nama_pegawai'),
                        'gol_ruang'         => $this->input->post('gol_ruang'),
                        'jabatan'           => $this->input->post('jabatan'),
                        'pendidikan'        => $this->input->post('pendidikan'),
                        'master_lokasi_id'  => $this->input->post('kode_lokasi'),
                        'jenis_kelamin'     => $this->input->post('jenis_kelamin'),
                        'tgl_lahir'         => sys_date($this->input->post('tgl_lahir')),
                        'telepon'           => $this->input->post('telepon'),
                        'jabatan'           => $this->input->post('jabatan'),
                        'eselon'           => $this->input->post('eselon'),
                        'alamat'            => $this->input->post('alamat')
                    );

            if (!empty($_FILES['image']['name']) ) 
            {
                $this->load->model('m_public_function');
                $upload_result = $this->m_public_function->doupload('pegawai');
                if ($upload_result['success']) 
                {
                    $data['img_ktp'] = $upload_result['data']['file_name'];
                }
                else 
                {
                    $data['img_ktp'] = '';
                    $res['message'] = $upload_result['message'];
                }
            }

            $row = $this->pegawaiModel->get($id);
            if ($row) 
            {
                if ($this->pegawaiModel->update_data($data, $id))
                {
                    if (!empty($_FILES['image']['name']) ) delete_image('pegawai/'.$row->img_ktp);
                    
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
            $row = $this->pegawaiModel->get($id);

            if ($row) {
                $this->pegawaiModel->delete($id);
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
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Nip");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Nama Pegawai");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Gol Ruang");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Jabatan");

        foreach (range('A', $col) as $col_id) {
            $this->excel->getActiveSheet()->getColumnDimension($col_id)->setWidth(20);
        }

        //set data
        foreach ($this->pegawaiModel->get_all() as $data) {
            $col = 'A';
            $row++;
            
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->nip);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->nama_pegawai);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->gol_ruang);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->jabatan);
        }
        $filename='report_Pegawai.xls'; //save our workbook as this file name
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
        header("Content-Disposition: attachment;Filename=Pegawai.doc");

        $data = array(
            'Pegawai_data' => $this->pegawaiModel->get_all(),
            'start' => 0
        );

        $this->load->view('Pegawai/vDoc',$data);
    }

}

/* End of file Pegawai.php */
/* Location: ./application/controllers/Pegawai.php */
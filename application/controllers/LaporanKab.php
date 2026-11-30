<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class LaporanKab extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'Laporan Kabupaten';
        $this->areaUrl = site_url('LaporanKab/');
        
        $this->load->model([
            'dataAlatAngkutanModel',
            'masterLokasiModel',
            'pegawaiModel',
            'masterRuanganModel',
            'shbSubSubRincianObjekModel',
            'masterKondisiModel',
            'masterAsalUsulModel',
            'masterStatusBarangModel',
            'timValAsetModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        $data['lokasiId']  = $this->jwt->wilayah_id;
        $data['action']    = $this->areaUrl.'export';
        $this->template('LaporanKab/vCreate',$data);
    }

    public function getKodeData()
    {
        $getLapKib =  strtolower($this->input->post('jenis_laporan_id'));
        $q = "SELECT DISTINCT(kode_data),nama_data FROM laporan_kib_".$getLapKib."
                ORDER BY kode_data";
        $result = $this->db->query($q)->result();
        $res = array();
        if ($result) {
            foreach ($result as $k) {
                $res[] = array( 'id' => $k->kode_data , 'nama' => $k->nama_data);
            }
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }


    public function export_excel()
    {
        $whereSatker = [];
        $whereAset = [];
        $whereData = [];
        $getLapKib =  strtolower($this->input->post('jenis_laporan'));

        $qSatker = "SELECT  DISTINCT(kode_lokasi),nama_lokasi FROM laporan_kib_".$getLapKib;
        if ($this->input->post('kode_lokasi') != '' ){
             $whereSatker[] = " kode_lokasi = "."'".$this->input->post('kode_lokasi')."' ";
        }
        if ($this->input->post('kode_data') != '' ){
             $whereSatker[] = " kode_data = "."'".$this->input->post('kode_data')."' ";
        }
           
            if ( count($whereSatker) > 0 ) 
            {
                $whereSatker = implode(' AND ', $whereSatker);
                $qSatker .= " WHERE $whereSatker"; 
            }

        $qSatker .= " ORDER BY kode_lokasi";
        $rsSatker = $this->db->query($qSatker)->result();

        $qAset = "SELECT kode_lokasi,kode_data,nama_data, SUM(nilai_baru) as nilai FROM laporan_kib_".$getLapKib;
        if ($this->input->post('kode_lokasi') != '' ){
             $whereAset[] = " kode_lokasi = "."'".$this->input->post('kode_lokasi')."' ";
        }
        if ($this->input->post('kode_data') != '' ){
             $whereAset[] = " kode_data = "."'".$this->input->post('kode_data')."' ";
        }
           
           
            if ( count($whereAset) > 0 ) 
            {
                $whereAset = implode(' AND ', $whereAset);
                $qAset .= " WHERE $whereAset"; 
            }
        $qAset .= " GROUP BY kode_lokasi,kode_data";
        $qAset .= " ORDER BY kode_lokasi,kode_data";
        $rsAset = $this->db->query($qAset)->result();


        $qData = "SELECT * FROM laporan_kib_".$getLapKib;
        if ($this->input->post('kode_lokasi') != '' ){
             $whereData[] = " kode_lokasi = "."'".$this->input->post('kode_lokasi')."' ";
        }
        if ($this->input->post('kode_data') != '' ){
             $whereData[] = " kode_data = "."'".$this->input->post('kode_data')."' ";
        }
           
            if ( count($whereData) > 0 ) 
            {
                $whereData = implode(' AND ', $whereData);
                $qData .= " WHERE $whereData"; 
            }
        if($getLapKib == 'a'){
            $qData .= " ORDER BY kode_lokasi,kode_data, tahun_perolehan,no_register";   
            $export_excel = "Export_Excel_A";    
        }elseif($getLapKib == 'b'){
            $qData .= " ORDER BY kode_lokasi,kode_data, tahun_perolehan, merk, no_register"; 
            $export_excel = "Export_Excel_B";  
        }elseif($getLapKib == 'c'){
            $qData .= " ORDER BY kode_lokasi,kode_data, tahun_perolehan,no_register"; 
            $export_excel = "Export_Excel_C";  
        }elseif($getLapKib == 'd'){
            $qData .= " ORDER BY kode_lokasi,kode_data, tahun_perolehan,no_register"; 
            $export_excel = "Export_Excel_D";  
        }elseif($getLapKib == 'e'){
            $qData .= " ORDER BY kode_lokasi,kode_data, tahun_perolehan,no_register"; 
            $export_excel = "Export_Excel_E";  
        }
     
        
        $rsData = $this->db->query($qData)->result();


        $data['satker'] = $rsSatker;
        $data['aset'] = $rsAset;
        $data['data_aset'] = $rsData;
        $this->load->view('LaporanKab/'.$export_excel, $data);
    }

    public function export()
    {
        $whereSatker = [];
        $whereAset = [];
        $whereData = [];
        $getLapKib =  strtolower($this->input->post('jenis_laporan'));
        $tipe_laporan =  strtolower($this->input->post('tipe_laporan'));

        $kodeData = $this->input->post('kode_data');
        if(!empty($kodeData)){
            foreach ($kodeData as $k => $v) {
                $kd[] = "'".$v."'"; 
            }
            $condKd = implode(',',$kd);
        }

        $kodeKondisi = $this->input->post('kondisi');
        if(!empty($kodeKondisi)){
            foreach ($kodeKondisi as $a => $b) {
                $kdKondisi[] = "'".$b."'"; 
            }
            $condKondisi = implode(',',$kdKondisi);
        }

        $kodeCP = $this->input->post('cp');
        if(!empty($kodeCP)){
            foreach ($kodeCP as $c => $d) {
                $kdCP[] = "'".$d."'"; 
            }
            $condCP = implode(',',$kdCP);
        }
    
        $qSatker = "SELECT  DISTINCT(kode_lokasi),nama_lokasi FROM dw_kib_".$getLapKib;
        if ($this->input->post('kode_lokasi') != '' ){
             $whereSatker[] = " kode_lokasi = "."'".$this->input->post('kode_lokasi')."' ";
        }
        if (!empty($kodeData)){
             $whereSatker[] = " kode_data IN (".$condKd.")";
        }

        if (!empty($this->input->post('kondisi'))){
             $whereSatker[] = " kondisi_id IN (".$condKondisi.")";
        }

        if (!empty($kodeCP)){
             $whereSatker[] = " calon_penghapusan IN (".$condCP.")";
        }
           
            if ( count($whereSatker) > 0 ) 
            {
                $whereSatker = implode(' AND ', $whereSatker);
                $qSatker .= " WHERE $whereSatker"; 
            }

        $qSatker .= " ORDER BY kode_lokasi";
        $rsSatker = $this->db->query($qSatker)->result();

        $qAset = "SELECT kode_lokasi,kode_data,nama_data, SUM(nilai_baru) as nilai, SUM(baik_jumlah) as baik_jumlah, SUM(baik_nilai) as baik_nilai, SUM(rusak_ringan_jumlah) AS rusak_ringan_jumlah, SUM(rusak_ringan_nilai) AS rusak_ringan_nilai, SUM(rusak_berat_jumlah) AS rusak_berat_jumlah, SUM(rusak_berat_nilai) AS rusak_berat_nilai,SUM(tidak_dapat_ditelusuri_jumlah) AS tidak_dapat_ditelusuri_jumlah, SUM(tidak_dapat_ditelusuri_nilai) AS tidak_dapat_ditelusuri_nilai, SUM(tot_jumlah) AS tot_jumlah, SUM(tot_nilai) AS tot_nilai   FROM dw_kib_".$getLapKib;
        if ($this->input->post('kode_lokasi') != '' ){
             $whereAset[] = " kode_lokasi = "."'".$this->input->post('kode_lokasi')."' ";
        }
        if (!empty($kodeData)){
             $whereAset[] = " kode_data IN (".$condKd.")";
        }


        if (!empty($kodeKondisi)){
             $whereAset[] = " kondisi_id IN (".$condKondisi.")";
        }


        if (!empty($kodeCP)){
             $whereAset[] = " calon_penghapusan IN (".$condCP.")";
        }
           
           
            if ( count($whereAset) > 0 ) 
            {
                $whereAset = implode(' AND ', $whereAset);
                $qAset .= " WHERE $whereAset"; 
            }
        $qAset .= " GROUP BY kode_lokasi,kode_data";
        $qAset .= " ORDER BY kode_lokasi,kode_data";
        $rsAset = $this->db->query($qAset)->result();


        $qData = "SELECT * FROM dw_kib_".$getLapKib;
        if ($this->input->post('kode_lokasi') != '' ){
             $whereData[] = " kode_lokasi = "."'".$this->input->post('kode_lokasi')."' ";
        }
        if (!empty($kodeData)){
             $whereData[] = " kode_data IN (".$condKd.")";
        }


        if (!empty($kodeKondisi)){
             $whereData[] = " kondisi_id IN (".$condKondisi.")";
        }


        if (!empty($kodeCP)){
             $whereData[] = " calon_penghapusan IN (".$condCP.")";
        }
           
            if ( count($whereData) > 0 ) 
            {
                $whereData = implode(' AND ', $whereData);
                $qData .= " WHERE $whereData"; 
            }

        if($tipe_laporan == 'pdf'){
        	if($getLapKib == 'a'){
	            $qData .= " ORDER BY kode_lokasi,kode_data, tahun_perolehan,no_register";   
	            $export_excel = "Export_Pdf_A";    
	        }elseif($getLapKib == 'b'){
	            $qData .= " ORDER BY kode_lokasi,kode_data, tahun_perolehan, merk, no_register"; 
	            $export_excel = "Export_Pdf_B";  
	        }elseif($getLapKib == 'c'){
	            $qData .= " ORDER BY kode_lokasi,kode_data, tahun_perolehan,no_register"; 
	            $export_excel = "Export_Pdf_C";  
	        }elseif($getLapKib == 'd'){
	            $qData .= " ORDER BY kode_lokasi,kode_data, tahun_perolehan,no_register"; 
	            $export_excel = "Export_Pdf_D";  
	        }elseif($getLapKib == 'e'){
	            $qData .= " ORDER BY kode_lokasi,kode_data, tahun_perolehan,no_register"; 
	            $export_excel = "Export_Pdf_E";  
	        }

        }else{
        	if($getLapKib == 'a'){
	            $qData .= " ORDER BY kode_lokasi,kode_data, tahun_perolehan,no_register";   
	            $export_excel = "Export_Excel_A";    
	        }elseif($getLapKib == 'b'){
	            $qData .= " ORDER BY kode_lokasi,kode_data, tahun_perolehan, merk, no_register"; 
	            $export_excel = "Export_Excel_B";  
	        }elseif($getLapKib == 'c'){
	            $qData .= " ORDER BY kode_lokasi,kode_data, tahun_perolehan,no_register"; 
	            $export_excel = "Export_Excel_C";  
	        }elseif($getLapKib == 'd'){
	            $qData .= " ORDER BY kode_lokasi,kode_data, tahun_perolehan,no_register"; 
	            $export_excel = "Export_Excel_D";  
	        }elseif($getLapKib == 'e'){
	            $qData .= " ORDER BY kode_lokasi,kode_data, tahun_perolehan,no_register"; 
	            $export_excel = "Export_Excel_E";  
	        }	
        }
        
        $rsData = $this->db->query($qData)->result();
        if($this->input->post('kode_lokasi')== ''){
            $jabatan        = "SEKRETARIS DAERAH";
            $nama_pejabat   = "Ir. EDY RASIYADI, M.Si";
            $nip_pejabat    = "19650808 199003 1 014";
        }else{
            $jabatan = strtoupper($this->pegawaiModel->get($this->masterLokasiModel->get($this->input->post('kode_lokasi'))->kepala_id)->jabatan);
            $nama_pejabat = strtoupper($this->pegawaiModel->get($this->masterLokasiModel->get($this->input->post('kode_lokasi'))->kepala_id)->nama_pegawai);
            $nip_pejabat = strtoupper($this->pegawaiModel->get($this->masterLokasiModel->get($this->input->post('kode_lokasi'))->kepala_id)->nip);
        }
        $data['jabatan']        = $jabatan; 
        $data['nama_pejabat']   = $nama_pejabat; 
        $data['nip_pejabat']    = $nip_pejabat; 
        $data['tim']            = $this->timValAsetModel->getTim($this->input->post('kode_lokasi'));
        $data['tgl_ttd']        = tglid(sys_date($this->input->post('tgl_ttd')));
        $data['satker']         = $rsSatker;
        $data['aset']           = $rsAset;
        $data['data_aset']      = $rsData;
        $this->load->view('LaporanKab/'.$export_excel, $data);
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
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Kode Alat Angkutan");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Kode Lokasi");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Shb Sub Sub Rincian Objek");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Nama Alat Angkutan");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Merk");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Tipe");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Kapasitas Mesin");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Warna");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Nomor Rangka");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Nomor Mesin");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Tahun Pembuatan");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Tahun Perolehan");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Nomor Polisi");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Nomor Bpkb");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Tgl Bpkb");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Kondisi");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Asal Usul");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Nilai Baru");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Nilai Perolehan");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Gambar Barang");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Gambar Stnk");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Gambar Bpkb");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Satuan");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Pegawai");
        $this->excel->getActiveSheet()->setCellValue($col++.$row, "Ruangan");

        foreach (range('A', $col) as $col_id) {
            $this->excel->getActiveSheet()->getColumnDimension($col_id)->setWidth(20);
        }

        //set data
        foreach ($this->dataAlatAngkutanModel->get_all() as $data) {
            $col = 'A';
            $row++;
            
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->kode_alat_angkutan);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->kode_lokasi);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->shb_sub_sub_rincian_objek_id);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->nama_alat_angkutan);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->merk);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->tipe);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->kapasitas_mesin);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->warna);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->nomor_rangka);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->nomor_mesin);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->tahun_pembuatan);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->tahun_perolehan);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->nomor_polisi);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->nomor_bpkb);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->tgl_bpkb);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->kondisi_id);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->asal_usul);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->nilai_baru);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->nilai_perolehan);

            $filename = './'.'uploads/data_alat_angkutan_gambar_barang/'.$data->gambar_barang_img;
            if (is_file($filename)  && file_exists($filename)) {
                $this->excel->getActiveSheet()->getRowDimension($row)->setRowHeight(100);
                $this->excel->getActiveSheet()->getColumnDimension($col)->setWidth(25);

                $objDrawing = new PHPExcel_Worksheet_Drawing();
                $objDrawing->setName($data->gambar_barang_img);
                $objDrawing->setDescription($data->gambar_barang_img);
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
            

            $filename = './'.'uploads/data_alat_angkutan_gambar_barang/'.$data->gambar_barang_img;
            if (is_file($filename)  && file_exists($filename)) {
                $this->excel->getActiveSheet()->getRowDimension($row)->setRowHeight(100);
                $this->excel->getActiveSheet()->getColumnDimension($col)->setWidth(25);

                $objDrawing = new PHPExcel_Worksheet_Drawing();
                $objDrawing->setName($data->gambar_barang_img);
                $objDrawing->setDescription($data->gambar_barang_img);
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
            

            $filename = './'.'uploads/temp/'.$data->gambar_barang_img;
            if (is_file($filename)  && file_exists($filename)) {
                $this->excel->getActiveSheet()->getRowDimension($row)->setRowHeight(100);
                $this->excel->getActiveSheet()->getColumnDimension($col)->setWidth(25);

                $objDrawing = new PHPExcel_Worksheet_Drawing();
                $objDrawing->setName($data->gambar_barang_img);
                $objDrawing->setDescription($data->gambar_barang_img);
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
            
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->satuan);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->pegawai_id);
            $this->excel->getActiveSheet()->setCellValue($col++.$row,  $data->ruangan_id);
        }
        $filename='report_DataAlatAngkutan.xls'; //save our workbook as this file name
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
        header("Content-Disposition: attachment;Filename=DataAlatAngkutan.doc");

        $data = array(
            'DataAlatAngkutan_data' => $this->dataAlatAngkutanModel->get_all(),
            'start' => 0
        );

        $this->load->view('DataAlatAngkutan/vDoc',$data);
    }





}

/* End of file DataAlatAngkutan.php */
/* Location: ./application/controllers/DataAlatAngkutan.php */
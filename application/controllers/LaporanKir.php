<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class LaporanKir extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'Laporan Kartu Inventaris Ruangan';
        $this->areaUrl = site_url('laporanKir/');
        
        $this->load->model([
            'dataAlatAngkutanModel',
            'masterLokasiModel',
            'pegawaiModel',
            'masterRuanganModel',
            'shbSubSubRincianObjekModel',
            'masterKondisiModel',
            'masterAsalUsulModel',
            'masterStatusBarangModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        $data['lokasiId']  = $this->jwt->wilayah_id;
        $data['action']    = $this->areaUrl.'export_excel';
        $this->template('LaporanKir/vCreate',$data);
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


    public function export_excel()
    {
        $whereSatker = [];
        $whereAset = [];
        $whereData = [];
        $tipe_laporan =  strtolower($this->input->post('tipe_laporan'));
        $qSatker = "SELECT  DISTINCT(kode_lokasi),nama_lokasi, nama_ruangan FROM dw_kib_b";
        if ($this->input->post('kode_lokasi') != '' ){
             $whereSatker[] = " kode_lokasi = "."'".$this->input->post('kode_lokasi')."' ";
        }
        if ($this->input->post('ruangan') != '' ){
             $whereSatker[] = " id_master_ruangan = "."'".$this->input->post('ruangan')."' ";
        }
           
            if ( count($whereSatker) > 0 ) 
            {
                $whereSatker = implode(' AND ', $whereSatker);
                $qSatker .= " WHERE $whereSatker"; 
            }

        $qSatker .= " ORDER BY kode_lokasi";
        $rsSatker = $this->db->query($qSatker)->result();

        $qAset = "SELECT kode_lokasi,kode_data,nama_data, SUM(nilai_baru) as nilai FROM dw_kib_b";
        if ($this->input->post('kode_lokasi') != '' ){
             $whereAset[] = " kode_lokasi = "."'".$this->input->post('kode_lokasi')."' ";
        }
        if ($this->input->post('ruangan') != '' ){
             $whereAset[] = " id_master_ruangan = "."'".$this->input->post('ruangan')."' ";
        }
           
           
            if ( count($whereAset) > 0 ) 
            {
                $whereAset = implode(' AND ', $whereAset);
                $qAset .= " WHERE $whereAset"; 
            }
        $qAset .= " GROUP BY kode_lokasi,kode_data";
        $qAset .= " ORDER BY kode_lokasi,kode_data";
        $rsAset = $this->db->query($qAset)->result();

        $qData = "SELECT kapasitas_mesin, pabrik, tipe, kode_lokasi,nama_lokasi,
                    kode_data,
                    shb_sub_sub_rincian_objek_id,
                    nama_shb_sub_sub_rincian_objek,
                    nama_alat_besar,
                    no_register,
                    merk,
                    jumlah,
                    bahan,
                    tahun_perolehan,
                    nomor_rangka,
                    nomor_mesin,
                    nomor_polisi,
                    nomor_bpkb,
                    asal_usul,
                    nilai_baru,
                    keterangan,
                    kode_alat_bantu,
                    penanggung_jawab,
                    baik_jumlah,
                    baik_nilai,
                    rusak_ringan_jumlah,
                    rusak_ringan_nilai,
                    rusak_berat_jumlah,
                    rusak_berat_nilai,
                    tidak_dapat_ditelusuri_jumlah,
                    tidak_dapat_ditelusuri_nilai,
                    tot_jumlah,
                    tot_nilai,
                    qrcode,
                    label1,
                    label2,
                    gambar   FROM dw_kib_b";
        if ($this->input->post('kode_lokasi') != '' ){
             $whereData[] = " kode_lokasi = "."'".$this->input->post('kode_lokasi')."' ";
        }
        if ($this->input->post('ruangan') != '' ){
             $whereData[] = " id_master_ruangan = "."'".$this->input->post('ruangan')."' ";
        }
           
            if ( count($whereData) > 0 ) 
            {
                $whereData = implode(' AND ', $whereData);
                $qData .= " WHERE $whereData"; 
            }
     
        $qData .= " ORDER BY kode_lokasi,kode_data, tahun_perolehan, merk, no_register";
        $rsData = $this->db->query($qData);
      

        if($this->input->post('jenis_laporan') == 1){
            $data['satker'] = $rsSatker;
            $data['aset'] = $rsAset;
            $data['data_aset'] = $rsData;

            // var_dump($rsSatker);exit();
            if($tipe_laporan == 'pdf'){
                $mpdf = new \Mpdf\Mpdf(['mode' => 'utf-8', 'format' => 'Legal','orientation' => 'L','setAutoTopMargin' => 'stretch'],);
                // $mpdf = new MpdfMpdf();
                $da = $this->load->view('LaporanKir/export_excel_pdf', $data,TRUE);
                $mpdf->SetHTMLHeader('
                    <table align="center" style="font-size:100%" cellpadding="2" cellspacing="2" >
                    <tr>
                        <td align="left" rowspan="4" width="20%"><img src="assets/global/img/sumenep.jpg" width="80" height="80"/></td>
                        <td align="center" width="60%">PEMERINTAH KABUPATEN SUMENEP</td>
                        <td align="right" rowspan="4" width="20%"></td>
                    </tr>
                     <tr>
                        <td align="center">SEKRETARIAT DAERAH</td>
                    </tr>
                   
                     <tr>
                        <td align="center">Jl. Dr. Cipto Nomor 33 (0328) 664977-662610 Fax. 662210</td>
                    </tr>
                    <tr>
                        <td align="center"><u>SUMENEP</u></td>
                    </tr>
                    </table>
                ');
             
                $mpdf->WriteHTML($da);
                $mpdf->Output();
            }else{
                $this->load->view('LaporanKir/export_excel', $data);    
            }

             
        }else{
            $data['data_aset'] = $rsData;
            $data['kolom'] = $this->input->post('kolom');
            $this->load->view('LaporanKir/export_label', $data); 
        }
        
    }






}

/* End of file DataAlatAngkutan.php */
/* Location: ./application/controllers/DataAlatAngkutan.php */
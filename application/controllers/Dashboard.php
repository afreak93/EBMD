<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->title   = 'Dashboard';
        $this->areaUrl = site_url('Dashboard/');
        $this->areaUrlPiutang = site_url('PiutangPelanggan/');
        $this->areaUrlPotongPiutang = site_url('PotongPiutangPelanggan/');
        $this->areaUrlPotongHutang = site_url('PotongHutangSuplier/');
        $this->load->model([
            'DashboardModel'
        ]);
    }

    public function index()
    {
        $this->title = 'Dashboard';
        $wilayahId = $this->jwt->wilayah_id;
        $data['ttlkiba']      = $this->DashboardModel->getTtlKibA($wilayahId);
        $data['ttlkibb']      = $this->DashboardModel->getTtlKibB($wilayahId);
        $data['ttlkibc']      = $this->DashboardModel->getTtlKibC($wilayahId);
        $data['ttlkibd']      = $this->DashboardModel->getTtlKibD($wilayahId);
        $data['ttlkibe']      = $this->DashboardModel->getTtlKibE($wilayahId);
        $this->template('welcome_message',$data);
      
        
       
    }
    
     public function DashboardPenjualan()
    {
        $this->cek_read();
        $data['doc'] = $this->MasterBarangDocModel->get_all();
        $this->template('Dashboard/DashboardPenjualan',$data);
    }

    public function DashboardPembelian()
    {
        $this->cek_read();
        $data['doc'] = $this->MasterBarangDocModel->get_all();
        $this->template('Dashboard/DashboardPembelian',$data);
    }

    public function DashboardPembelianDoc()
    {
        $this->cek_read();
        $data['doc'] = $this->MasterBarangDocModel->get_all();
        $this->template('Dashboard/DashboardPembelianDoc',$data);
    }

    public function DashboardPiutang()
    {
        $this->cek_read();
        $this->template('Dashboard/DashboardPiutang');
    }

     public function DashboardPotongPiutang()
    {
        $this->cek_read();
        $this->template('Dashboard/DashboardPotongPiutang');
    }

      public function DashboardPotongHutang()
    {
        $this->cek_read();
        $this->template('Dashboard/DashboardPotongHutang');
    }

     public function DashboardDoc()
    {
        $this->cek_read();
        $this->template('Dashboard/DashboardDoc');
    }


       public function getDatatableDashboardPenjualan()
    {
        $this->cek_read();
        
        $customActionName = $this->input->post('customActionName');
        $records          = array();

        if ($customActionName == "destroy") 
        {
            $records=$this->destroy();
        }

        $records["data"] = array();

        $t = $this->DashboardModel->getDataDashboardPenjualan();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_master_barang;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $records["data"][] = array(
                  
                    // btnRead($id, $d->id_master_barang),
                    $d->nm_barang,
                    idr($d->JANUARI),
                    idr($d->FEBRUARI),
                    idr($d->MARET),
                    idr($d->APRIL),
                    idr($d->MEI),
                    idr($d->JUNI),
                    idr($d->JULI),
                    idr($d->AGUSTUS),
                    idr($d->SEPTEMBER),
                    idr($d->OKTOBER),
                    idr($d->NOVEMBER),
                    idr($d->DESEMBER),
                    idr($d->TOTAL_PENJUALAN),
                );
            }
        }
        $records["draw"]            = $t['draw'];
        $records["recordsTotal"]    = $t['total_rows'];
        $records["recordsFiltered"] = $t['total_rows'];

        $this->output->set_content_type('application/json')->set_output(json_encode($records));
    }

    public function getDatatableDashboardPembelian()
    {
        $this->cek_read();
        
        $customActionName = $this->input->post('customActionName');
        $records          = array();

        if ($customActionName == "destroy") 
        {
            $records=$this->destroy();
        }

        $records["data"] = array();

        $t = $this->DashboardModel->getDataDashboardPembelian();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_master_barang;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $JANUARI[]  = $d->JANUARI;
                $FEBRUARI[] = $d->FEBRUARI;
                $MARET[]    = $d->MARET;
                $APRIL[]    = $d->APRIL;
                $MEI[]      = $d->MEI;
                $JUNI[]     = $d->JUNI;
                $JULI[]     = $d->JULI;
                $AGUSTUS[]  = $d->AGUSTUS;
                $SEPTEMBER[]= $d->SEPTEMBER;
                $OKTOBER[]  = $d->OKTOBER;
                $NOVEMBER[] = $d->NOVEMBER;
                $DESEMBER[] = $d->DESEMBER;
                $TOTAL_PENJUALAN[] = $d->TOTAL_PENJUALAN;
                $records["data"][] = array(
                  
                    // btnRead($id, $d->id_master_barang),
                    $d->nm_barang,
                    idr($d->JANUARI),
                    idr($d->FEBRUARI),
                    idr($d->MARET),
                    idr($d->APRIL),
                    idr($d->MEI),
                    idr($d->JUNI),
                    idr($d->JULI),
                    idr($d->AGUSTUS),
                    idr($d->SEPTEMBER),
                    idr($d->OKTOBER),
                    idr($d->NOVEMBER),
                    idr($d->DESEMBER),
                    idr($d->TOTAL_PENJUALAN),
                );

            }
            $records["data"][] = array(
                  
                    // btnRead($id, $d->id_master_barang),
                    'TOTAL',
                    idr(array_sum($JANUARI)),
                    idr(array_sum($FEBRUARI)),
                    idr(array_sum($MARET)),
                    idr(array_sum($APRIL)),
                    idr(array_sum($MEI)),
                    idr(array_sum($JUNI)),
                    idr(array_sum($JULI)),
                    idr(array_sum($AGUSTUS)),
                    idr(array_sum($SEPTEMBER)),
                    idr(array_sum($OKTOBER)),
                    idr(array_sum($NOVEMBER)),
                    idr(array_sum($DESEMBER)),
                    idr(array_sum($TOTAL_PENJUALAN)),
                    

                    
                );
        }
        $records["draw"]            = $t['draw'];
        $records["recordsTotal"]    = $t['total_rows'];
        $records["recordsFiltered"] = $t['total_rows'];

        $this->output->set_content_type('application/json')->set_output(json_encode($records));
    }

     public function getDatatableDashboardPembelianDoc()
    {
        $this->cek_read();
        
        $customActionName = $this->input->post('customActionName');
        $records          = array();

        if ($customActionName == "destroy") 
        {
            $records=$this->destroy();
        }

        $records["data"] = array();

        $t = $this->DashboardModel->getDataDashboardPembelianDoc();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_master_barang;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $JANUARI[]  = $d->JANUARI;
                $FEBRUARI[] = $d->FEBRUARI;
                $MARET[]    = $d->MARET;
                $APRIL[]    = $d->APRIL;
                $MEI[]      = $d->MEI;
                $JUNI[]     = $d->JUNI;
                $JULI[]     = $d->JULI;
                $AGUSTUS[]  = $d->AGUSTUS;
                $SEPTEMBER[]= $d->SEPTEMBER;
                $OKTOBER[]  = $d->OKTOBER;
                $NOVEMBER[] = $d->NOVEMBER;
                $DESEMBER[] = $d->DESEMBER;
                $TOTAL_PENJUALAN[] = $d->TOTAL_PENJUALAN;
                $records["data"][] = array(
                  
                    // btnRead($id, $d->id_master_barang),
                    $d->nm_barang,
                    idr($d->JANUARI),
                    idr($d->FEBRUARI),
                    idr($d->MARET),
                    idr($d->APRIL),
                    idr($d->MEI),
                    idr($d->JUNI),
                    idr($d->JULI),
                    idr($d->AGUSTUS),
                    idr($d->SEPTEMBER),
                    idr($d->OKTOBER),
                    idr($d->NOVEMBER),
                    idr($d->DESEMBER),
                    idr($d->TOTAL_PENJUALAN),
                );

            }
            $records["data"][] = array(
                  
                    // btnRead($id, $d->id_master_barang),
                    'TOTAL',
                    idr(array_sum($JANUARI)),
                    idr(array_sum($FEBRUARI)),
                    idr(array_sum($MARET)),
                    idr(array_sum($APRIL)),
                    idr(array_sum($MEI)),
                    idr(array_sum($JUNI)),
                    idr(array_sum($JULI)),
                    idr(array_sum($AGUSTUS)),
                    idr(array_sum($SEPTEMBER)),
                    idr(array_sum($OKTOBER)),
                    idr(array_sum($NOVEMBER)),
                    idr(array_sum($DESEMBER)),
                    idr(array_sum($TOTAL_PENJUALAN)),
                    

                    
                );
        }
        $records["draw"]            = $t['draw'];
        $records["recordsTotal"]    = $t['total_rows'];
        $records["recordsFiltered"] = $t['total_rows'];

        $this->output->set_content_type('application/json')->set_output(json_encode($records));
    }



        public function getDatatableDashboardPiutang()
    {
        $this->cek_read();
        
        $customActionName = $this->input->post('customActionName');
        $records          = array();

        if ($customActionName == "destroy") 
        {
            $records=$this->destroy();
        }

        $records["data"] = array();

        $t = $this->DashboardModel->getDataDashboardPiutang();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_master_pelanggan;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';
                $btnPiutangLain = '<a href=javascript:void(0)  class = "btn btn-xs blue btn-circle btn-outline" onClick=tambah("'.$id.'") title="List detail piutang"> <i class="fa fa-eye"></i> </a>';

                $records["data"][] = array(
                  
                    // btnRead($id, $d->id_master_barang),
                   
                    $d->nama,
                    idr($d->sisa_hutang),
                    $btnPiutangLain

                   
                );
            }
        }
        $records["draw"]            = $t['draw'];
        $records["recordsTotal"]    = $t['total_rows'];
        $records["recordsFiltered"] = $t['total_rows'];

        $this->output->set_content_type('application/json')->set_output(json_encode($records));
    }

     public function getDatatableDashboardPanenDoc()
    {
        $this->cek_read();
        
        $customActionName = $this->input->post('customActionName');
        $records          = array();

        if ($customActionName == "destroy") 
        {
            $records=$this->destroy();
        }else if($customActionName == "simpan"){
            $records=$this->saveDocPanen();
        }

        $records["data"] = array();

        $t = $this->DashboardModel->getDataDashboardPanenDoc();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_transaksi;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $records["data"][] = array(
                  
                    // btnRead($id, $d->id_master_barang),
                    $checkbox,
                    $d->nm_barang,
                    idr($d->total_doc).' Dos',
                    idr($d->total_ayam).' Ekor',
                    idr($d->usia). ' Hari',
                    $d->nm_pelanggan
                );
            }
        }
        $records["draw"]            = $t['draw'];
        $records["recordsTotal"]    = $t['total_rows'];
        $records["recordsFiltered"] = $t['total_rows'];

        $this->output->set_content_type('application/json')->set_output(json_encode($records));
    }



        public function getDatatableDashboardPotongPiutang()
    {
        $this->cek_read();
        
        $customActionName = $this->input->post('customActionName');
        $records          = array();

        if ($customActionName == "destroy") 
        {
            $records=$this->destroy();
        }

        $records["data"] = array();

        $t = $this->DashboardModel->getDataDashboardPotongPiutang();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_master_pelanggan;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';
                $btnPiutangLain = '<a href=javascript:void(0)  class = "btn btn-xs blue btn-circle btn-outline" onClick=tambah("'.$id.'") title="List detail piutang"> <i class="fa fa-eye"></i> </a>';

                $records["data"][] = array(
                  
                    // btnRead($id, $d->id_master_barang),
                   
                    $d->nama,
                    idr($d->sisa_hutang),
                    $btnPiutangLain

                   
                );
            }
        }
        $records["draw"]            = $t['draw'];
        $records["recordsTotal"]    = $t['total_rows'];
        $records["recordsFiltered"] = $t['total_rows'];

        $this->output->set_content_type('application/json')->set_output(json_encode($records));
    }
    

        public function getDatatableDashboardPotongHutang()
    {
        $this->cek_read();
        
        $customActionName = $this->input->post('customActionName');
        $records          = array();

        if ($customActionName == "destroy") 
        {
            $records=$this->destroy();
        }

        $records["data"] = array();

        $t = $this->DashboardModel->getDataDashboardPotongHutang();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_master_pelanggan;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';
                $btnPiutangLain = '<a href=javascript:void(0)  class = "btn btn-xs blue btn-circle btn-outline" onClick=tambah("'.$id.'") title="List detail piutang"> <i class="fa fa-eye"></i> </a>';

                $records["data"][] = array(
                  
                    // btnRead($id, $d->id_master_barang),
                   
                    $d->nama,
                    idr($d->sisa_hutang),
                    $btnPiutangLain

                   
                );
            }
        }
        $records["draw"]            = $t['draw'];
        $records["recordsTotal"]    = $t['total_rows'];
        $records["recordsFiltered"] = $t['total_rows'];

        $this->output->set_content_type('application/json')->set_output(json_encode($records));
    }


        public function getDatatablePerpanjanganStnk()
    {
        $this->cek_read();
        
        $customActionName = $this->input->post('customActionName');
        $records          = array();

        if ($customActionName == "destroy") 
        {
            $records=$this->destroy();
        }

        $records["data"] = array();

        $t = $this->DashboardModel->getDataPerpanjanganStnk();
        $i = (int) $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_data_alat_angkutan;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';
                
                  $selisih_tahunan = ($d->selisih_tahunan < 0 ) ? '<span class="badge badge-warning">'.$d->selisih_tahunan.'</span>' : '<span class="badge badge-danger">'.$d->selisih_tahunan.'</span>';
                 $selisih_lima_tahunan = ($d->selisih_lima_tahunan < 0 ) ? '<span class="badge badge-warning">'.$d->selisih_lima_tahunan.'</span>' : '<span class="badge badge-danger">'.$d->selisih_lima_tahunan.'</span>';

                 $telepon = '<a href="https://wa.me/'.$d->telepon.'?text=*INFORMASI%20PERPANJANGAN%20STNK*%0AKEPADA%20%3A%20'.ucwords($d->nama_pegawai).'%0ATanggal%20STNK%20Tahunan%20%3A%20'.tglid($d->tgl_stnk_tahunan).'%0ATanggal%20STNK%205%20Tahunan%20%3A%20'.tglid($d->tgl_stnk_lima_tahunan).'%0ANOPOL%20%3A%20*'.$d->nomor_polisi.'*%0AMERK%20%3A%20'.ucwords($d->merk).'%0ATIPE%20%3A%20'.ucwords($d->tipe).'%0AKAPASISTAS%20MESIN%20%3A%20'.ucwords($d->kapasitas_mesin).'%0AWARNA%20%3A%20'.ucwords($d->warna).'%0ANOMOR%20RANGKA%20%3A%20'.ucwords($d->nomor_rangka).'%0ANOMOR%20MESIN%20%3A%20'.ucwords($d->nomor_mesin).'%0A_*MOHON%20PERHATIANNYA%20SEGERA%20MENYERAHKAN%20SURAT-SURAT%20KENDARAAN%20KEPADA%20PENGURUS%20BARANG%20AGAR%20DILAKUKAN%20PROSES%20PERPANJANGAN%20ATAS%20PERHATIAANNYA%20TERIMA%20KASIH*_" target="_blank" class="btn green-jungle btn-circle btn-outline btn-sm" title="Kirim WA"><i class="fa fa-phone"></i></a>';
                $records["data"][] = array(
                  
                    // btnRead($id, $d->id_master_barang),
              
                   
                    $d->nama_alat_angkutan,
                    $d->merk,
                    $d->tipe,
                    $d->nomor_polisi,
                    $d->nama_pegawai,
                    convertDate($d->tgl_stnk_tahunan).' '.$selisih_tahunan,
                    convertDate($d->tgl_stnk_lima_tahunan).' '.$selisih_lima_tahunan,
                    $telepon,

                   
                );
            }
        }
        $records["draw"]            = $t['draw'];
        $records["recordsTotal"]    = $t['total_rows'];
        $records["recordsFiltered"] = $t['total_rows'];

        $this->output->set_content_type('application/json')->set_output(json_encode($records));
    }

    
    
    public function laporan()
    {
        $this->load->library('livedjasperreport');

        try {
            $this->livedjasperreport->createReport("", "spm-permohonan", "PDF-STREAM", "id_musren_kgtn=3161901289355494&idopd=10101&idbidang=&SUBREPORT_DIR=D:\WWW\7\htdocs\simral\lived/jasper/musren/");
        } catch (\Exception $e) {
            echo $e->getMessage();
        }
        $this->livedjasperreport->showReport();
        $this->livedjasperreport->closeConnection();
    }


}
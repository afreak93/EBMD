<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Lappenjualan extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model([
            'DashboardModel',
            'TransaksiDetailModel'
        ]);
        $this->areaUrl=site_url('Lappenjualan/');
    }

    public function index()
    {
        $this->title            = 'Laporan barang keluar';
        $bulanpilih             = $this->input->post('bulan');
        $tahun                  = date('Y');
        $bulan                  = $bulanpilih;
        $hari_ini               = $tahun.'-'.$bulan;
        $tgl_awal               = date('Y-m-01', strtotime($hari_ini));
        $tgl_akhir              = date('Y-m-t', strtotime($hari_ini));
        $data['action']         = $this->areaUrl.'index';
        $data['bulanpilih']     = $this->input->post('bulan');
        $data['bulan']          = $this->periodeBulan();
        $data['Penjualan']      = $this->DashboardModel->Penjualan($tgl_awal,$tgl_akhir)->penjualan_barang;
        $data['ReturPenjualan']      = $this->DashboardModel->ReturPenjualan($tgl_awal,$tgl_akhir)->retur_penjualan_barang;
        $data['PersediaanAwal']      = $this->DashboardModel->PersediaanAwal($tahun,$bulan)->persediaan_awal;
        $data['Pembelian']      = $this->DashboardModel->Pembelian($tgl_awal,$tgl_akhir)->pembelian_barang;
         $data['StokAwal']      = $this->DashboardModel->StokAwal($tgl_awal,$tgl_akhir)->stok_awal;
        $data['BebanPembelian']      = $this->DashboardModel->BebanPembelian($tgl_awal,$tgl_akhir)->beban_pembelian;
        $data['ReturPembelian']      = $this->DashboardModel->ReturPembelian($tgl_awal,$tgl_akhir)->retur_pembelian_barang;
         $data['PersediaanAkhir']      = $this->DashboardModel->PersediaanAkhir($tahun,$bulan)->persediaan_akhir;
          $data['BebanUsaha']      = $this->DashboardModel->BebanUsaha($tgl_awal,$tgl_akhir)->beban_usaha;
        $this->template('report/penjualan',$data);
        
    }
    
    public function cekPenjualan()
    {
       
        $from           = reFormatTanggal($this->input->get('from')); 
        $to             = reFormatTanggal($this->input->get('to'));
        $ket            = $this->input->get('ket'); 
        
        
        $Lappenjualan = $this->DashboardModel->getLapPenjualan($from,$to,$ket);
    
        $res['data']=$Lappenjualan;
   

        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

         public function viewPenjualan()
    {
            $id = $this->input->post('referenceId');
            $data['pembelian'] = $this->TransaksiDetailModel->where(array('transaksi_id'=>$id))->get_all();
            $this->load->view('report/PenjualanReadModal', $data);
       

    }

}
<?php


if(!empty($satkers)) {
//============================================================+
// File name   : example_003.php
// Begin       : 2008-03-04
// Last Update : 2013-05-14
//
// Description : Example 003 for TCPDF class
//               Custom Header and Footer
//
// Author: Nicola Asuni
//
// (c) Copyright:
//               Nicola Asuni
//               Tecnick.com LTD
//               www.tecnick.com
//               info@tecnick.com
//============================================================+

/**
 * Creates an example PDF TEST document using TCPDF
 * @package com.tecnick.tcpdf
 * @abstract TCPDF - Example: Custom Header and Footer
 * @author Nicola Asuni
 * @since 2008-03-04
 */

// Include the main TCPDF library (search for installation path).


// Extend the TCPDF class to create custom Header and Footer
global $satker;
$satker = $satkers; 
class MYPDF extends TCPDF {


    // Page footer
    public function Footer() {
        // Position at 15 mm from bottom
        $this->SetY(-15);
        // Set font
        $this->SetFont('helvetica', 'I', 8);
        // Page number
        $this->Cell(0, 10, 'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }
}

$hariini = date('Y-m-d');

// create new PDF document
$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Indonevo');
$pdf->SetTitle('Laporan Pemkab');
$pdf->SetSubject('TCPDF Tutorial');
$pdf->SetKeywords('TCPDF, PDF, example, test, guide');

// set default header data
$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING);

// set header and footer fonts
$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

// set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// set margins
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

// set auto page breaks
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

// set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// set some language-dependent strings (optional)
if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
    require_once(dirname(__FILE__).'/lang/eng.php');
    $pdf->setLanguageArray($l);
}

// ---------------------------------------------------------

// set font
$pdf->SetFont('times', '', 12);


$pdf->AddPage('L', 'A4');
$pdf->Ln(-10);
$head = '<table>
            <tr>
            <td align="center" colspan="3">DAFTAR RINCIAN PENGELUARAN<br/></td>
            </tr>
            <tr>
            <td align="left" width="10%">Kegiatan </td>
            <td align="left" width="1%">:</td>
            <td align="left" width="89%">'.$spj->nama_kegiatan.'</td>
            </tr>
            <tr>
             <td align="left">Sub Kegiatan </td>
            <td align="left">:</td>
            <td align="left">'. $spj->nama_sub_kegiatan.'</td>
            </tr>
            <tr>
            <td align="left">Kode Rekening </td>
            <td align="left">:</td>
            <td align="left">'.$spj->kd_sub_kegiatan_spj.' '.$spj->kd_rekening.'</td>
            </tr>
            <tr>
            <td align="left">Rincian Obyek </td>
            <td align="left">:</td>
            <td align="left">'.$spj->nama_rekening.' '.$spj->uraian_keperluan.'</td>
            </tr>
            <tr>
            <td align="left">Bulan </td>
            <td align="left">:</td>
            <td align="left">'.blnid($spj->tgl_spj).'</td>
            </tr>';

$head .= '</table>';

// output the HTML content
$pdf->writeHTML($head, true, 0, true, 0);
$pdf->SetFont('times', '', 9);
$bodi = '<table border="1" cellpadding="2" cellpacing="2">
            <tr>
            <td rowspan="2" width="3%" align="center">NO.</td>
            <td rowspan="2" width="7%" align="center">TANGGAL</td>
            <td rowspan="2" width="20%" align="center">URAIAN</td>
            <td rowspan="2" width="10%" align="center">JUMLAH PENGELUARAN</td>
            <td rowspan="2" width="5%" align="center">TGL PENYETORAN PAJAK</td>
            <td rowspan="2" width="3%" align="center">PPN</td>
            <td colspan="3" width="9%" align="center">PPh</td>
            <td rowspan="2" width="13%" align="center">NPWP REKANAN / BENDAHARA</td>
            <td rowspan="2" width="15%" align="center">NAMA REKANAN / BENDAHARA</td>
            <td rowspan="2" width="15%" align="center">NAMA BANK DAN NO REKENING BANK REKANAN / BENDAHARA</td>
            </tr>
            <tr>
            <td width="3%" align="center">PPH 21</td>
            <td width="3%" align="center">PPH 22</td>
            <td width="3%" align="center">PPH 23</td>
            </tr>
            <tr>
                <td align="center"></td>
                <td align="center"></td>
                <td align="left"></td>
                <td align="right"></td>
                <td align="right">  </td>
                <td align="right">  </td>
                <td align="right">  </td>
                <td align="right">  </td>
                <td align="right">  </td>
                <td align="center"></td>
                <td align="left"></td>
                <td align="center"></td>
                </tr>
           ';
                $no=1;
            $hari_arr = [];
            $ttl_arr = [];
            foreach ($pl as $k) {
                $hari_arr[] =$k->hari; 
                $ttl_arr[] = $k->total;
$bodi      .='<tr>
                <td align="center"></td>
                <td align="center">'.$k->tgl_pelaksana.'</td>
                <td align="left">'.$k->nama_penerima.'</td>
                <td align="right">'.idr($k->total).'</td>
                <td align="right">  </td>
                <td align="right">  </td>
                <td align="right">  </td>
                <td align="right">  </td>
                <td align="right">  </td>
                <td align="center">'.$k->npwp.'  </td>
                <td align="left">'.$k->nama_penerima.'  </td>
                <td align="center">'.$k->nama_bank.'<br/> '.$k->no_rek_bank.'  </td>
                </tr>' ;
            }
$bodi  .='<tr>
            <td align="center" colspan="3">JUMLAH TOTAL</td>
            <td align="right">'.idr(array_sum($ttl_arr)).'</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
         </tr>';

$bodi .= '</table>';

// output the HTML content
$pdf->writeHTML($bodi, true, 0, true, 0);
	
$pdf->Ln(1);


$start_yy = $pdf->GetY();

if($start_yy > 130){
    $pdf->AddPage();  
    $pdf->Ln(10);  
}
$ttd = '

        <table>
            <tr>
                <td width="35%"  align = "center" >

                    <table>
                    <tr>
                        <td align="center"  colspan="3"></td>
                    </tr>
                    <tr>
                        <td align="center"  colspan="3"></td>
                    </tr>
                      <tr>
                        <td align="center"  colspan="3">Mengetahui</td>
                    </tr>
                     <tr>
                        <td align="center"  colspan="3">'.$spj->jab_ttd.' Kabupaten Sumenep</td>
                    </tr>
                     <tr>
                        <td align="center"  colspan="3"></td>
                    </tr>
                     <tr>
                        <td align="center"  colspan="3"></td>
                    </tr>
                     <tr>
                        <td align="center"  colspan="3"></td>
                    </tr>
                     <tr>
                        <td align="center"  colspan="3"></td>
                    </tr>
                     <tr>
                        <td align="center"  colspan="3"></td>
                    </tr>
                    <tr>
                        <td align="center"  colspan="3">'.$spj->nama_ttd.'</td>
                    </tr>
                    <tr>
                        <td align="center"  colspan="3">NIP. '.$spj->nip_ttd.'</td>
                    </tr>
                   
                    </table>
                </td>
                <td width="30%" align="center"> </td>
                <td width="35%"align = "center" >
                    <table>
                    <tr>
                        <td align="center"  colspan="3">Sumenep,&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.substr($spj->tgl_spj,0,4).'</td>
                    </tr>
                    <tr>
                        <td align="center"  colspan="3"></td>
                    </tr>
                      <tr>
                        <td align="center"  colspan="3">Yang Mengkompuler</td>
                    </tr>
                     <tr>
                        <td align="center"  colspan="3">'.$pptk->jabatan.', / Selaku PPTK</td>
                    </tr>
                     <tr>
                        <td align="center"  colspan="3"></td>
                    </tr>
                     <tr>
                        <td align="center"  colspan="3"></td>
                    </tr>
                     <tr>
                        <td align="center"  colspan="3"></td>
                    </tr>
                     <tr>
                        <td align="center"  colspan="3"></td>
                    </tr>
                     <tr>
                        <td align="center"  colspan="3"></td>
                    </tr>
                    <tr>
                        <td align="center"  colspan="3">'.$pptk->nama_pegawai.'</td>
                    </tr>
                    <tr>
                        <td align="center"  colspan="3">NIP. '.$pptk->nip.'</td>
                    </tr>
                   
                    </table>

                 </td>
             
            </tr>
          
          ';
    
$ttd .=        '</table>';


// print a block of text using Write()
$pdf->writeHTML($ttd, true, false, true, false, '');

foreach ($pl as $k) {

$pdf->AddPage('P', 'A4');
$pdf->Ln(-10);
$pdf->SetFont('times', '', 11);
if($k->nip_penerima != '' ){
$ttd = '<table border="1">
         <tr>
            <td>
            <table  >
                <tr>
                    <td><u>No. '.$spj->no_spj_bku.'</u>
                    </td>
                    <td>
                    </td>
                    <td><B><U>KWITANSI</U></B><br/>
                    </td>
                </tr>
                <tr>
                    <td width="20%">Sudah terima dari </td>
                    <td colspan="2" width="80%">: <b>Bendahara Pengeluaran Inspektorat Kabupaten Sumenep</b></td>
                </tr>
                <tr>
                    <td >Jumlah Uang 
                    </td>
                    <td colspan="2" bgcolor="#E8F6F3">: <b>'.terbilang($k->total).'</b>
                    </td>
                </tr>
                <tr>
                    <td  >Untuk Pembayaran
                    </td>
                    <td colspan="2" align="justify">:'.str_replace("Belanja","",$spj->nama_rekening).' '.$k->uraian_spj.'
                    </td>
                </tr>
                <tr>
                    <td colspan="2">________________________________________<br/>
                    </td>
                </tr>
                <tr>
                    <td colspan="2"> 
                    <table >
                            <tr>
                                    <td width="50%">Jumlah</td>
                                    <td width="5%">:</td>
                                    <td>
                                            <table border="1">
                                            <tr><td width="100%" align="center">Rp. '.idr($k->total).'</td></tr>
                                            </table>
                                    </td>
                            </tr>
                    </table>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">________________________________________
                    </td>
                </tr>
                <tr>
                        <td></td>
                        <td></td>
                        <td align="center">Sumenep,&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.substr($spj->tgl_spj,0,4).'</td>

                </tr>
                <tr>
                        <td align="center" width="47%">Lunas dibayar</td>
                        <td width="6%"></td>
                        <td align="center" width="47%"></td>

                </tr>
                <tr>
                        <td align="center">Bendahara Pengeluaran</td>
                        <td></td>
                        <td align="center">Yang Menerima</td>

                </tr>
                <tr>
                        <td align="center"><br/><br/><br/><br/>'.$k->nama_bendahara.'<br/>'.$k->pangkat_bendahara.' ('.$k->golongan_bendahara.')<br/>NIP. '.$k->nip_bendahara.'</td>
                        <td></td>
                        <td align="center"><br/><br/><br/><br/>'.$k->nama_penerima.'<br/>'.$k->pangkat_penerima.' ('.$k->golongan_penerima.')<br/>NIP. '.$k->nip_penerima.'</td>

                </tr>
            </table>
            </td>
         </tr>
           ';

$ttd .= '</table>';

}else{
if($k->pegawai_id == '3402096810900003'){
    // $ttd_alhasan = '<img src="assets/global/img/ttdalhasan.png" width="70" height="48"/>';
        $ttd_alhasan = '';
    }else{
        $ttd_alhasan = '';
    }
$ttd = '<table border="1">
         <tr>
            <td>
            <table  >
                <tr>
                    <td><u>No. '.$spj->no_spj_bku.'</u>
                    </td>
                    <td>
                    </td>
                    <td><B><U>KWITANSI</U></B><br/>
                    </td>
                </tr>
                <tr>
                    <td width="20%">Sudah terima dari </td>
                    <td colspan="2" width="80%">: <b>Bendahara Pengeluaran Inspektorat Kabupaten Sumenep</b></td>
                </tr>
                <tr>
                    <td >Jumlah Uang 
                    </td>
                    <td colspan="2" bgcolor="#E8F6F3">: <b>'.terbilang($k->total).'</b>
                    </td>
                </tr>
                <tr>
                    <td  >Untuk Pembayaran
                    </td>
                    <td colspan="2" align="justify">:'.str_replace("Belanja","",$spj->nama_rekening).' '.$k->uraian_spj.'
                    </td>
                </tr>
                <tr>
                    <td colspan="2">________________________________________<br/>
                    </td>
                </tr>
                <tr>
                    <td colspan="2"> 
                    <table >
                            <tr>
                                    <td width="50%">Jumlah</td>
                                    <td width="5%">:</td>
                                    <td>
                                            <table border="1">
                                            <tr><td width="100%" align="center">Rp. '.idr($k->total).'</td></tr>
                                            </table>
                                    </td>
                            </tr>
                    </table>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">________________________________________
                    </td>
                </tr>
                <tr>
                        <td></td>
                        <td></td>
                        <td align="center">Sumenep,&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.substr($spj->tgl_spj,0,4).'</td>

                </tr>
                <tr>
                        <td align="center" width="47%">Lunas dibayar</td>
                        <td width="6%"></td>
                        <td align="center" width="47%"></td>

                </tr>
                <tr>
                        <td align="center">Bendahara Pengeluaran</td>
                        <td></td>
                        <td align="center">Yang Menerima</td>

                </tr>
                <tr>
                        <td align="center"><br/><br/><br/><br/>'.$k->nama_bendahara.'<br/>'.$k->pangkat_bendahara.' ('.$k->golongan_bendahara.')<br/>NIP. '.$k->nip_bendahara.'</td>
                        <td></td>
                        <td align="center">'.$ttd_alhasan.'<br/><br><br><br>'.$k->nama_penerima.'</td>

                </tr>
            </table>
            </td>
         </tr>
           ';

$ttd .= '</table>';

}

// output the HTML content
$pdf->writeHTML($ttd, true, 0, true, 0);

$pdf->AddPage('P', 'A4');
$pdf->Ln(-10);
$pdf->SetFont('times', '', 11);
$rinc = '<table>
        <tr> 
             <td align="center" width="10%" rowspan="4"><img src="assets/global/img/sumenep.jpg" width="90" height="90"/></td>
             <td align="center" width="80%">PEMERINTAH KABUPATEN SUMENEP</td>
             <td align="center" width="10%"></td>
        </tr>
        <tr> 
             
             <td align="center" width="80%">'.strtoupper($satkers->nama_satker).'</td>
             <td align="center" width="10%"></td>
        </tr>
         <tr> 
          
             <td align="center" width="80%">'.$satker->alamat.' Telp. '.$satker->telepon.' Fax. '.$satker->fax.'</td>
             <td align="center" width="10%"></td>
        </tr>
        <tr> 
           
             <td align="center" width="80%"> url '.$satker->url.' E-mail : '.$satker->email.'</td>
             <td align="center" width="10%"></td>
        </tr>
       ';


$rinc .= '</table>';
$pdf->writeHTML($rinc, true, 0, true, 0);

$pdf->Ln(10);
$brinc = '<table>
        <tr> 
             <td align="center"><u>RINCIAN BIAYA PERJALANAN DINAS (REALISASI)</u></td>
        </tr>
       ';


$brinc .= '</table>';
$pdf->writeHTML($brinc, true, 0, true, 0);
$pdf->Ln(1);
$spd = '<table >
        <tr> 
             <td align="left" width="20%">Lampiran SPD Nomor</td>
             <td align="center" width="2%">:</td>
             <td align="left" width="78%">'.$spj->no_surat_perjalanan_dinas.'</td>
        </tr>
        <tr> 
             <td align="left" width="20%">Tanggal</td>
             <td align="center" width="2%">:</td>
             <td align="left" width="78%">'.tglid($spj->tgl_surat).'</td>
        </tr>
       ';


$spd .= '</table>';
$pdf->writeHTML($spd, true, 0, true, 0);

$pdf->Ln(1);
$bd = '<table border="1" cellpadding="1" cellpacing="2">
        <tr> 
             <td align="center" width="4%">No.</td>
             <td align="center" width="65%">Perincian Biaya</td>
             <td align="center" width="20%">Jumlah</td>
             <td align="center" width="11%">Keterangan</td>
        </tr>';
        $nplr=1;
        $total=[];
foreach ($plr as $v) {
    if($k->pegawai_id==$v->pegawai_id){
        $total[] = $v->total;
        if($v->jenis==1){
            $uraian_rincian = $v->uraian_rincian.' @ Rp. '.idr($v->d_uang_harian).' X '.$v->hari.''; 
        }else{
            $uraian_rincian = $v->uraian_rincian;
        }
    $bd .= '<tr>
                <td align="center" >'.$nplr++.'</td>
                <td >'.$uraian_rincian.'';
                if($v->d_uang_representasi <> 0 ){
                    $bd .= '<br/> Uang Representasi '.idr($v->d_uang_representasi).' X '.$v->hari.'';
                }

    $bd .= '
                </td>
                <td align="right">
                '.idr($v->total).'
                </td>
                <td></td>
            </tr>';

   
        
    }
}

 $bd .= '<tr >
            <td colspan="2" align="center">Jumlah</td>
            <td align="right">Rp. '.idr(array_sum($total)).'</td>
            <td></td>
    </tr>';
     $bd .= '<tr >
            <td align="left" colspan="4">Terbilang : '.terbilang(array_sum($total)).'</td>
    </tr>';


$bd .= '</table>';
$pdf->writeHTML($bd, true, 0, true, 0);

if($k->nip_penerima != ''){
$ttdrinc ='<table>
                <tr>
                        <td align="center" width="47%">Telah dibayar / menerima sejumlah<br/>Rp. '.idr(array_sum($total)).'</td>
                        <td width="6%"></td>
                        <td align="center" width="47%">Telah menerima / membayar jumlah uang sebesar<br/>Rp. '.idr(array_sum($total)).'</td>

                </tr>
                <tr>
                        <td align="center">PPTK,</td>
                        <td></td>
                        <td align="center">Yang Menerima</td>

                </tr>
                <tr>
                        <td align="center"><br/><br/><br/><br/>'.$k->nama_pptk.'<br/>'.$k->pangkat_pptk.'( '.$k->golongan_pptk.') <br/>NIP. '.$k->nip_pptk.'</td>
                        <td></td>
                        <td align="center"><br/><br/><br/><br/>'.$k->nama_penerima.'<br/>'.$k->pangkat_penerima.' ('.$k->golongan_penerima.')<br/>NIP. '.$k->nip_penerima.'</td>

                </tr>
       
     
           ';

$ttdrinc .= '</table>';
}else{

    if($k->pegawai_id == '3402096810900003'){
        // $ttd_alhasan = '<img src="assets/global/img/ttdalhasan.png" width="80" height="50"/>';
        $ttd_alhasan = '';
    }else{
        $ttd_alhasan = '';
    }
    $ttdrinc ='<table>
                <tr>
                        <td align="center" width="47%">Telah dibayar / menerima sejumlah<br/>Rp. '.idr(array_sum($total)).'</td>
                        <td width="6%"></td>
                        <td align="center" width="47%">Telah menerima / membayar jumlah uang sebesar<br/>Rp. '.idr(array_sum($total)).'</td>

                </tr>
                <tr>
                        <td align="center">PPTK,</td>
                        <td></td>
                        <td align="center">Yang Menerima</td>

                </tr>
                <tr>
                        <td align="center"><br/><br/><br/><br/>'.$k->nama_pptk.'<br/>'.$k->pangkat_pptk.'( '.$k->golongan_pptk.') <br/>NIP. '.$k->nip_pptk.'</td>
                        <td></td>
                        <td align="center">'.$ttd_alhasan.' <br><br><br><br>'.$k->nama_penerima.'<br/></td>

                </tr>
       
     
           ';

$ttdrinc .= '</table>';
}

// output the HTML content
$pdf->writeHTML($ttdrinc, true, 0, true, 0);

$rampung = '<table>
        <tr> 
             <td align="center"><b>PERHITUNGAN BIAYA PERJALANAN DINAS RAMPUNG </b></td>
        </tr>
       ';


$rampung .= '</table>';
$pdf->writeHTML($rampung, true, 0, true, 0);

$bawah = '<table >
        <tr> 
             <td align="left" width="30%">Ditetapkan sejumlah</td>
             <td align="center" width="2%">:</td>
             <td align="left" width="60%"> Rp. '.idr(array_sum($total)).'</td>
        </tr>
        <tr> 
             <td align="left" width="30%">Yang telah dibayar semula</td>
             <td align="center" width="2%">:</td>
             <td align="left" width="60%"> Rp. '.idr(array_sum($total)).'</td>
        </tr>
        <tr> 
             <td align="left" width="30%">Sisa kurang / lebih</td>
             <td align="center" width="2%">:</td>
             <td align="left" width="60%"></td>
        </tr>
       ';


$bawah .= '</table>';
$pdf->writeHTML($bawah, true, 0, true, 0);

$pdf->Ln(-10);
$start_yy = $pdf->GetY();

if($start_yy > 230){
    $pdf->AddPage();  
    $pdf->Ln(10);  
}

$ttb = '<br/><br/><table>
            <tr>
            <td align="center" width="55%"></td>
            <td align="left" width="45%">Mengetahui, <br/> '.$spj->jab_ttd.'<br/><br/><br/><br/></td>
            </tr>
            <tr>
            <td align="center"></td>
            <td align="left">'.$spj->nama_ttd.'</td>
            </tr>
             <tr>
            <td align="center"></td>
            <td align="left">'.$spj->pangkat_ttd.' / ('.$spj->gol_ttd.') </td>
            </tr>
            <tr>
            <td align="center"></td>
            <td align="left">NIP. '.$spj->nip_ttd.'</td>
            </tr>
           ';

$ttb .= '</table>';

// output the HTML content
$pdf->writeHTML($ttb, true, 0, true, 0);

}

if($spj->jenis_surat_tugas != 1){

$pdf->SetFont('times', '', 11);


// add a page
$pdf->AddPage('P', 'A4');
$pdf->Ln(-10);


$html = ' 
    <p style="text-align:center"><u><h4>LAPORAN PERJALANAN DINAS</h4></u>
            
';

// output the HTML content
$pdf->writeHTML($html, true, 0, true, 0);

$no_petugas = 1;
$petugas = '<table>';
if(!empty($peserta)) {
        foreach ($peserta as $key) {
$petugas .= '<tr>
                <td width="7%">'.$no_petugas++.'.</td>
                <td>'.$key->nama_penerima.'<br>NIP.'.$key->nip_penerima.'</td>
            </tr>';
        }
    }

$petugas .= '</table>'; 

$no_petugas_2 = 1;
$no_petugas_3 = 1;
$petugas_2 = '<table>';
if(!empty($pesertaNP)){
        foreach ($pesertaNP as $key) {
$petugas_2 .= '<tr>
                <td width="7%">'.$no_petugas_2++.'.</td>
                <td width="80%" align="left">'.$key->nama_penerima.'</td>
                <td width="13%">'.$no_petugas_3++.'.</td>
            </tr>';
        }
    }

$petugas_2 .= '</table>'; 
    
$perihal = '<table>
            <tr>
                <td width="5%">I.</td>
                <td width="37%">DASAR</td>
                <td width="2%">:</td>
                <td width="58%">Surat Tugas '.$spj->jab_ttd.' Kabupaten Sumenep <br>Tanggal '.tglid($spj->tgl_surat).'<br>Nomor : '.$spj->no_surat.'</td>
            </tr>
            <tr>
                <td>II.</td>
                <td>MAKSUD DAN TUJUAN</td>
                <td>:</td>
                <td>'.$spj->uraian_keperluan.'</td>
            </tr>
            <tr>
                <td>III.</td>
                <td>WAKTU PERJALANAN</td>
                <td>:</td>
                <td>'.$spj->tgl_pelaksana.'</td>
            </tr>
            <tr>
                <td>IV.</td>
                <td>NAMA PETUGAS</td>
                <td>:</td>
                <td>'.$petugas.'</td>
            </tr>
            <tr>
                <td>V.</td>
                <td>DAERAH TUJUAN / INSTANSI YANG DIKUNJUNGI</td>
                <td>:</td>
                <td>'.$spj->alamat_tujuan.'</td>
            </tr>
            <tr>
                <td>VI.</td>
                <td>HADIR DALAM PERTEMUAN</td>
                <td>:</td>
                <td>'.$lapdin->hadir_dalam_pertemuan.'</td>
            </tr>
             <tr>
                <td>VII.</td>
                <td>PETUNJUK/ARAHAN YANG DIBERIKAN</td>
                <td>:</td>
                <td>'.$lapdin->petunjuk.'</td>
            </tr>
            <tr>
                <td>VIII.</td>
                <td>MASALAH / TEMUAN</td>
                <td>:</td>
                <td>'.$lapdin->masalah.'</td>
            </tr>
             <tr>
                <td>IX.</td>
                <td>SARAN TINDAKAN</td>
                <td>:</td>
                <td>'.$lapdin->saran_tindakan.'</td>
            </tr>
             <tr>
                <td>X.</td>
                <td>LAIN-LAIN</td>
                <td>:</td>
                <td>'.$lapdin->lain_lain.'</td>
            </tr>
</table>';

// output the HTML content
$pdf->writeHTML($perihal, true, 0, true, 0);



$start_yy = $pdf->GetY();

if($start_yy > 160){
    $pdf->AddPage();  
    $pdf->Ln(10);  
}
$ttd = '

        <table >
            <tr>
                <td width="55%"  align = "center" >
                    '.$petugas_2.'
                    
                </td>
                <td width="10%" align="center"> </td>
                <td width="35%"align = "center" >
                    <table>
                    <tr>
                        <td align="center"  colspan="3">Sumenep,&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.substr($spj->tgl_spj,0,4).'</td>
                    </tr>
                    <tr>
                        <td align="left"  colspan="3"></td>
                    </tr>
                      <tr>
                        <td align="left"  colspan="3">Pelapor</td>
                    </tr>
                    
                     <tr>
                        <td align="center"  colspan="3"></td>
                    </tr>
                     <tr>
                        <td align="center"  colspan="3"></td>
                    </tr>
                     <tr>
                        <td align="center"  colspan="3"></td>
                    </tr>
                     <tr>
                        <td align="center"  colspan="3"></td>
                    </tr>
                     <tr>
                        <td align="center"  colspan="3"></td>
                    </tr>
                    <tr>
                        <td align="left"  colspan="3">'.$lapdin->nama_pelapor.'</td>
                    </tr>
                    <tr>
                        <td align="left"  colspan="3">'.$lapdin->pangkat_pelapor.' ('.$lapdin->golongan_pelapor.')</td>
                    </tr>
                    <tr>
                        <td align="left"  colspan="3">NIP. '.$lapdin->nip_pelapor.'</td>
                    </tr>
                   
                    </table>

                 </td>
             
            </tr>
          
          ';
    
$ttd .=        '</table>';


// print a block of text using Write()
$pdf->writeHTML($ttd, true, false, true, false, '');

}


//Close and output PDF document
$pdf->Output('SuratPertanggungJawaban_'.date('y_m_d_h_i_s').'.pdf', 'I');

//============================================================+
// END OF FILE
//============================================================+
}
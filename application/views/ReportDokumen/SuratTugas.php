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



    public function Header() {
        global $satker;
       
        $tahun =date('Y');
        $logo_bank_jatim = "<img src=\"assets/logo/logo-bank-jatim-merah.jpg\" width=\"110\" height=\"50\"/>";
        $logo_sumenep = "<img src=\"assets/global/img/sumenep.jpg\" width=\"90\" height=\"90\"/>";
        $this->SetFont('times', '', 12);
        $isi_header="<table align=\"center\"  >
                    <tr>
                        <td align=\"center\" valign=\"middle\" rowspan=\"4\" width=\"12%\"> ".$logo_sumenep."</td>
                        <td align=\"center\" width=\"75%\">PEMERINTAH KABUPATEN SUMENEP</td>
                        
                    </tr>
                     <tr>
                        <td align=\"center\"><b>".strtoupper($satker->nama_satker)."</b></td>
                    </tr>
                   
                     <tr>
                        <td align=\"center\">".$satker->alamat." Telp. ".$satker->telepon." Fax. ".$satker->fax."</td>
                    </tr>
                    <tr>
                        <td align=\"center\"> Url : ".$satker->url." E-mail : ".$satker->email."</td>
                    </tr>
                    
                 
                </table>";
        $this->writeHTML($isi_header, true, false, false, false, '');
        $this->Ln(20);
        // $this->Line(10,30,200,30);
    }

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

// add a page
$pdf->AddPage('P', 'F4');

$html = ' <p style="text-align:right">Kode Pos 69417</p>
    <p style="text-align:center"><u><h4>SURAT TUGAS</h4></u>
            </br>Nomor :'.$st->no_surat.'</p>
<p style="text-align:justify; text-indent:0.5in;">
    Berdasarkan Program Kerja Pengawasan Tahunan (PKPT) Tahun 2024 Berbasis Resiko Inspektorat Daerah Kabupaten Sumenep Tahun Anggaran 2024 dengan ini : 
    </p>
    <p style="text-align:center"><h4>MENUGASKAN</h4></p>
';

// output the HTML content
$pdf->writeHTML($html, true, 0, true, 0);
	

$subheader = '

        <table border="1" cellpadding="2" cellspacing="1">
            <tr>
                <td width="5%"  align = "center" >No. </td>
                <td width="50%"align = "center" >Nama / NIP / Jabatan </td>
                <td width="25%"align = "center" >Peran Dalam Tim </td>
                <td width="20%"align = "center" >Waktu Monitoring </td>
            </tr>
            <tr>
                <td width="5%"  align = "center" >1</td>
                <td width="50%"align = "center" >2</td>
                <td width="25%"align = "center" >3</td>
                <td width="20%"align = "center" >4</td>
            </tr>
          ';
$no=1; foreach($pl as $data) {
    $pdf->SetFont('times', '', 11);
$subheader .= 
            '<tr>
          
                <td width="5%" align="center">'.$no++.'</td>
                <td width="50%" >'.$data->nama_pegawai.'<br/>'.$data->nip.'<br/>'.$data->jabatan.'</td>
                <td width="25%" align="center" >'.$data->nama.'</td>
                <td width="20%" align="center">'.$data->waktu_monitoring.'</td>
            </tr>

            ';
}
    
$subheader .=        '</table>';


// print a block of text using Write()
$pdf->writeHTML($subheader, true, false, true, false, '');

$pdf->SetFont('times', '', 12);
$keperluan = '  
<p style="text-align:justify; ">
Untuk : '.$st->uraian_keperluan.'
    </p>
    <p style="text-align:justify;text-indent:0.5in; ">
<b>Waktu Monitoring mulai tanggal '.tglid($st->tgl_awal_pelaksanaan).' s/d '.tglid($st->tgl_akhir_pelaksanaan).' </b>
    </p>
    <p style="text-align:justify;text-indent:0.5in; ">
        kepada pihak-pihak yang bersangkutan diminta kesediaanya untuk memberikan data/keterangan yang diperlukan guna kelancaran dan penyelesaian tugas dimaksud.
    </p>
   
';

// output the HTML content
$pdf->writeHTML($keperluan, true, 0, true, 0);

$pdf->Ln(1);


$start_yy = $pdf->GetY();

if($start_yy > 230){
    $pdf->AddPage();  
    $pdf->Ln(10);  
}
$ttd = '

        <table >
            <tr>
                <td width="50%"  align = "center" ></td>
                <td width="50%"align = "center" >
                    <table>
                    <tr>
                        <td align="left" width="35%">Dikueluarkan</td>
                        <td align="left" width="5%">:</td>
                        <td align="left" width="60%">di Sumenep</td>
                    </tr>
                    <tr>
                        <td align="left">Pada Tanggal</td>
                        <td align="left">:</td>
                        <td align="left">'.tglid($st->tgl_surat).'</td>
                    </tr>
                    <tr>
                        <td align="center" colspan="3"></td>
                    </tr>
                    <tr>
                        <td align="center" colspan="3">An. BUPATI SUMENEP</td>
                    </tr>
                    <tr>
                        <td align="center" colspan="3">'.$st->jab_ttd.'</td>
                    </tr>
                    <tr>
                        <td align="center" colspan="3">KABUPATEN SUMENEP</td>
                    </tr>
                    <tr>
                        <td align="center" colspan="3"></td>
                    </tr>
                    <tr>
                        <td align="center" colspan="3"></td>
                    </tr>
                    <tr>
                        <td align="center" colspan="3"></td>
                    </tr>
                    <tr>
                        <td align="center" colspan="3"></td>
                    </tr>
             
                    <tr>
                        <td align="left" colspan="3">'.$st->nama_ttd.'</td>
                    </tr>
                      <tr>
                        <td align="left" colspan="3">'.$st->pangkat_ttd.'</td>
                    </tr>
                     <tr>
                        <td align="left" colspan="3">NIP. '.$st->nip_ttd.'</td>
                    </tr>

                    </table>

                 </td>
             
            </tr>
          
          ';
    
$ttd .=        '</table>';


// print a block of text using Write()
$pdf->writeHTML($ttd, true, false, true, false, '');
    
$awas = '  

    <p style="text-align:justify;text-indent:0.5in; ">
<b> PEMBERI DAN PENERIMA SUAP SAMA-SAMA KENA SANKSI PIDANA <i>!!!</i> </b>
    </p>

   
';

// output the HTML content
$pdf->writeHTML($awas, true, 0, true, 0);


$pdf->AddPage();

// SURAT PERJALANAN DINAS SPD
$pdf->Ln(10);

$pdf->SetFont('times', '', 12);
$keperluan = '  
 <p style="text-align:right; ">
    Nomor : 700/&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;/0.60.4/2024
</p>
    <p style="text-align:center; ">
<b><u>SURAT PERJALANAN DINAS (S P D)</u></b>
    </p>
   
';

// output the HTML content
$pdf->writeHTML($keperluan, true, 0, true, 0);
$pdf->Ln(2);


$pelaksana1 = '<table>';
$no_pelaksana=1; foreach($pl as $d) {
    $lengjab = strlen($d->jabatan);
    $lengpang = strlen($d->pangkat);
    $br = (($lengjab >= 20) || ($lengpang>=15)) ? '<br/>' : '';
$pelaksana1 .= 
            '
            <tr>
          
                <td align="left" width="5%" ><p style="font-size=2px;">'.$no_pelaksana++.''.$br.'</p></td>
                <td align="left" width="95%">'.$d->nama_pegawai.' '.$br.'</td>
            </tr>

            ';
}
$pelaksana1 .='</table>';

$pelaksana2 = '<table>';
$no_pelaksana=1; foreach($pl as $d) {
    $lengjab = strlen($d->jabatan);
    $lengpang = strlen($d->pangkat);
    $br = (($lengjab >= 20) && ($lengpang <= 15) ) ? '<br/>' : '';
$pelaksana2 .= 
            '
            <tr>
                <td align="left" width="95%">'.$d->pangkat.' / '.$d->golongan.''.$br.'</td>
            </tr>

            ';
}
$pelaksana2 .='</table>';
$pelaksana3 = '<table>';
foreach($pl as $d) {
$lengjab = strlen($d->jabatan);
    $lengpang = strlen($d->pangkat);
    $br = (($lengjab <= 20) && ($lengpang > 15) ) ? '<br/>' : '';
$pelaksana3 .= 
            '
            <tr>
                <td align="left" width="95%">'.$d->jabatan.''.$br.' </td>
            </tr>

            ';
}
$pelaksana3 .='</table>';

$pdf->SetFont('times', '', 11);

$spd = '

        <table border="1" cellpadding="3" cellspacing="1">
            <tr>
                <td width="5%"  align = "center" > 1 </td>
                <td width="47.5%"align = "left" >Pejabat yang berwenang mengeluarkan SPD </td>
                <td colspan="2" width="47.5%"align = "left" >'.$st->jab_ttd.' KABUPATEN SUMENEP </td>
            </tr>
              <tr>
                <td width="5%"      align = "center" > 2  </td>
                <td width="47.5%"   align = "left" >Nama / NIP Pegawai yang melaksanakan perjalanan dinas</td>
                <td colspan="2" width="47.5%"   align = "left" >'.$this->pegawaiModel->get($st->kordinator_pegawai_id)->{$this->pegawaiModel->nama_pegawai}.' <br/> NIP. '.$this->pegawaiModel->get($st->kordinator_pegawai_id)->{$this->pegawaiModel->label}.' </td>
            </tr>
             <tr>
                <td width="5%"  align = "center" > 3 </td>
                <td width="47.5%"align = "left" >a. Pangkat / golongan <br/> b. Jabatan / instansi  </td>
                <td colspan="2" width="47.5%"align = "left" >'.$this->pegawaiModel->get($st->kordinator_pegawai_id)->{$this->pegawaiModel->pangkat}.' / '.$this->pegawaiModel->get($st->kordinator_pegawai_id)->{$this->pegawaiModel->golongan}.' <br/>'.ucwords($this->pegawaiModel->get($st->kordinator_pegawai_id)->{$this->pegawaiModel->jabatan}).' / '.ucwords($this->satkerModel->get($st->satker_id)->{$this->satkerModel->nama_satker}).'  </td>
            </tr>
            <tr>
                <td width="5%"  align = "center" > 4 </td>
                <td width="47.5%"align = "left" >Maksud Perjalanan Dinas </td>
                <td colspan="2" width="47.5%"align = "left" ><p style="text-align=justify;">'.$st->uraian_keperluan.'</p></td>
            </tr>
            <tr>
                <td width="5%"  align = "center" > 5 </td>
                <td width="47.5%"align = "left" >Alat angkutan</td>
                <td colspan="2" width="47.5%"align = "left" >'.ucwords($st->alat_angkutan).'</td>
            </tr>
             <tr>
                <td width="5%"  align = "center" > 6 </td>
                <td width="47.5%"align = "left" >a. Tempat berangkat <br/> b. Tempat tujuan</td>
                <td colspan="2" width="47.5%"align = "left" >a. '.ucwords($this->satkerModel->get($st->satker_id)->{$this->satkerModel->nama_satker}).' Kabupaten Sumenep <br/> b. '.$st->alamat_tujuan.'</td>
            </tr>
             <tr>
                <td width="5%"  align = "center" > 7 </td>
                <td width="47.5%"align = "left" >a. Lamanya perjalanan dinas <br/> b. Tanggal berangkat <br/> c. Tanggal kembali</td>
                <td colspan="2" width="47.5%"align = "left" >a. '.ttlhari($st->tgl_awal_pelaksanaan,$st->tgl_akhir_pelaksanaan).' Hari<br/> b. '.tglid($st->tgl_awal_pelaksanaan).' <br/> c. '.tglid($st->tgl_akhir_pelaksanaan).' </td>
            </tr>
             <tr>
                <td width="5%"  align = "center" > 8 </td>
                <td width="47.5%"align = "center" >Pengikut : Nama</td>
                <td align = "center" >Pangkat / Golongan</td>
                <td align = "center" >Jabatan</td>
            </tr>
            <tr>
                <td width="5%"  align = "center" >  </td>
                <td width="47.5%"align = "center" >'.$pelaksana1.'</td>
                <td align = "center" >'.$pelaksana2.'</td>
                <td align = "center" >'.$pelaksana3.'</td>
            </tr>
             <tr>
                <td width="5%"  align = "center" > 9 </td>
                <td width="47.5%"align = "left" >Pembebenan Anggaran <br/> a. SKPD <br/> Kode Rekening</td>
                <td colspan="2"align = "left" ><br/><br/> a. '.$this->satkerModel->get($st->satker_id)->{$this->satkerModel->nama_satker}.' Kabupaten Sumenep <br/> b. '.$st->kd_sub_kegiatan.' '.$st->kd_rekening.'</td>
    
            </tr>
             <tr>
                <td width="5%"  align = "center" > 10 </td>
                <td width="47.5%"align = "left" >KETERANGAN LAIN-LAIN </td>
                <td colspan="2"align = "left" ></td>
    
            </tr>
          ';

         
    

    
$spd .=        '</table>';


// print a block of text using Write()
$pdf->writeHTML($spd, true, false, true, false, '');

$pdf->Ln(1);


$start_yy = $pdf->GetY();

if($start_yy > 230){
    $pdf->AddPage();  
    $pdf->Ln(10);  
}
$ttd = '

        <table >
            <tr>
                <td width="50%"  align = "center" ></td>
                <td width="50%"align = "center" >
                    <table>
                    <tr>
                        <td align="left" width="35%">Dikueluarkan</td>
                        <td align="left" width="5%">:</td>
                        <td align="left" width="60%">di Sumenep</td>
                    </tr>
                    <tr>
                        <td align="left">Pada Tanggal</td>
                        <td align="left">:</td>
                        <td align="left">'.tglid($st->tgl_surat).'</td>
                    </tr>
                    <tr>
                        <td align="center" colspan="3"></td>
                    </tr>
                 
                    <tr>
                        <td align="center" colspan="3">'.$st->jab_ttd.'</td>
                    </tr>
                    <tr>
                        <td align="center" colspan="3">KABUPATEN SUMENEP</td>
                    </tr>
                    <tr>
                        <td align="center" colspan="3"></td>
                    </tr>
                    <tr>
                        <td align="center" colspan="3"></td>
                    </tr>
                    <tr>
                        <td align="center" colspan="3"></td>
                    </tr>
                    <tr>
                        <td align="center" colspan="3"></td>
                    </tr>
             
                    <tr>
                        <td align="left" colspan="3">'.$st->nama_ttd.'</td>
                    </tr>
                      <tr>
                        <td align="left" colspan="3">'.$st->pangkat_ttd.'</td>
                    </tr>
                     <tr>
                        <td align="left" colspan="3">NIP. '.$st->nip_ttd.'</td>
                    </tr>

                    </table>

                 </td>
             
            </tr>
          
          ';
    
$ttd .=        '</table>';


// print a block of text using Write()
$pdf->writeHTML($ttd, true, false, true, false, '');

$pdf->AddPage();

$pdf->Ln(10);

// ---------------------------------------------------------
$pdf->SetFont('times', '', 10);
$spd2 = '

        <table border="1"  cellpadding="2px" >
            <tr>
                <td width="50%"  align = "center" rowspan="4" ></td>
                <td width="13%" align = "left" >Berangkat dari </td>
                <td width="2%" align="center">:</td>
                <td width="35%">'.ucwords($this->satkerModel->get($st->satker_id)->{$this->satkerModel->nama_satker}).' Kabupaten Sumenep </td>
            </tr>
            <tr>
              
                <td width="13%" align = "left" >Ke </td>
                <td width="2%" align="center">:</td>
                <td width="35%">'.ucwords($st->alamat_tujuan).'</td>
             
            </tr>
             <tr>
              
                <td width="13%" align = "left" >Pada tanggal </td>
                <td width="2%" align="center">:</td>
                <td width="35%">'.tglid($st->tgl_awal_pelaksanaan).'</td>
             
            </tr>
            <tr>
              
                <td width="50%" align = "left" colspan="3">'.$st->jab_ttd.'<br/><br/><br/><br/><u>'.$st->nama_ttd.'</u><br/>'.$st->pangkat_ttd.' / ('.$st->gol_ttd.') <br/> NIP. '.$st->nip_ttd.'</td>
              
             
            </tr>
            <tr>
                <td width="12%" align = "left" >Tiba di </td>
                <td width="2%" align="center">:</td>
                <td width="36%" align = "left" >'.ucwords($st->alamat_tujuan).'</td>
                <td width="13%" align = "left" >Berangkat dari </td>
                <td width="2%" align="center">:</td>
                <td width="35%">'.ucwords($st->alamat_tujuan).'  </td>
             
            </tr>
            <tr>
                <td width="12%" align = "left" >Pada Tgl </td>
                <td width="2%" align="center">:</td>
                <td width="36%" align = "left">'.tglid($st->tgl_awal_pelaksanaan).'</td>
                <td width="13%" align = "left" >Ke </td>
                <td width="2%" align="center">:</td>
                <td width="35%"> </td>
             
            </tr>
             <tr>
                <td width="50%" align = "center" colspan="3" rowspan="2"> (_________________________________)<br/> NIP. ...............................................</td>
                <td width="13%" align = "left" >Pada tanggal </td>
                <td width="2%" align="center">:</td>
                <td width="35%"></td>
             
            </tr>
             <tr>
                
                <td width="50%" align = "center" ><br/><br/><br/><br/><br/><br/>(_________________________________)<br/> NIP. ............................................... </td>
               
             
            </tr>
            
            <tr>
                <td width="12%" align = "left" >Tiba di </td>
                <td width="2%" align="center">:</td>
                <td width="36%" align = "left" ></td>
                <td width="13%" align = "left" >Berangkat dari </td>
                <td width="2%" align="center">:</td>
                <td width="35%"> </td>
             
            </tr>
            <tr>
                <td width="12%" align = "left" >Pada Tgl </td>
                <td width="2%" align="center">:</td>
                <td width="36%" align = "left"></td>
                <td width="13%" align = "left" >Ke </td>
                <td width="2%" align="center">:</td>
                <td width="35%"> </td>
             
            </tr>
             <tr>
                <td width="50%" align = "center" colspan="3" rowspan="2"> <br/><br/><br/><br/><br/><br/><br/> (_________________________________)<br/> NIP. ...............................................</td>
                <td width="13%" align = "left" >Pada tanggal </td>
                <td width="2%" align="center">:</td>
                <td width="35%"></td>
             
            </tr>
             <tr>
                
                <td width="50%" align = "center" ><br/><br/><br/><br/><br/><br/>(_________________________________)<br/> NIP. ............................................... </td>
               
             
            </tr>
            <tr>
                <td width="12%" align = "left" >Tiba di </td>
                <td width="2%" align="center">:</td>
                <td width="36%" align = "left" ></td>
                <td width="13%" align = "left" >Berangkat dari </td>
                <td width="2%" align="center">:</td>
                <td width="35%"> </td>
             
            </tr>
            <tr>
                <td width="12%" align = "left" >Pada Tgl </td>
                <td width="2%" align="center">:</td>
                <td width="36%" align = "left"></td>
                <td width="13%" align = "left" >Ke </td>
                <td width="2%" align="center">:</td>
                <td width="35%"> </td>
             
            </tr>
             <tr>
                <td width="50%" align = "center" colspan="3" rowspan="2"><br/><br/><br/><br/><br/><br/><br/> (_________________________________)<br/> NIP. ...............................................</td>
                <td width="13%" align = "left" >Pada tanggal </td>
                <td width="2%" align="center">:</td>
                <td width="35%"></td>
             
            </tr>
             <tr>
                
                <td width="50%" align = "center" ><br/><br/><br/><br/><br/><br/>(_________________________________)<br/> NIP. ............................................... </td>
               
             
            </tr>
              <tr>
                <td width="12%" align = "left" >Tiba di </td>
                <td width="2%" align="center">:</td>
                <td width="36%" align = "left" >'.ucwords($this->satkerModel->get($st->satker_id)->{$this->satkerModel->nama_satker}).' Kabupaten Sumenep</td>
                <td width="50%" align = "justify" colspan="3" rowspan="3">Telah diperiksa dengan keterangan bahwa perjalanan tersebut atas perintahnya dan semata-mata untuk kepentingan jabatan dalam waktu yang sesingkat-singkatnya  </td>
                
             
            </tr>
            <tr>
                <td width="12%" align = "left" >Pada Tgl </td>
                <td width="2%" align="center">:</td>
                <td width="36%" align = "left">'.tglid($st->tgl_akhir_pelaksanaan).'</td>
              
             
            </tr>
             <tr>
                <td width="50%" align = "center" colspan="3"></td>
             
             
            </tr>
             <tr>
                
                <td width="50%" align = "left" >'.$st->jab_ttd.'<br/><br/><br/><br/><br/><u>'.$st->nama_ttd.'</u><br/>'.$st->pangkat_ttd.' / ('.$st->gol_ttd.') <br/> NIP. '.$st->nip_ttd.' </td>
                <td width="50%" align = "left" >'.$st->jab_ttd.'<br/><br/><br/><br/><br/><u>'.$st->nama_ttd.'</u><br/>'.$st->pangkat_ttd.' / ('.$st->gol_ttd.') <br/> NIP. '.$st->nip_ttd.' </td>
               
             
            </tr>
          
          ';
    
$spd2 .=        '</table>';
$pdf->writeHTML($spd2, true, false, true, false, '');

//Close and output PDF document
$pdf->Output('Laporan_Kab_'.date('y_m_d_h_i_s'), 'I');

//============================================================+
// END OF FILE
//============================================================+
}
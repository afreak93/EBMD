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





$pdf->AddPage('P', 'A4');
$pdf->Ln(-10);
$pdf->SetFont('times', '', 11);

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
                    <td colspan="2" bgcolor="#E8F6F3">: '.terbilang($jumlah).' <b></b>
                    </td>
                </tr>
                <tr>
                    <td >Untuk Pembayaran</td>
                    <td colspan="2" align="justify">:'.$spj->uraian_spj.' Sub Kegiatan '.$spj->nama_sub_kegiatan.'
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
                                            <tr><td width="100%" align="center">Rp. '.idr($jumlah).' </td></tr>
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
                        <td align="center"><br/><br/><br/><br/><br/><br/>'.$spj->nama_bendahara.'<br/>'.$spj->pangkat_bendahara.' ('.$spj->golongan_bendahara.')<br/>NIP. '.$spj->nip_bendahara.'</td>
                        <td></td>
                        <td align="center"><br/><br/><br/><br/><br/><br/>'.$spj->nama_penerima.'<br/></td>

                </tr>
            </table>
            </td>
         </tr>
           ';

$ttd .= '</table>';

$pdf->writeHTML($ttd, true, 0, true, 0);


if(!empty($rincian)) {
$pdf->AddPage('P', 'A4');
$pdf->Ln(-10);
$pdf->SetFont('times', '', $spj->ukuran_font);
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
$pdf->Ln(-5);

$html = ' 
    <p style="text-align:center"><u><h4>BERITA ACARA PENERIMAAN BARANG</h4></u><br/>
    Nomor : '.$spj->no_spj_bku.'<br/><br/>
    </p>
            
';

// output the HTML content
$pdf->writeHTML($html, true, 0, true, 0);

$pdf->Ln(-5);

$se = ' 
    <p style="text-align:justify; text-indent:0.5in;">Pada hari ini '.nama_hari($spj->tgl_bast).' tanggal '.nama_tanggal($spj->tgl_bast).', kami yang bertanda tangan dibawah ini : </p>        
';

// output the HTML content
$pdf->writeHTML($se, true, 0, true, 0);


$npb = '<table>
        <tr>
                <td width="15%" align="left">Nama</td>
                <td width="2%" align="center">:</td>
                <td width="83%" align="justify">'.$penandatangan->nama_pb.'</td>
        </tr>
        <tr>
                <td>NIP</td>
                <td align="center">:</td>
                <td>'.$penandatangan->nip_pb.'</td>
        </tr>
        <tr>
                <td>Jabatan</td>
                <td align="center">:</td>
                <td>Pengurus Barang Pengguna '.ucwords($lokasi->nama_lokasi).' Kabupaten Sumenep</td>
        </tr>

</table>
';

// output the HTML content
$pdf->writeHTML($npb, true, 0, true, 0);

$se = ' 
    <p style="text-align:justify; text-indent:0.5in;">Telah menerima barang untuk keperluan : '.$spj->nama_rekening.', Sub Kegiatan '.($spj->nama_sub_kegiatan).', ('.$spj->kd_sub_kegiatan.' '.$spj->kd_rekening.') berupa :</p>        
';

// output the HTML content
$pdf->writeHTML($se, true, 0, true, 0);

$bastr = '<table border="1" cellpadding="2" cellspacing="1">';
$bastr .= '<tr>
            <td align="center" width="5%">No</td>
            <td align="center" width="45%">Nama Barang</td>
            <td align="center" width="15%">Harga</td>
            <td align="center" width="10%">Jumlah</td>
            <td align="center" width="10%">Satuan</td>
            <td align="center" width="15%">Subtotal</td>
        </tr>';

$bastr .= '<tr>
            <td align="center" width="5%"></td>
            <td align="left" width="45%">'.$spj->uraian_spj.'</td>
            <td align="center" width="15%"></td>
            <td align="center" width="10%"></td>
            <td align="center" width="10%"></td>
            <td align="center" width="15%"></td>
        </tr>';
        

        $no=1;
        $jml_arr=[];
    foreach ($rincian as $k) {
        $jml_arr[]=$k->subtotal;
        $bastr .= '<tr>
            <td align="center">'.$no++.'</td>
            <td align="left">'.$k->nama_barang.'</td>
            <td align="right">'.idr($k->harga).'</td>
            <td align="center">'.$k->jumlah.'</td>
            <td align="center">'.$k->satuan.'</td>
            <td align="right">'.idr($k->subtotal).'</td>
        </tr>';
    }

     $bastr .= '<tr>
            <td align="center" colspan="5">Jumlah</td>
           
            <td align="right">'.idr(array_sum($jml_arr)).'</td>
        </tr>';

$bastr .= '</table>';

// output the HTML content
$pdf->writeHTML($bastr, true, 0, true, 0);

$se = ' 
    <p style="text-align:justify; ">Terbilang : '.terbilang(array_sum($jml_arr)).' </p>        
';

// output the HTML content
$pdf->writeHTML($se, true, 0, true, 0);

$se = ' 
    <p style="text-align:justify; text-indent:0.5in;">Demikian untuk menjadi maklum </p>        
';

// output the HTML content
$pdf->writeHTML($se, true, 0, true, 0);

$start_yy = $pdf->GetY();

if($start_yy > 230){
    $pdf->AddPage();  
    $pdf->Ln(10);  
}

$ttb = '<br/><br/><table>
            <tr>
            <td align="left" width="33%"><br/><br/> Yang Menyerahkan <br/> '.$penandatangan->jab_pptk.'<br/><br/><br/><br/></td>
            <td align="center" width="33%"></td>
            <td align="left" width="33%">Sumenep, '.tglid($spj->tgl_bast).'<br/> Yang Menerima <br/> Pengurus Barang Pengguna<br/><br/><br/></td>
            </tr>
            <tr>
            <td align="left">'.$penandatangan->nama_pptk.'</td>
            <td align="center"></td>
            <td align="left">'.$penandatangan->nama_pb.'</td>
            </tr>
             <tr>
            <td align="left">'.$penandatangan->pangkat_pptk.' / ('.$penandatangan->gol_pptk.')</td>
            <td align="center"></td>
            <td align="left">'.$penandatangan->pangkat_pb.' / ('.$penandatangan->gol_pb.') </td>
            </tr>
            <tr>
            <td align="left">NIP. '.$penandatangan->nip_pptk.'</td>
            <td align="center"></td>
            <td align="left">NIP. '.$penandatangan->nip_pb.'</td>
            </tr>
            <tr>
            <td align="left" width="35%"></td>
            <td align="left" colspan="2">Mengetahui : <br>'.$penandatangan->jab_pa.' Kabupaten Sumenep<br/><br/><br/><br/><br/>'.$penandatangan->nama_pa.'<br/>'.$penandatangan->pangkat_pa.' / ('.$penandatangan->gol_pa.')<br/>NIP. '.$penandatangan->nip_pa.'</td>
            
            </tr>

           ';

$ttb .= '</table>';

// output the HTML content
$pdf->writeHTML($ttb, true, 0, true, 0);


//PAGE2=======================================================================================================//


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


$npb = '<table>
        <tr>
                <td width="15%" align="left">Nomor</td>
                <td width="2%" align="center">:</td>
                <td width="83%" align="justify">'.$spj->no_spj_bku.'</td>
        </tr>
        <tr>
                <td>Tanggal</td>
                <td align="center">:</td>
                <td>'.tglid($spj->tgl_bast).'</td>
        </tr>
        <tr>
                <td>Bidang</td>
                <td align="center">:</td>
                <td>Sekretariat '.ucwords($lokasi->nama_lokasi).' Kabupaten Sumenep</td>
        </tr>
        <tr>
                <td>Perihal</td>
                <td align="center">:</td>
                <td>Permintaan Barang</td>
        </tr>

</table>
';

$html = ' 
    <p style="text-align:center"><u><h4>NOTA PERMINTAAN BARANG</h4></u>
    </p>
            
';

// output the HTML content
$pdf->writeHTML($html, true, 0, true, 0);


// output the HTML content
$pdf->writeHTML($npb, true, 0, true, 0);

$se = ' 
    <p style="text-align:justify; text-indent:0.5in;">Dalam rangka pelaksanaan '.$spj->nama_rekening.', Sub Kegiatan '.($spj->nama_sub_kegiatan).', ('.$spj->kd_sub_kegiatan.''.$spj->kd_rekening.') berupa :</p>        
';

// output the HTML content
$pdf->writeHTML($se, true, 0, true, 0);

$pdf->ln(1);

$bastr = '<table border="1" cellpadding="2" cellspacing="1">';
$bastr .= '<tr>
            <td align="center" width="5%">No</td>
            <td align="center" width="45%">Nama Barang</td>
            <td align="center" width="15%">Harga</td>
            <td align="center" width="10%">Jumlah</td>
            <td align="center" width="10%">Satuan</td>
            <td align="center" width="15%">Subtotal</td>
        </tr>';

$bastr .= '<tr>
            <td align="center" width="5%"></td>
            <td align="left" width="45%">'.$spj->uraian_spj.'</td>
            <td align="center" width="15%"></td>
            <td align="center" width="10%"></td>
            <td align="center" width="10%"></td>
            <td align="center" width="15%"></td>
        </tr>';
        

        $no=1;
        $jml_arr=[];
    foreach ($rincian as $k) {
        $jml_arr[]=$k->subtotal;
        $bastr .= '<tr>
            <td align="center">'.$no++.'</td>
            <td align="left">'.$k->nama_barang.'</td>
            <td align="right">'.idr($k->harga).'</td>
            <td align="center">'.$k->jumlah.'</td>
            <td align="center">'.$k->satuan.'</td>
            <td align="right">'.idr($k->subtotal).'</td>
        </tr>';
    }

     $bastr .= '<tr>
            <td align="center" colspan="5">Jumlah</td>
           
            <td align="right">'.idr(array_sum($jml_arr)).'</td>
        </tr>';

$bastr .= '</table>';

// output the HTML content
$pdf->writeHTML($bastr, true, 0, true, 0);

$se = ' 
    <p style="text-align:justify; ">Terbilang : '.terbilang(array_sum($jml_arr)).' </p>        
';

// output the HTML content
$pdf->writeHTML($se, true, 0, true, 0);

$se = ' 
    <p style="text-align:justify; text-indent:0.5in;">Demikian untuk menjadi maklum </p>        
';

// output the HTML content
$pdf->writeHTML($se, true, 0, true, 0);

$start_yy = $pdf->GetY();

if($start_yy > 230){
    $pdf->AddPage();  
    $pdf->Ln(10);  
}

$ttb = '<br/><br/><table>
            <tr>
            <td align="left" width="33%"><br/><br/><br/><br/></td>
            <td align="center" width="33%"></td>
            <td align="left" width="33%">'.$penandatangan->jab_pptk.'<br/> Selaku PPTK<br/><br/><br/></td>
            </tr>
            <tr>
            <td align="left"></td>
            <td align="center"></td>
            <td align="left">'.$penandatangan->nama_pptk.'</td>
            </tr>
             <tr>
            <td align="left"></td>
            <td align="center"></td>
            <td align="left">'.$penandatangan->pangkat_pptk.' / ('.$penandatangan->gol_pptk.') </td>
            </tr>
            <tr>
            <td align="left"></td>
            <td align="center"></td>
            <td align="left">NIP. '.$penandatangan->nip_pptk.'</td>
            </tr>
        

           ';

$ttb .= '</table>';

// output the HTML content
$pdf->writeHTML($ttb, true, 0, true, 0);



//PAGE3================================================================================================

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

$html = ' 
    <p style="text-align:center"><u><h4>SURAT PERMINTAAN BARANG</h4></u><br/>
    </p>
            
';

// output the HTML content
$pdf->writeHTML($html, true, 0, true, 0);



$se = ' 
    <p style="text-align:justify; text-indent:0.5in;">Berdasarkan Nota Permintaan Barang Nomor '.$spj->no_spj_bku.' tanggal '.nama_tanggal($spj->tgl_bast).' untuk pelaksanaan : '.$spj->nama_rekening.', Sub Kegiatan '.($spj->nama_sub_kegiatan).', ('.$spj->kd_sub_kegiatan.' '.$spj->kd_rekening.'), kami sampaikan permintaan barang sebagai berikut :</p>        
';

// output the HTML content
$pdf->writeHTML($se, true, 0, true, 0);

$bastr = '<table border="1" cellpadding="2" cellspacing="1">';
$bastr .= '<tr>
            <td align="center" width="5%">No</td>
            <td align="center" width="45%">Nama Barang</td>
            <td align="center" width="15%">Harga</td>
            <td align="center" width="10%">Jumlah</td>
            <td align="center" width="10%">Satuan</td>
            <td align="center" width="15%">Subtotal</td>
        </tr>';

$bastr .= '<tr>
            <td align="center" width="5%"></td>
            <td align="left" width="45%">'.$spj->uraian_spj.'</td>
            <td align="center" width="15%"></td>
            <td align="center" width="10%"></td>
            <td align="center" width="10%"></td>
            <td align="center" width="15%"></td>
        </tr>';
        

        $no=1;
        $jml_arr=[];
    foreach ($rincian as $k) {
        $jml_arr[]=$k->subtotal;
        $bastr .= '<tr>
            <td align="center">'.$no++.'</td>
            <td align="left">'.$k->nama_barang.'</td>
            <td align="right">'.idr($k->harga).'</td>
            <td align="center">'.$k->jumlah.'</td>
            <td align="center">'.$k->satuan.'</td>
            <td align="right">'.idr($k->subtotal).'</td>
        </tr>';
    }

     $bastr .= '<tr>
            <td align="center" colspan="5">Jumlah</td>
           
            <td align="right">'.idr(array_sum($jml_arr)).'</td>
        </tr>';

$bastr .= '</table>';

// output the HTML content
$pdf->writeHTML($bastr, true, 0, true, 0);

$se = ' 
    <p style="text-align:justify; ">Terbilang : '.terbilang(array_sum($jml_arr)).' </p>        
';

// output the HTML content
$pdf->writeHTML($se, true, 0, true, 0);

$se = ' 
    <p style="text-align:justify; text-indent:0.5in;">Demikian untuk menjadi maklum </p>        
';

// output the HTML content
$pdf->writeHTML($se, true, 0, true, 0);

$start_yy = $pdf->GetY();

if($start_yy > 230){
    $pdf->AddPage();  
    $pdf->Ln(10);  
}

$ttb = '<br/><br/><table>
            <tr>
            <td align="left" width="33%"><br/><br/><br/><br/><br/><br/></td>
            <td align="center" width="33%"></td>
            <td align="left" width="33%">Sumenep, '.tglid($spj->tgl_bast).'<br/> Yang Menerima <br/> Pengurus Barang Pengguna<br/><br/><br/></td>
            </tr>
            <tr>
            <td align="left"></td>
            <td align="center"></td>
            <td align="left">'.$penandatangan->nama_pb.'</td>
            </tr>
             <tr>
            <td align="left"></td>
            <td align="center"></td>
            <td align="left">'.$penandatangan->pangkat_pb.' / ('.$penandatangan->gol_pb.') </td>
            </tr>
            <tr>
            <td align="left"></td>
            <td align="center"></td>
            <td align="left">NIP. '.$penandatangan->nip_pb.'</td>
            </tr>
          

           ';

$ttb .= '</table>';

// output the HTML content
$pdf->writeHTML($ttb, true, 0, true, 0);

//PAGE4========================================================================================================


$pdf->AddPage('P', 'A4');
$pdf->Ln(-10);
$pdf->SetFont('times', '', $spj->ukuran_font);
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

$pdf->Ln(-5);

$html = ' 
    <p style="text-align:center"><u><h4>BERITA ACARA PENYERAHAN / PENERIMAAN BARANG</h4></u><br/>
    Nomor : '.$spj->no_spj_bku.'<br/><br/>
    </p>
            
';

// output the HTML content
$pdf->writeHTML($html, true, 0, true, 0);

$pdf->Ln(-5);


$se = ' 
    <p style="text-align:justify; text-indent:0.5in;">Telah terima barang dari Pengurus Barang Pengguna '.ucwords($lokasi->nama_lokasi).' Kabupaten Sumenep untuk keperluan : '.$spj->nama_rekening.', Sub Kegiatan '.($spj->nama_sub_kegiatan).', ('.$spj->kd_sub_kegiatan.' '.$spj->kd_rekening.') berupa :</p>
    <p style="text-align:justify; text-indent:0.5in;">
        Adapaun barang yang diterima sebagai baerikut : 
    </p>  
    <br/>      
';

// output the HTML content
$pdf->writeHTML($se, true, 0, true, 0);

$bastr = '<table border="1" cellpadding="2" cellspacing="1">';
$bastr .= '<tr>
            <td align="center" width="5%">No</td>
            <td align="center" width="45%">Nama Barang</td>
            <td align="center" width="15%">Harga</td>
            <td align="center" width="10%">Jumlah</td>
            <td align="center" width="10%">Satuan</td>
            <td align="center" width="15%">Subtotal</td>
        </tr>';

$bastr .= '<tr>
            <td align="center" width="5%"></td>
            <td align="left" width="45%">'.$spj->uraian_spj.'</td>
            <td align="center" width="15%"></td>
            <td align="center" width="10%"></td>
            <td align="center" width="10%"></td>
            <td align="center" width="15%"></td>
        </tr>';
        

        $no=1;
        $jml_arr=[];
    foreach ($rincian as $k) {
        $jml_arr[]=$k->subtotal;
        $bastr .= '<tr>
            <td align="center">'.$no++.'</td>
            <td align="left">'.$k->nama_barang.'</td>
            <td align="right">'.idr($k->harga).'</td>
            <td align="center">'.$k->jumlah.'</td>
            <td align="center">'.$k->satuan.'</td>
            <td align="right">'.idr($k->subtotal).'</td>
        </tr>';
    }

     $bastr .= '<tr>
            <td align="center" colspan="5">Jumlah</td>
           
            <td align="right">'.idr(array_sum($jml_arr)).'</td>
        </tr>';

$bastr .= '</table>';

// output the HTML content
$pdf->writeHTML($bastr, true, 0, true, 0);

$se = ' 
    <p style="text-align:justify; ">Terbilang : '.terbilang(array_sum($jml_arr)).' </p>        
';

// output the HTML content
$pdf->writeHTML($se, true, 0, true, 0);

$se = ' 
    <p style="text-align:justify; text-indent:0.5in;">Demikian untuk menjadi maklum </p>        
';

// output the HTML content
$pdf->writeHTML($se, true, 0, true, 0);

$start_yy = $pdf->GetY();

if($start_yy > 230){
    $pdf->AddPage();  
    $pdf->Ln(10);  
}

$ttb = '<br/><br/><table>
            <tr>
            <td align="left" width="33%"><br/><br/> Yang Menyerahkan <br/> Pengurus Barang Pengguna<br/><br/><br/><br/></td>
            <td align="center" width="33%"></td>
            <td align="left" width="33%">Sumenep, '.tglid($spj->tgl_bast).'<br/> Yang Menerima <br/> '.$penandatangan->jab_pptk.'<br/>Selaku PPTK<br/><br/></td>
            </tr>
            <tr>
            <td align="left">'.$penandatangan->nama_pb.'</td>
            <td align="center"></td>
            <td align="left">'.$penandatangan->nama_pptk.'</td>
            </tr>
             <tr>
            <td align="left">'.$penandatangan->pangkat_pb.' / ('.$penandatangan->gol_pb.')</td>
            <td align="center"></td>
            <td align="left">'.$penandatangan->pangkat_pptk.' / ('.$penandatangan->gol_pptk.') </td>
            </tr>
            <tr>
            <td align="left">NIP. '.$penandatangan->nip_pb.'</td>
            <td align="center"></td>
            <td align="left">NIP. '.$penandatangan->nip_pptk.'</td>
            </tr>
            <tr>
            <td align="left" width="35%"></td>
            <td align="left" colspan="2">Mengetahui : <br>'.$penandatangan->jab_pa.' Kabupaten Sumenep<br/><br/><br/><br/><br/>'.$penandatangan->nama_pa.'<br/>'.$penandatangan->pangkat_pa.' / ('.$penandatangan->gol_pa.')<br/>NIP. '.$penandatangan->nip_pa.'</td>
            
            </tr>

           ';

$ttb .= '</table>';

// output the HTML content
$pdf->writeHTML($ttb, true, 0, true, 0);


}
//Close and output PDF document
$pdf->Output('SuratPertanggungJawaban_'.date('y_m_d_h_i_s').'.pdf', 'I');

//============================================================+
// END OF FILE
//============================================================+
}
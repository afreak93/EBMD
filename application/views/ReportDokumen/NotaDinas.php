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


// add a page
$pdf->AddPage('P', 'A4');
$pdf->Ln(-10);
$h = '<table>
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


$h .= '</table>';
$pdf->writeHTML($h, true, 0, true, 0);

$html = ' 
    <p style="text-align:center"><u><h4>NOTA DINAS</h4></u>
            
';

// output the HTML content
$pdf->writeHTML($html, true, 0, true, 0);
	
$perihal = '<table>
            <tr>
                <td width="15%">Kepada</td>
                <td width="2%">:</td>
                <td width="83%">Yth. '.$nd->jabatan_pa.' Kabupaten Sumenep</td>
            </tr>
            <tr>
                <td>Dari</td>
                <td>:</td>
                <td>PPTK '.ucwords($nd->wilayah_pptk).'</td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td>:</td>
                <td>'.tglid($nd->tgl_nota_dinas).'</td>
            </tr>
            <tr>
                <td>Nomor</td>
                <td>:</td>
                <td>'.$nd->no_nota_dinas.'</td>
            </tr>
            <tr>
                <td>Sifat</td>
                <td>:</td>
                <td>Penting</td>
            </tr>
            <tr>
                <td>Perihal</td>
                <td>:</td>
                <td>Permohonan Pencairan Pelaksanaan Sub Kegiatan '.$kegiatan->nama_sub_kegiatan.'  </td>
            </tr>
</table>';

// output the HTML content
$pdf->writeHTML($perihal, true, 0, true, 0);

$total=[];
foreach($rinc as $k) {
    $total[]=$k->subtotal_origin;
}
$html = ' 
    <p style="text-align:justify; text-indent:0.3in;"> Bersama ini kami laporkan hasil pelaksanaan kegiatan bulan '.blnid($nd->tgl_nota_dinas).' pada '.$nd->wilayah_pptk.' '.$satkers->nama_satker.'  sebagai barikut : <br> Kegiatan ('.$kegiatan->kd_kegiatan.') '.$kegiatan->nama_kegiatan.', Sub Kegiatan ('.$kegiatan->kd_sub_kegiatan.') '.$kegiatan->nama_sub_kegiatan.' sebesar Rp. '.idr(array_sum($total)).' dengan rincian
    </p>
    
            
';

// output the HTML content
$pdf->writeHTML($html, true, 0, true, 0);
$pdf->SetFont('times', '', 11);
$pdf->ln(2);
$isi = '<table>
        <tr>
            <td width="5%" align="center">No</td>
            <td width="30%" align="center">Uraian </td>
            <td width="50%" align="center">Keterangan</td>
            <td width="15%" align="center">Total</td>
        </tr>';
    $no=1;
foreach ($rinc as $key ) {
    $isi .= '<tr>
                <td align="center">'.$no++.'</td>
                <td>'.$key->uraian_spj.'</td>
                <td align="right">'.$key->keterangan.'</td>
                <td align="right">'.idr($key->subtotal_origin).'</td>
            </tr>';
}
$isi .= '</table>';

$pdf->writeHTML($isi, true, 0, true, 0);
$pdf->SetFont('times', '', 12);
$se = ' 
    <p style="text-align:justify; text-indent:0.5in;"> Sehubungan hal tersebut mohon dapatnya untuk pencairan dana pada sub kegiatan dimaksud dalam rangka percepatan serapan anggaran bulan '.blnid($nd->tgl_nota_dinas).' sebagai mana anggaran kas yang telah ditetapkan</p>
    <p style="text-align:justify; text-indent:0.5in;"> Demikian untuk menjadi maklum dan selanjutnya kami mohon petunjuk lebih lanjut</p>
    
            
';

// output the HTML content
$pdf->writeHTML($se, true, 0, true, 0);
$pdf->ln(2);
$start_yy = $pdf->GetY();

if($start_yy > $nd->tinggi_tanda_tangan){
    $pdf->AddPage();  
    $pdf->Ln(10);  
}
$ttd = '

        <table >
            <tr>
                <td width="50%"  align = "left" ></td>
                <td width="50%"align = "left" >
                    <table >
                 
                    <tr>
                        <td align="left" colspan="3">'.$nd->jabatan_pptk.'</td>
                    </tr>
                
                    <tr>
                        <td align="left" colspan="3">Selaku PPTK</td>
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
                    
                        <td align="left" colspan="3"><u>'.$nd->nama_pptk.'</u></td>
                    </tr>
                    <tr>
                        
                        <td align="left" colspan="3">'.$nd->pangkat_pptk.' ('.$nd->golongan_pptk.')</td>
                    </tr>
                     <tr>
                     
                        <td align="left" colspan="3">NIP. '.$nd->nip_pptk.'</td>
                    </tr>

                    </table>

                 </td>
             
            </tr>
          
          ';
    
$ttd .=        '</table>';


// print a block of text using Write()
$pdf->writeHTML($ttd, true, false, true, false, '');
    

$pdf->AddPage();

$pdf->Ln(-10);
$h = '<table>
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


$h .= '</table>';
$pdf->writeHTML($h, true, 0, true, 0);
$pdf->SetFont('times', '', 12);
$tk = ' 
    <p style="text-align:center; ">
<b><u>SURAT PERMOHONAN PPTK</u></b>
    </p>
    <p style="text-align:justify; text-indent:0.5in;">Saudara Bendahara Pengeluaran, berdasarkan disposisi dari Pengguna Anggaran mohon untuk dibuatkan Surat Permintaan Pembayaran (SPP) Untuk :
    </p>
  

   
';

// output the HTML content
$pdf->writeHTML($tk, true, 0, true, 0);

$sppptkisi = '<table>
            <tr>
                <td width="15%">Program</td>
                <td width="1%">:</td>
                <td width="84%"> '.$sppptk->program.'</td>
            </tr>
            <tr>
                <td>Kegiatan</td>
                <td>:</td>
                <td> '.$sppptk->nama_kegiatan.'</td>
            </tr>
            <tr>
                <td>Kode rekening</td>
                <td>:</td>
                <td> '.$sppptk->kd_sub_kegiatan.'</td>
            </tr>
            <tr>
                <td>Nama rekening</td>
                <td>:</td>
                <td> '.$sppptk->nama_rekening.'</td>
            </tr>
            <tr>
                <td>Jumlah</td>
                <td>:</td>
                <td> Rp. '.idr($sppptk->total).'</td>
            </tr>
            <tr>
                <td></td>
                <td>:</td>
                <td> ('.terbilang($sppptk->total).')</td>
            </tr>
</table>';

// output the HTML content
$pdf->writeHTML($sppptkisi, true, 0, true, 0);


$sppptkisi = ' 
  
    <p style="text-align:justify; text-indent:0.5in;">Mengingat telah dilaksanakannya kegiatan diatas, bersama ini kami lampirkan dokumen-dokumen sebagai berikut : 
    </p>
    <p style="text-align:justify;">1. Bukti Pembayaran (SPJ) sesuai dengan peraturan yang berlaku dalam keadaan lengkap dan benar
    </p>
    <p style="text-align:justify;">2. Dokumen SPJ dilengkapi dengan dokumen pendukung lainnya (bukti setor pajak dll)
    </p>
    <p style="text-align:justify;">3. Apabila dikemudian hari dokumen tersebut tidak sesuai dengan peraturan yang berlaku saya bertanggungjawab atas kelengkapan dokumen tersebut
    </p>
        <p style="text-align:justify; text-indent:0.5in;">Demikian atas kerjasamanya saya sampaikan terimakasih
        </p>
  

   
';

// output the HTML content
$pdf->writeHTML($sppptkisi, true, 0, true, 0);
//Close and output PDF document

$pdf->ln(2);
$start_yy = $pdf->GetY();

if($start_yy > $nd->tinggi_tanda_tangan){
    $pdf->AddPage();  
    $pdf->Ln(10);  
}
$ttd = '

        <table >
            <tr>
                <td width="50%"  align = "left" >
                <table >
                    <tr>
                    <td colspan="3">
                   
                    </td>
                    </tr>
                    <tr>
                    <td colspan="3" align="left">Pengguna Anggaran</td>
                    </tr>
                    <tr>
                    <td colspan="3" align="left">Selaku</td>
                    </tr>
                     <tr>
                    <td colspan="3" align="left">Pejabat Penandatangan Kontrak</td>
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
                       
                        <td align="left" colspan="3"><u>'.$nd->nama_pa.'</u></td>
                    </tr>
                    <tr>
                
                        <td align="left" colspan="3">'.$nd->pangkat_pa.' ('.$nd->golongan_pa.')</td>
                    </tr>
                     <tr>
               
                        <td align="left" colspan="3">NIP. '.$nd->nip_pa.'</td>
                    </tr>
                </table>
                </td>
                <td width="50%"align = "center" >
                    <table>
                 
                    <tr>
                        
                        <td align="left" colspan="3">Sumenep, '.tglid($nd->tgl_nota_dinas).'</td>
                    </tr>
                
                    <tr>
                       
                        <td align="left" colspan="3">Pejabat Pelaksana Teknis Kegiatan</td>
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
                        
                        <td align="center" colspan="3"></td>
                    </tr>

                    <tr>
                        
                        <td align="center" colspan="3"></td>
                    </tr>
             
                    <tr>
                       
                        <td align="left" colspan="3"><u>'.$nd->nama_pptk.'</u></td>
                    </tr>
                    <tr>
                
                        <td align="left" colspan="3">'.$nd->pangkat_pptk.' ('.$nd->golongan_pptk.')</td>
                    </tr>
                     <tr>
               
                        <td align="left" colspan="3">NIP. '.$nd->nip_pptk.'</td>
                    </tr>

                    </table>

                 </td>
             
            </tr>
          
          ';
    
$ttd .=        '</table>';


// print a block of text using Write()
$pdf->writeHTML($ttd, true, false, true, false, '');

$acc = '<table border="1" width="15%">

            <tr align="center">
                    <td><br><br> ACC<br>
                        PA/KPA<br>
                    </td>
            </tr>
        </table>';
$pdf->writeHTML($acc, true, false, true, false, '');




$pdf->AddPage();

$pdf->Ln(-10);
$h = '<table>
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


$h .= '</table>';
$pdf->writeHTML($h, true, 0, true, 0);
$pdf->SetFont('times', '', 12);
$tk = ' 
    <p style="text-align:center; ">
<b><u>SURAT PERMOHONAN PPTK</u></b>
    </p>
    <p style="text-align:justify; text-indent:0.5in;">Saudara Bendahara Pengeluaran, berdasarkan disposisi dari Pengguna Anggaran mohon untuk dibuatkan Surat Permintaan Pembayaran (SPP) Untuk :
    </p>
  

   
';

// output the HTML content
$pdf->writeHTML($tk, true, 0, true, 0);

$sppptkisi = '<table>
            <tr>
                <td width="15%">Program</td>
                <td width="1%">:</td>
                <td width="84%"> '.$sppptk->program.'</td>
            </tr>
            <tr>
                <td>Kegiatan</td>
                <td>:</td>
                <td> '.$sppptk->nama_kegiatan.'</td>
            </tr>
            <tr>
                <td>Kode rekening</td>
                <td>:</td>
                <td> '.$sppptk->kd_sub_kegiatan.'</td>
            </tr>
            <tr>
                <td>Nama rekening</td>
                <td>:</td>
                <td> '.$sppptk->nama_rekening.'</td>
            </tr>
            <tr>
                <td>Jumlah</td>
                <td>:</td>
                <td> Rp. '.idr($sppptk->total).'</td>
            </tr>
            <tr>
                <td></td>
                <td>:</td>
                <td> ('.terbilang($sppptk->total).')</td>
            </tr>
</table>';

// output the HTML content
$pdf->writeHTML($sppptkisi, true, 0, true, 0);


$sppptk = ' 
  
    <p style="text-align:justify; text-indent:0.5in;">Mengingat telah dilaksanakannya kegiatan diatas, bersama ini kami lampirkan dokumen-dokumen sebagai berikut : 
    </p>
    <p style="text-align:justify;">1. Bukti Pembayaran (SPJ) sesuai dengan peraturan yang berlaku dalam keadaan lengkap dan benar
    </p>
    <p style="text-align:justify;">2. Dokumen SPJ dilengkapi dengan dokumen pendukung lainnya (bukti setor pajak dll)
    </p>
    <p style="text-align:justify;">3. Apabila dikemudian hari dokumen tersebut tidak sesuai dengan peraturan yang berlaku saya bertanggungjawab atas kelengkapan dokumen tersebut
    </p>
        <p style="text-align:justify; text-indent:0.5in;">Demikian atas kerjasamanya saya sampaikan terimakasih
        </p>
  

   
';

// output the HTML content
$pdf->writeHTML($sppptk, true, 0, true, 0);
//Close and output PDF document

$pdf->ln(2);
$start_yy = $pdf->GetY();

if($start_yy > 230){
    $pdf->AddPage();  
    $pdf->Ln(10);  
}
$ttd = '

        <table >
            <tr>
                <td width="50%"  align = "left" >
                <table >
                    <tr>
                    <td colspan="3">
                   
                    </td>
                    </tr>
                    <tr>
                    <td colspan="3" align="left">Pengguna Anggaran</td>
                    </tr>
                    <tr>
                    <td colspan="3" align="left">Selaku</td>
                    </tr>
                     <tr>
                    <td colspan="3" align="left">Pejabat Penandatangan Kontrak</td>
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
                       
                        <td align="left" colspan="3"><u>'.$nd->nama_pa.'</u></td>
                    </tr>
                    <tr>
                
                        <td align="left" colspan="3">'.$nd->pangkat_pa.' ('.$nd->golongan_pa.')</td>
                    </tr>
                     <tr>
               
                        <td align="left" colspan="3">NIP. '.$nd->nip_pa.'</td>
                    </tr>
                </table>
                </td>
                <td width="50%"align = "center" >
                    <table>
                 
                    <tr>
                        
                        <td align="left" colspan="3">Sumenep, '.tglid($nd->tgl_nota_dinas).'</td>
                    </tr>
                
                    <tr>
                       
                        <td align="left" colspan="3">Pejabat Pelaksana Teknis Kegiatan</td>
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
                        
                        <td align="center" colspan="3"></td>
                    </tr>

                    <tr>
                        
                        <td align="center" colspan="3"></td>
                    </tr>
             
                    <tr>
                       
                        <td align="left" colspan="3"><u>'.$nd->nama_pptk.'</u></td>
                    </tr>
                    <tr>
                
                        <td align="left" colspan="3">'.$nd->pangkat_pptk.' ('.$nd->golongan_pptk.')</td>
                    </tr>
                     <tr>
               
                        <td align="left" colspan="3">NIP. '.$nd->nip_pptk.'</td>
                    </tr>

                    </table>

                 </td>
             
            </tr>
          
          ';
    
$ttd .=        '</table>';


// print a block of text using Write()
$pdf->writeHTML($ttd, true, false, true, false, '');

$acc = '<table border="1" width="15%">

            <tr align="center">
                    <td><br><br> ACC<br>
                        PA/KPA<br>
                    </td>
            </tr>
        </table>';
$pdf->writeHTML($acc, true, false, true, false, '');








$pdf->AddPage();

// SURAT PERJALANAN DINAS SPD
$pdf->Ln(-10);
$h = '<table>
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


$h .= '</table>';
$pdf->writeHTML($h, true, 0, true, 0);

$pdf->SetFont('times', '', 12);
$keperluan = ' 
    <p style="text-align:center; ">
<b><u>SURAT PERMINTAAN DANA (S P D)</u></b>
    </p>
    <p style="text-align:justify; text-indent:0.5in;"> Mengingat telah dilaksanakannya kegiatan '.$kegiatan->nama_kegiatan.', Sub Kegiatan '.$kegiatan->nama_sub_kegiatan.', maka kami mengajukan permintaan dana kepada bendahara pengeluaran
    </p>
    <p>
    Sebesar Rp.'.idr(array_sum($total)).' ('.terbilang(array_sum($total)).')
    </p>
    <p> dengan rincian sebagai berikut : 
    </p>

   
';

// output the HTML content
$pdf->writeHTML($keperluan, true, 0, true, 0);
$pdf->Ln(2);
$isit = '<table>
            <tr>
            <td width="40%">Kode Rekening</td>
            <td width="40%">Nama Rekening</td>
            <td width="20%">Jumlah</td>
            </tr>
';
foreach ($spd as $d) {
    $isit .= '<tr>
            <td>'.$d->kd_sub_kegiatan.'</td>
            <td>'.$d->nama_rekening.'</td>
            <td align="right">'.$d->total.'</td>
    </tr>
    ';
}

$isit .= '</table>';
$pdf->writeHTML($isit, true, 0, true, 0);

$bwh = ' 
 
    <p style="text-align:justify; text-indent:0.5in;">Demikian atas kerjasamanya saya sampaikan terima kasih
    </p>
   
';

// output the HTML content
$pdf->writeHTML($bwh, true, 0, true, 0);

$pdf->ln(2);
$start_yy = $pdf->GetY();

if($start_yy > 230){
    $pdf->AddPage();  
    $pdf->Ln(10);  
}
$ttd = '

        <table >
            <tr>
                <td width="50%"  align = "center" >
                <table border="1">
                    <tr>
                    <td width="25%" align="center">
                    <table>
                    <tr>
                        <td width="100%" align="center">ACC
                        </td>
                    </tr>
                     <tr>
                        <td width="100%" align="center">PA / KPA
                        </td>
                    </tr>
                    </table>
                    </td>
                    </tr>
                </table>
                </td>
                <td width="50%"align = "center" >
                    <table>
                 
                    <tr>
                        
                        <td align="left" colspan="3">Sumenep, '.tglid($nd->tgl_nota_dinas).'</td>
                    </tr>
                
                    <tr>
                       
                        <td align="left" colspan="3">Pejabat Pelaksana Teknis Kegiatan</td>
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
                       
                        <td align="left" colspan="3"><u>'.$nd->nama_pptk.'</u></td>
                    </tr>
                    <tr>
                
                        <td align="left" colspan="3">'.$nd->pangkat_pptk.' ('.$nd->golongan_pptk.')</td>
                    </tr>
                     <tr>
               
                        <td align="left" colspan="3">NIP. '.$nd->nip_pptk.'</td>
                    </tr>

                    </table>

                 </td>
             
            </tr>
          
          ';
    
$ttd .=        '</table>';


// print a block of text using Write()
$pdf->writeHTML($ttd, true, false, true, false, '');










$pdf->AddPage();

// SURAT PERJALANAN DINAS SPD
$pdf->Ln(-10);
$h = '<table>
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


$h .= '</table>';
$pdf->writeHTML($h, true, 0, true, 0);

$pdf->SetFont('times', '', 12);
$keperluan = ' 
    <p style="text-align:center; ">
<b><u>SURAT PERMINTAAN DANA (S P D)</u></b>
    </p>
    <p style="text-align:justify; text-indent:0.5in;"> Mengingat telah dilaksanakannya kegiatan '.$kegiatan->nama_kegiatan.', Sub Kegiatan '.$kegiatan->nama_sub_kegiatan.', maka kami mengajukan permintaan dana kepada bendahara pengeluaran
    </p>
    <p>
    Sebesar Rp.'.idr(array_sum($total)).' ('.terbilang(array_sum($total)).')
    </p>
    <p> dengan rincian sebagai berikut : 
    </p>

   
';

// output the HTML content
$pdf->writeHTML($keperluan, true, 0, true, 0);
$pdf->Ln(2);
$isit = '<table>
            <tr>
            <td width="40%">Kode Rekening</td>
            <td width="40%">Nama Rekening</td>
            <td width="20%">Jumlah</td>
            </tr>
';
foreach ($spd as $d) {
    $isit .= '<tr>
            <td>'.$d->kd_sub_kegiatan.'</td>
            <td>'.$d->nama_rekening.'</td>
            <td align="right">'.$d->total.'</td>
    </tr>
    ';
}

$isit .= '</table>';
$pdf->writeHTML($isit, true, 0, true, 0);

$bwh = ' 
 
    <p style="text-align:justify; text-indent:0.5in;">Demikian atas kerjasamanya saya sampaikan terima kasih
    </p>
   
';

// output the HTML content
$pdf->writeHTML($bwh, true, 0, true, 0);

$pdf->ln(2);
$start_yy = $pdf->GetY();

if($start_yy > 230){
    $pdf->AddPage();  
    $pdf->Ln(10);  
}
$ttd = '

        <table >
            <tr>
                <td width="50%"  align = "center" >
                <table border="1">
                    <tr>
                    <td width="25%" align="center">
                    <table>
                    <tr>
                        <td width="100%" align="center">ACC
                        </td>
                    </tr>
                     <tr>
                        <td width="100%" align="center">PA / KPA
                        </td>
                    </tr>
                    </table>
                    </td>
                    </tr>
                </table>
                </td>
                <td width="50%"align = "center" >
                    <table>
                 
                    <tr>
                        
                        <td align="left" colspan="3">Sumenep, '.tglid($nd->tgl_nota_dinas).'</td>
                    </tr>
                
                    <tr>
                       
                        <td align="left" colspan="3">Pejabat Pelaksana Teknis Kegiatan</td>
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
                       
                        <td align="left" colspan="3"><u>'.$nd->nama_pptk.'</u></td>
                    </tr>
                    <tr>
                
                        <td align="left" colspan="3">'.$nd->pangkat_pptk.' ('.$nd->golongan_pptk.')</td>
                    </tr>
                     <tr>
               
                        <td align="left" colspan="3">NIP. '.$nd->nip_pptk.'</td>
                    </tr>

                    </table>

                 </td>
             
            </tr>
          
          ';
    
$ttd .=        '</table>';


// print a block of text using Write()
$pdf->writeHTML($ttd, true, false, true, false, '');
    

$pdf->Output('Nota_Dinas_'.date('y_m_d_h_i_s').'.pdf', 'I');

//============================================================+
// END OF FILE
//============================================================+
}
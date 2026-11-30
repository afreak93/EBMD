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

//<span style="font-family:zapfdingbats;">3</span>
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
$pdf->SetFont('times', '', 12);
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

$total=[];
foreach($rinc as $k) {
    $total[]=$k->subtotal_origin;
}

$html = ' 
    <p style="text-align:center"><u><h4>VERIFIKASI KELENGKAPAN DAN KEBENARAN DOKUMEN SPJ</h4></u>
            
';

// output the HTML content
$pdf->writeHTML($html, true, 0, true, 0);

$pdf->SetFont('times', '', $nd->ukuran_font);
$hd = '<table>
        <tr>
            <td width="15%">Kegiatan</td>
            <td width="1%">:</td>
            <td width="79%">'.$kegiatan->nama_kegiatan.'</td>
        </tr>
        <tr>
            <td width="15%">Sub Kegiatan</td>
            <td width="1%">:</td>
            <td width="79%">'.$kegiatan->nama_sub_kegiatan.' <br> Sebasar Rp. '.idr(array_sum($total)).'</td>
        </tr>
        <tr>
            <td width="15%"></td>
            <td width="1%"></td>
            <td width="79%">Dengan rinican sebagai berikut :</td>
        </tr>
        </table>
';

// output the HTML content
$pdf->writeHTML($hd, true, 0, true, 0);
$pdf->SetFont('times', '', $nd->ukuran_font);

$isi = '<table border="1" cellspacing="0" cellpadding="2">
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

$isi2 = '<table border="1" cellspacing="0" >
        <tr>
           <td><table border="1" cellspacing="0" cellpadding="">
                    <tr>
                        <td width="5%" align="center">NO.</td>
                        <td width="85%" align="center">URAIAN</td>
                        <td width="10%" align="center">BERKAS</td>
                    </tr>
                    <tr>
                        <td width="5%" align="center">1</td>
                        <td width="85%" align="left"> Nota Dinas</td>
                        <td width="10%" align="center"><span style="font-family:zapfdingbats;">3</span></td>
                    </tr>
                    <tr>
                        <td width="5%" align="center">2</td>
                        <td width="85%" align="left"> Kuitansi</td>
                        <td width="10%" align="center"><span style="font-family:zapfdingbats;">3</span></td>
                    </tr>
                    <tr>
                        <td width="5%" align="center">3</td>
                        <td width="85%" align="left"> Nota Permintaan Barang</td>
                        <td width="10%" align="center"> </td>
                    </tr>
                     <tr>
                        <td width="5%" align="center">4</td>
                        <td width="85%" align="left"> Surat Permintaan Barang</td>
                        <td width="10%" align="center"> </td>
                    </tr>
                     <tr>
                        <td width="5%" align="center">5</td>
                        <td width="85%" align="left"> Berita Acara Penerimaan Barang</td>
                        <td width="10%" align="center"> </td>
                    </tr>
                    <tr>
                        <td width="5%" align="center">6</td>
                        <td width="85%" align="left"> Berita Acara Penyerahan / Penerimaan Barang</td>
                        <td width="10%" align="center"> </td>
                    </tr>
                     <tr>
                        <td width="5%" align="center">7</td>
                        <td width="85%" align="left"> Surat Perintah Tugas</td>
                        <td width="10%" align="center"> </td>
                    </tr>
                     <tr>
                        <td width="5%" align="center">8</td>
                        <td width="85%" align="left"> Surat Perjalanan Dinas (SPD)</td>
                        <td width="10%" align="center"> </td>
                    </tr>
                    <tr>
                        <td width="5%" align="center">9</td>
                        <td width="85%" align="left"> Rincian Rencana Biaya Perjalanan Dinas</td>
                        <td width="10%" align="center"> </td>
                    </tr>
                    <tr>
                        <td width="5%" align="center">10</td>
                        <td width="85%" align="left"> Laporan Perjalanan Dinas</td>
                        <td width="10%" align="center"> </td>
                    </tr>
                     <tr>
                        <td width="5%" align="center">11</td>
                        <td width="85%" align="left"> Bukti Pembayaran Pajak Daerah</td>
                        <td width="10%" align="center"></td>
                    </tr>
                    <tr>
                        <td width="5%" align="center">12</td>
                        <td width="85%" align="left"> Bukti Pemotongan PPN, PPh22, PPh23, dll</td>
                        <td width="10%" align="center"> </td>
                    </tr>
                    <tr>
                        <td width="5%" align="center">13</td>
                        <td width="85%" align="left"> Dokumentasi</td>
                        <td width="10%" align="center"> </td>
                    </tr>
                     <tr>
                        <td width="5%" align="center">14</td>
                        <td width="85%" align="left"> Nota Pencairan Dana (NPD)</td>
                        <td width="10%" align="center"> </td>
                    </tr>
                    
                </table>
                <table>
                <tr> 
                    <td width="5%"></td>
                    <td width="85%"></td>
                    <td width="10%"></td>
                </tr>
                <tr> 
                    <td width="5%"></td>
                    <td width="85%">';
    $isi2 .= '
                    <table>
                    <tr>
                        <td colspan="3">PENELITI KELENGKAPAN DAN KEBENARAN DOKUMEN SPJ</td>
                    </tr>
                    <tr>
                        <td width="20%">Tanggal</td>
                        <td width="2%">:</td>
                        <td width="79%">'.tglid($nd->tgl_persetujuan).'</td>
                    </tr>
                    <tr>
                        <td>Nama</td>
                        <td>:</td>
                        <td>'.$nd->nama_ppk.'</td>
                    </tr>
                    <tr>
                        <td>NIP</td>
                        <td>:</td>
                        <td>'.$nd->nip_ppk.'</td>
                    </tr>
                    <tr>
                        <td>Tanda Tangan</td>
                        <td>:</td>
                        <td ></td>
                    </tr>
                    <tr>
                        <td></td>
                        <td></td>
                        <td ></td>
                    </tr>
                    <tr>
                        <td></td>
                        <td></td>
                        <td ></td>
                    </tr>
                    </table>
                    ';
    $isi2 .= '    
                    </td>
                    <td width="10%"></td>
                </tr>
                 <tr> 
                    <td width="5%"></td>
                    <td width="85%"></td>
                    <td width="10%"></td>
                </tr>
                 <tr> 
                    <td width="5%"></td>
                    <td width="60%">
                        <table border="1">
                    <tr>
                        <td colspan="2" align="center" width="80%">KETERANGAN</td>
                    </tr>
                    </table>
                    <table border="1">
                    <tr>
                        <td width="40%" align="center">LENGKAP</td>
                        <td width="40%" align="center">TIDAK LENGKAP </td>
                    </tr>
                     <tr>
                        <td width="40%" align="center"><br><br> 1 Laporan SPJ <br><br></td>
                        <td width="40%" align="center"><br><br> - <br><br></td>
                    </tr>
                    </table>  
                    </td>
                    <td width="10%"></td>
                </tr>
                <tr> 
                    <td width="5%"></td>
                    <td width="85%"></td>
                    <td width="10%"></td>
                </tr>
                <tr> 
                    <td width="5%"></td>
                    <td width="85%"></td>
                    <td width="10%"></td>
                </tr>
                <tr> 
                    <td width="5%"></td>
                    <td width="85%"></td>
                    <td width="10%"></td>
                </tr>
                </table>
           </td>
        </tr>
        </table>';

$pdf->writeHTML($isi2, true, 0, true, 0);

$pdf->AddPage('P', 'A4');
// set font
$pdf->SetFont('times', '', 12);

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
                <td width="83%">Yth. Bapak '.$nd->jabatan_pa.'</td>
            </tr>
            <tr>
                <td>Dari</td>
                <td>:</td>
                <td>'.ucwords($nd->wilayah_pptk).'</td>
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


$html = ' 
    <p style="text-align:justify; text-indent:0.5in;"> Bersama ini kami laporkan hasil pelaksanaan kegiatan bulan '.blnid($nd->tgl_nota_dinas).' pada '.$nd->wilayah_pptk.' '.$satkers->nama_satker.'  sebagai barikut :</p>
    <p>Kegiatan ('.$kegiatan->kd_kegiatan.') '.$kegiatan->nama_kegiatan.', Sub Kegiatan ('.$kegiatan->kd_sub_kegiatan.') '.$kegiatan->nama_sub_kegiatan.' sebesar Rp. '.idr(array_sum($total)).' dengan rincian </p>
            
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
    

$pdf->Output('Verval_Nota_Dinas_'.date('y_m_d_h_i_s').'.pdf', 'I');

//============================================================+
// END OF FILE
//============================================================+
}
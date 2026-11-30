<?php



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
// global $satker;
// $satker = $satkers; 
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
$pdf->SetFont('times', '', 10.5);


// add a page
$pdf->AddPage('P', 'A4');
$pdf->Ln(-10);
// $h = '<table>
//         <tr> 
//              <td align="center" width="10%" rowspan="4"><img src="assets/global/img/sumenep.jpg" width="90" height="90"/></td>
//              <td align="center" width="80%">PEMERINTAH KABUPATEN SUMENEP</td>
//              <td align="center" width="10%"></td>
//         </tr>
//         <tr> 
             
//              <td align="center" width="80%">'.strtoupper($satkers->nama_satker).'</td>
//              <td align="center" width="10%"></td>
//         </tr>
//          <tr> 
          
//              <td align="center" width="80%">'.$satker->alamat.' Telp. '.$satker->telepon.' Fax. '.$satker->fax.'</td>
//              <td align="center" width="10%"></td>
//         </tr>
//         <tr> 
           
//              <td align="center" width="80%"> url '.$satker->url.' E-mail : '.$satker->email.'</td>
//              <td align="center" width="10%"></td>
//         </tr>
//        ';


// $h .= '</table>';
// $pdf->writeHTML($h, true, 0, true, 0);

$html = ' 
    <p style="text-align:center"><h4>PAKTA INTEGRITAS PEMANFAATAN BMD<br/>
PEMERINTAH KABUPATEN SUMENEP
</h4></p>

<p style="text-align:justify; text-indent:0.5in;">yang bertanda tangan di bawah ini :
</p>
            
';

// output the HTML content
$pdf->writeHTML($html, true, 0, true, 0);

$pemegang = '<table>
            <tr>
                <td width="25%">Nama</td>
                <td width="1%">:</td>
                <td width="74%"> '.$pgb->nama_pegawai.'</td>
            </tr>
            <tr>
                <td>NIP</td>
                <td>:</td>
                <td> '.$pgb->nip.'</td>
            </tr>
            <tr>
                <td>Pangkat/Gol. Ruang</td>
                <td>:</td>
                <td> '.$pgb->pangkat.' / ('.$pgb->gol_ruang.')</td>
            </tr>
            <tr>
                <td>Jabatan/</td>
                <td>:</td>
                <td> '.$pgb->jabatan.'</td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td> '.$pgb->alamat.'</td>
            </tr>
            <tr>
                <td>Organisasi Unit Kerja</td>
                <td>:</td>
                <td> '.$this->masterLokasiModel->get($obj->kode_lokasi)->{$this->masterLokasiModel->label}.'</td>
            </tr>
            
</table>';

// output the HTML content
$pdf->writeHTML($pemegang, true, 0, true, 0);


$isi = ' 
  
    <p style="text-align:justify; text-indent:0.5in;"> Berkenaan dengan pemberian fasilitas Barang Milik Daerah Pemerintah Kabupaten Sumenep kepada saya sebagaimana tersebut dalam lampiran keputusan  :
    </p>

   
';

// output the HTML content
$pdf->writeHTML($isi, true, 0, true, 0);


$kendaraanisi = '<table>
            <tr>
                <td width="25%">Nomor Polisi</td>
                <td width="1%">:</td>
                <td width="74%"> '.$obj->nomor_polisi.'</td>
            </tr>
            <tr>
                <td>Jenis/Merk</td>
                <td>:</td>
                <td>'.$obj->nama_alat_angkutan.' / '.$obj->merk.'</td>
            </tr>
            <tr>
                <td>Tahun Pembuatan</td>
                <td>:</td>
                <td> '.$obj->tahun_pembuatan.'</td>
            </tr>
            <tr>
                <td>Nomor Rangka/</td>
                <td>:</td>
                <td> '.$obj->nomor_rangka.'</td>
            </tr>
            <tr>
                <td>Nomor Mesin</td>
                <td>:</td>
                <td> '.$obj->nomor_mesin.'</td>
            </tr>
            <tr>
                <td>Nomor BPKP</td>
                <td>:</td>
                <td> '.$obj->nomor_bpkb.'</td>
            </tr>
            
</table>';

// output the HTML content
$pdf->writeHTML($kendaraanisi, true, 0, true, 0);


$isi = ' 
  
    <p style="text-align:justify; text-indent:0.5in;"> Dengan ini menyatakan :
    </p>
    <p style="text-align:justify;">1. Saya akan menggunakan sepenuhnya fasilitas Barang Milik Daerah tersebut untuk kelancaran pelaksanaan tugas dan fungsi ('.$this->masterLokasiModel->get($obj->kode_lokasi)->{$this->masterLokasiModel->label}.'). 
    </p>
    <p style="text-align:justify;">2. Saya akan menjaga dan merawat fasilitas Barang Milik Daerah tersebut, senantiasa dalam keadaan siap digunakan untuk pelaksanaan tugas kedinasan. 
    </p>
    <p style="text-align:justify;">3. Saya Tidak akan menggadaikan dan/atau menjual, menghilangkan dan/atau merubah sebagian atau seluruhnya, serta memindahtangankan tanpa persetujuan pejabat pemberi fasilitas selaku Pengguna Barang Milik Daerah melalui mekanisme penghapusan.
    </p>
    <p style="text-align:justify;">4. Saya akan mengembalikan fasilitas Barang Milik Daerah tersebut, apabila sudah tidak dipergunakan lagi untuk kedinasan kepada pejabat pemberi fasilitas Barang Milik Daerah yang dituangkan dalam berita acara. 
    </p>
    <p style="text-align:justify;">5. Apabila saya melanggar dari hal-hal yang dinyatakan dalam Pakta Integritas ini, bersedia menerima sanksi moral, sanksi administrasi, serta dituntut ganti rugi dan pidana sesuai Ketentuan dan  Peraturan Perundang-Undangan yang berlaku. 
    </p>
    <p style="text-align:justify; text-indent:0.5in;">Demikian Pakta Integritas ini kami sampaikan dengan sebenar-benarnya, dengan penuh kesadaran tanpa ada paksaaan maupun tekanan dari Pihak manapun. 
        </p>
  

   
';

// output the HTML content
$pdf->writeHTML($isi, true, 0, true, 0);



$pdf->ln(2);
$start_yy = $pdf->GetY();

if($start_yy > 350){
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
                        <td align="left" colspan="3">Sumenep, '.tglid($hariini).'</td>
                    </tr>
                
                    <tr>
                        <td align="left" colspan="3">Yang Membuat Pernyataan dan Pemberi Kuasa</td>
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
                    
                        <td align="left" colspan="3"><u>'.$pgb->nama_pegawai.'</u></td>
                    </tr>
                    <tr>
                        
                        <td align="left" colspan="3">'.$pgb->pangkat.' ('.$pgb->gol_ruang.')</td>
                    </tr>
                     <tr>
                     
                        <td align="left" colspan="3">NIP. '.$pgb->nip.'</td>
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

$html = ' 
    

<p style="text-align:justify; text-indent:0.5in;">Foto STNK Depan dan Belakang
</p>
            
';

// output the HTML content
$pdf->writeHTML($html, true, 0, true, 0);

$gbr = 'data_alat_angkutan_gambar_barang/'.$obj->gambar_stnk_img;

$htmltable = ' 
    <table border="1" cellpadding="2" cellspacing="2" >
    <tr>
        <td ><img class="btn no-space" style="width: 700px; height: 700px;" src="'.load_image($gbr).'" alt="Image"></td>
    </tr></table>
            
';

// output the HTML content
$pdf->writeHTML($htmltable, true, 0, true, 0);
$pdf->AddPage();  
$pdf->Ln(10); 

$html = ' 
    

<p style="text-align:justify; text-indent:0.5in;">Foto Barang dan KTP Pemegang
</p>
            
';

// output the HTML content
$pdf->writeHTML($html, true, 0, true, 0);

$gbrbrg = 'data_alat_angkutan_gambar_barang/'.$obj->gambar_barang_img;
$gbrktp = 'pegawai/'.$pgb->img_ktp;

$htmltable = ' 
    <table border="1" cellpadding="2" cellspacing="2" >
    <tr>
        <td align="center" ><img class="btn no-space" style="width: 400px; height: 400px;" src="'.load_image($gbrbrg).'" alt="Image"></td>
    </tr>
    <tr>
        <td align="center" > ><img class="btn no-space" style="width: 400px; height: 400px;" src="'.load_image($gbrktp).'" alt="Image"></td>
    </tr>
    </table>
            
';

// output the HTML content
$pdf->writeHTML($htmltable, true, 0, true, 0);

	    

$pdf->Output('Nota_Dinas_'.date('y_m_d_h_i_s').'.pdf', 'I');

//============================================================+
// END OF FILE
//============================================================+

<?php
if(!empty($satker)) {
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
class MYPDF extends TCPDF {



    public function Header() {
       
        $tahun =date('Y');
        $logo_bank_jatim = "<img src=\"assets/logo/logo-bank-jatim-merah.jpg\" width=\"110\" height=\"50\"/>";
        $logo_sumenep = "<img src=\"assets/global/img/sumenep.jpg\" width=\"70\" height=\"70\"/>";
        $this->SetFont('times', 'b', 14);
        $isi_header="<table align=\"center\" >
                    <tr>
                        <td align=\"left\" rowspan=\"4\" width=\"20%\"> ".$logo_sumenep."</td>
                        <td align=\"center\" width=\"60%\">PEMERINTAH KABUPATEN SUMENEP</td>
                        <td align=\"right\" rowspan=\"4\" width=\"20%\">".$logo_bank_jatim."</td>
                    </tr>
                     <tr>
                        <td align=\"center\">SEKRETARIAT DAERAH</td>
                    </tr>
                   
                     <tr>
                        <td align=\"center\">Jl. Dr. Cipto Nomor 33 (0328) 664977-662610 Fax. 662210</td>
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
$pdf->SetFont('times', 'B', 12);

// add a page
$pdf->AddPage('L', 'F4');

foreach($satker as $data) {
	


$pdf->SetFont('times', 'B', 12);
$satker = '</br></br>
        <table cellpadding="2" cellspacing="2"  >
      
                <tr><td colspan="2"></td></tr>
                <tr>
                    <td align ="left" width="120">SATKER</td>
                    <td align ="left">: SEKRETARIAT DAERAH</td>
                </tr>
                 <tr>
                    <td align ="left" width="120">KODE LOKASI</td>
                    <td align ="left">: '.$data->kode_lokasi.' '.$data->nama_lokasi.'</td>
                </tr>
        ';    

$satker .=        '</table>';
// print a block of text using Write()
$pdf->writeHTML($satker, true, false, true, false, '');

$pdf->SetFont('times','', 9);
$isi =' <table border="1" cellpadding="2" cellspacing="2" >
      
                <tr>
                    <td align ="center" rowspan="3" width="30"> No</td>
                    <td align ="center" rowspan="3">Nama/Jenis Barang</td>
                    <td align ="center" rowspan="3">Merk/Type</td>
                    <td align ="center" rowspan="3">Tahun Perolehan</td>
                    <td align ="center" rowspan="3">No Reg</td>
                    <td align ="center" rowspan="3">Pengguna</td>
                    <td align ="center" colspan="8" width="484" >Hasil Inventarisasi</td>
                    <td align ="center" rowspan="2" colspan="2" width="121" >Total</td>
                    <td align ="center" rowspan="3">Kode Aset</td>
                    <td align ="center" rowspan="3">Keterangan</td>
                </tr>
                <tr>
                    <td align ="center" colspan="2" width="121">Baik</td>
                    <td align ="center" colspan="2" width="121">Rusak Ringan</td>
                    <td align ="center" colspan="2" width="121">Rusak Berat</td>
                    <td align ="center" colspan="2" width="121">Tidak Dapat Ditelusuri</td>
                </tr>
                <tr>
                    <td align ="center" width="30">Jml Brg</td>
                    <td align ="center" width="91">Jml Harga</td>
                    <td align ="center" width="30">Jml Brg</td>
                    <td align ="center" width="91">Jml Harga</td>
                    <td align ="center" width="30">Jml Brg</td>
                    <td align ="center" width="91">Jml Harga</td>
                    <td align ="center" width="30">Jml Brg</td>
                    <td align ="center" width="91">Jml Harga</td>
                    <td align ="center" width="30">Jml Brg</td>
                    <td align ="center" width="91">Jml Harga</td>
                </tr>';
foreach ($aset as $a) {
	if($data->kode_lokasi == $a->kode_lokasi) {
        $isi .= '
                <tr>
        			<td bgcolor="#EAFAF1" colspan="6">'.$a->nama_data.'</td>
                    <td bgcolor="#EAFAF1" align="center" >'.$a->baik_jumlah.'</td>
                    <td bgcolor="#EAFAF1" align="right">'.idr($a->baik_nilai).'</td>
                    <td bgcolor="#EAFAF1" align="center">'.$a->rusak_ringan_jumlah.'</td>
                    <td bgcolor="#EAFAF1" align="right">'.idr($a->rusak_ringan_nilai).'</td>
                    <td bgcolor="#EAFAF1" align="center">'.$a->rusak_berat_jumlah.'</td>
                    <td bgcolor="#EAFAF1" align="right">'.idr($a->rusak_berat_nilai).'</td>
                    <td bgcolor="#EAFAF1" align="center">'.$a->tidak_dapat_ditelusuri_jumlah.'</td>
                    <td bgcolor="#EAFAF1" align="right">'.idr($a->tidak_dapat_ditelusuri_nilai).'</td>
                    <td bgcolor="#EAFAF1" align="center">'.$a->tot_jumlah.'</td>
                    <td bgcolor="#EAFAF1" align="right">'.idr($a->tot_nilai).'</td>
                    <td bgcolor="#EAFAF1" colspan="2"></td>
        		</tr>';   
        $nbr=1; foreach ($data_aset as $d) { 
    	           if($nbr % 2 == 0){
                        $bgcolor='#F4F6F6';
                    }else{
                        $bgcolor='';
                    }
                	if(($data->kode_lokasi == $d->kode_lokasi) && ($a->kode_data==$d->kode_data)){

                    $tot_baik_jumlah[]=$d->baik_jumlah;
                    $tot_baik_nilai[]=$d->baik_nilai;
                    $tot_rusak_ringan_jumlah[]=$d->rusak_ringan_jumlah;
                    $tot_rusak_ringan_nilai[]=$d->rusak_ringan_nilai;
                    $tot_rusak_berat_jumlah[]=$d->rusak_berat_jumlah;
                    $tot_rusak_berat_nilai[]=$d->rusak_berat_nilai;
                    $tot_tidak_dapat_ditelusuri_jumlah[]=$d->tidak_dapat_ditelusuri_jumlah;
                    $tot_tidak_dapat_ditelusuri_nilai[]=$d->tidak_dapat_ditelusuri_nilai;
                    $tot_tot_jumlah[]=$d->tot_jumlah;
                    $tot_tot_nilai[]=$d->tot_nilai;

                	$isi .= '
                			<tr bgcolor="'.$bgcolor.'">
                					<td>'.$nbr++.'</td>
                                    <td>'.$d->nama_alat_besar.'</td>
                                    <td>'.$d->merk.'/'.$d->tipe.'</td>
                                    <td align="center">'.$d->tahun_perolehan.'</td>
                                    <td align="center">'.$d->no_register.'</td>
                                    <td align="center">'.$d->penanggung_jawab.'</td>
                                    <td align="center">'.$d->baik_jumlah.'</td>
                                    <td align="right">'.idr($d->baik_nilai).'</td>
                                    <td align="center">'.$d->rusak_ringan_jumlah.'</td>
                                    <td align="right">'.idr($d->rusak_ringan_nilai).'</td>
                                    <td align="center">'.$d->rusak_berat_jumlah.'</td>
                                    <td align="right">'.idr($d->rusak_berat_nilai).'</td>
                                    <td align="center">'.$d->tidak_dapat_ditelusuri_jumlah.'</td>
                                    <td align="right">'.idr($d->tidak_dapat_ditelusuri_nilai).'</td>
                                    <td align="center">'.$d->tot_jumlah.'</td>
                                    <td align="right">'.idr($d->tot_nilai).'</td>
                                    <td align="center">'.$d->kode_alat_bantu.'</td>
                                    <td align="center">'.$d->keterangan.'</td>
                			</tr>';
                	}
                } 
        }

}
    
$isi .=        '</table>';
// print a block of text using Write()
$pdf->writeHTML($isi, true, false, true, false, '');

}
$pdf->Ln(-4.5);
$isiTotal = '<table border="1" cellpadding="2" cellspacing="2" >
    <tr>
        <td colspan="6" align="right" width="315"><b>Total</b></td>
        <td  align="center" width="30"><b>'. array_sum($tot_baik_jumlah).'  </b></td>
        <td  align="right" width="91"><b>'. idr(array_sum($tot_baik_nilai)) .' </b></td>
        <td  align="center" width="30"><b>'. array_sum($tot_rusak_ringan_jumlah) .' </b></td>
        <td  align="right" width="91"><b>'. idr(array_sum($tot_rusak_ringan_nilai)) .' </b></td>
        <td  align="center" width="30"><b>'. array_sum($tot_rusak_berat_jumlah) .' </b></td>
        <td  align="right" width="91"><b>'. idr(array_sum($tot_rusak_berat_nilai)) .' </b></td>
        <td  align="center" width="30"><b>'. array_sum($tot_tidak_dapat_ditelusuri_jumlah) .' </b></td>
        <td  align="right" width="91"><b>'. idr(array_sum($tot_tidak_dapat_ditelusuri_nilai)) .'</b></td>
        <td  align="center" width="30"><b>'. array_sum($tot_tot_jumlah) .'</b></td>
        <td  align="right" width="91"><b>'. idr(array_sum($tot_tot_nilai)) .'</b></td>
        <td colspan="2"></td>
    </tr></table>';
$pdf->writeHTML($isiTotal, true, false, true, false, '');

$start_yy = $pdf->GetY();
if($start_yy > 140){
    $pdf->AddPage();    
}

$pdf->SetFont('times', '', 12);
    $ttd = '<table cellpadding="2" cellspacing="2" >
        <tr>
            <td></td>
            <td>Sumenep, '.$tgl_ttd.' </td>
    </tr> </table>';

    $pdf->writeHTML($ttd, true, false, true, false, 'C');

$pdf->Ln();

$tims = '<table  cellpadding="2" cellspacing="2" >';

$timno=1;
$timnumber=1;

foreach ($tim as $t) {

$tims .= '<tr>
                <td width="30">'.$timnumber++.'.</td>
                <td align="left" width="300"><u>'.$t->nama_pegawai.'</u><br/>'.$t->nip.'</td>
                <td align="left">'.$timno++.'.</td>
        </tr>';
    }
$tims .= '</table>';

    $ttd2 = '<table  cellpadding="2" cellspacing="2" >
        <tr>
            <td align="center">
            Mengetahui, <br/>
            '.$jabatan.'<br/><br/><br/><br/><br/><br/>
            <u>'.$nama_pejabat.'</u><br/>
            NIP '.$nip_pejabat.'
            </td>
            <td align="center">TIM INVENTARISASI DATA ASET TETAP<br/>
             '.$tims.'
            </td>
    </tr> </table>';

    $pdf->writeHTML($ttd2, true, false, true, false, '');





// ---------------------------------------------------------

//Close and output PDF document
$pdf->Output('Laporan_Kab_'.date('y_m_d_h_i_s'), 'I');

//============================================================+
// END OF FILE
//============================================================+
}
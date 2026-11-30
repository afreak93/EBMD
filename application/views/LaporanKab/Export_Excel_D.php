<?php 
	header("Content-type: application/octet-stream");
	header("Content-Disposition: attachment; filename=Laporan_kib_D_".date('Y-m-d-h-i-s').".xls");
	header("Pragma: no-cache");
	header("Expires: 0");
?>

<style>
	.num {
  mso-number-format:General;
}
.text{
  mso-number-format:"\@";/*force text*/
}

#isi-table {
  font-family: Arial, Helvetica, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

#isi-table td, #isi-table th {
  border: 1px solid #ddd;
  padding: 8px;
}

#isi-table tr:nth-child(even){background-color: #f2f2f2;}

#isi-table tr:hover {background-color: #ddd;}
	
</style>

<table style='font-family:"Courier New", Courier, monospace; font-size:110%'>
	
	<tbody>
		<tr>
            <td align ="center" colspan="25"><b>KARTU INVENTARIS BARANG (KIB)</b></td>
            
     	</tr>
     	<tr>
     		<td align ="center" colspan="25"><b>D  JALAN , IRIGASI DAN JARINGAN </b> </td>
     	</tr>
     	<tr></tr>
	</tbody>
</table>




	<?php $i=1; foreach($satker as $data) { ?>

        <table cellpadding="2" cellspacing="2" style='font-family:"Courier New", Courier, monospace; font-size:90%'>
            <tbody>
                <tr></tr>
                <tr>
                    <td align ="left" colspan="2">SATKER</td>
                    <td align ="left" colspan="6">: SEKRETARIAT DAERAH</td>
                </tr>
            </tbody>
        </table>
		<table cellpadding="2" cellspacing="2" style='font-family:"Courier New", Courier, monospace; font-size:100%'>
        	<tbody>
             	<tr>
                    <td align ="left" colspan="2">KODE LOKASI</td>
                    <td align ="left" colspan="6">: <?= $data->kode_lokasi ?> <?= $data->nama_lokasi ?></td>
             	</tr>
             	<tr>

             	</tr>
            </tbody>
        </table>

<table border="1" width="100%" cellpadding="2" cellspacing="2" style='font-family:"Courier New", Courier, monospace; font-size:90%'>
<tbody>
         <tr>
            <td align ="center" style="vertical-align:middle"  rowspan="3" width="30">No</td>
            <td align ="center" style="vertical-align:middle"  rowspan="3">Nama/Jenis Barang</td>
            <td align ="center" style="vertical-align:middle"  rowspan="2" colspan="4">Jalan, Jembatan, Irigasi dan Jaringan</td>
            <td align ="center" style="vertical-align:middle"  rowspan="3">Tahun Perolehan</td>
            <td align ="center" style="vertical-align:middle"  colspan="8">Hasil Inventarisasi</td>
            <td align ="center" style="vertical-align:middle"  rowspan="2" colspan="2">Total</td>
            <td align ="center" style="vertical-align:middle"  rowspan="3">Kode Aset</td>
            <td align ="center" style="vertical-align:middle"  rowspan="3">Keterangan</td>
        </tr>
        <tr>
            <td align ="center" style="vertical-align:middle"  colspan="2">Baik</td>
            <td align ="center" style="vertical-align:middle"  colspan="2">Rusak Ringan</td>
            <td align ="center" style="vertical-align:middle"  colspan="2">Rusak Berat</td>
            <td align ="center" style="vertical-align:middle"  colspan="2">Tidak Dapat Ditelusuri</td>
        </tr>
        <tr>
            <td align ="center" style="vertical-align:middle"  >Panjang</td>
            <td align ="center" style="vertical-align:middle"  >Lebar</td>
            <td align ="center" style="vertical-align:middle"  >Luas m<sup>2</sup></td>
            <td align ="center" style="vertical-align:middle"  >Alamat</td>
            <td align ="center" style="vertical-align:middle" width="30" >Jml Brg</td>
            <td align ="center" style="vertical-align:middle" width="77.8" >Jml Harga</td>
            <td align ="center" style="vertical-align:middle" width="30" >Jml Brg</td>
            <td align ="center" style="vertical-align:middle" width="77.8" >Jml Harga</td>
            <td align ="center" style="vertical-align:middle" width="30" >Jml Brg</td>
            <td align ="center" style="vertical-align:middle" width="77.8" >Jml Harga</td>
            <td align ="center" style="vertical-align:middle" width="30" >Jml Brg</td>
            <td align ="center" style="vertical-align:middle" width="77.8" >Jml Harga</td>
            <td align ="center" style="vertical-align:middle" width="30" >Jml Brg</td>
            <td align ="center" style="vertical-align:middle" width="77.8" >Jml Harga</td>
        </tr>
     
</tbody>
</table cellpadding="2" cellspacing="2">
     <?php foreach ($aset as $a) { ?>
     	<?php if($data->kode_lokasi == $a->kode_lokasi) { 
                $nilai_total[]=$a->nilai;
        ?>
<table border="1" width="100%" cellpadding="2" cellspacing="2" style='font-family:"Courier New", Courier, monospace; font-size:90%'>
    <tbody>
		<tr>
			<td bgcolor="#EAFAF1" colspan="19"><?= $a->nama_data ?></td>
		</tr>
    </tbody>
</table>
     		<?php $nbr=1; foreach ($data_aset as $d) { 
                    if($nbr % 2 == 0){
                        $bgcolor='#F4F6F6';
                    }else{
                        $bgcolor='';
                    }

                ?>
     			<?php if(($data->kode_lokasi == $d->kode_lokasi) && ($a->kode_data==$d->kode_data)){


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

                ?>
<table border="1" width="100%" cellpadding="2" cellspacing="2" style='font-family:"Courier New", Courier, monospace; font-size:75%'>
    <tbody>
     		<tr bgcolor="<?= $bgcolor ?>">
                <td><?= $nbr++ ?></td>
                <td><?= $d->nama_jalan ?>/<?= $d->nama_shb_sub_sub_rincian_objek ?></td>
                <td><?= $d->panjang_ruas ?></td>
                <td></td>
                <td></td>
                <td><?= $d->letak ?></td>
                <td align="center"><?= $d->tahun_perolehan ?></td>
                <td align="center"><?= $d->baik_jumlah ?></td>
                <td align="right"><?= idr($d->baik_nilai) ?></td>
                <td align="center"><?= $d->rusak_ringan_jumlah ?></td>
                <td align="right"><?= idr($d->rusak_ringan_nilai) ?></td>
                <td align="center"><?= $d->rusak_berat_jumlah ?></td>
                <td align="right"><?= idr($d->rusak_berat_nilai) ?></td>
                <td align="center"><?= $d->tidak_dapat_ditelusuri_jumlah ?></td>
                <td align="right"><?= idr($d->tidak_dapat_ditelusuri_nilai) ?></td>
                <td align="center"><?= $d->tot_jumlah ?></td>
                <td align="right"><?= idr($d->tot_nilai) ?></td>
                <td align="center"><?= $d->kode_alat_bantu ?></td>
                <td align="center"><?= $d->keterangan ?></td>
        </tr>
     			<?php }?>
     		<?php } ?>

     	<?php } ?>
     <?php } ?>
     </tbody>

</table>

	<?php $i++; } ?>

<table border="1" width="100%" cellpadding="2" cellspacing="2" style='font-family:"Courier New", Courier, monospace; font-size:100%'>
    <tr>
        <td colspan="7" align="right"><b>Total</b></td>
        <td  align="right"><b> <?=  array_sum($tot_baik_jumlah) ?>  </b></td>
        <td  align="right"><b> <?=  idr(array_sum($tot_baik_nilai))  ?> </b></td>
        <td  align="right"><b> <?=  array_sum($tot_rusak_ringan_jumlah)  ?> </b></td>
        <td  align="right"><b> <?=  idr(array_sum($tot_rusak_ringan_nilai))  ?> </b></td>
        <td  align="right"><b> <?=  array_sum($tot_rusak_berat_jumlah)  ?> </b></td>
        <td  align="right"><b> <?=  idr(array_sum($tot_rusak_berat_nilai))  ?> </b></td>
        <td  align="right"><b> <?=  array_sum($tot_tidak_dapat_ditelusuri_jumlah)  ?> </b></td>
        <td  align="right"><b> <?=  idr(array_sum($tot_tidak_dapat_ditelusuri_nilai))  ?></b></td>
        <td  align="right"><b> <?=  array_sum($tot_tot_jumlah)  ?></b></td>
        <td  align="right"><b> <?=  idr(array_sum($tot_tot_nilai))  ?></b></td>
        <td colspan="2"></td>
    </tr>
</table>



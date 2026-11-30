<?php 
	header("Content-type: application/octet-stream");
	header("Content-Disposition: attachment; filename=Laporan_kib_A_".date('Y-m-d-h-i-s').".xls");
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
            <td align ="center" colspan="23"><b>KARTU INVENTARIS BARANG (KIB)</b></td>
            
     	</tr>
     	<tr>
     		<td align ="center" colspan="23"><b>A TANAH</b></td>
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
		<table cellpadding="2" cellspacing="2" style='font-family:"Courier New", Courier, monospace; font-size:90%'>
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
     		<td rowspan="3" align="center" style="vertical-align:middle">No</td>
     		<td rowspan="3" align="center" style="vertical-align:middle" colspan="9"> Jenis Barang / Nama Barang</td>
            <td colspan="2" rowspan="2" align="center" style="vertical-align:middle">Nomor</td>
     		<td rowspan="3" align="center" style="vertical-align:middle">Luas m<sup>2</sup></td>
     		<td colspan="2" align="center" style="vertical-align:middle">Tahun</td>
     		<td colspan="3" align="center" style="vertical-align:middle">Status Tanah</td>
     		<td rowspan="3" align="center" style="vertical-align:middle"> Penggunaan</td> 		
     		<td rowspan="3" align="center" style="vertical-align:middle">Asal Usul</td>
     		<td rowspan="3" align="center" style="vertical-align:middle">Nilai/Harga</td>
     		<td rowspan="3" align="center" style="vertical-align:middle">Keterangan</td>
     		<td rowspan="3" align="center" style="vertical-align:middle">Kode Aset</td>
     	</tr>
     	<tr>
     		
     		<td align="center" valign="center" rowspan="2">Pengadaan</td>
     		<td align="center" valign="center" rowspan="2">Letak/Alamat</td>
     		<td align="center" valign="center" rowspan="2">Hak</td>
            <td align="center" valign="center" colspan="2">Sertifikat</td>
     	</tr>
        <tr>
            <td align="center" valign="center">Kd Barang</td>
            <td align="center" valign="center">Reg</td>
            <td align="center" valign="center">Tanggal</td>
            <td align="center" valign="center">No</td>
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
			<td bgcolor="#EAFAF1" colspan="20"><?= $a->nama_data ?></td>
			<td bgcolor="#FEF9E7" align="right" valign="center"><?= idr($a->nilai) ?></td>
            <td bgcolor="#FEF9E7" colspan="2"></td>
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
     			<?php if(($data->kode_lokasi == $d->kode_lokasi) && ($a->kode_data==$d->kode_data)){?>
<table border="1" width="100%" cellpadding="2" cellspacing="2" style='font-family:"Courier New", Courier, monospace; font-size:75%'>
    <tbody>
     		<tr bgcolor="<?= $bgcolor ?>" st>
     			<td><?= $nbr++?></td> 
     			<td colspan="9"><?= $d->nama_shb_sub_sub_rincian_objek?> / <?= $d->nama_tanah?> </td>
                <td class="text"><?= $d->shb_sub_sub_rincian_objek_id?></td>
     			<td class="text"><?= $d->no_register?></td>
     			<td align="right"><?= idr($d->luas_tanah)?></td>
     			<td align="center"><?= $d->tahun_perolehan?> </td>
     			<td><?= $d->letak?> </td>
                <td><?= $d->status_tanah?> </td>
                <td align="center"><?= convertDate($d->tanggal_perolehan)?> </td>
                <td><?= $d->no_sertifikat?> </td>
                <td><?= $d->penggunaan?> </td>
     			<td align="center"><?= $d->asal_usul?> </td>
     			<td align="right"><?= idr($d->nilai_baru)?> </td>
     			<td><?= $d->keterangan?> </td>
     			<td><?= $d->kode_alat_bantu?> </td>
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
        <td colspan="20" align="right"><b>Jumlah Nilai</b></td>
        <td  align="right"><b><?= idr(array_sum($nilai_total)) ?></b></td>
        <td colspan="2"></td>
    </tr>
</table>


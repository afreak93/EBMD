<?php 
	header("Content-type: application/octet-stream");
	header("Content-Disposition: attachment; filename=Laporan_kib_B_".date('Y-m-d-h-i-s').".xls");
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

<table>
	
	<tbody>
		<tr>
            <td align ="center" colspan="17">KARTU INVENTARIS BARANG (KIB)</td>
            
     	</tr>
     	<tr>
     		<td align ="center" colspan="17">B PERALATAN DAN MESIN</td>
     	</tr>
     	<tr></tr>
	</tbody>
</table>




	<?php $i=1; foreach($satker as $data) { ?>

        <table cellpadding="2" cellspacing="2" style='font-family:"Courier New", Courier, monospace; font-size:100%'>
            <tbody>
                <tr></tr>
                <tr>
                    <td align ="left" colspan="2">SATKER</td>
                    <td align ="left">: SEKRETARIAT DAERAH</td>
                </tr>
            </tbody>
        </table>
		<table cellpadding="2" cellspacing="2" style='font-family:"Courier New", Courier, monospace; font-size:100%'>
        	<tbody>
             	<tr>
                    <td align ="left" colspan="2">KODE LOKASI</td>
                    <td align ="left" colspan="3">: <?= $data->kode_lokasi ?> <?= $data->nama_lokasi ?></td>
             	</tr>
             	<tr>

             	</tr>
            </tbody>
        </table>

<table border="1" width="100%" cellpadding="2" cellspacing="2" style='font-family:"Courier New", Courier, monospace; font-size:100%'>
<tbody>
     	<tr>
     		<td rowspan="2" align="center" style="vertical-align:middle">No</td>
     		<td rowspan="2" align="center" style="vertical-align:middle"> Kode Barang</td>
     		<td rowspan="2" align="center" style="vertical-align:middle"> Jenis Barang / Nama Barang</td>
     		<td rowspan="2" align="center" style="vertical-align:middle"> No Reg</td>
     		<td rowspan="2" align="center" style="vertical-align:middle"> Merk/Type</td>
     		<td rowspan="2" align="center" style="vertical-align:middle"> Ukuran CC/Jumlah</td>
     		<td rowspan="2" align="center" style="vertical-align:middle"> Bahan</td>
     		<td rowspan="2" align="center" style="vertical-align:middle"> Tahun</td>
     		<td colspan="5" align="center" style="vertical-align:middle">Nomor</td>
     		<td rowspan="2" align="center" style="vertical-align:middle">Asal Usul</td>
     		<td rowspan="2" align="center" style="vertical-align:middle">Nilai/Harga</td>
     		<td rowspan="2" align="center" style="vertical-align:middle">Keterangan</td>
     		<td rowspan="2" align="center" style="vertical-align:middle">Kode Aset</td>
     	</tr>
     	<tr>
     		<td align="center" valign="center">Pabrik</td>
     		<td align="center" valign="center">Rangka</td>
     		<td align="center" valign="center">Mesin</td>
     		<td align="center" valign="center">Polisi</td>
     		<td align="center" valign="center">BPKB</td>
     	</tr>
</tbody>
</table cellpadding="2" cellspacing="2">
     <?php foreach ($aset as $a) { ?>
     	<?php if($data->kode_lokasi == $a->kode_lokasi) { ?>
<table border="1" width="100%" cellpadding="2" cellspacing="2" style='font-family:"Courier New", Courier, monospace; font-size:100%'>
    <tbody>
		<tr>
			<td bgcolor="#EAFAF1" colspan="14"><?= $a->nama_data ?></td>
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
<table border="1" width="100%" cellpadding="2" cellspacing="2" style='font-family:"Courier New", Courier, monospace; font-size:80%'>
    <tbody>
     		<tr bgcolor="<?= $bgcolor ?>" st>
     			<td><?= $nbr++?></td>
     			<td class="text"><?= $d->shb_sub_sub_rincian_objek_id?></td>
     			<td><?= $d->nama_shb_sub_sub_rincian_objek?> / <?= $d->nama_alat_besar?> </td>
     			<td class="text"><?= $d->no_register?></td>
     			<td><?= $d->merk?> / <?= $d->tipe?> </td>
     			<td><?= $d->kapasitas_mesin?> / <?= $d->jumlah?> </td>
     			<td><?= $d->bahan?></td>
     			<td><?= $d->tahun_perolehan?> </td>
     			<td><?= $d->pabrik?> </td>
     			<td><?= $d->nomor_rangka?> </td>
     			<td><?= $d->nomor_mesin?> </td>
     			<td><?= $d->nomor_polisi?> </td>
     			<td><?= $d->nomor_bpkb?> </td>
     			<td><?= $d->asal_usul?> </td>
     			<td><?= $d->nilai_baru?> </td>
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


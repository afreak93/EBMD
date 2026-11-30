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
	
	<tbody style='font-family:"Courier New", Courier, monospace; font-size:110%'>
		<tr>
            <td align ="center" colspan="24"><b>KARTU INVENTARIS BARANG (KIB)</b></td>
            
     	</tr>
     	<tr>
     		<td align ="center" colspan="24"><b>B PERALATAN DAN MESIN</b></td>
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
                    <td align ="left">: SEKRETARIAT DAERAH</td>
                </tr>
            </tbody>
        </table>
		<table cellpadding="2" cellspacing="2" style='font-family:"Courier New", Courier, monospace; font-size:90%'>
        	<tbody>
             	<tr>
                    <td align ="left" colspan="2">KODE LOKASI</td>
                    <td align ="left" colspan="3">: <?= $data->kode_lokasi ?> <?= $data->nama_lokasi ?></td>
             	</tr>
             	<tr>

             	</tr>
            </tbody>
        </table>

<table border="1" width="100%" cellpadding="2" cellspacing="2" style='font-family:"Courier New", Courier, monospace; font-size:90%'>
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
            <td rowspan="2" align="center" style="vertical-align:middle">Penanggung Jawab</td>
            <td rowspan="2" align="center" style="vertical-align:middle">Ruangan</td>
            <td colspan="4" align="center" style="vertical-align:middle">Kondisi</td>
     	</tr>
     	<tr>
     		<td align="center" valign="center">Pabrik</td>
     		<td align="center" valign="center">Rangka</td>
     		<td align="center" valign="center">Mesin</td>
     		<td align="center" valign="center">Polisi</td>
     		<td align="center" valign="center">BPKB</td>
            <td align="center" valign="center">Baik</td>
            <td align="center" valign="center">Rusak Ringan</td>
            <td align="center" valign="center">Rusak Berat</td>
            <td align="center" valign="center">Tidak Dapat Ditelusuri</td>
            <td align="center" valign="center">Gambar</td>
           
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
			<td bgcolor="#EAFAF1" colspan="14"><?= $a->nama_data ?></td>
			<td bgcolor="#FEF9E7" align="right" valign="center"><?= idr($a->nilai) ?></td>
            <td bgcolor="#FEF9E7" colspan="9"></td>
		</tr>
    </tbody>
</table>
     		<?php $nbr=1; foreach ($data_aset as $d) { 
                    if($nbr % 2 == 0){
                        $bgcolor='#F4F6F6';
                    }else{
                        $bgcolor='';
                    }

                    $baik = ($d->baik_jumlah > 0) ? '&#10004' : '';
                    $rr = ($d->rusak_ringan_jumlah > 0) ? '&#10004' : '';
                    $rb = ($d->rusak_berat_jumlah > 0) ? '&#10004' : '';
                    $tdk = ($d->tidak_dapat_ditelusuri_jumlah > 0) ? '&#10004' : '';

                ?>
     			<?php if(($data->kode_lokasi == $d->kode_lokasi) && ($a->kode_data==$d->kode_data)){?>
<table border="1" width="100%" cellpadding="2" cellspacing="2" style='font-family:"Courier New", Courier, monospace; font-size:75%'>
    <tbody>
     		<tr bgcolor="<?= $bgcolor ?>" st>
     			<td><?= $nbr++?></td>
     			<td class="text"><?= $d->shb_sub_sub_rincian_objek_id?></td>
     			<td><?= $d->nama_shb_sub_sub_rincian_objek?> / <?= $d->nama_alat_besar?> </td>
     			<td class="text" align="center"><?= $d->no_register?></td>
     			<td><?= $d->merk?> / <?= $d->tipe?> </td>
     			<td><?= $d->kapasitas_mesin?> / <?= $d->jumlah?> </td>
     			<td><?= $d->bahan?></td>
     			<td align="center"><?= $d->tahun_perolehan?> </td>
     			<td><?= $d->pabrik?> </td>
     			<td class="text"><?= $d->nomor_rangka?> </td>
     			<td class="text"><?= $d->nomor_mesin?> </td>
     			<td class="text"><?= $d->nomor_polisi?> </td>
     			<td class="text"><?= $d->nomor_bpkb?> </td>
     			<td align="center"><?= $d->asal_usul?> </td>
     			<td align="right"><?= idr($d->nilai_baru)?> </td>
     			<td><?= $d->keterangan?> </td>
     			<td><?= $d->kode_alat_bantu?> </td>
                <td><?= $d->penanggung_jawab?> </td>
                <td><?= $d->nama_ruangan?> </td>
                <td align="center"><?= $baik?> </td>
                <td align="center"><?= $rr?> </td>
                <td align="center"><?= $rb?> </td>
                <td align="center"><?= $tdk?> </td>
                <td ><img class="btn no-space" style="max-width: 70px; max-height: 70px;" src="<?php echo load_image($d->gambar); ?>" alt="Image"></td>
               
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
        <td colspan="14" align="right"><b>Jumlah Nilai</b></td>
        <td  align="right"><b><?= @idr(array_sum($nilai_total)) ?></b></td>
        <td colspan="8"></td>
    </tr>
</table>



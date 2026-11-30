<?php
// Mengambil waktu awal proses
$mtime = microtime();
$mtime = explode (" ", $mtime);
$mtime = $mtime[1] + $mtime[0];
$tstart = $mtime;
?>


<table  width="100%">	

		<tr>
            <td align ="center" >KARTU INVENTARIS RUANGAN (KIR)</td>     
     	</tr>
	
</table>

<?php foreach($satker as $data) { ?>

    <table cellpadding="2" cellspacing="2" style='font-family:"Courier New", Courier, monospace; font-size:100%'>
      
            <tr>
                <td align ="left">SATKER</td>
                <td align ="left">: SEKRETARIAT DAERAH</td>
            </tr>
       
  
         	<tr>
                <td align ="left" >KODE LOKASI</td>
                <td align ="left" >: <?= $data->kode_lokasi ?> <?= $data->nama_lokasi ?></td>
         	</tr>
            <tr>
                <td align ="left" >NAMA RUANGAN</td>
                <td align ="left" >: <?= $data->nama_ruangan ?></td>
            </tr>
         
    </table>

<table border="1" cellpadding="2" cellspacing="2" style='font-family:"Courier New", Courier, monospace; font-size:100%'>
      
                <tr>
                    <td align ="center" rowspan="3" width="30"> No</td>
                    <td align ="center" rowspan="3">Nama/Jenis Barang</td>
                    <td align ="center" rowspan="3">Merk/Type</td>
                    <td align ="center" rowspan="3">Tahun Perolehan</td>
                    <td align ="center" rowspan="3">No Reg</td>
                    <td align ="center" rowspan="3">Pengguna</td>
                    <td align ="center" colspan="8" width="456">Hasil Inventarisasi</td>
                    <td align ="center" rowspan="2" colspan="2" width="114">Total</td>
                    <td align ="center" rowspan="3">Kode Aset</td>
                    <td align ="center" rowspan="3">Keterangan</td>
                    <td align ="center" rowspan="3">Gambar</td>
                </tr>
                <tr>
                    <td align ="center" colspan="2">Baik</td>
                    <td align ="center" colspan="2">Rusak Ringan</td>
                    <td align ="center" colspan="2">Rusak Berat</td>
                    <td align ="center" colspan="2">Tidak Dapat Ditelusuri</td>
                </tr>
                <tr>
                    <td align ="center" width="23">Jml Brg</td>
                    <td align ="center" width="91">Jml Harga</td>
                    <td align ="center" width="23">Jml Brg</td>
                    <td align ="center" width="91">Jml Harga</td>
                    <td align ="center" width="23">Jml Brg</td>
                    <td align ="center" width="91">Jml Harga</td>
                    <td align ="center" width="23">Jml Brg</td>
                    <td align ="center" width="91">Jml Harga</td>
                    <td align ="center" width="23">Jml Brg</td>
                    <td align ="center" width="91">Jml Harga</td>
                </tr>
     <?php foreach ($aset as $a) { 
     	 if($data->kode_lokasi == $a->kode_lokasi) { ?>

                <tr>
                    <td bgcolor="#EAFAF1" colspan="19"> <?= $a->nama_data ?></td>
                </tr>

     <?php  $nbr=1; foreach ($data_aset->result() as $d) { 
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


                ?>

     		    <tr bgcolor=" <?= $bgcolor ?>">
                <td align="center"> <?= $nbr++ ?></td>
                <td> <?= $d->nama_alat_besar ?></td>
                <td> <?= $d->merk ?>/ <?= $d->tipe ?></td>
                <td align="center"> <?= $d->tahun_perolehan ?></td>
                <td align="center"> <?= $d->no_register ?></td>
                <td align="center"> <?= $d->penanggung_jawab ?></td>
                <td align="center"> <?= $d->baik_jumlah ?></td>
                <td align="right"> <?= idr($d->baik_nilai) ?></td>
                <td align="center"> <?= $d->rusak_ringan_jumlah ?></td>
                <td align="right"> <?= idr($d->rusak_ringan_nilai) ?></td>
                <td align="center"> <?= $d->rusak_berat_jumlah ?></td>
                <td align="right"> <?= idr($d->rusak_berat_nilai) ?></td>
                <td align="center"> <?= $d->tidak_dapat_ditelusuri_jumlah ?></td>
                <td align="right"> <?= idr($d->tidak_dapat_ditelusuri_nilai) ?></td>
                <td align="center"> <?= $d->tot_jumlah ?></td>
                <td align="right"> <?= idr($d->tot_nilai) ?></td>
                <td align="center"> <?= $d->kode_alat_bantu ?></td>
                <td align="center"> <?= $d->keterangan ?></td>
                <td align="center"><img class="btn no-space" style="max-width: 70px; max-height: 70px;" src=" <?= load_image($d->gambar) ?>" alt="Image"></td>
                            </tr>
     			<?php } ?>
     		<?php } ?>

     	<?php } ?>
     <?php } ?>
   
	<?php  } ?>
    <tr>
        <td colspan="6" align="right" width="299.5"><b>Total</b></td>
        <td  align="center" width="23"><b> <?=  array_sum($tot_baik_jumlah) ?>  </b></td>
        <td  align="right" width="91"><b> <?=  idr(array_sum($tot_baik_nilai))  ?> </b></td>
        <td  align="center" width="23"><b> <?=  array_sum($tot_rusak_ringan_jumlah)  ?> </b></td>
        <td  align="right" width="91"><b> <?=  idr(array_sum($tot_rusak_ringan_nilai))  ?> </b></td>
        <td  align="center" width="23"><b> <?=  array_sum($tot_rusak_berat_jumlah)  ?> </b></td>
        <td  align="right" width="91"><b> <?=  idr(array_sum($tot_rusak_berat_nilai))  ?> </b></td>
        <td  align="center" width="23"><b> <?=  array_sum($tot_tidak_dapat_ditelusuri_jumlah)  ?> </b></td>
        <td  align="right" width="91"><b> <?=  idr(array_sum($tot_tidak_dapat_ditelusuri_nilai))  ?></b></td>
        <td  align="center" width="23"><b> <?=  array_sum($tot_tot_jumlah)  ?></b></td>
        <td  align="right" width="91"><b> <?=  idr(array_sum($tot_tot_nilai))  ?></b></td>
        <td colspan="3"></td>
    </tr></table>
<?php
$mtime = microtime();
$mtime = explode (" ", $mtime);
$mtime = $mtime[1] + $mtime[0];
// Store end time in a variable
$tend = $mtime;
// Calculate Difference
$totaltime = ($tend - $tstart);
// Output the result
printf ("Waktu menampilkan halaman %f detik.", $totaltime);

?>

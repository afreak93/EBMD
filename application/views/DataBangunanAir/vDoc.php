<!doctype html>
<html>
    <head>
        <title>harviacode.com - codeigniter crud generator</title>
        <link rel="stylesheet" href="<?php echo base_url('assets/bootstrap/css/bootstrap.min.css') ?>"/>
        <style>
            .word-table {
                border:1px solid black !important; 
                border-collapse: collapse !important;
                width: 100%;
            }
            .word-table tr th, .word-table tr td{
                border:1px solid black !important; 
                padding: 5px 10px;
            }
        </style>
    </head>
    <body>
        <h2>Data_bangunan_air List</h2>
        <table class="word-table" style="margin-bottom: 10px">
            <tr>
                <th>No</th>
		<th>Kode Bangunan Air</th>
		<th>Kode Lokasi</th>
		<th>Shb Sub Sub Rincian Objek</th>
		<th>No Register</th>
		<th>Nama Bangunan Air</th>
		<th>Letak</th>
		<th>Kontruksi</th>
		<th>Bahan</th>
		<th>Panjang</th>
		<th>Lebar</th>
		<th>Tinggi</th>
		<th>Tahun Pembuatan</th>
		<th>Tahun Perolehan</th>
		<th>Jumlah</th>
		<th>Satuan</th>
		<th>Asal Usul</th>
		<th>Nilai Baru</th>
		<th>Nilai Perolehan</th>
		<th>Gambar Barang</th>
		<th>Pegawai</th>
		<th>Ruangan</th>
		<th>Kondisi</th>
		<th>Keterangan</th>
		
            </tr><?php
            foreach ($DataBangunanAir_data as $DataBangunanAir)
            {
                ?>
                <tr>
		      <td><?php echo ++$start ?></td>
		      <td><?php echo $DataBangunanAir->kode_bangunan_air ?></td>
		      <td><?php echo $DataBangunanAir->kode_lokasi ?></td>
		      <td><?php echo $DataBangunanAir->shb_sub_sub_rincian_objek_id ?></td>
		      <td><?php echo $DataBangunanAir->no_register ?></td>
		      <td><?php echo $DataBangunanAir->nama_bangunan_air ?></td>
		      <td><?php echo $DataBangunanAir->letak ?></td>
		      <td><?php echo $DataBangunanAir->kontruksi ?></td>
		      <td><?php echo $DataBangunanAir->bahan ?></td>
		      <td><?php echo $DataBangunanAir->panjang ?></td>
		      <td><?php echo $DataBangunanAir->lebar ?></td>
		      <td><?php echo $DataBangunanAir->tinggi ?></td>
		      <td><?php echo $DataBangunanAir->tahun_pembuatan ?></td>
		      <td><?php echo $DataBangunanAir->tahun_perolehan ?></td>
		      <td><?php echo $DataBangunanAir->jumlah ?></td>
		      <td><?php echo $DataBangunanAir->satuan ?></td>
		      <td><?php echo $DataBangunanAir->asal_usul ?></td>
		      <td><?php echo $DataBangunanAir->nilai_baru ?></td>
		      <td><?php echo $DataBangunanAir->nilai_perolehan ?></td>
		      <td><?php echo $DataBangunanAir->gambar_barang_img ?></td>
		      <td><?php echo $DataBangunanAir->pegawai_id ?></td>
		      <td><?php echo $DataBangunanAir->ruangan_id ?></td>
		      <td><?php echo $DataBangunanAir->kondisi_id ?></td>
		      <td><?php echo $DataBangunanAir->keterangan ?></td>	
                </tr>
                <?php
            }
            ?>
        </table>
    </body>
</html>
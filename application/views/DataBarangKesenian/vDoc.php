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
        <h2>Data_barang_kesenian List</h2>
        <table class="word-table" style="margin-bottom: 10px">
            <tr>
                <th>No</th>
		<th>Kode Barang Kesenian</th>
		<th>Kode Lokasi</th>
		<th>Shb Sub Sub Rincian Objek</th>
		<th>No Register</th>
		<th>Nama Barang Kesenian</th>
		<th>Merk</th>
		<th>Tipe</th>
		<th>Bahan</th>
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
            foreach ($DataBarangKesenian_data as $DataBarangKesenian)
            {
                ?>
                <tr>
		      <td><?php echo ++$start ?></td>
		      <td><?php echo $DataBarangKesenian->kode_barang_kesenian ?></td>
		      <td><?php echo $DataBarangKesenian->kode_lokasi ?></td>
		      <td><?php echo $DataBarangKesenian->shb_sub_sub_rincian_objek_id ?></td>
		      <td><?php echo $DataBarangKesenian->no_register ?></td>
		      <td><?php echo $DataBarangKesenian->nama_barang_kesenian ?></td>
		      <td><?php echo $DataBarangKesenian->merk ?></td>
		      <td><?php echo $DataBarangKesenian->tipe ?></td>
		      <td><?php echo $DataBarangKesenian->bahan ?></td>
		      <td><?php echo $DataBarangKesenian->tahun_pembuatan ?></td>
		      <td><?php echo $DataBarangKesenian->tahun_perolehan ?></td>
		      <td><?php echo $DataBarangKesenian->jumlah ?></td>
		      <td><?php echo $DataBarangKesenian->satuan ?></td>
		      <td><?php echo $DataBarangKesenian->asal_usul ?></td>
		      <td><?php echo $DataBarangKesenian->nilai_baru ?></td>
		      <td><?php echo $DataBarangKesenian->nilai_perolehan ?></td>
		      <td><?php echo $DataBarangKesenian->gambar_barang_img ?></td>
		      <td><?php echo $DataBarangKesenian->pegawai_id ?></td>
		      <td><?php echo $DataBarangKesenian->ruangan_id ?></td>
		      <td><?php echo $DataBarangKesenian->kondisi_id ?></td>
		      <td><?php echo $DataBarangKesenian->keterangan ?></td>	
                </tr>
                <?php
            }
            ?>
        </table>
    </body>
</html>
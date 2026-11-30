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
        <h2>Data_alat_besar List</h2>
        <table class="word-table" style="margin-bottom: 10px">
            <tr>
                <th>No</th>
		<th>Kode Alat Besar</th>
		<th>Kode Lokasi</th>
		<th>Shb Sub Sub Rincian Objek</th>
		<th>No Register</th>
		<th>Nama Alat Besar</th>
		<th>Merk</th>
		<th>Tipe</th>
		<th>Tahun Pembuatan</th>
		<th>Tahun Perolehan</th>
		<th>Jumlah</th>
		<th>Satuan</th>
		<th>Kondisi</th>
		<th>Asal Usul</th>
		<th>Nilai Baru</th>
		<th>Nilai Perolehan</th>
		<th>Gambar Barang</th>
		<th>Pegawai</th>
		<th>Ruangan</th>
		
            </tr><?php
            foreach ($DataAlatBesar_data as $DataAlatBesar)
            {
                ?>
                <tr>
		      <td><?php echo ++$start ?></td>
		      <td><?php echo $DataAlatBesar->kode_alat_besar ?></td>
		      <td><?php echo $DataAlatBesar->kode_lokasi ?></td>
		      <td><?php echo $DataAlatBesar->shb_sub_sub_rincian_objek_id ?></td>
		      <td><?php echo $DataAlatBesar->no_register ?></td>
		      <td><?php echo $DataAlatBesar->nama_alat_besar ?></td>
		      <td><?php echo $DataAlatBesar->merk ?></td>
		      <td><?php echo $DataAlatBesar->tipe ?></td>
		      <td><?php echo $DataAlatBesar->tahun_pembuatan ?></td>
		      <td><?php echo $DataAlatBesar->tahun_perolehan ?></td>
		      <td><?php echo $DataAlatBesar->jumlah ?></td>
		      <td><?php echo $DataAlatBesar->satuan ?></td>
		      <td><?php echo $DataAlatBesar->kondisi ?></td>
		      <td><?php echo $DataAlatBesar->asal_usul ?></td>
		      <td><?php echo $DataAlatBesar->nilai_baru ?></td>
		      <td><?php echo $DataAlatBesar->nilai_perolehan ?></td>
		      <td><?php echo $DataAlatBesar->gambar_barang_img ?></td>
		      <td><?php echo $DataAlatBesar->pegawai_id ?></td>
		      <td><?php echo $DataAlatBesar->ruangan_id ?></td>	
                </tr>
                <?php
            }
            ?>
        </table>
    </body>
</html>
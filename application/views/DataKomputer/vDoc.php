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
        <h2>Data_komputer List</h2>
        <table class="word-table" style="margin-bottom: 10px">
            <tr>
                <th>No</th>
		<th>Kode Komputer</th>
		<th>Kode Lokasi</th>
		<th>Shb Sub Sub Rincian Objek</th>
		<th>No Register</th>
		<th>Nama Komputer</th>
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
		<th>Gambar Komputer</th>
		<th>Pegawai</th>
		<th>Ruangan</th>
		<th>Kondisi</th>
		<th>Keterangan</th>
		
            </tr><?php
            foreach ($DataKomputer_data as $DataKomputer)
            {
                ?>
                <tr>
		      <td><?php echo ++$start ?></td>
		      <td><?php echo $DataKomputer->kode_komputer ?></td>
		      <td><?php echo $DataKomputer->kode_lokasi ?></td>
		      <td><?php echo $DataKomputer->shb_sub_sub_rincian_objek_id ?></td>
		      <td><?php echo $DataKomputer->no_register ?></td>
		      <td><?php echo $DataKomputer->nama_komputer ?></td>
		      <td><?php echo $DataKomputer->merk ?></td>
		      <td><?php echo $DataKomputer->tipe ?></td>
		      <td><?php echo $DataKomputer->bahan ?></td>
		      <td><?php echo $DataKomputer->tahun_pembuatan ?></td>
		      <td><?php echo $DataKomputer->tahun_perolehan ?></td>
		      <td><?php echo $DataKomputer->jumlah ?></td>
		      <td><?php echo $DataKomputer->satuan ?></td>
		      <td><?php echo $DataKomputer->asal_usul ?></td>
		      <td><?php echo $DataKomputer->nilai_baru ?></td>
		      <td><?php echo $DataKomputer->nilai_perolehan ?></td>
		      <td><?php echo $DataKomputer->gambar_komputer_img ?></td>
		      <td><?php echo $DataKomputer->pegawai_id ?></td>
		      <td><?php echo $DataKomputer->ruangan_id ?></td>
		      <td><?php echo $DataKomputer->kondisi_id ?></td>
		      <td><?php echo $DataKomputer->keterangan ?></td>	
                </tr>
                <?php
            }
            ?>
        </table>
    </body>
</html>
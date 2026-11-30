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
        <h2>Data_jalan List</h2>
        <table class="word-table" style="margin-bottom: 10px">
            <tr>
                <th>No</th>
		<th>Kode Jalan</th>
		<th>Kode Lokasi</th>
		<th>Shb Sub Sub Rincian Objek</th>
		<th>No Register</th>
		<th>Nama Jalan</th>
		<th>Letak</th>
		<th>Panjang Ruas</th>
		<th>Tahun Pembuatan</th>
		<th>Tahun Perolehan</th>
		<th>Jumlah</th>
		<th>Satuan</th>
		<th>Asal Usul</th>
		<th>Nilai Baru</th>
		<th>Nilai Perolehan</th>
		<th>Gambar Jalan</th>
		<th>Pegawai</th>
		<th>Ruangan</th>
		<th>Kondisi</th>
		<th>Keterangan</th>
		
            </tr><?php
            foreach ($DataJalan_data as $DataJalan)
            {
                ?>
                <tr>
		      <td><?php echo ++$start ?></td>
		      <td><?php echo $DataJalan->kode_jalan ?></td>
		      <td><?php echo $DataJalan->kode_lokasi ?></td>
		      <td><?php echo $DataJalan->shb_sub_sub_rincian_objek_id ?></td>
		      <td><?php echo $DataJalan->no_register ?></td>
		      <td><?php echo $DataJalan->nama_jalan ?></td>
		      <td><?php echo $DataJalan->letak ?></td>
		      <td><?php echo $DataJalan->panjang_ruas ?></td>
		      <td><?php echo $DataJalan->tahun_pembuatan ?></td>
		      <td><?php echo $DataJalan->tahun_perolehan ?></td>
		      <td><?php echo $DataJalan->jumlah ?></td>
		      <td><?php echo $DataJalan->satuan ?></td>
		      <td><?php echo $DataJalan->asal_usul ?></td>
		      <td><?php echo $DataJalan->nilai_baru ?></td>
		      <td><?php echo $DataJalan->nilai_perolehan ?></td>
		      <td><?php echo $DataJalan->gambar_jalan_img ?></td>
		      <td><?php echo $DataJalan->pegawai_id ?></td>
		      <td><?php echo $DataJalan->ruangan_id ?></td>
		      <td><?php echo $DataJalan->kondisi_id ?></td>
		      <td><?php echo $DataJalan->keterangan ?></td>	
                </tr>
                <?php
            }
            ?>
        </table>
    </body>
</html>
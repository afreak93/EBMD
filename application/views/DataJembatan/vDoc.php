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
        <h2>Data_jembatan List</h2>
        <table class="word-table" style="margin-bottom: 10px">
            <tr>
                <th>No</th>
		<th>Kode Jembatan</th>
		<th>Kode Lokasi</th>
		<th>Shb Sub Sub Rincian Objek</th>
		<th>No Register</th>
		<th>Nama Jembatan</th>
		<th>Letak</th>
		<th>Panjang</th>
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
            foreach ($DataJembatan_data as $DataJembatan)
            {
                ?>
                <tr>
		      <td><?php echo ++$start ?></td>
		      <td><?php echo $DataJembatan->kode_jembatan ?></td>
		      <td><?php echo $DataJembatan->kode_lokasi ?></td>
		      <td><?php echo $DataJembatan->shb_sub_sub_rincian_objek_id ?></td>
		      <td><?php echo $DataJembatan->no_register ?></td>
		      <td><?php echo $DataJembatan->nama_jembatan ?></td>
		      <td><?php echo $DataJembatan->letak ?></td>
		      <td><?php echo $DataJembatan->panjang ?></td>
		      <td><?php echo $DataJembatan->tahun_pembuatan ?></td>
		      <td><?php echo $DataJembatan->tahun_perolehan ?></td>
		      <td><?php echo $DataJembatan->jumlah ?></td>
		      <td><?php echo $DataJembatan->satuan ?></td>
		      <td><?php echo $DataJembatan->asal_usul ?></td>
		      <td><?php echo $DataJembatan->nilai_baru ?></td>
		      <td><?php echo $DataJembatan->nilai_perolehan ?></td>
		      <td><?php echo $DataJembatan->gambar_jalan_img ?></td>
		      <td><?php echo $DataJembatan->pegawai_id ?></td>
		      <td><?php echo $DataJembatan->ruangan_id ?></td>
		      <td><?php echo $DataJembatan->kondisi_id ?></td>
		      <td><?php echo $DataJembatan->keterangan ?></td>	
                </tr>
                <?php
            }
            ?>
        </table>
    </body>
</html>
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
        <h2>Data_alat_kantor List</h2>
        <table class="word-table" style="margin-bottom: 10px">
            <tr>
                <th>No</th>
		<th>Kode Alat Kedokteran</th>
		<th>Kode Lokasi</th>
		<th>Shb Sub Sub Rincian Objek</th>
		<th>No Register</th>
		<th>Nama Alat Kedokteran</th>
		<th>Merk</th>
		<th>Tipe</th>
		<th>Bahan</th>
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
            foreach ($DataAlatKedokteran_data as $DataAlatKedokteran)
            {
                ?>
                <tr>
		      <td><?php echo ++$start ?></td>
		      <td><?php echo $DataAlatKedokteran->kode_alat_kedokteran ?></td>
		      <td><?php echo $DataAlatKedokteran->kode_lokasi ?></td>
		      <td><?php echo $DataAlatKedokteran->shb_sub_sub_rincian_objek_id ?></td>
		      <td><?php echo $DataAlatKedokteran->no_register ?></td>
		      <td><?php echo $DataAlatKedokteran->nama_alat_kedokteran ?></td>
		      <td><?php echo $DataAlatKedokteran->merk ?></td>
		      <td><?php echo $DataAlatKedokteran->tipe ?></td>
		      <td><?php echo $DataAlatKedokteran->bahan ?></td>
		      <td><?php echo $DataAlatKedokteran->tahun_pembuatan ?></td>
		      <td><?php echo $DataAlatKedokteran->tahun_perolehan ?></td>
		      <td><?php echo $DataAlatKedokteran->jumlah ?></td>
		      <td><?php echo $DataAlatKedokteran->satuan ?></td>
		      <td><?php echo $DataAlatKedokteran->kondisi ?></td>
		      <td><?php echo $DataAlatKedokteran->asal_usul ?></td>
		      <td><?php echo $DataAlatKedokteran->nilai_baru ?></td>
		      <td><?php echo $DataAlatKedokteran->nilai_perolehan ?></td>
		      <td><?php echo $DataAlatKedokteran->gambar_barang_img ?></td>
		      <td><?php echo $DataAlatKedokteran->pegawai_id ?></td>
		      <td><?php echo $DataAlatKedokteran->ruangan_id ?></td>	
                </tr>
                <?php
            }
            ?>
        </table>
    </body>
</html>
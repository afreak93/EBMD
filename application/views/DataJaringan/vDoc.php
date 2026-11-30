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
        <h2>Data_jaringan List</h2>
        <table class="word-table" style="margin-bottom: 10px">
            <tr>
                <th>No</th>
		<th>Kode Jaringan</th>
		<th>Kode Lokasi</th>
		<th>Shb Sub Sub Rincian Objek</th>
		<th>No Register</th>
		<th>Nama Jaringan</th>
		<th>Letak</th>
		<th>Bahan</th>
		<th>Panjang</th>
		<th>Diameter</th>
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
            foreach ($DataJaringan_data as $DataJaringan)
            {
                ?>
                <tr>
		      <td><?php echo ++$start ?></td>
		      <td><?php echo $DataJaringan->kode_jaringan ?></td>
		      <td><?php echo $DataJaringan->kode_lokasi ?></td>
		      <td><?php echo $DataJaringan->shb_sub_sub_rincian_objek_id ?></td>
		      <td><?php echo $DataJaringan->no_register ?></td>
		      <td><?php echo $DataJaringan->nama_jaringan ?></td>
		      <td><?php echo $DataJaringan->letak ?></td>
		      <td><?php echo $DataJaringan->bahan ?></td>
		      <td><?php echo $DataJaringan->panjang ?></td>
		      <td><?php echo $DataJaringan->diameter ?></td>
		      <td><?php echo $DataJaringan->tahun_pembuatan ?></td>
		      <td><?php echo $DataJaringan->tahun_perolehan ?></td>
		      <td><?php echo $DataJaringan->jumlah ?></td>
		      <td><?php echo $DataJaringan->satuan ?></td>
		      <td><?php echo $DataJaringan->asal_usul ?></td>
		      <td><?php echo $DataJaringan->nilai_baru ?></td>
		      <td><?php echo $DataJaringan->nilai_perolehan ?></td>
		      <td><?php echo $DataJaringan->gambar_jalan_img ?></td>
		      <td><?php echo $DataJaringan->pegawai_id ?></td>
		      <td><?php echo $DataJaringan->ruangan_id ?></td>
		      <td><?php echo $DataJaringan->kondisi_id ?></td>
		      <td><?php echo $DataJaringan->keterangan ?></td>	
                </tr>
                <?php
            }
            ?>
        </table>
    </body>
</html>
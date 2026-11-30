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
        <h2>Data_alat_bengkel List</h2>
        <table class="word-table" style="margin-bottom: 10px">
            <tr>
                <th>No</th>
		<th>Kode Alat Bengkel</th>
		<th>Kode Lokasi</th>
		<th>Shb Sub Sub Rincian Objek</th>
		<th>No Register</th>
		<th>Nama Alat Bengkel</th>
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
            foreach ($DataAlatBengkel_data as $DataAlatBengkel)
            {
                ?>
                <tr>
		      <td><?php echo ++$start ?></td>
		      <td><?php echo $DataAlatBengkel->kode_alat_bengkel ?></td>
		      <td><?php echo $DataAlatBengkel->kode_lokasi ?></td>
		      <td><?php echo $DataAlatBengkel->shb_sub_sub_rincian_objek_id ?></td>
		      <td><?php echo $DataAlatBengkel->no_register ?></td>
		      <td><?php echo $DataAlatBengkel->nama_alat_bengkel ?></td>
		      <td><?php echo $DataAlatBengkel->merk ?></td>
		      <td><?php echo $DataAlatBengkel->tipe ?></td>
		      <td><?php echo $DataAlatBengkel->bahan ?></td>
		      <td><?php echo $DataAlatBengkel->tahun_pembuatan ?></td>
		      <td><?php echo $DataAlatBengkel->tahun_perolehan ?></td>
		      <td><?php echo $DataAlatBengkel->jumlah ?></td>
		      <td><?php echo $DataAlatBengkel->satuan ?></td>
		      <td><?php echo $DataAlatBengkel->kondisi ?></td>
		      <td><?php echo $DataAlatBengkel->asal_usul ?></td>
		      <td><?php echo $DataAlatBengkel->nilai_baru ?></td>
		      <td><?php echo $DataAlatBengkel->nilai_perolehan ?></td>
		      <td><?php echo $DataAlatBengkel->gambar_barang_img ?></td>
		      <td><?php echo $DataAlatBengkel->pegawai_id ?></td>
		      <td><?php echo $DataAlatBengkel->ruangan_id ?></td>	
                </tr>
                <?php
            }
            ?>
        </table>
    </body>
</html>
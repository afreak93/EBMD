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
        <h2>Data_alat_keselamatan_kerja List</h2>
        <table class="word-table" style="margin-bottom: 10px">
            <tr>
                <th>No</th>
		<th>Kode Alat Keselamatan Kerja</th>
		<th>Kode Lokasi</th>
		<th>Shb Sub Sub Rincian Objek</th>
		<th>No Register</th>
		<th>Nama Alat Keselamatan Kerja</th>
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
            foreach ($DataAlatKeselamatanKerja_data as $DataAlatKeselamatanKerja)
            {
                ?>
                <tr>
		      <td><?php echo ++$start ?></td>
		      <td><?php echo $DataAlatKeselamatanKerja->kode_alat_keselamatan_kerja ?></td>
		      <td><?php echo $DataAlatKeselamatanKerja->kode_lokasi ?></td>
		      <td><?php echo $DataAlatKeselamatanKerja->shb_sub_sub_rincian_objek_id ?></td>
		      <td><?php echo $DataAlatKeselamatanKerja->no_register ?></td>
		      <td><?php echo $DataAlatKeselamatanKerja->nama_alat_keselamatan_kerja ?></td>
		      <td><?php echo $DataAlatKeselamatanKerja->merk ?></td>
		      <td><?php echo $DataAlatKeselamatanKerja->tipe ?></td>
		      <td><?php echo $DataAlatKeselamatanKerja->bahan ?></td>
		      <td><?php echo $DataAlatKeselamatanKerja->tahun_pembuatan ?></td>
		      <td><?php echo $DataAlatKeselamatanKerja->tahun_perolehan ?></td>
		      <td><?php echo $DataAlatKeselamatanKerja->jumlah ?></td>
		      <td><?php echo $DataAlatKeselamatanKerja->satuan ?></td>
		      <td><?php echo $DataAlatKeselamatanKerja->asal_usul ?></td>
		      <td><?php echo $DataAlatKeselamatanKerja->nilai_baru ?></td>
		      <td><?php echo $DataAlatKeselamatanKerja->nilai_perolehan ?></td>
		      <td><?php echo $DataAlatKeselamatanKerja->gambar_barang_img ?></td>
		      <td><?php echo $DataAlatKeselamatanKerja->pegawai_id ?></td>
		      <td><?php echo $DataAlatKeselamatanKerja->ruangan_id ?></td>
		      <td><?php echo $DataAlatKeselamatanKerja->kondisi_id ?></td>
		      <td><?php echo $DataAlatKeselamatanKerja->keterangan ?></td>	
                </tr>
                <?php
            }
            ?>
        </table>
    </body>
</html>
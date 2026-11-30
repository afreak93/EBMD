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
        <h2>Data_instalasi List</h2>
        <table class="word-table" style="margin-bottom: 10px">
            <tr>
                <th>No</th>
		<th>Kode Instalasi</th>
		<th>Kode Lokasi</th>
		<th>Shb Sub Sub Rincian Objek</th>
		<th>No Register</th>
		<th>Nama Instalasi</th>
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
            foreach ($DataInstalasi_data as $DataInstalasi)
            {
                ?>
                <tr>
		      <td><?php echo ++$start ?></td>
		      <td><?php echo $DataInstalasi->kode_instalasi ?></td>
		      <td><?php echo $DataInstalasi->kode_lokasi ?></td>
		      <td><?php echo $DataInstalasi->shb_sub_sub_rincian_objek_id ?></td>
		      <td><?php echo $DataInstalasi->no_register ?></td>
		      <td><?php echo $DataInstalasi->nama_instalasi ?></td>
		      <td><?php echo $DataInstalasi->letak ?></td>
		      <td><?php echo $DataInstalasi->kontruksi ?></td>
		      <td><?php echo $DataInstalasi->bahan ?></td>
		      <td><?php echo $DataInstalasi->panjang ?></td>
		      <td><?php echo $DataInstalasi->lebar ?></td>
		      <td><?php echo $DataInstalasi->tinggi ?></td>
		      <td><?php echo $DataInstalasi->tahun_pembuatan ?></td>
		      <td><?php echo $DataInstalasi->tahun_perolehan ?></td>
		      <td><?php echo $DataInstalasi->jumlah ?></td>
		      <td><?php echo $DataInstalasi->satuan ?></td>
		      <td><?php echo $DataInstalasi->asal_usul ?></td>
		      <td><?php echo $DataInstalasi->nilai_baru ?></td>
		      <td><?php echo $DataInstalasi->nilai_perolehan ?></td>
		      <td><?php echo $DataInstalasi->gambar_barang_img ?></td>
		      <td><?php echo $DataInstalasi->pegawai_id ?></td>
		      <td><?php echo $DataInstalasi->ruangan_id ?></td>
		      <td><?php echo $DataInstalasi->kondisi_id ?></td>
		      <td><?php echo $DataInstalasi->keterangan ?></td>	
                </tr>
                <?php
            }
            ?>
        </table>
    </body>
</html>
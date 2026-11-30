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
        <h2>Data_monumen List</h2>
        <table class="word-table" style="margin-bottom: 10px">
            <tr>
                <th>No</th>
		<th>Kode Monumen</th>
		<th>Kode Lokasi</th>
		<th>Shb Sub Sub Rincian Objek</th>
		<th>No Register</th>
		<th>Nama Monumen</th>
		<th>Letak</th>
		<th>Luastanah</th>
		<th>Luasbangunan</th>
		<th>Kontruksi</th>
		<th>Tingkat</th>
		<th>Pondasi</th>
		<th>Lantai</th>
		<th>Dinding</th>
		<th>Plafon</th>
		<th>Atap</th>
		<th>Tahun Pembuatan</th>
		<th>Tahun Perolehan</th>
		<th>Jumlah</th>
		<th>Satuan</th>
		<th>Asal Usul</th>
		<th>Nilai Baru</th>
		<th>Nilai Perolehan</th>
		<th>Gambar Monumen</th>
		<th>Pegawai</th>
		<th>Ruangan</th>
		<th>Kondisi</th>
		<th>Keterangan</th>
		
            </tr><?php
            foreach ($DataMonumen_data as $DataMonumen)
            {
                ?>
                <tr>
		      <td><?php echo ++$start ?></td>
		      <td><?php echo $DataMonumen->kode_monumen ?></td>
		      <td><?php echo $DataMonumen->kode_lokasi ?></td>
		      <td><?php echo $DataMonumen->shb_sub_sub_rincian_objek_id ?></td>
		      <td><?php echo $DataMonumen->no_register ?></td>
		      <td><?php echo $DataMonumen->nama_monumen ?></td>
		      <td><?php echo $DataMonumen->letak ?></td>
		      <td><?php echo $DataMonumen->luastanah ?></td>
		      <td><?php echo $DataMonumen->luasbangunan ?></td>
		      <td><?php echo $DataMonumen->kontruksi ?></td>
		      <td><?php echo $DataMonumen->tingkat ?></td>
		      <td><?php echo $DataMonumen->pondasi ?></td>
		      <td><?php echo $DataMonumen->lantai ?></td>
		      <td><?php echo $DataMonumen->dinding ?></td>
		      <td><?php echo $DataMonumen->plafon ?></td>
		      <td><?php echo $DataMonumen->atap ?></td>
		      <td><?php echo $DataMonumen->tahun_pembuatan ?></td>
		      <td><?php echo $DataMonumen->tahun_perolehan ?></td>
		      <td><?php echo $DataMonumen->jumlah ?></td>
		      <td><?php echo $DataMonumen->satuan ?></td>
		      <td><?php echo $DataMonumen->asal_usul ?></td>
		      <td><?php echo $DataMonumen->nilai_baru ?></td>
		      <td><?php echo $DataMonumen->nilai_perolehan ?></td>
		      <td><?php echo $DataMonumen->gambar_monumen_img ?></td>
		      <td><?php echo $DataMonumen->pegawai_id ?></td>
		      <td><?php echo $DataMonumen->ruangan_id ?></td>
		      <td><?php echo $DataMonumen->kondisi_id ?></td>
		      <td><?php echo $DataMonumen->keterangan ?></td>	
                </tr>
                <?php
            }
            ?>
        </table>
    </body>
</html>
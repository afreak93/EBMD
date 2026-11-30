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
        <h2>Data_tanah List</h2>
        <table class="word-table" style="margin-bottom: 10px">
            <tr>
                <th>No</th>
		<th>Kode Tanah</th>
		<th>Kode Lokasi</th>
		<th>Shb Sub Sub Rincian Objek</th>
		<th>No Register</th>
		<th>Nama Tanah</th>
		<th>Letak</th>
		<th>Luas Tanah</th>
		<th>Status Tanah</th>
		<th>No Sertifikat</th>
		<th>Tanggal Perolehan</th>
		<th>Penggunaan</th>
		<th>Nop</th>
		<th>Pemilik</th>
		<th>Area</th>
		<th>Batas Barat</th>
		<th>Batas Timur</th>
		<th>Batas Utara</th>
		<th>Batas Selatan</th>
		<th>Url Kordinat</th>
		<th>Tahun Perolehan</th>
		<th>Jumlah</th>
		<th>Satuan</th>
		<th>Asal Usul</th>
		<th>Nilai Baru</th>
		<th>Nilai Perolehan</th>
		<th>Gambar Tanah</th>
		<th>Pegawai</th>
		<th>Ruangan</th>
		<th>Keterangan</th>
		
            </tr><?php
            foreach ($DataTanah_data as $DataTanah)
            {
                ?>
                <tr>
		      <td><?php echo ++$start ?></td>
		      <td><?php echo $DataTanah->kode_tanah ?></td>
		      <td><?php echo $DataTanah->kode_lokasi ?></td>
		      <td><?php echo $DataTanah->shb_sub_sub_rincian_objek_id ?></td>
		      <td><?php echo $DataTanah->no_register ?></td>
		      <td><?php echo $DataTanah->nama_tanah ?></td>
		      <td><?php echo $DataTanah->letak ?></td>
		      <td><?php echo $DataTanah->luas_tanah ?></td>
		      <td><?php echo $DataTanah->status_tanah ?></td>
		      <td><?php echo $DataTanah->no_sertifikat ?></td>
		      <td><?php echo $DataTanah->tanggal_perolehan ?></td>
		      <td><?php echo $DataTanah->penggunaan ?></td>
		      <td><?php echo $DataTanah->nop ?></td>
		      <td><?php echo $DataTanah->pemilik ?></td>
		      <td><?php echo $DataTanah->area ?></td>
		      <td><?php echo $DataTanah->batas_barat ?></td>
		      <td><?php echo $DataTanah->batas_timur ?></td>
		      <td><?php echo $DataTanah->batas_utara ?></td>
		      <td><?php echo $DataTanah->batas_selatan ?></td>
		      <td><?php echo $DataTanah->url_kordinat ?></td>
		      <td><?php echo $DataTanah->tahun_perolehan ?></td>
		      <td><?php echo $DataTanah->jumlah ?></td>
		      <td><?php echo $DataTanah->satuan ?></td>
		      <td><?php echo $DataTanah->asal_usul ?></td>
		      <td><?php echo $DataTanah->nilai_baru ?></td>
		      <td><?php echo $DataTanah->nilai_perolehan ?></td>
		      <td><?php echo $DataTanah->gambar_tanah_img ?></td>
		      <td><?php echo $DataTanah->pegawai_id ?></td>
		      <td><?php echo $DataTanah->ruangan_id ?></td>
		      <td><?php echo $DataTanah->keterangan ?></td>	
                </tr>
                <?php
            }
            ?>
        </table>
    </body>
</html>
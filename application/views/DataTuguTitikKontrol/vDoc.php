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
        <h2>Data_tugu_titik_kontrol List</h2>
        <table class="word-table" style="margin-bottom: 10px">
            <tr>
                <th>No</th>
		<th>Kode Tugu Titik Kontrol</th>
		<th>Kode Lokasi</th>
		<th>Shb Sub Sub Rincian Objek</th>
		<th>No Register</th>
		<th>Nama Tugu Titik Kontrol</th>
		<th>Letak</th>
		<th>Luas Tanah</th>
		<th>Luas Bangunan</th>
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
		<th>Gambar</th>
		<th>Qrcode</th>
		<th>Pegawai</th>
		<th>Ruangan</th>
		<th>Kondisi</th>
		<th>Keterangan</th>
		<th>Status</th>
		
            </tr><?php
            foreach ($DataTuguTitikKontrol_data as $DataTuguTitikKontrol)
            {
                ?>
                <tr>
		      <td><?php echo ++$start ?></td>
		      <td><?php echo $DataTuguTitikKontrol->kode_tugu_titik_kontrol ?></td>
		      <td><?php echo $DataTuguTitikKontrol->kode_lokasi ?></td>
		      <td><?php echo $DataTuguTitikKontrol->shb_sub_sub_rincian_objek_id ?></td>
		      <td><?php echo $DataTuguTitikKontrol->no_register ?></td>
		      <td><?php echo $DataTuguTitikKontrol->nama_tugu_titik_kontrol ?></td>
		      <td><?php echo $DataTuguTitikKontrol->letak ?></td>
		      <td><?php echo $DataTuguTitikKontrol->luas_tanah ?></td>
		      <td><?php echo $DataTuguTitikKontrol->luas_bangunan ?></td>
		      <td><?php echo $DataTuguTitikKontrol->kontruksi ?></td>
		      <td><?php echo $DataTuguTitikKontrol->tingkat ?></td>
		      <td><?php echo $DataTuguTitikKontrol->pondasi ?></td>
		      <td><?php echo $DataTuguTitikKontrol->lantai ?></td>
		      <td><?php echo $DataTuguTitikKontrol->dinding ?></td>
		      <td><?php echo $DataTuguTitikKontrol->plafon ?></td>
		      <td><?php echo $DataTuguTitikKontrol->atap ?></td>
		      <td><?php echo $DataTuguTitikKontrol->tahun_pembuatan ?></td>
		      <td><?php echo $DataTuguTitikKontrol->tahun_perolehan ?></td>
		      <td><?php echo $DataTuguTitikKontrol->jumlah ?></td>
		      <td><?php echo $DataTuguTitikKontrol->satuan ?></td>
		      <td><?php echo $DataTuguTitikKontrol->asal_usul ?></td>
		      <td><?php echo $DataTuguTitikKontrol->nilai_baru ?></td>
		      <td><?php echo $DataTuguTitikKontrol->nilai_perolehan ?></td>
		      <td><?php echo $DataTuguTitikKontrol->gambar_img ?></td>
		      <td><?php echo $DataTuguTitikKontrol->qrcode ?></td>
		      <td><?php echo $DataTuguTitikKontrol->pegawai_id ?></td>
		      <td><?php echo $DataTuguTitikKontrol->ruangan_id ?></td>
		      <td><?php echo $DataTuguTitikKontrol->kondisi_id ?></td>
		      <td><?php echo $DataTuguTitikKontrol->keterangan ?></td>
		      <td><?php echo $DataTuguTitikKontrol->status ?></td>	
                </tr>
                <?php
            }
            ?>
        </table>
    </body>
</html>
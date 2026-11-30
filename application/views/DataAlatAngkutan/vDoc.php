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
        <h2>Data_alat_angkutan List</h2>
        <table class="word-table" style="margin-bottom: 10px">
            <tr>
                <th>No</th>
		<th>Kode Alat Angkutan</th>
		<th>Kode Lokasi</th>
		<th>Shb Sub Sub Rincian Objek</th>
		<th>Nama Alat Angkutan</th>
		<th>Merk</th>
		<th>Tipe</th>
		<th>Kapasitas Mesin</th>
		<th>Warna</th>
		<th>Nomor Rangka</th>
		<th>Nomor Mesin</th>
		<th>Tahun Pembuatan</th>
		<th>Tahun Perolehan</th>
		<th>Nomor Polisi</th>
		<th>Nomor Bpkb</th>
		<th>Tgl Bpkb</th>
		<th>Kondisi</th>
		<th>Asal Usul</th>
		<th>Nilai Baru</th>
		<th>Nilai Perolehan</th>
		<th>Gambar Barang</th>
		<th>Gambar Stnk</th>
		<th>Gambar Bpkb</th>
		<th>Satuan</th>
		<th>Pegawai</th>
		<th>Ruangan</th>
		
            </tr><?php
            foreach ($DataAlatAngkutan_data as $DataAlatAngkutan)
            {
                ?>
                <tr>
		      <td><?php echo ++$start ?></td>
		      <td><?php echo $DataAlatAngkutan->kode_alat_angkutan ?></td>
		      <td><?php echo $DataAlatAngkutan->kode_lokasi ?></td>
		      <td><?php echo $DataAlatAngkutan->shb_sub_sub_rincian_objek_id ?></td>
		      <td><?php echo $DataAlatAngkutan->nama_alat_angkutan ?></td>
		      <td><?php echo $DataAlatAngkutan->merk ?></td>
		      <td><?php echo $DataAlatAngkutan->tipe ?></td>
		      <td><?php echo $DataAlatAngkutan->kapasitas_mesin ?></td>
		      <td><?php echo $DataAlatAngkutan->warna ?></td>
		      <td><?php echo $DataAlatAngkutan->nomor_rangka ?></td>
		      <td><?php echo $DataAlatAngkutan->nomor_mesin ?></td>
		      <td><?php echo $DataAlatAngkutan->tahun_pembuatan ?></td>
		      <td><?php echo $DataAlatAngkutan->tahun_perolehan ?></td>
		      <td><?php echo $DataAlatAngkutan->nomor_polisi ?></td>
		      <td><?php echo $DataAlatAngkutan->nomor_bpkb ?></td>
		      <td><?php echo $DataAlatAngkutan->tgl_bpkb ?></td>
		      <td><?php echo $DataAlatAngkutan->kondisi ?></td>
		      <td><?php echo $DataAlatAngkutan->asal_usul ?></td>
		      <td><?php echo $DataAlatAngkutan->nilai_baru ?></td>
		      <td><?php echo $DataAlatAngkutan->nilai_perolehan ?></td>
		      <td><?php echo $DataAlatAngkutan->gambar_barang_img ?></td>
		      <td><?php echo $DataAlatAngkutan->gambar_stnk_img ?></td>
		      <td><?php echo $DataAlatAngkutan->gambar_bpkb_img ?></td>
		      <td><?php echo $DataAlatAngkutan->satuan ?></td>
		      <td><?php echo $DataAlatAngkutan->pegawai_id ?></td>
		      <td><?php echo $DataAlatAngkutan->ruangan_id ?></td>	
                </tr>
                <?php
            }
            ?>
        </table>
    </body>
</html>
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
        <h2>Data_bangunan_gedung List</h2>
        <table class="word-table" style="margin-bottom: 10px">
            <tr>
                <th>No</th>
		<th>Kode Bangunan Gedung</th>
		<th>Kode Lokasi</th>
		<th>Shb Sub Sub Rincian Objek</th>
		<th>No Register</th>
		<th>Nama Bangunan Gedung</th>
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
		<th>Pln</th>
		<th>Pam</th>
		<th>Telp</th>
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
            foreach ($DataBangunanGedung_data as $DataBangunanGedung)
            {
                ?>
                <tr>
		      <td><?php echo ++$start ?></td>
		      <td><?php echo $DataBangunanGedung->kode_bangunan_gedung ?></td>
		      <td><?php echo $DataBangunanGedung->kode_lokasi ?></td>
		      <td><?php echo $DataBangunanGedung->shb_sub_sub_rincian_objek_id ?></td>
		      <td><?php echo $DataBangunanGedung->no_register ?></td>
		      <td><?php echo $DataBangunanGedung->nama_bangunan_gedung ?></td>
		      <td><?php echo $DataBangunanGedung->letak ?></td>
		      <td><?php echo $DataBangunanGedung->luastanah ?></td>
		      <td><?php echo $DataBangunanGedung->luasbangunan ?></td>
		      <td><?php echo $DataBangunanGedung->kontruksi ?></td>
		      <td><?php echo $DataBangunanGedung->tingkat ?></td>
		      <td><?php echo $DataBangunanGedung->pondasi ?></td>
		      <td><?php echo $DataBangunanGedung->lantai ?></td>
		      <td><?php echo $DataBangunanGedung->dinding ?></td>
		      <td><?php echo $DataBangunanGedung->plafon ?></td>
		      <td><?php echo $DataBangunanGedung->atap ?></td>
		      <td><?php echo $DataBangunanGedung->pln ?></td>
		      <td><?php echo $DataBangunanGedung->pam ?></td>
		      <td><?php echo $DataBangunanGedung->telp ?></td>
		      <td><?php echo $DataBangunanGedung->tahun_pembuatan ?></td>
		      <td><?php echo $DataBangunanGedung->tahun_perolehan ?></td>
		      <td><?php echo $DataBangunanGedung->jumlah ?></td>
		      <td><?php echo $DataBangunanGedung->satuan ?></td>
		      <td><?php echo $DataBangunanGedung->asal_usul ?></td>
		      <td><?php echo $DataBangunanGedung->nilai_baru ?></td>
		      <td><?php echo $DataBangunanGedung->nilai_perolehan ?></td>
		      <td><?php echo $DataBangunanGedung->gambar_barang_img ?></td>
		      <td><?php echo $DataBangunanGedung->pegawai_id ?></td>
		      <td><?php echo $DataBangunanGedung->ruangan_id ?></td>
		      <td><?php echo $DataBangunanGedung->kondisi_id ?></td>
		      <td><?php echo $DataBangunanGedung->keterangan ?></td>	
                </tr>
                <?php
            }
            ?>
        </table>
    </body>
</html>
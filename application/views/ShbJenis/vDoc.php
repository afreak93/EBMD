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
        <h2>Shb_jenis List</h2>
        <table class="word-table" style="margin-bottom: 10px">
            <tr>
                <th>No</th>
		<th>Kd Shb Jenis</th>
		<th>Nama Shb Jenis</th>
		<th>Shb Kelompok</th>
		
            </tr><?php
            foreach ($ShbJenis_data as $ShbJenis)
            {
                ?>
                <tr>
		      <td><?php echo ++$start ?></td>
		      <td><?php echo $ShbJenis->kd_shb_jenis ?></td>
		      <td><?php echo $ShbJenis->nama_shb_jenis ?></td>
		      <td><?php echo $ShbJenis->shb_kelompok_id ?></td>	
                </tr>
                <?php
            }
            ?>
        </table>
    </body>
</html>
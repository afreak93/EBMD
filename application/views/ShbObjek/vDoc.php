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
        <h2>Shb_objek List</h2>
        <table class="word-table" style="margin-bottom: 10px">
            <tr>
                <th>No</th>
		<th>Kd Shb Objek</th>
		<th>Nama Shb Objek</th>
		<th>Shb Jenis</th>
		
            </tr><?php
            foreach ($ShbObjek_data as $ShbObjek)
            {
                ?>
                <tr>
		      <td><?php echo ++$start ?></td>
		      <td><?php echo $ShbObjek->kd_shb_objek ?></td>
		      <td><?php echo $ShbObjek->nama_shb_objek ?></td>
		      <td><?php echo $ShbObjek->shb_jenis_id ?></td>	
                </tr>
                <?php
            }
            ?>
        </table>
    </body>
</html>
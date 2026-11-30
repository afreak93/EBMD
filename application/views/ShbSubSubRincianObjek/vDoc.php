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
        <h2>Shb_sub_sub_rincian_objek List</h2>
        <table class="word-table" style="margin-bottom: 10px">
            <tr>
                <th>No</th>
		<th>Kd Shb Sub Sub Rincian Objek</th>
		<th>Nama Shb Sub Sub Rincian Objek</th>
		<th>Shb Sub Rincian Obyek</th>
		
            </tr><?php
            foreach ($ShbSubSubRincianObjek_data as $ShbSubSubRincianObjek)
            {
                ?>
                <tr>
		      <td><?php echo ++$start ?></td>
		      <td><?php echo $ShbSubSubRincianObjek->kd_shb_sub_sub_rincian_objek ?></td>
		      <td><?php echo $ShbSubSubRincianObjek->nama_shb_sub_sub_rincian_objek ?></td>
		      <td><?php echo $ShbSubSubRincianObjek->shb_sub_rincian_obyek_id ?></td>	
                </tr>
                <?php
            }
            ?>
        </table>
    </body>
</html>
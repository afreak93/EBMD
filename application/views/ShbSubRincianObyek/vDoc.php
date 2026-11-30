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
        <h2>Shb_sub_rincian_obyek List</h2>
        <table class="word-table" style="margin-bottom: 10px">
            <tr>
                <th>No</th>
		<th>Kd Shb Sub Rincian Obyek</th>
		<th>Nama Shb Sub Rincian Obyek</th>
		<th>Shb Rincian Objek</th>
		
            </tr><?php
            foreach ($ShbSubRincianObyek_data as $ShbSubRincianObyek)
            {
                ?>
                <tr>
		      <td><?php echo ++$start ?></td>
		      <td><?php echo $ShbSubRincianObyek->kd_shb_sub_rincian_obyek ?></td>
		      <td><?php echo $ShbSubRincianObyek->nama_shb_sub_rincian_obyek ?></td>
		      <td><?php echo $ShbSubRincianObyek->shb_rincian_objek_id ?></td>	
                </tr>
                <?php
            }
            ?>
        </table>
    </body>
</html>
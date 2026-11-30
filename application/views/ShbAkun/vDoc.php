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
        <h2>Shb_akun List</h2>
        <table class="word-table" style="margin-bottom: 10px">
            <tr>
                <th>No</th>
		<th>Kd Shb Akun</th>
		<th>Nama Shb Akun</th>
		
            </tr><?php
            foreach ($ShbAkun_data as $ShbAkun)
            {
                ?>
                <tr>
		      <td><?php echo ++$start ?></td>
		      <td><?php echo $ShbAkun->kd_shb_akun ?></td>
		      <td><?php echo $ShbAkun->nama_shb_akun ?></td>	
                </tr>
                <?php
            }
            ?>
        </table>
    </body>
</html>
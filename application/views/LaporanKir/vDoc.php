<!doctype html>
<html>
    <head>
        <title>harviacode.com - codeigniter crud generator</title>
        <link rel="stylesheet" href="<?php echo base_url('assets/front/css/bootstrap.min.css') ?>"/>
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
        
<?php
$categories = array(
            array('id'=>1,'category'=>'2309241107271230924110727108.png'),
            array('id'=>2,'category'=>'2309241108511230924110851637.png'),
            array('id'=>3,'category'=>'2309241114381230924111438120.png'),
            array('id'=>4,'category'=>'2309241107271230924110727108.png'),
            array('id'=>5,'category'=>'2309241107271230924110727108.png'),
            array('id'=>6,'category'=>'2309241107271230924110727108.png'));
$columns = 3;
$rows = ceil(count($categories) / $columns);

echo '<table width="30%">';

for ($row = 0; $row < $rows; $row++) {
    echo '<tr>';

    foreach ($categories as $k => $category) {?>
        <?php if ($k % $rows == $row) { ?>
        <td>
            <table border="1">
                <thead>
                    <tr>
                        <th colspan="2"><?= $category['category'];?></th>
                    </tr>
                </thead>
                <tbody>
                     <tr>
                        <td rowspan="2"><img class="btn no-space" style="max-width: 100px; max-height: 100px;" src="<?php echo load_image('qrbarang/'.$category['category']); ?>" alt="Image"></td>
                        <td>12.01.13.27.040100.01000.01000</td>
                    </tr>
                    <tr>
                        <td>12.01.13.27.040100.01000.01000</td>
                    </tr>
                </tbody>
            </table>
        </td>
        <?php } 
    }

    echo '</tr>';
}

echo '</table>';

?>
    </body>
</html>
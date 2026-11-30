<style  >
    table{ border-collapse:collapse; }
    tr:first-child td,
        tr td:first-child {
            font-weight: bold;
        }
td {
        border-style:solid;
        border-width:3px;
        border-color:#333333;
        padding:2px;
    }
</style>

<?php
$categories = $data_aset->num_rows();
$columns = $kolom;
$rows = ceil($categories / $columns);

echo '<table>';

for ($row = 0; $row < $rows; $row++) {
    echo '<tr>';

    foreach ($data_aset->result() as $k => $category) {?>
        <?php if ($k % $rows == $row) { ?>
        <td>
            <table  cellpadding="2" cellspacing="2">
               
                <tbody>
                     <tr>
                        <td rowspan="2"><img class="btn no-space" style="max-width: 70px; max-height: 70px;" src="<?php echo load_image($category->qrcode); ?>" alt="Image"></td>
                        <td align="center" valign="middle"><?= $category->label1;?></td>
                         <td rowspan="2"><img class="btn no-space" style="max-width: 70px; max-height: 70px;" src="<?php echo base_url('assets/global/img/sumenep.jpg')?>" alt="Image"></td>
                    </tr>
                    <tr>
                        <td align="center" valign="middle"><?= $category->label2;?></td>
                    </tr>
                     <tr>
                        <td align="center" valign="middle" colspan="3"><font style="font-family: Arial, Helvetica, sans-serif; font-size:70%">SEKRETARIAT DAERAH <?= $category->nama_lokasi;?></font> </td>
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
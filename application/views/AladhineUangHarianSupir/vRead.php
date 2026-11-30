<section class='content'>
    <div class='row'>
        <div class='col-xs-12'>
            <div class='portlet light'>
                <div class='portlet-title'>
                    <div class='caption'>
                        <?php echo btnBack() ?>
                        <span class='caption-subject bold'></span>
                    </div>
                    <div class="actions">
                        <?php echo btnEdit($row->id_aladhine_uang_harian_supir) ?>
                    </div>
                </div>
                <div class='portlet-body'>
                    <table class="table">
                        <tr>
                            <td>Wilayah</td>
                            <td><?php echo $row->wilayah; ?></td>
                        </tr>
                        <tr>
                            <td>Uang Harian</td>
                            <td><?php echo $row->uang_harian; ?></td>
                        </tr>
                        <tr>
                            <td>Uang Tambahan</td>
                            <td><?php echo $row->uang_tambahan; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
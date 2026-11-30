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
                        <?php echo btnEdit($row->id_shb_akun) ?>
                    </div>
                </div>
                <div class='portlet-body'>
                    <table class="table">
                        <tr>
                            <td>Kd Shb Akun</td>
                            <td><?php echo $row->kd_shb_akun; ?></td>
                        </tr>
                        <tr>
                            <td>Nama Shb Akun</td>
                            <td><?php echo $row->nama_shb_akun; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
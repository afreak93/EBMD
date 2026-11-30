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
                        <?php echo btnEdit($row->id_pemeliharaan_jenis) ?>
                    </div>
                </div>
                <div class='portlet-body'>
                    <table class="table">
                        <tr>
                            <td>Nama Pemeliharaan Jenis</td>
                            <td><?php echo $row->nama_pemeliharaan_jenis; ?></td>
                        </tr>
                        <tr>
                            <td>Waktu Perhari</td>
                            <td><?php echo $row->waktu_perhari; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
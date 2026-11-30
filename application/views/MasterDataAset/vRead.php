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
                        <?php echo btnEdit($row->id_master_data_aset) ?>
                    </div>
                </div>
                <div class='portlet-body'>
                    <table class="table">
                        <tr>
                            <td>Kode Data</td>
                            <td><?php echo $row->kode_data; ?></td>
                        </tr>
                        <tr>
                            <td>Nama Data Aset</td>
                            <td><?php echo $row->nama_data_aset; ?></td>
                        </tr>
                        <tr>
                            <td>Tipe Data</td>
                            <td><?php echo $row->tipe_data; ?></td>
                        </tr>
                        <tr>
                            <td>Keterangan</td>
                            <td><?php echo $row->keterangan; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
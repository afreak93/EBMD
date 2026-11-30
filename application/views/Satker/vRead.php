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
                        <?php echo btnEdit($row->id_satker) ?>
                    </div>
                </div>
                <div class='portlet-body'>
                    <table class="table">
                        <tr>
                            <td>Kode Sipd</td>
                            <td><?php echo $row->kode_sipd; ?></td>
                        </tr>
                        <tr>
                            <td>Nama Satker</td>
                            <td><?php echo $row->nama_satker; ?></td>
                        </tr>
                        <tr>
                            <td>Is Satker Pemkab</td>
                            <td><?php echo $row->is_satker_pemkab; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
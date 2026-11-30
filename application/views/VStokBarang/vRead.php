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
                        <?php echo btnEdit($row->) ?>
                    </div>
                </div>
                <div class='portlet-body'>
                    <table class="table">
                        <tr>
                            <td>Id Master Barang</td>
                            <td><?php echo $row->id_master_barang; ?></td>
                        </tr>
                        <tr>
                            <td>Kd Sku</td>
                            <td><?php echo $row->kd_sku; ?></td>
                        </tr>
                        <tr>
                            <td>Nm Barang</td>
                            <td><?php echo $row->nm_barang; ?></td>
                        </tr>
                        <tr>
                            <td>Stokbarang</td>
                            <td><?php echo $row->stokbarang; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
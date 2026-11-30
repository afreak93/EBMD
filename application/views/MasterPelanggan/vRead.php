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
                        <?php echo btnEdit($row->id_master_pelanggan) ?>
                    </div>
                </div>
                <div class='portlet-body'>
                    <table class="table">
                        <tr>
                            <td>Nik</td>
                            <td><?php echo $row->nik; ?></td>
                        </tr>
                        <tr>
                            <td>Nama</td>
                            <td><?php echo $row->nama; ?></td>
                        </tr>
                        <tr>
                            <td>Alamat</td>
                            <td><?php echo $row->alamat; ?></td>
                        </tr>
                        <tr>
                            <td>Telepon</td>
                            <td><?php echo $row->telepon; ?></td>
                        </tr>
                        <?php
                            $master_group_harga_id = $row->master_group_harga_id;
                            if (!empty($master_group_harga_id)) 
                            {
                                $master_group_harga_id_name = $this->masterGroupHargaModel->get($master_group_harga_id)->{$this->masterGroupHargaModel->label};
                            }
                            else
                            {
                                $master_group_harga_id_name = '';
                            }
                        ?>
                        <tr>
                            <td>Master Group Harga</td>
                            <td><?php echo $master_group_harga_id_name; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
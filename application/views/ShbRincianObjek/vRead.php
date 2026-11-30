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
                        <?php echo btnEdit($row->id_shb_rincian_objek) ?>
                    </div>
                </div>
                <div class='portlet-body'>
                    <table class="table">
                        <tr>
                            <td>Kd Shb Rincian Objek</td>
                            <td><?php echo $row->kd_shb_rincian_objek; ?></td>
                        </tr>
                        <tr>
                            <td>Nama Shb Rincian Objek</td>
                            <td><?php echo $row->nama_shb_rincian_objek; ?></td>
                        </tr>
                        <?php
                            $shb_objek_id = $row->shb_objek_id;
                            if (!empty($shb_objek_id)) 
                            {
                                $shb_objek_id_name = $this->shbObjekModel->get($shb_objek_id)->{$this->shbObjekModel->label};
                            }
                            else
                            {
                                $shb_objek_id_name = '';
                            }
                        ?>
                        <tr>
                            <td>Shb Objek</td>
                            <td><?php echo $shb_objek_id_name; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
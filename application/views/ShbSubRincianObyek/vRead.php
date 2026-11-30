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
                        <?php echo btnEdit($row->id_shb_sub_rincian_obyek) ?>
                    </div>
                </div>
                <div class='portlet-body'>
                    <table class="table">
                        <tr>
                            <td>Kd Shb Sub Rincian Obyek</td>
                            <td><?php echo $row->kd_shb_sub_rincian_obyek; ?></td>
                        </tr>
                        <tr>
                            <td>Nama Shb Sub Rincian Obyek</td>
                            <td><?php echo $row->nama_shb_sub_rincian_obyek; ?></td>
                        </tr>
                        <?php
                            $shb_rincian_objek_id = $row->shb_rincian_objek_id;
                            if (!empty($shb_rincian_objek_id)) 
                            {
                                $shb_rincian_objek_id_name = $this->shbRincianObjekModel->get($shb_rincian_objek_id)->{$this->shbRincianObjekModel->label};
                            }
                            else
                            {
                                $shb_rincian_objek_id_name = '';
                            }
                        ?>
                        <tr>
                            <td>Shb Rincian Objek</td>
                            <td><?php echo $shb_rincian_objek_id_name; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
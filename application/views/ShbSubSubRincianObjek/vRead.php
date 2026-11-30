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
                        <?php echo btnEdit($row->id_shb_sub_sub_rincian_objek) ?>
                    </div>
                </div>
                <div class='portlet-body'>
                    <table class="table">
                        <tr>
                            <td>Kd Shb Sub Sub Rincian Objek</td>
                            <td><?php echo $row->kd_shb_sub_sub_rincian_objek; ?></td>
                        </tr>
                        <tr>
                            <td>Nama Shb Sub Sub Rincian Objek</td>
                            <td><?php echo $row->nama_shb_sub_sub_rincian_objek; ?></td>
                        </tr>
                        <?php
                            $shb_sub_rincian_obyek_id = $row->shb_sub_rincian_obyek_id;
                            if (!empty($shb_sub_rincian_obyek_id)) 
                            {
                                $shb_sub_rincian_obyek_id_name = $this->shbSubRincianObjekModel->get($shb_sub_rincian_obyek_id)->{$this->shbSubRincianObjekModel->label};
                            }
                            else
                            {
                                $shb_sub_rincian_obyek_id_name = '';
                            }
                        ?>
                        <tr>
                            <td>Shb Sub Rincian Obyek</td>
                            <td><?php echo $shb_sub_rincian_obyek_id_name; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
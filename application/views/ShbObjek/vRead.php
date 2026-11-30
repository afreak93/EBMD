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
                        <?php echo btnEdit($row->id_shb_objek) ?>
                    </div>
                </div>
                <div class='portlet-body'>
                    <table class="table">
                        <tr>
                            <td>Kd Shb Objek</td>
                            <td><?php echo $row->kd_shb_objek; ?></td>
                        </tr>
                        <tr>
                            <td>Nama Shb Objek</td>
                            <td><?php echo $row->nama_shb_objek; ?></td>
                        </tr>
                        <?php
                            $shb_jenis_id = $row->shb_jenis_id;
                            if (!empty($shb_jenis_id)) 
                            {
                                $shb_jenis_id_name = $this->shbJenisModel->get($shb_jenis_id)->{$this->shbJenisModel->label};
                            }
                            else
                            {
                                $shb_jenis_id_name = '';
                            }
                        ?>
                        <tr>
                            <td>Shb Jenis</td>
                            <td><?php echo $shb_jenis_id_name; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
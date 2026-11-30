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
                        <?php echo btnEdit($row->id_shb_jenis) ?>
                    </div>
                </div>
                <div class='portlet-body'>
                    <table class="table">
                        <tr>
                            <td>Kd Shb Jenis</td>
                            <td><?php echo $row->kd_shb_jenis; ?></td>
                        </tr>
                        <tr>
                            <td>Nama Shb Jenis</td>
                            <td><?php echo $row->nama_shb_jenis; ?></td>
                        </tr>
                        <?php
                            $shb_kelompok_id = $row->shb_kelompok_id;
                            if (!empty($shb_kelompok_id)) 
                            {
                                $shb_kelompok_id_name = $this->shbKelompokModel->get($shb_kelompok_id)->{$this->shbKelompokModel->label};
                            }
                            else
                            {
                                $shb_kelompok_id_name = '';
                            }
                        ?>
                        <tr>
                            <td>Shb Kelompok</td>
                            <td><?php echo $shb_kelompok_id_name; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
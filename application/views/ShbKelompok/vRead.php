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
                        <?php echo btnEdit($row->id_shb_kelompok) ?>
                    </div>
                </div>
                <div class='portlet-body'>
                    <table class="table">
                        <tr>
                            <td>Kd Shb Kelompok</td>
                            <td><?php echo $row->kd_shb_kelompok; ?></td>
                        </tr>
                        <tr>
                            <td>Nama Shb Kelompok</td>
                            <td><?php echo $row->nama_shb_kelompok; ?></td>
                        </tr>
                        <?php
                            $shb_akun_id = $row->shb_akun_id;
                            if (!empty($shb_akun_id)) 
                            {
                                $shb_akun_id_name = $this->shbAkunModel->get($shb_akun_id)->{$this->shbAkunModel->label};
                            }
                            else
                            {
                                $shb_akun_id_name = '';
                            }
                        ?>
                        <tr>
                            <td>Shb Akun</td>
                            <td><?php echo $shb_akun_id_name; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
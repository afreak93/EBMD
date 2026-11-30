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
                        <?php echo btnEdit($row->id_tim_val_aset) ?>
                    </div>
                </div>
                <div class='portlet-body'>
                    <table class="table">
                        <?php
                            $master_lokasi_id = $row->master_lokasi_id;
                            if (!empty($master_lokasi_id)) 
                            {
                                $master_lokasi_id_name = $this->masterLokasiModel->get($master_lokasi_id)->{$this->masterLokasiModel->label};
                            }
                            else
                            {
                                $master_lokasi_id_name = '';
                            }
                        ?>
                        <tr>
                            <td>Master Lokasi</td>
                            <td><?php echo $master_lokasi_id_name; ?></td>
                        </tr>
                        <?php
                            $pegawai_id = $row->pegawai_id;
                            if (!empty($pegawai_id)) 
                            {
                                $pegawai_id_name = $this->pegawaiModel->get($pegawai_id)->{$this->pegawaiModel->label};
                            }
                            else
                            {
                                $pegawai_id_name = '';
                            }
                        ?>
                        <tr>
                            <td>Pegawai</td>
                            <td><?php echo $pegawai_id_name; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
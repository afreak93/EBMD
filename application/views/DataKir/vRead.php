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
                        <?php echo btnEdit($row->id_master_ruangan) ?>
                    </div>
                </div>
                <div class='portlet-body'>
                    <table class="table">
                        <tr>
                            <td>Nama Ruangan</td>
                            <td><?php echo $row->nama_ruangan; ?></td>
                        </tr>
                        <tr>
                            <td>Keterangan</td>
                            <td><?php echo $row->keterangan; ?></td>
                        </tr>
                        <?php $gambar_img = (isset($row)) ? $row->gambar_img : ''; ?>
                        <tr>
                            <td>Gambar</td>
                            <td>
                                <img class="btn no-space" style="max-width: 100px; max-height: 100px;" src="<?php echo load_image('uploads/temp/'.$gambar_img); ?>" alt="Image">
                            </td>
                        </tr>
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
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
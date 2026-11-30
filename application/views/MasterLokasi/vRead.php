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
                        <?php echo btnEdit($row->id_master_lokasi) ?>
                    </div>
                </div>
                <div class='portlet-body'>
                    <table class="table">
                        <tr>
                            <td>Nama Lokasi</td>
                            <td><?php echo $row->nama_lokasi; ?></td>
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
                            $satker_id = $row->satker_id;
                            if (!empty($satker_id)) 
                            {
                                $satker_id_name = $this->satkerModel->get($satker_id)->{$this->satkerModel->label};
                            }
                            else
                            {
                                $satker_id_name = '';
                            }
                        ?>
                        <tr>
                            <td>Satker</td>
                            <td><?php echo $satker_id_name; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
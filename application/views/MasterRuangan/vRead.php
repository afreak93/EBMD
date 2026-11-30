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
                        <?php $gambar_img = (isset($row)) ? $row->gambar_ruangan_img : ''; ?>
                        <tr>
                            <td>Gambar</td>
                            <td>
                                 <a data-fancybox="gallery" href="<?php echo load_image('master_ruangan_gambar_ruangan/'.$gambar_img); ?>">
                                <img class="btn no-space" style="max-width: 100px; max-height: 100px;" src="<?php echo load_image('master_ruangan_gambar_ruangan/'.$gambar_img); ?>" alt="Image">
                                    </a>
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
                            <td>Lokasi</td>
                            <td><?php echo $master_lokasi_id_name; ?></td>
                        </tr>
                         <?php
                            $pj_id = $row->penanggung_jawab;
                            if (!empty($pj_id)) 
                            {
                                $pj_name = $this->pegawaiModel->get($pj_id)->{$this->pegawaiModel->label};
                            }
                            else
                            {
                                $pj_name = '';
                            }
                        ?>
                        <tr>
                            <td>Penanggung Jawab</td>
                            <td><?php echo $pj_name; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
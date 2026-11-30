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
                       <!--  <?php echo btnEdit($row->id_pemeliharaan_transaksi) ?> -->
                    </div>
                </div>
                <div class='portlet-body'>
                    <table class="table">
                        <?php
                            $pemeliharaan_pengajuan_id = $row->pemeliharaan_pengajuan_id;
                            if (!empty($pemeliharaan_pengajuan_id)) 
                            {
                                $pemeliharaan_pengajuan_id_name = $this->pemeliharaanPengajuanModel->get($pemeliharaan_pengajuan_id)->{$this->pemeliharaanPengajuanModel->label};
                            }
                            else
                            {
                                $pemeliharaan_pengajuan_id_name = '';
                            }
                        ?>
                        <tr>
                            <td>Pemeliharaan Pengajuan</td>
                            <td><?php echo $pemeliharaan_pengajuan_id_name; ?></td>
                        </tr>
                        <?php
                            $transaksi_kendaraan_id = $row->transaksi_kendaraan_id;
                            if (!empty($transaksi_kendaraan_id)) 
                            {
                                $transaksi_kendaraan_id_name = $this->dataAlatAngkutanModel->get($transaksi_kendaraan_id)->{$this->dataAlatAngkutanModel->label};
                            }
                            else
                            {
                                $transaksi_kendaraan_id_name = '';
                            }
                        ?>
                        <tr>
                            <td>Transaksi Kendaraan</td>
                            <td><?php echo $transaksi_kendaraan_id_name; ?></td>
                        </tr>
                        <?php
                            $transaksi_pemeliharaan_jenis_id = $row->transaksi_pemeliharaan_jenis_id;
                            if (!empty($transaksi_pemeliharaan_jenis_id)) 
                            {
                                $transaksi_pemeliharaan_jenis_id_name = $this->pemeliharaanJenisModel->get($transaksi_pemeliharaan_jenis_id)->{$this->pemeliharaanJenisModel->label};
                            }
                            else
                            {
                                $transaksi_pemeliharaan_jenis_id_name = '';
                            }
                        ?>
                        <tr>
                            <td>Transaksi Pemeliharaan Jenis</td>
                            <td><?php echo $transaksi_pemeliharaan_jenis_id_name; ?></td>
                        </tr>
                        <tr>
                            <td>Tgl Transaksi</td>
                            <td><?php echo $row->tgl_transaksi; ?></td>
                        </tr>
                        <tr>
                            <td>Uraian</td>
                            <td><?php echo $row->uraian; ?></td>
                        </tr>
                        <tr>
                            <td>Jumlah</td>
                            <td><?php echo $row->jumlah; ?></td>
                        </tr>
                        <tr>
                            <td>No Polisi</td>
                            <td><?php echo $row->no_polisi; ?></td>
                        </tr>
                        <?php $bukti_transaksi_img = (isset($row)) ? $row->bukti_transaksi_img : ''; ?>
                        <tr>
                            <td>Bukti Transaksi</td>
                            <td>
                                <img class="btn no-space" style="max-width: 100px; max-height: 100px;" src="<?php echo load_image('uploads/temp/'.$bukti_transaksi_img); ?>" alt="Image">
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
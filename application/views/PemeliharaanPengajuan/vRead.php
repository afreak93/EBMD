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
                        <?php  if($row->status_pengajuan=='0') {echo btnEdit($row->id_pemeliharaan_pengajuan);}?>
                    </div>
                </div>
                <div class='portlet-body'>
                    <table class="table">
                        <tr>
                            <td>No Pengajuan</td>
                            <td><?php echo $row->no_pengajuan; ?></td>
                        </tr>
                        <?php
                            $kendaraan_id = $row->kendaraan_id;
                            if (!empty($kendaraan_id)) 
                            {
                                $kendaraan_id_name = $this->dataAlatAngkutanModel->get($kendaraan_id)->{$this->dataAlatAngkutanModel->nomor_polisi};
                            }
                            else
                            {
                                $kendaraan_id_name = '';
                            }
                        ?>
                        <tr>
                            <td>Kendaraan</td>
                            <td><?php echo $kendaraan_id_name; ?></td>
                        </tr>
                        <?php
                            $pemeliharaan_jenis_id = $row->pemeliharaan_jenis_id;
                            if (!empty($pemeliharaan_jenis_id)) 
                            {
                                $pemeliharaan_jenis_id_name = $this->pemeliharaanJenisModel->get($pemeliharaan_jenis_id)->{$this->pemeliharaanJenisModel->label};
                            }
                            else
                            {
                                $pemeliharaan_jenis_id_name = '';
                            }
                        ?>
                        <tr>
                            <td>Pemeliharaan Jenis</td>
                            <td><?php echo $pemeliharaan_jenis_id_name; ?></td>
                        </tr>
                        <tr>
                            <td>Tgl Pengajuan</td>
                            <td><?php echo $row->tgl_pengajuan; ?></td>
                        </tr>
                        <tr>
                            <td>Uraian</td>
                            <td><?php echo $row->uraian; ?></td>
                        </tr>
                        <tr>
                            <?php
                                if($row->status_pengajuan == '0'){
                                    $status_pengajuan='Dalam proses';
                                }elseif($row->status_pengajuan == '1'){
                                    $status_pengajuan='Disetujui';
                                }else{
                                    $status_pengajuan='Selesai';
                                }
                            ?>
                            <td>Status Pengajuan</td>
                            <td><?php echo $status_pengajuan; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
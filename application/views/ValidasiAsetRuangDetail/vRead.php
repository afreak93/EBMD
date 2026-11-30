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
                        <?php echo btnEdit($row->id_validasi_aset_ruang_detail) ?>
                    </div>
                </div>
                <div class='portlet-body'>
                    <table class="table">
                        <?php
                            $validasi_aset_ruang_id = $row->validasi_aset_ruang_id;
                            if (!empty($validasi_aset_ruang_id)) 
                            {
                                $validasi_aset_ruang_id_name = $this->validasiAsetRuangModel->get($validasi_aset_ruang_id)->{$this->validasiAsetRuangModel->label};
                            }
                            else
                            {
                                $validasi_aset_ruang_id_name = '';
                            }
                        ?>
                        <tr>
                            <td>Validasi Aset Ruang</td>
                            <td><?php echo $validasi_aset_ruang_id_name; ?></td>
                        </tr>
                        <tr>
                            <td>Qrcode Aset</td>
                            <td><?php echo $row->qrcode_aset; ?></td>
                        </tr>
                        <tr>
                            <td>Kondisi</td>
                            <td><?php echo $row->kondisi; ?></td>
                        </tr>
                        <tr>
                            <td>Ada</td>
                            <td><?php echo $row->ada; ?></td>
                        </tr>
                        <tr>
                            <td>Keterangan</td>
                            <td><?php echo $row->keterangan; ?></td>
                        </tr>
                        <tr>
                            <td>Foto</td>
                            <td><?php echo $row->foto; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
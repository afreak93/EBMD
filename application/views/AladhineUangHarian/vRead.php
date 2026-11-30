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
                        <?php echo btnEdit($row->id_aladhine_uang_harian) ?>
                    </div>
                </div>
                <div class='portlet-body'>
                    <table class="table">
                        <tr>
                            <td>Wilayah</td>
                            <td><?php echo $row->wilayah; ?></td>
                        </tr>
                        <tr>
                            <td>Luar Kota Pns</td>
                            <td><?php echo $row->luar_kota_pns; ?></td>
                        </tr>
                        <tr>
                            <td>Luar Kota Non Pns</td>
                            <td><?php echo $row->luar_kota_non_pns; ?></td>
                        </tr>
                        <tr>
                            <td>Dalam Kota</td>
                            <td><?php echo $row->dalam_kota; ?></td>
                        </tr>
                        <tr>
                            <td>Diklat</td>
                            <td><?php echo $row->diklat; ?></td>
                        </tr>
                        <?php
                            $aladhine_kategori_uang_harian_id = $row->aladhine_kategori_uang_harian_id;
                            if (!empty($aladhine_kategori_uang_harian_id)) 
                            {
                                $aladhine_kategori_uang_harian_id_name = $this->aladhineKategoriUangHarianModel->get($aladhine_kategori_uang_harian_id)->{$this->aladhineKategoriUangHarianModel->label};
                            }
                            else
                            {
                                $aladhine_kategori_uang_harian_id_name = '';
                            }
                        ?>
                        <tr>
                            <td>Aladhine Kategori Uang Harian</td>
                            <td><?php echo $aladhine_kategori_uang_harian_id_name; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
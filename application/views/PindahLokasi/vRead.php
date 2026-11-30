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
                        <?php echo btnEdit($row->id_data_alat_angkutan) ?>
                    </div>
                </div>
                <div class='portlet-body'>
                    <table class="table">
                        <tr>
                            <td>Kode Alat Angkutan</td>
                            <td><?php echo $row->kode_alat_angkutan; ?></td>
                        </tr>
                        <?php
                            $kode_lokasi = $row->kode_lokasi;
                            if (!empty($kode_lokasi)) 
                            {
                                $kode_lokasi_name = $this->masterLokasiModel->get($kode_lokasi)->{$this->masterLokasiModel->label};
                            }
                            else
                            {
                                $kode_lokasi_name = '';
                            }
                        ?>
                        <tr>
                            <td>Kode Lokasi</td>
                            <td><?php echo $kode_lokasi_name; ?></td>
                        </tr>
                        <?php
                            $shb_sub_sub_rincian_objek_id = $row->shb_sub_sub_rincian_objek_id;
                            if (!empty($shb_sub_sub_rincian_objek_id)) 
                            {
                                $shb_sub_sub_rincian_objek_id_name = $this->shbSubSubRincianObjekModel->get($shb_sub_sub_rincian_objek_id)->{$this->shbSubSubRincianObjekModel->label};
                            }
                            else
                            {
                                $shb_sub_sub_rincian_objek_id_name = '';
                            }
                        ?>
                        <tr>
                            <td>Shb Sub Sub Rincian Objek</td>
                            <td><?php echo $shb_sub_sub_rincian_objek_id_name; ?></td>
                        </tr>
                        <tr>
                            <td>Nama Alat Angkutan</td>
                            <td><?php echo $row->nama_alat_angkutan; ?></td>
                        </tr>
                        <tr>
                            <td>Merk</td>
                            <td><?php echo $row->merk; ?></td>
                        </tr>
                        <tr>
                            <td>Tipe</td>
                            <td><?php echo $row->tipe; ?></td>
                        </tr>
                        <tr>
                            <td>Kapasitas Mesin</td>
                            <td><?php echo $row->kapasitas_mesin; ?></td>
                        </tr>
                        <tr>
                            <td>Warna</td>
                            <td><?php echo $row->warna; ?></td>
                        </tr>
                        <tr>
                            <td>Nomor Rangka</td>
                            <td><?php echo $row->nomor_rangka; ?></td>
                        </tr>
                        <tr>
                            <td>Nomor Mesin</td>
                            <td><?php echo $row->nomor_mesin; ?></td>
                        </tr>
                        <tr>
                            <td>Tahun Pembuatan</td>
                            <td><?php echo $row->tahun_pembuatan; ?></td>
                        </tr>
                        <tr>
                            <td>Tahun Perolehan</td>
                            <td><?php echo $row->tahun_perolehan; ?></td>
                        </tr>
                        <tr>
                            <td>Nomor Polisi</td>
                            <td><?php echo $row->nomor_polisi; ?></td>
                        </tr>
                        <tr>
                            <td>Nomor Bpkb</td>
                            <td><?php echo $row->nomor_bpkb; ?></td>
                        </tr>
                        <tr>
                            <td>Tgl Bpkb</td>
                            <td><?php echo $row->tgl_bpkb; ?></td>
                        </tr>
                        <tr>
                            <td>Kondisi</td>
                            <td><?php echo $row->kondisi; ?></td>
                        </tr>
                        <tr>
                            <td>Asal Usul</td>
                            <td><?php echo $row->asal_usul; ?></td>
                        </tr>
                        <tr>
                            <td>Nilai Baru</td>
                            <td><?php echo $row->nilai_baru; ?></td>
                        </tr>
                        <tr>
                            <td>Nilai Perolehan</td>
                            <td><?php echo $row->nilai_perolehan; ?></td>
                        </tr>
                        <?php $gambar_barang_img = (isset($row)) ? $row->gambar_barang_img : ''; ?>

                        <tr>
                            <td>Gambar Barang</td>
                            <td>
                               <a data-fancybox="gallery" href="<?php echo load_image('data_alat_angkutan_gambar_barang/'.$gambar_barang_img); ?>">
                                <img class="btn no-space" style="max-width: 100px; max-height: 100px;" src="<?php echo load_image('data_alat_angkutan_gambar_barang/'.$gambar_barang_img); ?>" alt="Image">
                                    </a>
                            </td>
                        </tr>
                        <?php  $gambar_stnk_img = (isset($row)) ? $row->gambar_stnk_img : ''; ?>
                        <tr>
                            <td>Gambar Stnk</td>
                            <td>
                                <a data-fancybox="gallery" href="<?php echo load_image('data_alat_angkutan_gambar_barang/'.$gambar_stnk_img); ?>">
                                <img class="btn no-space" style="max-width: 100px; max-height: 100px;" src="<?php echo load_image('data_alat_angkutan_gambar_barang/'.$gambar_stnk_img); ?>" alt="Image">
                                </a>
                            </td>
                        </tr>
                        <?php $gambar_bpkb_img = (isset($row)) ? $row->gambar_bpkb_img : ''; ?>
                        <tr>
                            <td>Gambar Bpkb</td>
                            <td>
                                   <a data-fancybox="gallery" href="<?php echo load_image('data_alat_angkutan_gambar_barang/'.$gambar_bpkb_img); ?>">
                                <img class="btn no-space" style="max-width: 100px; max-height: 100px;" src="<?php echo load_image('data_alat_angkutan_gambar_barang/'.$gambar_bpkb_img); ?>" alt="Image">
                                    </a>
                            </td>
                        </tr>
                        <tr>
                            <td>Satuan</td>
                            <td><?php echo $row->satuan; ?></td>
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
                        <?php
                            $ruangan_id = $row->ruangan_id;
                            if (!empty($ruangan_id)) 
                            {
                                $ruangan_id_name = $this->masterRuanganModel->get($ruangan_id)->{$this->masterRuanganModel->label};
                            }
                            else
                            {
                                $ruangan_id_name = '';
                            }
                        ?>
                        <tr>
                            <td>Ruangan</td>
                            <td><?php echo $ruangan_id_name; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
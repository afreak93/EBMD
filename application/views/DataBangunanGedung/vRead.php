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
                        <?php echo btnEdit($row->id_data_bangunan_gedung) ?>
                    </div>
                </div>
                <div class='portlet-body'>
                    <table class="table">
                        <tr>
                            <?php $qrcode = (isset($row)) ? $row->qrcode: ''; ?>
                            <td rowspan="27" align="center">  
                                <a data-fancybox="gallery" href="<?php echo load_image('qrbarang/'.$qrcode); ?>">
                                <img class="btn no-space" style="max-width: 100px; max-height: 100px;" src="<?php echo load_image('qrbarang/'.$qrcode); ?>" alt="Image">
                                    </a>
                            </td>
                            <td>Kode Bangunan Gedung</td>
                            <td><?php echo $row->kode_bangunan_gedung; ?></td>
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
                            <td>No Register</td>
                            <td><?php echo $row->no_register; ?></td>
                        </tr>
                        <tr>
                            <td>Nama Bangunan Gedung</td>
                            <td><?php echo $row->nama_bangunan_gedung; ?></td>
                        </tr>
                        <tr>
                            <td>Letak</td>
                            <td><?php echo $row->letak; ?></td>
                        </tr>
                        <tr>
                            <td>Luastanah</td>
                            <td><?php echo $row->luas_tanah; ?></td>
                        </tr>
                        <tr>
                            <td>Luasbangunan</td>
                            <td><?php echo $row->luas_bangunan; ?></td>
                        </tr>
                        <tr>
                            <td>Kontruksi</td>
                            <td><?php echo $row->kontruksi; ?></td>
                        </tr>
                        <tr>
                            <td>Tingkat</td>
                            <td><?php echo $row->tingkat; ?></td>
                        </tr>
                        <tr>
                            <td>Pondasi</td>
                            <td><?php echo $row->pondasi; ?></td>
                        </tr>
                        <tr>
                            <td>Lantai</td>
                            <td><?php echo $row->lantai; ?></td>
                        </tr>
                        <tr>
                            <td>Dinding</td>
                            <td><?php echo $row->dinding; ?></td>
                        </tr>
                        <tr>
                            <td>Plafon</td>
                            <td><?php echo $row->plafon; ?></td>
                        </tr>
                        <tr>
                            <td>Atap</td>
                            <td><?php echo $row->atap; ?></td>
                        </tr>
                        <tr>
                            <td>Pln</td>
                            <td><?php echo $row->pln; ?></td>
                        </tr>
                        <tr>
                            <td>Pam</td>
                            <td><?php echo $row->pam; ?></td>
                        </tr>
                        <tr>
                            <td>Telp</td>
                            <td><?php echo $row->telp; ?></td>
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
                            <td>Jumlah</td>
                            <td><?php echo $row->jumlah; ?></td>
                        </tr>
                        <tr>
                            <td>Satuan</td>
                            <td><?php echo $row->satuan; ?></td>
                        </tr>
                        <tr>
                           <?php
                                $asal_usul = $row->asal_usul;
                                if (!empty($asal_usul)) 
                                {
                                    $asal_usul_name = $this->masterAsalUsulModel->get($asal_usul)->{$this->masterAsalUsulModel->label};
                                }
                                else
                                {
                                    $asal_usul_name = '';
                                }
                            ?>
                            <td>Asal Usul</td>
                            <td><?php echo $asal_usul_name; ?></td>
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
                                 <a data-fancybox="gallery" href="<?php echo load_image('data_bangunan_gedung_gambar_barang/'.$gambar_barang_img); ?>">
                                <img class="btn no-space" style="max-width: 100px; max-height: 100px;" src="<?php echo load_image('data_bangunan_gedung_gambar_barang/'.$gambar_barang_img); ?>" alt="Image">
                                    </a>
                            </td>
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
                        <?php
                            $kondisi_id = $row->kondisi_id;
                            if (!empty($kondisi_id)) 
                            {
                                $kondisi_id_name = $this->masterKondisiModel->get($kondisi_id)->{$this->masterKondisiModel->label};
                            }
                            else
                            {
                                $kondisi_id_name = '';
                            }
                        ?>
                        <tr>
                            <td>Kondisi</td>
                            <td><?php echo $kondisi_id_name; ?></td>
                        </tr>
                        <tr>
                            <td>Keterangan</td>
                            <td><?php echo $row->keterangan; ?></td>
                        </tr>
                        <tr>
                            <?php
                                $status = $row->status;
                                if (!empty($status)) 
                                {
                                    $status_name = $this->masterStatusBarangModel->get($status)->{$this->masterStatusBarangModel->label};
                                }
                                else
                                {
                                    $status_name = '';
                                }
                            ?>
                            <td>Status</td>
                            <td><?php echo $status_name; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
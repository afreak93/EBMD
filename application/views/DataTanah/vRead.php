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
                        <?php echo btnEdit($row->id_data_tanah) ?>
                    </div>
                </div>
                <div class='portlet-body'>
                    <table class="table">
                        <tr>
                            <td>Kode Tanah</td>
                            <td><?php echo $row->kode_tanah; ?></td>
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
                            <td>Nama Tanah</td>
                            <td><?php echo $row->nama_tanah; ?></td>
                        </tr>
                        <tr>
                            <td>Letak</td>
                            <td><?php echo $row->letak; ?></td>
                        </tr>
                        <tr>
                            <td>Luas Tanah</td>
                            <td><?php echo $row->luas_tanah; ?></td>
                        </tr>
                        <?php
                            $status_tanah = $row->status_tanah;
                            if (!empty($status_tanah)) 
                            {
                                $status_tanah_name = $this->masterStatusTanahModel->get($status_tanah)->{$this->masterStatusTanahModel->label};
                            }
                            else
                            {
                                $status_tanah_name = '';
                            }
                        ?>
                        <tr>
                            <td>Status Tanah</td>
                            <td><?php echo $status_tanah_name; ?></td>
                        </tr>
                        <tr>
                            <td>No Sertifikat</td>
                            <td><?php echo $row->no_sertifikat; ?></td>
                        </tr>
                        <tr>
                            <td>Tanggal Perolehan</td>
                            <td><?php echo $row->tanggal_perolehan; ?></td>
                        </tr>
                        <tr>
                            <td>Penggunaan</td>
                            <td><?php echo $row->penggunaan; ?></td>
                        </tr>
                        <tr>
                            <td>Nop</td>
                            <td><?php echo $row->nop; ?></td>
                        </tr>
                        <tr>
                            <td>Pemilik</td>
                            <td><?php echo $row->pemilik; ?></td>
                        </tr>
                        <?php
                            $area = $row->area;
                            if (!empty($area)) 
                            {
                                $area_name = $this->masterAreaModel->get($area)->{$this->masterAreaModel->label};
                            }
                            else
                            {
                                $area_name = '';
                            }
                        ?>
                        <tr>
                            <td>Area</td>
                            <td><?php echo $area_name; ?></td>
                        </tr>
                        <tr>
                            <td>Batas Barat</td>
                            <td><?php echo $row->batas_barat; ?></td>
                        </tr>
                        <tr>
                            <td>Batas Timur</td>
                            <td><?php echo $row->batas_timur; ?></td>
                        </tr>
                        <tr>
                            <td>Batas Utara</td>
                            <td><?php echo $row->batas_utara; ?></td>
                        </tr>
                        <tr>
                            <td>Batas Selatan</td>
                            <td><?php echo $row->batas_selatan; ?></td>
                        </tr>
                        <tr>
                            <td>Url Kordinat</td>
                            <td><?php echo $row->url_kordinat; ?></td>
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
                        <?php $gambar_tanah_img = (isset($row)) ? $row->gambar_tanah_img : ''; ?>
                        <tr>
                            <td>Gambar Tanah</td>
                            <td>
                                 <a data-fancybox="gallery" href="<?php echo load_image('data_tanah_gambar_tanah/'.$gambar_tanah_img); ?>">
                                <img class="btn no-space" style="max-width: 100px; max-height: 100px;" src="<?php echo load_image('data_tanah_gambar_tanah/'.$gambar_tanah_img); ?>" alt="Image">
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
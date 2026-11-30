<div class='row'>
    <div class='col-md-12'>
        <div class='portlet light'>
            <div class='portlet-title'>
                <div class='caption'>
                    <?php echo btnBack() ?>
                    <span class='caption-subject bold '>Edit Data</span>
                </div>
            </div>
            <div class='portlet-body form'>
            
                <?php echo form_open_multipart($action, 'id="input-form" class="form-horizontal"'); ?>
                    
                    <div class='form-body'> 

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Kode Alat Keselamatan Kerja</label>
                                    <div class='col-md-9'>
                                        <input readonly type="text" class="form-control" name="kode_alat_keselamatan_kerja" id="kode_alat_keselamatan_kerja" placeholder="Kode Alat Keselamatan Kerja" value="<?php echo $row->kode_alat_keselamatan_kerja ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Kode Lokasi</label>
                                    <div class='col-md-9'>
                                        <?php
                                            $kode_lokasi = $row->kode_lokasi;
                                            $kode_lokasi_name = '';                                            
                                            if (!empty($kode_lokasi))
                                                $kode_lokasi_name = $this->masterLokasiModel->get($kode_lokasi)->{$this->masterLokasiModel->label};
                                        ?>
                                        <select name='kode_lokasi' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/masterLokasiModel') ?>'>
                                            <option value="<?php echo $kode_lokasi ?>" selected="selected"><?php echo $kode_lokasi_name ?></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Shb Sub Sub Rincian Objek</label>
                                    <div class='col-md-9'>
                                        <?php
                                            $shb_sub_sub_rincian_objek_id = $row->shb_sub_sub_rincian_objek_id;
                                            $shb_sub_sub_rincian_objek_id_name = '';                                            
                                            if (!empty($shb_sub_sub_rincian_objek_id))
                                                $shb_sub_sub_rincian_objek_id_name = $this->shbSubSubRincianObjekModel->get($shb_sub_sub_rincian_objek_id)->{$this->shbSubSubRincianObjekModel->label};
                                        ?>
                                        <select name='shb_sub_sub_rincian_objek_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/shbSubSubRincianObjekModel') ?>'>
                                            <option value="<?php echo $shb_sub_sub_rincian_objek_id ?>" selected="selected"><?php echo $shb_sub_sub_rincian_objek_id_name ?></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>No Register</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="no_register" id="no_register" placeholder="No Register" value="<?php echo $row->no_register ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Nama Alat Keselamatan Kerja</label>
                                    <div class='col-md-9'>
                                        <input readonly type="text" class="form-control" name="nama_alat_keselamatan_kerja" id="nama_alat_keselamatan_kerja" placeholder="Nama Alat Keselamatan Kerja" value="<?php echo $row->nama_alat_keselamatan_kerja ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Merk</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="merk" id="merk" placeholder="Merk" value="<?php echo $row->merk ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Tipe</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="tipe" id="tipe" placeholder="Tipe" value="<?php echo $row->tipe ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Bahan</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="bahan" id="bahan" placeholder="Bahan" value="<?php echo $row->bahan ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Tahun Pembuatan</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="tahun_pembuatan" id="tahun_pembuatan" placeholder="Tahun Pembuatan" value="<?php echo $row->tahun_pembuatan ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Tahun Perolehan</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="tahun_perolehan" id="tahun_perolehan" placeholder="Tahun Perolehan" value="<?php echo $row->tahun_perolehan ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Jumlah</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control mask-number" name="jumlah" id="jumlah" placeholder="Jumlah" value="<?php echo $row->jumlah ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Satuan</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="satuan" id="satuan" placeholder="Satuan" value="<?php echo $row->satuan ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                              <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Asal Usul</label>
                                    <div class='col-md-9'>
                                    <?php
                                            $kode_asal_usul = $row->asal_usul;
                                            $kode_asal_usul_name = '';                                            
                                            if (!empty($kode_asal_usul))
                                                $kode_asal_usul_name = $this->masterAsalUsulModel->get($kode_asal_usul)->{$this->masterAsalUsulModel->label};
                                        ?>
                                        <select name='asal_usul' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/masterAsalUsulModel') ?>'>
                                            <option value="<?php echo $kode_asal_usul ?>" selected="selected"><?php echo $kode_asal_usul_name ?></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Nilai Baru</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="nilai_baru" id="nilai_baru" placeholder="Nilai Baru" value="<?php echo $row->nilai_baru ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Nilai Perolehan</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="nilai_perolehan" id="nilai_perolehan" placeholder="Nilai Perolehan" value="<?php echo $row->nilai_perolehan ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'> Gambar Barang</label>
                                    <div class='col-md-9'>
                                        <?php $gambar_barang_img = $row->gambar_barang_img ?>
                                        <div class="fileinput fileinput-new" data-provides="fileinput">
                                            <div class="fileinput-preview thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                                                <img src="<?php echo load_image("data_alat_keselamatan_kerja_gambar_barang/".$gambar_barang_img, "thumb") ?>" alt="">
                                            </div>
                                            <div>
                                                <span class="btn blue btn-outline btn-file">
                                                    <span class="fileinput-new"> Select image </span>
                                                    <span class="fileinput-exists"> Change </span>
                                                    <input type="file" name="image" value=""> </span>
                                                <a href="javascript:;" class="btn red fileinput-exists" data-dismiss="fileinput"> Remove </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Pegawai</label>
                                    <div class='col-md-9'>
                                        <?php
                                            $pegawai_id = $row->pegawai_id;
                                            $pegawai_id_name = '';                                            
                                            if (!empty($pegawai_id))
                                                $pegawai_id_name = $this->pegawaiModel->get($pegawai_id)->{$this->pegawaiModel->label};
                                        ?>
                                        <?php if($this->jwt->wilayah_id == '1' || $this->jwt->wilayah_id=='401000000010007' ) { ?>
                                        <select name='pegawai_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/pegawaiModel') ?>'>
                                            <option value="<?php echo $pegawai_id ?>" selected="selected"><?php echo $pegawai_id_name ?></option>
                                        </select>
                                        <?php }else { ?>
                                        <select name='pegawai_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/ddPegawai/'.$this->jwt->wilayah_id) ?>'>
                                            <option value="<?php echo $pegawai_id ?>" selected="selected"><?php echo $pegawai_id_name ?></option>
                                        </select>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Ruangan</label>
                                    <div class='col-md-9'>
                                        <?php
                                            $ruangan_id = $row->ruangan_id;
                                            $ruangan_id_name = '';                                            
                                            if (!empty($ruangan_id))
                                                $ruangan_id_name = $this->masterRuanganModel->get($ruangan_id)->{$this->masterRuanganModel->label};
                                        ?>
                                        <select name='ruangan_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/ddRuangan/'.$this->jwt->wilayah_id) ?>'>
                                            <option value="<?php echo $ruangan_id ?>" selected="selected"><?php echo $ruangan_id_name ?></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Kondisi</label>
                                    <div class='col-md-9'>
                                        <?php
                                            $kondisi_id = $row->kondisi_id;
                                            $kondisi_id_name = '';                                            
                                            if (!empty($kondisi_id))
                                                $kondisi_id_name = $this->masterKondisiModel->get($kondisi_id)->{$this->masterKondisiModel->label};
                                        ?>
                                        <select name='kondisi_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/masterKondisiModel') ?>'>
                                            <option value="<?php echo $kondisi_id ?>" selected="selected"><?php echo $kondisi_id_name ?></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Keterangan</label>
                                    <div class='col-md-9'>
                                        <textarea class="form-control" rows="3" name="keterangan" id="keterangan" placeholder="Keterangan"><?php echo $row->keterangan ?></textarea>
                                    </div>
                                    </div>
                            </div>
                            
                        </div>
                        <div class="row">
                             <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Status</label>
                                    <div class='col-md-9'>
                                        <?php
                                            $status_id = $row->status;
                                            $status_name = '';                                            
                                            if (!empty($status_id))
                                                $status_name = $this->masterStatusBarangModel->get($status_id)->{$this->masterStatusBarangModel->label};
                                        ?>
                                        <select name='status' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/masterStatusBarangModel') ?>'>
                                            <option value="<?php echo $status_id ?>" selected="selected"><?php echo $status_name ?></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Status Label</label>
                                    <div class='col-md-9'>
                                        <select name="status_label" class="form-control">
                                            <option value="">-- Pilih Status --</option>
                                            <option value="0" <?php echo ($row->status_label == 0 ? 'selected' : '') ?>>
                                                Belum Label
                                            </option>
                                            <option value="1" <?php echo ($row->status_label == 1 ? 'selected' : '') ?>>
                                                Sudah Label
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <input type="hidden" name="id_data_alat_keselamatan_kerja" value="<?php echo $id_data_alat_keselamatan_kerja; ?>" />
            
                    </div>
            
                    <div class='form-actions'>
                        <div class='row'>
                            <div class='col-md-offset-5 col-md-7'>
                                <button type='submit' class='btn blue btn-circle btn-outline' > Simpan Perubahan  </button>
                            </div>
                        </div>
                    </div>
                        
                <?php echo form_close() ?>
                    
            </div>
        </div>
    </div>
</div>
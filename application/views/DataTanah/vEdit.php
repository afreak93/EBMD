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
                                    <label class='col-md-3 control-label'>Kode Tanah</label>
                                    <div class='col-md-9'>
                                        <input readonly type="text" class="form-control" name="kode_tanah" id="kode_tanah" placeholder="Kode Tanah" value="<?php echo $row->kode_tanah ?>" />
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
                                    <label class='col-md-3 control-label'>Nama Tanah</label>
                                    <div class='col-md-9'>
                                        <input readonly type="text" class="form-control" name="nama_tanah" id="nama_tanah" placeholder="Nama Tanah" value="<?php echo $row->nama_tanah ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Letak</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="letak" id="letak" placeholder="Letak" value="<?php echo $row->letak ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Luas Tanah</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="luas_tanah" id="luas_tanah" placeholder="Luas Tanah" value="<?php echo $row->luas_tanah ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Status Tanah</label>
                                    <div class='col-md-9'>
                                        <?php
                                            $status_tanah = $row->status_tanah;
                                            $status_tanah_name = '';                                            
                                            if (!empty($status_tanah))
                                                $status_tanah_name = $this->masterStatusTanahModel->get($status_tanah)->{$this->masterStatusTanahModel->label};
                                        ?>
                                        <select name='status_tanah' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/masterStatusTanahModel') ?>'>
                                            <option value="<?php echo $status_tanah ?>" selected="selected"><?php echo $status_tanah_name ?></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>No Sertifikat</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="no_sertifikat" id="no_sertifikat" placeholder="No Sertifikat" value="<?php echo $row->no_sertifikat ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Tanggal Perolehan</label>
                                    <div class='col-md-9'>
                                        <div class='input-group date date-picker' >
                                            <span class='input-group-btn'>
                                                <button class='btn default' type='button'>
                                                    <i class='fa fa-calendar'></i> </button>
                                            </span>
                                            <input type='text' class='form-control ' readonly name="tanggal_perolehan" value="<?php echo id_date($row->tanggal_perolehan) ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Penggunaan</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="penggunaan" id="penggunaan" placeholder="Penggunaan" value="<?php echo $row->penggunaan ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Nop</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="nop" id="nop" placeholder="Nop" value="<?php echo $row->nop ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Pemilik</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="pemilik" id="pemilik" placeholder="Pemilik" value="<?php echo $row->pemilik ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Area</label>
                                    <div class='col-md-9'>
                                        <?php
                                            $area = $row->area;
                                            $area_name = '';                                            
                                            if (!empty($area))
                                                $area_name = $this->masterAreaModel->get($area)->{$this->masterAreaModel->label};
                                        ?>
                                        <select name='area' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/masterAreaModel') ?>'>
                                            <option value="<?php echo $area ?>" selected="selected"><?php echo $area_name ?></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Batas Barat</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="batas_barat" id="batas_barat" placeholder="Batas Barat" value="<?php echo $row->batas_barat ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Batas Timur</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="batas_timur" id="batas_timur" placeholder="Batas Timur" value="<?php echo $row->batas_timur ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Batas Utara</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="batas_utara" id="batas_utara" placeholder="Batas Utara" value="<?php echo $row->batas_utara ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Batas Selatan</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="batas_selatan" id="batas_selatan" placeholder="Batas Selatan" value="<?php echo $row->batas_selatan ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Url Kordinat</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="url_kordinat" id="url_kordinat" placeholder="Url Kordinat" value="<?php echo $row->url_kordinat ?>" />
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
                                    <label class='col-md-3 control-label'> Gambar Tanah</label>
                                    <div class='col-md-9'>
                                        <?php $gambar_tanah_img = $row->gambar_tanah_img ?>
                                        <div class="fileinput fileinput-new" data-provides="fileinput">
                                            <div class="fileinput-preview thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                                                <img src="<?php echo load_image("data_tanah_gambar_tanah/".$gambar_tanah_img, "thumb") ?>" alt="">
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
                                        <select name='pegawai_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/ddPegawai/'.$this->jwt->wilayah_id) ?>'>
                                            <option value="<?php echo $pegawai_id ?>" selected="selected"><?php echo $pegawai_id_name ?></option>
                                        </select>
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
                                    <label class='col-md-3 control-label'>Keterangan</label>
                                    <div class='col-md-9'>
                                        <textarea class="form-control" rows="3" name="keterangan" id="keterangan" placeholder="Keterangan"><?php echo $row->keterangan ?></textarea>
                                    </div>
                                    </div>
                            </div>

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
                            
                        </div>

                        <input type="hidden" name="id_data_tanah" value="<?php echo $id_data_tanah; ?>" />
            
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
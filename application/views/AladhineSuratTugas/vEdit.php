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
            
                <?php echo form_open($action, 'id="input-form" class="form-horizontal"'); ?>
                    
                    <div class='form-body'> 

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>No Surat</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="no_surat" id="no_surat" placeholder="No Surat" value="<?php echo $row->no_surat ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Tgl Surat</label>
                                    <div class='col-md-9'>
                                        <div class='input-group date date-picker' >
                                            <span class='input-group-btn'>
                                                <button class='btn default' type='button'>
                                                    <i class='fa fa-calendar'></i> </button>
                                            </span>
                                            <input type='text' class='form-control ' readonly name="tgl_surat" value="<?php echo id_date($row->tgl_surat) ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Uraian Keperluan</label>
                                    <div class='col-md-9'>
                                        <textarea class="form-control" rows="3" name="uraian_keperluan" id="uraian_keperluan" placeholder="Uraian Keperluan"><?php echo $row->uraian_keperluan ?></textarea>
                                    </div>
                                    </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Tgl Awal Pelaksanaan</label>
                                    <div class='col-md-9'>
                                        <div class='input-group date date-picker' >
                                            <span class='input-group-btn'>
                                                <button class='btn default' type='button'>
                                                    <i class='fa fa-calendar'></i> </button>
                                            </span>
                                            <input type='text' class='form-control ' readonly name="tgl_awal_pelaksanaan" value="<?php echo id_date($row->tgl_awal_pelaksanaan) ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Tgl Akhir Pelaksanaan</label>
                                    <div class='col-md-9'>
                                        <div class='input-group date date-picker' >
                                            <span class='input-group-btn'>
                                                <button class='btn default' type='button'>
                                                    <i class='fa fa-calendar'></i> </button>
                                            </span>
                                            <input type='text' class='form-control ' readonly name="tgl_akhir_pelaksanaan" value="<?php echo id_date($row->tgl_akhir_pelaksanaan) ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Kordinator Pegawai</label>
                                    <div class='col-md-9'>
                                        <?php
                                            $kordinator_pegawai_id = $row->kordinator_pegawai_id;
                                            $kordinator_pegawai_id_name = '';                                            
                                            if (!empty($kordinator_pegawai_id))
                                                $kordinator_pegawai_id_name = $this->pegawaiModel->get($kordinator_pegawai_id)->{$this->pegawaiModel->label};
                                        ?>
                                        <select name='kordinator_pegawai_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/pegawaiModel') ?>'>
                                            <option value="<?php echo $kordinator_pegawai_id ?>" selected="selected"><?php echo $kordinator_pegawai_id_name ?></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Alamat Tujuan</label>
                                    <div class='col-md-9'>
                                        <textarea class="form-control" rows="3" name="alamat_tujuan" id="alamat_tujuan" placeholder="Alamat Tujuan"><?php echo $row->alamat_tujuan ?></textarea>
                                    </div>
                                    </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Status Spj</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="status_spj" id="status_spj" placeholder="Status Spj" value="<?php echo $row->status_spj ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Satker</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="satker_id" id="satker_id" placeholder="Satker" value="<?php echo $row->satker_id ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Pptk</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="pptk_id" id="pptk_id" placeholder="Pptk" value="<?php echo $row->pptk_id ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Kd Sub Kegiatan</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="kd_sub_kegiatan" id="kd_sub_kegiatan" placeholder="Kd Sub Kegiatan" value="<?php echo $row->kd_sub_kegiatan ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Kd Rekening</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="kd_rekening" id="kd_rekening" placeholder="Kd Rekening" value="<?php echo $row->kd_rekening ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <input type="hidden" name="id_aladhine_surat_tugas" value="<?php echo $id_aladhine_surat_tugas; ?>" />
            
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
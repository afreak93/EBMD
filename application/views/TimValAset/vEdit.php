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
                                    <label class='col-md-3 control-label'>Master Lokasi</label>
                                    <div class='col-md-9'>
                                        <?php
                                            $master_lokasi_id = $row->master_lokasi_id;
                                            $master_lokasi_id_name = '';                                            
                                            if (!empty($master_lokasi_id))
                                                $master_lokasi_id_name = $this->masterLokasiModel->get($master_lokasi_id)->{$this->masterLokasiModel->label};
                                        ?>
                                        <?php if($this->jwt->wilayah_id == '1' || $this->jwt->wilayah_id=='401000000010007' ) { ?>
                                        <select name='master_lokasi_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/masterLokasiModel') ?>'>
                                            <option value="<?php echo $master_lokasi_id ?>" selected="selected"><?php echo $master_lokasi_id_name ?></option>
                                        </select>
                                        <?php }else { ?>
                                             <select name='master_lokasi_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/ddLokasi/'.$this->jwt->wilayah_id) ?>'>
                                            <option value="<?php echo $master_lokasi_id ?>" selected="selected"><?php echo $master_lokasi_id_name ?></option>
                                            </select>
                                         <?php } ?>
                                    </div>
                                </div>
                            </div>
                            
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
                            
                        </div>

                        <input type="hidden" name="id_tim_val_aset" value="<?php echo $id_tim_val_aset; ?>" />
            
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
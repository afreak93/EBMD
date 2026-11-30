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
                                    <label class='col-md-3 control-label'>Kd Shb Kelompok</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="kd_shb_kelompok" id="kd_shb_kelompok" placeholder="Kd Shb Kelompok" value="<?php echo $row->kd_shb_kelompok ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Nama Shb Kelompok</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="nama_shb_kelompok" id="nama_shb_kelompok" placeholder="Nama Shb Kelompok" value="<?php echo $row->nama_shb_kelompok ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Shb Akun</label>
                                    <div class='col-md-9'>
                                        <?php
                                            $shb_akun_id = $row->shb_akun_id;
                                            $shb_akun_id_name = '';                                            
                                            if (!empty($shb_akun_id))
                                                $shb_akun_id_name = $this->shbAkunModel->get($shb_akun_id)->{$this->shbAkunModel->label};
                                        ?>
                                        <select name='shb_akun_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/shbAkunModel') ?>'>
                                            <option value="<?php echo $shb_akun_id ?>" selected="selected"><?php echo $shb_akun_id_name ?></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <input type="hidden" name="id_shb_kelompok" value="<?php echo $id_shb_kelompok; ?>" />
            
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
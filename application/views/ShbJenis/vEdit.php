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
                                    <label class='col-md-3 control-label'>Kd Shb Jenis</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="kd_shb_jenis" id="kd_shb_jenis" placeholder="Kd Shb Jenis" value="<?php echo $row->kd_shb_jenis ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Nama Shb Jenis</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="nama_shb_jenis" id="nama_shb_jenis" placeholder="Nama Shb Jenis" value="<?php echo $row->nama_shb_jenis ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Shb Kelompok</label>
                                    <div class='col-md-9'>
                                        <?php
                                            $shb_kelompok_id = $row->shb_kelompok_id;
                                            $shb_kelompok_id_name = '';                                            
                                            if (!empty($shb_kelompok_id))
                                                $shb_kelompok_id_name = $this->shbKelompokModel->get($shb_kelompok_id)->{$this->shbKelompokModel->label};
                                        ?>
                                        <select name='shb_kelompok_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/shbKelompokModel') ?>'>
                                            <option value="<?php echo $shb_kelompok_id ?>" selected="selected"><?php echo $shb_kelompok_id_name ?></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <input type="hidden" name="id_shb_jenis" value="<?php echo $id_shb_jenis; ?>" />
            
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
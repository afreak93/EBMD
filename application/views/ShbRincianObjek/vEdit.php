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
                                    <label class='col-md-3 control-label'>Kd Shb Rincian Objek</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="kd_shb_rincian_objek" id="kd_shb_rincian_objek" placeholder="Kd Shb Rincian Objek" value="<?php echo $row->kd_shb_rincian_objek ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Nama Shb Rincian Objek</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="nama_shb_rincian_objek" id="nama_shb_rincian_objek" placeholder="Nama Shb Rincian Objek" value="<?php echo $row->nama_shb_rincian_objek ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Shb Objek</label>
                                    <div class='col-md-9'>
                                        <?php
                                            $shb_objek_id = $row->shb_objek_id;
                                            $shb_objek_id_name = '';                                            
                                            if (!empty($shb_objek_id))
                                                $shb_objek_id_name = $this->shbObjekModel->get($shb_objek_id)->{$this->shbObjekModel->label};
                                        ?>
                                        <select name='shb_objek_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/shbObjekModel') ?>'>
                                            <option value="<?php echo $shb_objek_id ?>" selected="selected"><?php echo $shb_objek_id_name ?></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <input type="hidden" name="id_shb_rincian_objek" value="<?php echo $id_shb_rincian_objek; ?>" />
            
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
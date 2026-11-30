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
                                    <label class='col-md-3 control-label'>Uraian Spj</label>
                                    <div class='col-md-9'>
                                        <textarea class="form-control" rows="3" name="uraian_spj" id="uraian_spj" placeholder="Uraian Spj"><?php echo $row->uraian_spj ?></textarea>
                                    </div>
                                    </div>
                            </div>
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Ukuran Font</label>
                                    <div class='col-md-9'>
                                        <input type="number" name="ukuran_font" value="<?php echo $row->ukuran_font ?>" min="8" max="12" class="form-control">
                                    </div>
                                    </div>
                            </div>
                            
                        </div>

                 



                        <input type="hidden" name="id_aladhine_spj" value="<?php echo $id_aladhine_spj; ?>" />
            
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
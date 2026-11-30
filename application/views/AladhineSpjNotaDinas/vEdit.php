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
                                    <label class='col-md-3 control-label'>No Nota Dinas</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="no_nota_dinas" id="no_nota_dinas" placeholder="No Nota Dinas" value="<?php echo $row->no_nota_dinas ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Tinggi TTD</label>
                                    <div class='col-md-9'>
                                          <input type="number" name="tinggi_tanda_tangan" value="<?php echo $row->tinggi_tanda_tangan ?>" min="180" max="500" class="form-control"> 
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                     

                        <input type="hidden" name="id_aladhine_spj_nota_dinas" value="<?php echo $id_aladhine_spj_nota_dinas; ?>" />
            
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
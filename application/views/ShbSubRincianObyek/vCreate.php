<div class='row'>
    <div class='col-md-12'>
        <div class='portlet light'>
            <div class='portlet-title'>
                <div class='caption'>
                    <?php echo btnBack() ?>
                    <span class='caption-subject bold '>Tambah Data</span>
                </div>
            </div>
            <div class='portlet-body form'>
            
                <?php echo form_open($action, 'id="input-form" class="form-horizontal"'); ?>

                    <div class='form-body'> 

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Kd Shb Sub Rincian Obyek</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="kd_shb_sub_rincian_obyek" id="kd_shb_sub_rincian_obyek" placeholder="Kd Shb Sub Rincian Obyek" value="" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Nama Shb Sub Rincian Obyek</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="nama_shb_sub_rincian_obyek" id="nama_shb_sub_rincian_obyek" placeholder="Nama Shb Sub Rincian Obyek" value="" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Shb Rincian Objek</label>
                                    <div class='col-md-9'>
                                        <select name='shb_rincian_objek_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/shbRincianObjekModel') ?>'> </select>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
              
                    </div>
            
                    <div class='form-actions'>
                        <div class='row'>
                            <div class='col-md-offset-5 col-md-7'>
                                <button type='submit' class='btn blue btn-circle btn-outline'>Simpan Data Baru</button>
                            </div>
                        </div>
                    </div>
                        
                <?php echo form_close() ?>
                
            </div>
        </div>
    </div>
</div> 
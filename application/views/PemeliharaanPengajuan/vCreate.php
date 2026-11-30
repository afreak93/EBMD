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
                                    <label class='col-md-3 control-label'>No Pengajuan</label>
                                     <div class="col-md-9">
                                            <div class="col-md-4 no-space">
                                                <input type="text" class="form-control" name="pengajuan_no1" value="<?php echo $no_pengajuan[0] ?>" minlength="5" maxlength="5">
                                            </div>
                                            <div class="col-md-8 no-space">
                                                <input type="text" class="form-control" name="pengajuan_no2" value="<?php echo $no_pengajuan[1] ?>" readonly>
                                            </div>
                                        </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Kendaraan <span class="font-red">*</span> </label>
                                    <div class='col-md-9'>
                                        <select name='kendaraan_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/ddKendaraan/dataAlatAngkutanModel') ?>'> </select>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Pemeliharaan Jenis <span class="font-red">*</span> </label>
                                    <div class='col-md-9'>
                                        <select name='pemeliharaan_jenis_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/pemeliharaanJenisModel') ?>'> </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Tgl Pengajuan <span class="font-red">*</span> </label>
                                    <div class='col-md-9'>
                                        <div class='input-group date date-picker' >
                                            <span class='input-group-btn'>
                                                <button class='btn default' type='button'>
                                                    <i class='fa fa-calendar'></i> </button>
                                            </span>
                                            <input type='text' class='form-control ' readonly name="tgl_pengajuan" value="<?= date('d-m-Y') ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Uraian <span class="font-red">*</span> </label>
                                    <div class='col-md-9'>
                                        <textarea class="form-control" rows="3" name="uraian" id="uraian" placeholder="Uraian"></textarea>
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
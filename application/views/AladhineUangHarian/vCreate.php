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
                                    <label class='col-md-3 control-label'>Wilayah</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="wilayah" id="wilayah" placeholder="Wilayah" value="" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Luar Kota Pns</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="luar_kota_pns" id="luar_kota_pns" placeholder="Luar Kota Pns" value="" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Luar Kota Non Pns</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="luar_kota_non_pns" id="luar_kota_non_pns" placeholder="Luar Kota Non Pns" value="" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Dalam Kota</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="dalam_kota" id="dalam_kota" placeholder="Dalam Kota" value="" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Diklat</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="diklat" id="diklat" placeholder="Diklat" value="" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Aladhine Kategori Uang Harian</label>
                                    <div class='col-md-9'>
                                        <select name='aladhine_kategori_uang_harian_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/aladhineKategoriUangHarianModel') ?>'> </select>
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
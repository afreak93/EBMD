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
                                    <label class='col-md-3 control-label'>Wilayah</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="wilayah" id="wilayah" placeholder="Wilayah" value="<?php echo $row->wilayah ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Luar Kota Pns</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="luar_kota_pns" id="luar_kota_pns" placeholder="Luar Kota Pns" value="<?php echo $row->luar_kota_pns ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Luar Kota Non Pns</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="luar_kota_non_pns" id="luar_kota_non_pns" placeholder="Luar Kota Non Pns" value="<?php echo $row->luar_kota_non_pns ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Dalam Kota</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="dalam_kota" id="dalam_kota" placeholder="Dalam Kota" value="<?php echo $row->dalam_kota ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Diklat</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="diklat" id="diklat" placeholder="Diklat" value="<?php echo $row->diklat ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Aladhine Kategori Uang Harian</label>
                                    <div class='col-md-9'>
                                        <?php
                                            $aladhine_kategori_uang_harian_id = $row->aladhine_kategori_uang_harian_id;
                                            $aladhine_kategori_uang_harian_id_name = '';                                            
                                            if (!empty($aladhine_kategori_uang_harian_id))
                                                $aladhine_kategori_uang_harian_id_name = $this->aladhineKategoriUangHarianModel->get($aladhine_kategori_uang_harian_id)->{$this->aladhineKategoriUangHarianModel->label};
                                        ?>
                                        <select name='aladhine_kategori_uang_harian_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/aladhineKategoriUangHarianModel') ?>'>
                                            <option value="<?php echo $aladhine_kategori_uang_harian_id ?>" selected="selected"><?php echo $aladhine_kategori_uang_harian_id_name ?></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <input type="hidden" name="id_aladhine_uang_harian" value="<?php echo $id_aladhine_uang_harian; ?>" />
            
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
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
                                    <label class='col-md-3 control-label'>Validasi Aset Ruang</label>
                                    <div class='col-md-9'>
                                        <?php
                                            $validasi_aset_ruang_id = $row->validasi_aset_ruang_id;
                                            $validasi_aset_ruang_id_name = '';                                            
                                            if (!empty($validasi_aset_ruang_id))
                                                $validasi_aset_ruang_id_name = $this->validasiAsetRuangModel->get($validasi_aset_ruang_id)->{$this->validasiAsetRuangModel->label};
                                        ?>
                                        <select name='validasi_aset_ruang_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/validasiAsetRuangModel') ?>'>
                                            <option value="<?php echo $validasi_aset_ruang_id ?>" selected="selected"><?php echo $validasi_aset_ruang_id_name ?></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Qrcode Aset</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="qrcode_aset" id="qrcode_aset" placeholder="Qrcode Aset" value="<?php echo $row->qrcode_aset ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Kondisi</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="kondisi" id="kondisi" placeholder="Kondisi" value="<?php echo $row->kondisi ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Ada</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="ada" id="ada" placeholder="Ada" value="<?php echo $row->ada ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Keterangan</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="keterangan" id="keterangan" placeholder="Keterangan" value="<?php echo $row->keterangan ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Foto</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="foto" id="foto" placeholder="Foto" value="<?php echo $row->foto ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <input type="hidden" name="id_validasi_aset_ruang_detail" value="<?php echo $id_validasi_aset_ruang_detail; ?>" />
            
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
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
                                    <label class='col-md-3 control-label'>Nik</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="nik" id="nik" placeholder="Nik" value="<?php echo $row->nik ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Nama</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="nama" id="nama" placeholder="Nama" value="<?php echo $row->nama ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Alamat</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="alamat" id="alamat" placeholder="Alamat" value="<?php echo $row->alamat ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Telepon</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="telepon" id="telepon" placeholder="Telepon" value="<?php echo $row->telepon ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Master Group Harga</label>
                                    <div class='col-md-9'>
                                        <?php
                                            $master_group_harga_id = $row->master_group_harga_id;
                                            $master_group_harga_id_name = '';                                            
                                            if (!empty($master_group_harga_id))
                                                $master_group_harga_id_name = $this->masterGroupHargaModel->get($master_group_harga_id)->{$this->masterGroupHargaModel->label};
                                        ?>
                                        <select name='master_group_harga_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/masterGroupHargaModel') ?>'>
                                            <option value="<?php echo $master_group_harga_id ?>" selected="selected"><?php echo $master_group_harga_id_name ?></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <input type="hidden" name="id_master_pelanggan" value="<?php echo $id_master_pelanggan; ?>" />
            
                    </div>
            
                    <div class='form-actions'>
                        <div class='row'>
                            <div class='col-md-offset-5 col-md-7'>
                                <button type='submit' class='btn red-pink btn-circle btn-outline' > Simpan Perubahan  </button>
                            </div>
                        </div>
                    </div>
                        
                <?php echo form_close() ?>
                    
            </div>
        </div>
    </div>
</div>
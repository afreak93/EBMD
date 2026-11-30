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
                                    <label class='col-md-3 control-label'>No Pengajuan</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="no_pengajuan" id="no_pengajuan" placeholder="No Pengajuan" value="<?php echo $row->no_pengajuan ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Kendaraan <span class="font-red">*</span> </label>
                                    <div class='col-md-9'>
                                        <?php
                                            $kendaraan_id = $row->kendaraan_id;
                                            $kendaraan_id_name = '';                                            
                                            if (!empty($kendaraan_id))
                                                $kendaraan_id_name = $this->dataAlatAngkutanModel->get($kendaraan_id)->{$this->dataAlatAngkutanModel->nomor_polisi};
                                        ?>
                                        <select name='kendaraan_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/ddKendaraan/dataAlatAngkutanModel') ?>'>
                                            <option value="<?php echo $kendaraan_id ?>" selected="selected"><?php echo $kendaraan_id_name ?></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Pemeliharaan Jenis <span class="font-red">*</span> </label>
                                    <div class='col-md-9'>
                                        <?php
                                            $pemeliharaan_jenis_id = $row->pemeliharaan_jenis_id;
                                            $pemeliharaan_jenis_id_name = '';                                            
                                            if (!empty($pemeliharaan_jenis_id))
                                                $pemeliharaan_jenis_id_name = $this->pemeliharaanJenisModel->get($pemeliharaan_jenis_id)->{$this->pemeliharaanJenisModel->label};
                                        ?>
                                        <select name='pemeliharaan_jenis_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/pemeliharaanJenisModel') ?>'>
                                            <option value="<?php echo $pemeliharaan_jenis_id ?>" selected="selected"><?php echo $pemeliharaan_jenis_id_name ?></option>
                                        </select>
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
                                            <input type='text' class='form-control ' readonly name="tgl_pengajuan" value="<?php echo id_date($row->tgl_pengajuan) ?>">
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
                                        <textarea class="form-control" rows="3" name="uraian" id="uraian" placeholder="Uraian"><?php echo $row->uraian ?></textarea>
                                    </div>
                                    </div>
                            </div>
                            
                       
                            
                        </div>

                        <input type="hidden" name="id_pemeliharaan_pengajuan" value="<?php echo $id_pemeliharaan_pengajuan; ?>" />
            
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
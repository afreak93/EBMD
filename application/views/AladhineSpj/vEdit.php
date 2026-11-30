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
                                    <label class='col-md-3 control-label'>Aladhine Surat Tugas</label>
                                    <div class='col-md-9'>
                                        <?php
                                            $aladhine_surat_tugas_id = $row->aladhine_surat_tugas_id;
                                            $aladhine_surat_tugas_id_name = '';                                            
                                            if (!empty($aladhine_surat_tugas_id))
                                                $aladhine_surat_tugas_id_name = $this->aladhineSuratTugasModel->get($aladhine_surat_tugas_id)->{$this->aladhineSuratTugasModel->label};
                                        ?>
                                        <select name='aladhine_surat_tugas_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/aladhineSuratTugasModel') ?>'>
                                            <option value="<?php echo $aladhine_surat_tugas_id ?>" selected="selected"><?php echo $aladhine_surat_tugas_id_name ?></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Uraian Spj</label>
                                    <div class='col-md-9'>
                                        <textarea class="form-control" rows="3" name="uraian_spj" id="uraian_spj" placeholder="Uraian Spj"><?php echo $row->uraian_spj ?></textarea>
                                    </div>
                                    </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Tgl Spj</label>
                                    <div class='col-md-9'>
                                        <div class='input-group date date-picker' >
                                            <span class='input-group-btn'>
                                                <button class='btn default' type='button'>
                                                    <i class='fa fa-calendar'></i> </button>
                                            </span>
                                            <input type='text' class='form-control ' readonly name="tgl_spj" value="<?php echo id_date($row->tgl_spj) ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>No Spj</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="no_spj" id="no_spj" placeholder="No Spj" value="<?php echo $row->no_spj ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Nama Bendahara</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="nama_bendahara" id="nama_bendahara" placeholder="Nama Bendahara" value="<?php echo $row->nama_bendahara ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Nip Bendahara</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="nip_bendahara" id="nip_bendahara" placeholder="Nip Bendahara" value="<?php echo $row->nip_bendahara ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Pangkat Bendahara</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="pangkat_bendahara" id="pangkat_bendahara" placeholder="Pangkat Bendahara" value="<?php echo $row->pangkat_bendahara ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Golongan Bendahara</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="golongan_bendahara" id="golongan_bendahara" placeholder="Golongan Bendahara" value="<?php echo $row->golongan_bendahara ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Status Terima</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="status_terima" id="status_terima" placeholder="Status Terima" value="<?php echo $row->status_terima ?>" />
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
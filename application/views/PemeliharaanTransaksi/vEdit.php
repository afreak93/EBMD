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
            
                <?php echo form_open_multipart($action, 'id="input-form" class="form-horizontal"'); ?>
                    
                    <div class='form-body'> 

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Pemeliharaan Pengajuan <span class="font-red">*</span> </label>
                                    <div class='col-md-9'>
                                        <?php
                                            $pemeliharaan_pengajuan_id = $row->pemeliharaan_pengajuan_id;
                                            $pemeliharaan_pengajuan_id_name = '';                                            
                                            if (!empty($pemeliharaan_pengajuan_id))
                                                $pemeliharaan_pengajuan_id_name = $this->pemeliharaanPengajuanModel->get($pemeliharaan_pengajuan_id)->{$this->pemeliharaanPengajuanModel->label};
                                        ?>
                                        <select name='pemeliharaan_pengajuan_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/pemeliharaanPengajuanModel') ?>'>
                                            <option value="<?php echo $pemeliharaan_pengajuan_id ?>" selected="selected"><?php echo $pemeliharaan_pengajuan_id_name ?></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Transaksi Kendaraan <span class="font-red">*</span> </label>
                                    <div class='col-md-9'>
                                        <?php
                                            $transaksi_kendaraan_id = $row->transaksi_kendaraan_id;
                                            $transaksi_kendaraan_id_name = '';                                            
                                            if (!empty($transaksi_kendaraan_id))
                                                $transaksi_kendaraan_id_name = $this->dataAlatAngkutanModel->get($transaksi_kendaraan_id)->{$this->dataAlatAngkutanModel->label};
                                        ?>
                                        <select name='transaksi_kendaraan_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/dataAlatAngkutanModel') ?>'>
                                            <option value="<?php echo $transaksi_kendaraan_id ?>" selected="selected"><?php echo $transaksi_kendaraan_id_name ?></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Transaksi Pemeliharaan Jenis <span class="font-red">*</span> </label>
                                    <div class='col-md-9'>
                                        <?php
                                            $transaksi_pemeliharaan_jenis_id = $row->transaksi_pemeliharaan_jenis_id;
                                            $transaksi_pemeliharaan_jenis_id_name = '';                                            
                                            if (!empty($transaksi_pemeliharaan_jenis_id))
                                                $transaksi_pemeliharaan_jenis_id_name = $this->pemeliharaanJenisModel->get($transaksi_pemeliharaan_jenis_id)->{$this->pemeliharaanJenisModel->label};
                                        ?>
                                        <select name='transaksi_pemeliharaan_jenis_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/pemeliharaanJenisModel') ?>'>
                                            <option value="<?php echo $transaksi_pemeliharaan_jenis_id ?>" selected="selected"><?php echo $transaksi_pemeliharaan_jenis_id_name ?></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Tgl Transaksi <span class="font-red">*</span> </label>
                                    <div class='col-md-9'>
                                        <div class='input-group date date-picker' >
                                            <span class='input-group-btn'>
                                                <button class='btn default' type='button'>
                                                    <i class='fa fa-calendar'></i> </button>
                                            </span>
                                            <input type='text' class='form-control ' readonly name="tgl_transaksi" value="<?php echo id_date($row->tgl_transaksi) ?>">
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
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Jumlah <span class="font-red">*</span> </label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="jumlah" id="jumlah" placeholder="Jumlah" value="<?php echo $row->jumlah ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>No Polisi <span class="font-red">*</span> </label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="no_polisi" id="no_polisi" placeholder="No Polisi" value="<?php echo $row->no_polisi ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'> Bukti Transaksi <span class="font-red">*</span> </label>
                                    <div class='col-md-9'>
                                        <?php $bukti_transaksi_img = $row->bukti_transaksi_img ?>
                                        <div class="fileinput fileinput-new" data-provides="fileinput">
                                            <div class="fileinput-preview thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                                                <img src="<?php echo load_image("pemeliharaan_transaksi_Bukti Transaksi/".$bukti_transaksi_img, "thumb") ?>" alt="">
                                            </div>
                                            <div>
                                                <span class="btn blue btn-outline btn-file">
                                                    <span class="fileinput-new"> Select image </span>
                                                    <span class="fileinput-exists"> Change </span>
                                                    <input type="file" name="image" value=""> </span>
                                                <a href="javascript:;" class="btn red fileinput-exists" data-dismiss="fileinput"> Remove </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <input type="hidden" name="id_pemeliharaan_transaksi" value="<?php echo $id_pemeliharaan_transaksi; ?>" />
            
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
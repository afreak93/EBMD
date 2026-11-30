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
                                    <label class='col-md-3 control-label'>Nama Ruangan</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="nama_ruangan" id="nama_ruangan" placeholder="Nama Ruangan" value="<?php echo $row->nama_ruangan ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Keterangan</label>
                                    <div class='col-md-9'>
                                        <textarea class="form-control" rows="3" name="keterangan" id="keterangan" placeholder="Keterangan"><?php echo $row->keterangan ?></textarea>
                                    </div>
                                    </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Penanggung Jawab</label>
                                    <div class='col-md-9'>
                                        <?php
                                            $pj_id = $row->penanggung_jawab;
                                            $pj_name = '';                                            
                                            if (!empty($pj_id))
                                                $pj_name = $this->pegawaiModel->get($pj_id)->{$this->pegawaiModel->label};
                                        ?>
                                        <select name='penanggung_jawab' class='form-control select2-ajax' data-url='<?php echo site_url('form/ddPegawai/'.$lokasiId) ?>'>
                                            <option value="<?php echo $pj_id ?>" selected="selected"><?php echo $pj_name ?></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Master Lokasi</label>
                                    <div class='col-md-9'>
                                        <?php
                                            $master_lokasi_id = $row->master_lokasi_id;
                                            $master_lokasi_id_name = '';                                            
                                            if (!empty($master_lokasi_id))
                                                $master_lokasi_id_name = $this->masterLokasiModel->get($master_lokasi_id)->{$this->masterLokasiModel->label};
                                        ?>
                                        <select name='master_lokasi_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/ddLokasi/'.$lokasiId) ?>'>
                                            <option value="<?php echo $master_lokasi_id ?>" selected="selected"><?php echo $master_lokasi_id_name ?></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class="row">

                              <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'> Gambar</label>
                                    <div class='col-md-9'>
                                        <?php $gambar_img = $row->gambar_ruangan_img ?>
                                        <div class="fileinput fileinput-new" data-provides="fileinput">
                                            <div class="fileinput-preview thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                                                <img src="<?php echo load_image("master_ruangan_gambar_ruangan/".$gambar_img, "thumb") ?>" alt="">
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

                        <input type="hidden" name="id_master_ruangan" value="<?php echo $id_master_ruangan; ?>" />
            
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
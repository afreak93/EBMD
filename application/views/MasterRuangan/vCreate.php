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
            
                <?php echo form_open_multipart($action, 'id="input-form" class="form-horizontal"'); ?>

                    <div class='form-body'> 

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Nama Ruangan</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="nama_ruangan" id="nama_ruangan" placeholder="Nama Ruangan" value="" />
                                    </div>
                                </div>
                            </div>
                            
                           

                             <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Penanggung Jawab </label>
                                    <div class='col-md-9'>
                                        <select name='penanggung_jawab' class='form-control select2-ajax' data-url='<?php echo site_url('form/ddPegawai/'.$lokasiId) ?>'> </select>
                                    </div>
                                </div>
                            </div>
                            
                            
                        </div>

                        <div class='row'>
                        
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Master Lokasi</label>
                                    <div class='col-md-9'>
                                        <select name='master_lokasi_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/ddLokasi/'.$lokasiId)?>'> </select>
                                    </div>
                                </div>
                            </div>

                             <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Keterangan</label>
                                    <div class='col-md-9'>
                                        <textarea class="form-control" rows="3" name="keterangan" id="keterangan" placeholder="Keterangan"></textarea>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class="row">

                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'> Gambar</label>
                                    <div class='col-md-9'>
                                        <?php $gambar_img = (isset($row)) ? $row->gambar_img : ''; ?>
                                        <div class="fileinput fileinput-new" data-provides="fileinput">
                                            <div class="fileinput-preview thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                                                <img src="<?php echo load_image("master_ruangan_Gambar/".$gambar_img, "thumb") ?>" alt="">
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
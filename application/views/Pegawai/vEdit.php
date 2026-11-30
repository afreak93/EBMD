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
                                    <label class='col-md-3 control-label'>Nip</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" data-inputmask="'mask': '99999999.999999.9.999'" name="nip" id="nip" placeholder="Nip" value="<?php echo $row->nip ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Nama Pegawai</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="nama_pegawai" id="nama_pegawai" placeholder="Nama Pegawai" value="<?php echo $row->nama_pegawai ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                         <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Pangkat</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="pangkat" id="pangkat" placeholder="Pangkat" value="<?php echo $row->pangkat ?>" />
                                    </div>
                                </div>
                            </div>
                            
                           <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Gol Ruang</label>
                                    <div class='col-md-9'>
                                         <input type="gol_ruang" class="form-control" name="gol_ruang" id="gol_ruang" placeholder="gol ruang" value="<?php echo $row->gol_ruang ?>" />
                                      
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                    
                             <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Eselon</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="eselon" id="eselon" placeholder="Eselon" value="<?php echo $row->eselon ?>" />
                                    </div>
                                </div>
                            </div>
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Jabatan</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="jabatan" id="jabatan" placeholder="Jabatan" value="<?php echo $row->jabatan ?>" />
                                    </div>
                                </div>
                            </div>

                            
                        </div>

                         <div class='row'>
                        
                             <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Kode Lokasi</label>
                                    <div class='col-md-9'>
                                        <?php
                                            $kode_lokasi = $row->master_lokasi_id;
                                            $kode_lokasi_name = '';                                            
                                            if (!empty($kode_lokasi))
                                                $kode_lokasi_name = $this->masterLokasiModel->get($kode_lokasi)->{$this->masterLokasiModel->label};
                                        ?>
                                        <select name='kode_lokasi' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/masterLokasiModel') ?>'>
                                            <option value="<?php echo $kode_lokasi ?>" selected="selected"><?php echo $kode_lokasi_name ?></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Pendidikan</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="pendidikan" id="pendidikan" placeholder="Pendidikan" value="<?php echo $row->pendidikan?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                         <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Jenis Kelamin</label>
                                    <div class='col-md-9'>
                                        <select name="jenis_kelamin" id="jenis_kelamin" class="form-control select2">
                                            <?php 
                                                $jk = ($row->jenis_kelamin==="L") ? 'Laki-laki' : 'Perempuan';
                                            ?>
                                            <option value="<?php echo $row->jenis_kelamin ?>" selected><?php echo $jk ?></option>
                                            <option value="L">Laki-laki</option>
                                            <option value="P">Perempuan</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Tgl lahir <span class="font-red">*</span> </label>
                                    <div class='col-md-9'>
                                        <div class='input-group date date-picker' >
                                            <span class='input-group-btn'>
                                                <button class='btn default' type='button'>
                                                    <i class='fa fa-calendar'></i> </button>
                                            </span>
                                            <input type='text' class='form-control ' readonly name="tgl_lahir" value="<?= id_date($row->tgl_lahir) ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                         <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Telepon</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="telepon" id="telepon" placeholder="Telepon" value="<?= $row->telepon ?>" />
                                    </div>
                                </div>
                            </div>

                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Alamat</label>
                                    <div class='col-md-9'>
                                        <textarea name="alamat" id="alamat" class="form-control" placeholder="Alamat"><?= $row->alamat ?></textarea>
                                        
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                         <div class='row'>
                        
                        

                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'> Gambar KTP</label>
                                    <div class='col-md-9'>
                                        <?php $img_ktp = $row->img_ktp ?>
                                        <div class="fileinput fileinput-new" data-provides="fileinput">
                                            <div class="fileinput-preview thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                                                <img src="<?php echo load_image("pegawai/".$img_ktp, "thumb") ?>" alt="">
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

                        <input type="hidden" name="id_pegawai" value="<?php echo $id_pegawai; ?>" />
            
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

<script type="text/javascript">
    $(document).ready(function(){
      $(":input").inputmask();
    });
</script>
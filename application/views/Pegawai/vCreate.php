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
                                    <label class='col-md-3 control-label'>Nip</label>
                                    <div class='col-md-9'>
                                         <input type="text" data-inputmask="'mask': '99999999.999999.9.999'" name="nip" id="nip" class="form-control">
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Nama Pegawai</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="nama_pegawai" id="nama_pegawai" placeholder="Nama Pegawai" value="" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>

                             <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Pangkat</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="pangkat" id="pangkat" placeholder="Pangkat" value="" />
                                    </div>
                                </div>
                            </div>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Gol Ruang</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="gol_ruang" id="gol_ruang" placeholder="Gol_ruang" value="" />
                                        
                                    </div>
                                </div>
                            </div>
                            
                            
                        </div>

                         <div class='row'>
                    
                             <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Eselon</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="eselon" id="eselon" placeholder="Eselon" value="" />
                                    </div>
                                </div>
                            </div>
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Jabatan</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="jabatan" id="jabatan" placeholder="Jabatan" value="" />
                                    </div>
                                </div>
                            </div>

                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Kode Lokasi</label>
                                    <div class='col-md-9'>
                                        <select name='kode_lokasi' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/masterLokasiModel') ?>'> </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Pendidikan</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="pendidikan" id="pendidikan" placeholder="Pendidikan" value="" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Jenis Kelamin</label>
                                    <div class='col-md-9'>
                                        <select name="jenis_kelamin" id="jenis_kelamin" class="form-control">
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
                                            <input type='text' class='form-control ' readonly name="tgl_lahir" value="<?= date('d-m-Y') ?>">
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
                                        <input type="text" class="form-control" name="telepon" id="telepon" placeholder="Telepon" value="" />
                                    </div>
                                </div>
                            </div>

                              <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Alamat</label>
                                    <div class='col-md-9'>
                                        <textarea name="alamat" id="alamat" class="form-control" placeholder="Alamat"></textarea>
                                        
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

<script type="text/javascript">
    $(document).ready(function(){
      $(":input").inputmask();
    });
</script>
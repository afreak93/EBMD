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
                                    <label class='col-md-3 control-label'>No Surat Tugas</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="no_surat" value=""  >
                                    </div>
                                </div>
                            </div>

                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>No S P D</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="no_spd" value=""  >
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Tgl Surat</label>
                                    <div class='col-md-9'>
                                        <div class='input-group date date-picker' >
                                            <span class='input-group-btn'>
                                                <button class='btn default' type='button'>
                                                    <i class='fa fa-calendar'></i> </button>
                                            </span>
                                            <input type='text' class='form-control ' readonly name="tgl_surat" value="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Uraian Keperluan</label>
                                    <div class='col-md-9'>
                                        <textarea class="form-control" rows="3" name="uraian_keperluan" id="uraian_keperluan" placeholder="Uraian Keperluan"></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Alamat Tujuan</label>
                                    <div class='col-md-9'>
                                        <textarea class="form-control" rows="3" name="alamat_tujuan" id="alamat_tujuan" placeholder="Alamat Tujuan"></textarea>
                                    </div>
                                </div>
                            </div> 

                         
                        </div>

                           <div class='row'> 
                              <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Nama Pengemudi</label>
                                    <div class='col-md-9'>
                                      
                                        <?php if($this->jwt->wilayah_id == '1' || $this->jwt->wilayah_id=='401000000010007' ) { ?>
                                        <select name='kordinator_pegawai_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/pegawaiModel') ?>'>
                                           
                                        </select>
                                        <?php }else { ?>
                                        <select name='kordinator_pegawai_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/ddPegawai/'.$this->jwt->wilayah_id) ?>'>
                                                                                   </select>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                      
                            
                        </div>

                         <div class='row'>
                        
                        

                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Alamat Tujuan</label>
                                    <div class='col-md-9'>
                                       <select name='tujuan' id="tujuan" class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/aladhineUangHarianSupirModel') ?>'>
                                        </select>
                                    </div>
                                </div>
                            </div> 

                              <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Jarak Tempuh Km</label>
                                    <div class='col-md-9'>
                                      <div id="jarak"></div>
                                    </div>
                                </div>
                            </div> 

                         
                        </div>
                        <div class="row"> 
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Tgl Awal Pelaksanaan</label>
                                    <div class='col-md-9'>
                                        <div class='input-group date date-picker' >
                                            <span class='input-group-btn'>
                                                <button class='btn default' type='button'>
                                                    <i class='fa fa-calendar'></i> </button>
                                            </span>
                                            <input type='text' class='form-control ' readonly name="tgl_awal_pelaksanaan" value="">
                                        </div>
                                    </div>
                                </div>
                            </div>

                             <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Tgl Akhir Pelaksanaan</label>
                                    <div class='col-md-9'>
                                        <div class='input-group date date-picker' >
                                            <span class='input-group-btn'>
                                                <button class='btn default' type='button'>
                                                    <i class='fa fa-calendar'></i> </button>
                                            </span>
                                            <input type='text' class='form-control ' readonly name="tgl_akhir_pelaksanaan" value="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class="row">
                            
                           
                            
                        </div>

                     

                      


                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Kd Sub Kegiatan</label>
                                    <div class='col-md-9'>
                                         <select name='kd_sub_kegiatan' id="kd_sub_kegiatan" class='form-control select2-ajax' data-url='<?php echo site_url('aladhineSuratTugas/ddSubKegiatan/'.$this->jwt->wilayah_id) ?>'>
                                                                                   </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Kd Rekening</label>
                                    <div class='col-md-9'>
                                        <?= form_dropdown('kd_rekening', @$spdDd, '', 'class="form-control input-sm select2" '); ?>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        
                        <div class='row'>
                        
                        
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Pptk</label>
                                    <div class='col-md-9'>
                                         <?= form_dropdown('pptk_id', @$spdDd, '', 'class="form-control input-sm select2" '); ?>
                                    </div>
                                </div>
                            </div>

                             <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Alat angkutan</label>
                                    <div class='col-md-9'>
                                        <input type="text" name="alat_angkutan" value="" class="form-control">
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
      $('select[name=kd_sub_kegiatan]').change(function(event) {
        event.preventDefault();
        var targetObj = $('select[name=kd_rekening]');
        var send_data = { kd_sub_kegiatan_id : $(this).val(),[csrfName]:csrfHash };
        var url       = '<?php echo $this->areaUrl.'getKodeRekening' ?>';
        main.dropdownAjax(targetObj, send_data, url);
        var kabupaten_id = $(this).val();
    });

       $('select[name=kd_rekening]').change(function(event) {
        event.preventDefault();
        var kd_sub_kegiatan=document.getElementById("kd_sub_kegiatan").value;
        var targetObj = $('select[name=pptk_id]');
        var send_data = { kd_rekening : $(this).val(), kd_sub_kegiatan_id : kd_sub_kegiatan ,[csrfName]:csrfHash };
        var url       = '<?php echo $this->areaUrl.'getPptk' ?>';
        main.dropdownAjax(targetObj, send_data, url);
      
    });

       



    $('select[name=tujuan]').change(function(event) {
        event.preventDefault();
        if($(this).val()==31){
            $('#jarak').html('<input name="jarak" id="jarak" type="number" min="1" value="" class="form-control">');
        }else{
            $('#jarak').html('');
        }

      


    });

</script>
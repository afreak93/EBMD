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
                <form method="POST" action="<?= $action?>" class="form-horizontal"  >
            
            <!--     <?php echo form_open($action, 'id="input-form" class="form-horizontal"'); ?> -->

                    <div class='form-body'> 

                        <div class='row'>
                        
                            <div class='col-md-3'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Laporan</label>
                                    <div class='col-md-7'>
                                        <select name='jenis_laporan' class='form-control select2-ajax' data-url='<?php echo site_url('form/ddLapKib') ?>'> </select>
                                    </div>
                                </div>
                            </div>

                            <div class='col-md-4'>
                                <div class='form-group'>
                                    <label class='col-md-1 control-label'>Tipe</label>
                                    <div class='col-md-11'>
                                        <?= form_dropdown('kode_data', @$a, '', 'class="form-control input-sm select2" id="kode_data" '); ?>
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-5'>
                                <div class='form-group'>
                                    <label class='col-md-2 control-label'>Lokasi</label>
                                    <div class='col-md-10'>
                                        <select name='kode_lokasi' class='form-control select2-ajax' data-url='<?php echo site_url('form/ddLokasi/'.$lokasiId) ?>'> </select>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            
                             <div class='col-md-7'>
                                <div class='form-group'>
                                    <label class='col-md-2 control-label'>Pegawai</label>
                                    <div class='col-md-10'>
                                         <?php if($this->jwt->wilayah_id == '1' || $this->jwt->wilayah_id=='401000000010007' ) { ?>
                                        <select name='pegawai_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/ddPegawai/'.$this->jwt->wilayah_id) ?>'>
                                         
                                        </select>
                                        <?php }else { ?>
                                        <select name='pegawai_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/ddPegawai/'.$this->jwt->wilayah_id) ?>'>
                                         
                                        </select>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                            
                        </div>


                    </div>
            
                    <div class='form-actions'>
                        <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                        <div class='row'>
                            <div class='col-md-offset-5 col-md-7'>
                                <button type='submit' class='btn blue btn-circle btn-outline'>Report</button>
                            </div>
                        </div>
                    </div>
                        
                <!-- <?php echo form_close() ?> -->
            </form>
                
            </div>
        </div>
    </div>
</div> 

<script type="text/javascript">
    
    $('select[name=jenis_laporan]').change(function(event) {
        event.preventDefault();
        var targetObj = $('select[name=kode_data]');
        var send_data = { jenis_laporan_id : $(this).val(),[csrfName]:csrfHash  };
        var url       = '<?php echo $this->areaUrl.'getKodeData' ?>';
        main.dropdownAjax(targetObj, send_data, url);
       
       // $('#shb').empty();
       // $('#tableRincianBelanja').empty();
      

    });

</script>
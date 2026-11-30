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
                <form method="POST" action="<?= $action?>" class="form-horizontal" target="_blank" >
            
            <!--     <?php echo form_open($action, 'id="input-form" class="form-horizontal"'); ?> -->

                    <div class='form-body'> 

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Lokasi</label>
                                    <div class='col-md-9'>
                                        <select name='kode_lokasi' class='form-control select2-ajax' data-url='<?php echo site_url('form/ddLokasi/'.$lokasiId) ?>'> </select>
                                    </div>
                                </div>
                            </div>
                            

                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Ruangan</label>
                                    <div class='col-md-9'>
                                        <?= form_dropdown('ruangan', @$a, '', 'class="form-control input-sm select2" id="kode_data" '); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">

                             <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Jenis</label>
                                    <div class='col-md-9'>
                                        <select name="jenis_laporan" class="form-control select2">
                                            <option value="1">Laporan KIR</option>
                                            <option value="2">Label KIR</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                             <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Kolom</label>
                                    <div class='col-md-9'>
                                        <select name="kolom" class="form-control select2">
                                            <option value="1" selected="true">1 Kolom Perbaris</option>
                                            <option value="2">2 Kolom Perbaris</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            
                        </div>

                          <div class="row">

                             <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Tgl TTD</label>
                                    <div class='col-md-9'>
                                       <div class='input-group date date-picker' >
                                            <span class='input-group-btn'>
                                                <button class='btn default' type='button'>
                                                    <i class='fa fa-calendar'></i> </button>
                                            </span>
                                            <input type='text' class='form-control ' readonly name="tgl_ttd" value="<?= date('d-m-Y') ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>

                             <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Jenis Laporan</label>
                                    <div class='col-md-9'>
                                        <select name="tipe_laporan" class="form-control">
                                           <option value="pdf" selected="true">PDF</option>
                                           <option value="excel">Excel</option>
                                       </select>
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
    
    $('select[name=kode_lokasi]').change(function(event) {
        event.preventDefault();
        var targetObj = $('select[name=ruangan]');
        var send_data = { kode_lokasi : $(this).val(),[csrfName]:csrfHash  };
        var url       = '<?php echo $this->areaUrl.'getRuanganLokasi' ?>';
        main.dropdownAjax(targetObj, send_data, url);
       
       // $('#shb').empty();
       // $('#tableRincianBelanja').empty();
      

    });

</script>
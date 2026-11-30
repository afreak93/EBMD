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

                         <div class="row">
                            
                            <div class='col-md-12'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Lokasi</label>
                                    <div class='col-md-5'>

                                        <?php
                                        $kode_lokasi='';
                                        $kode_lokasi_name='';
                                            if(!empty($rowpptk->aladhine_no_surat_irban_id)){
                                                    $kode_lokasi = $rowpptk->aladhine_no_surat_irban_id;
                                                    $kode_lokasi_name = $kode_lokasi_name = $this->aladhineNoSuratIrbanModel->get($kode_lokasi)->{$this->aladhineNoSuratIrbanModel->label}; ?>
                                                     <select name='kode_lokasi' class='form-control select2-ajax' id='kode_lokasi'>
                                            <option value="<?php echo $kode_lokasi ?>" selected="selected"><?php echo $kode_lokasi_name ?></option>
                                        </select>
                                            <?php }else{ ?>

                                            <select name='kode_lokasi' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/aladhineNoSuratIrbanModel') ?>' id='kode_lokasi'>
                                            <option value="<?php echo $kode_lokasi ?>" selected="selected"><?php echo $kode_lokasi_name ?></option>
                                        </select>
                                        <?php  } ?>
                                        
                                       
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                      

                        <div class='row'>
                        
                            <div class='col-md-12'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>No Nota Dinas</label>
                                    <div class='col-md-5'>
                                    
                                        <div class="col-md-3 no-space">
                                        <input type="number" class="form-control" name="no_nota" id="no_nota" placeholder="No Nota Dinas" value="" />
                                        </div>

                                        <div class="col-md-9 no-space">
                                        <input type="text" class="form-control" name="no_nota_dinas" id="no_nota_dinas" placeholder="No Nota Dinas" value="" readonly />
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                            
                      
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-12'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Kd Sub Kegiatan</label>
                                    <div class='col-md-9'>
                                         <select name='kd_sub_kegiatan_id' class='form-control select2-ajax' data-url='<?php echo site_url('aladhineSpjNotaDinas/ddSubKegiatan/'.$this->jwt->wilayah_id) ?>'> </select>
                                    </div>
                                </div>
                            </div>
                         
                            
                        </div>

                         <div class='row'>
                        
                            <div class='col-md-12'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Operator</label>
                                    <div class='col-md-5'>
                                         <?= form_dropdown('operator', @$spdDd, '', 'class="form-control input-sm select2" '); ?>
                                    </div>
                                </div>
                            </div>
                         
                            
                        </div>

                         <div class='row'>
                        
                            <div class='col-md-12'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Tgl Nota Dinas</label>
                                    <div class='col-md-5'>
                                        <div class='input-group date date-picker' >
                                            <span class='input-group-btn'>
                                                <button class='btn default' type='button'>
                                                    <i class='fa fa-calendar'></i> </button>
                                            </span>
                                            <input type='text' class='form-control ' readonly name="tgl_nota_dinas" value="<?= date('d-m-Y') ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <table class="table table-bordered table-hover heading ">
                                <thead>
                                    <tr role="row" class="heading" id="tableHeader">
                                        <th width="2%"> </th>
                                      
                                        <th width="18%">Kode Rekening</th>
                                        <th width="40%">Uraian SPJ</th>
                                        <th width="40%">Keterangan</th>
                                      
                                       
                                    </tr>
                                </thead>
                                <tbody id="tableRincian"> </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="9"headers="">
                                           <!--  <button type="submit" class="btn red btn-circle btn-sm btn-outline" id="btn-simpan-gu"><i class="fa fa-save fa-lg"></i>Simpan Pengembalian</button> -->
                                        </td>
                                    </tr>
                                </tfoot>
                        </table>

              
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

<script>
    $('select[name=kd_sub_kegiatan_id]').change(function(event) {
        event.preventDefault();
         var kd_sub_kegiatan = $('select[name=kd_sub_kegiatan]').val();
            $.ajax({
            type: "POST",
            url: "<?php echo site_url('aladhineSpjNotaDinas/getSPJ/') ?>",
            data: {transaksiId : $('select[name=kd_sub_kegiatan_id]').val(), [csrfName]:csrfHash },
            dataType: "json",
            success: function (res) {
         
                if ( res.rincian != false )
                {
                    
                    $('#tableRincian').html('')
                    var next_id_pegawai = 0;
                    $.each(res.spj, function (i, v) {

                        rin =   '<tr>'+
                                        '<td width="5%">'+
                                            '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes rincianId" name="rincianId[]" id="checkbox_'+v.id_aladhine_spj+'" value="'+v.id_aladhine_spj+'"  /> <span></span> </label>'+
                                        '</td>'+

                                        '<td width="10%" class="text-left red ">'

                                            +v.kd_sub_kegiatan+
                                            
                                        '</td>'+
                                       
                                         '<td width="10%" class="text-left red ">'

                                            +v.uraian_spj+
                                            
                                        '</td>'+
                                         '<td width="10%" class="text-right">'

                                            +v.keterangan+
                                            
                                        '</td>'+
                                        
                                    '</tr>'

                        
                        $('#tableRincian').append(rin)

                    });

                }
              

            }

        });
        var targetObj = $('select[name=operator]');
        var send_data = { operator_id : $(this).val(),[csrfName]:csrfHash };
        var url       = '<?php echo $this->areaUrl.'getOperator' ?>';
        main.dropdownAjax(targetObj, send_data, url);
        
    });

      $('select[name=operator]').change(function(event) {
        event.preventDefault();
            $.ajax({
            type: "POST",
            url: "<?php echo site_url('aladhineSpjNotaDinas/getSPJ/') ?>",
            data: {transaksiId : $('select[name=kd_sub_kegiatan_id]').val(),operatorId : $('select[name=operator]').val(), [csrfName]:csrfHash },
            dataType: "json",
            success: function (res) {
           
           
                if ( res.rincian != false )
                {
                    
                    $('#tableRincian').html('')
                    var next_id_pegawai = 0;
                    $.each(res.spj, function (i, v) {

                        rin =   '<tr>'+
                                        '<td width="5%">'+
                                            '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes rincianId" name="rincianId[]" id="checkbox_'+v.id_aladhine_spj+'" value="'+v.id_aladhine_spj+'"  /> <span></span> </label>'+
                                        '</td>'+

                                        '<td width="10%" class="text-left red ">'

                                            +v.kd_sub_kegiatan+
                                            
                                        '</td>'+
                                       
                                         '<td width="10%" class="text-left red ">'

                                            +v.uraian_spj+
                                            
                                        '</td>'+
                                         '<td width="10%" class="text-right">'

                                            +v.keterangan+
                                            
                                        '</td>'+
                                        
                                    '</tr>'

                        
                        $('#tableRincian').append(rin)

                    });

                }

            

            }

        });
       
        
    });

    $('input[name=no_nota]').keyup(function(event) {
        event.preventDefault();
        var lokasi = $('#kode_lokasi').val()
        if(lokasi==1){
            lok='/060.1'
        }else if(lokasi==2){
            lok='/060.2'
        }else if(lokasi==3){
            lok='/060.3'
        }else if(lokasi==4){
            lok='/060.4'
        }else if(lokasi==5){
            lok='/060.5'
        }else if(lokasi==6){
            lok='/060.6'
        }
        const d = new Date();
        var year = '/'+d.getFullYear();
        var n = $(this).val();
        var nu = '900/'+n+lok+year;
        document.getElementById("no_nota_dinas").value = nu;
        
        
    });

      $('select[name=kode_lokasi]').change(function(event) {
        event.preventDefault();
        document.getElementById("no_nota_dinas").value = "";
        
        
    });


</script>
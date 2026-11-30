
                <?php echo form_open_multipart($action, 'id="input-form" class="form-horizontal"'); ?>
             
                    <div class='row'>
                        <div class='col-md-7'>
                            <div class='portlet light'>
                                <div class='portlet-title'>
                                    <div class='caption'>
                                        <span class='caption-subject bold '>Kode Lama</span>
                                    </div>
                                </div>
                                <div class='portlet-body form'>
                                    <div class='form-body'> 
                                        <div class='row'>
                                            <div class='col-md-6'>
                                                <div class='form-group'>
                                                    <label class='col-md-3 control-label'>Data aset</label>
                                                    <div class='col-md-9'>
                                                        <select name='master_data_aset_id' id="master_data_aset_id" class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/masterDataAsetModel') ?>'> </select>
                                                    </div>
                                                </div>
                                            </div>

                                              <div class='col-md-6'>
                                                <div class='form-group'>
                                                    <label class='col-md-3 control-label'>Lokasi</label>
                                                    <div class='col-md-9'>
                                                        <?= form_dropdown('lokasi', @$a, '', 'class="form-control input-sm select2" id="lokasi" '); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    
                                         <div class='row'>
                                            <div class='col-md-6'>
                                                <div class='form-group'>
                                                    <label class='col-md-3 control-label'>Barang</label>
                                                    <div class='col-md-9'>
                                                        <?= form_dropdown('shb', @$a, '', 'class="form-control input-sm select2" id="shb" '); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                    </div>
                                </div>
                            </div>
                        </div>


                         <div class='col-md-5'>
                            <div class='portlet light'>
                                <div class='portlet-title'>
                                    <div class='caption'>
                                        <span class='caption-subject bold '>Kode Baru</span>
                                    </div>
                                </div>
                                <div class='portlet-body form'>
                                   
                                    <div class='form-body'> 

                                        <div class='row'>
                                            <div class='col-md-12'>
                                                <div class='form-group'>
                                                    <label class='col-md-2 control-label'>Data Aset</label>
                                                    <div class='col-md-10'>
                                                        <select name='aset_baru' id="aset_baru" class='form-control select2-ajax' data-url='<?php echo site_url('pindahKodeBarang/ddShbObjek/ShbObjekModel') ?>'> </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class='row'>
                                            <div class='col-md-12'>
                                                <div class='form-group'>
                                                    <label class='col-md-2 control-label'>Barang</label>
                                                    <div class='col-md-10'>
                                                        <?= form_dropdown('barang_baru', @$a, '', 'class="form-control input-sm select2" id="" '); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        
                                        
                                    </div>

                                 
                                </div>
                            </div>
                        </div>


                    </div>


                    <div class="row">
                        <div class='col-md-12'>
                            <div class='portlet light'>
                                 <div class='portlet-title'>
                                    <div class='caption'>
                                         <button type="button" class="btn red btn-circle btn-outline btn-xs delete-row checkall"><i class="icon icon-trash"></i></button> 
                                    </div>
                                </div>
                               
                                <div class='portlet-body form'>
                                    <div class='form-body'> 
                                       
                                        <table class="table table-bordered table-hover">
                                            <thead>
                                                <tr role="row" class="headingtable" id="tableHeader">
                                                    <th width="5%">
                                                        <label class="mt-checkbox mt-checkbox-outline">
                                                    <input type="checkbox" id='check_all'>
                                                    <span></span> 
                                                      
                                                </label>   
                                                    </th>
                                                    <th width="25%"><center>Nama Barang</center></th>
                                                    <th width="10%"><center>Tahun Perolehan</center></th>
                                                    <th width="60%"><center>Keterangan</center></th>
                                                </tr>
                                            </thead>
                                                <tbody id="tableRincianBelanja"> </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <td colspan="7"headers="">
                                                          
                                                        </td>
                                                    </tr>
                                                </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> 

                     <div class='form-actions'>
                        <div class='row'>
                            <div class='col-md-offset-5 col-md-7'>
                                <button type='submit' class='btn purple btn-circle btn-outline'>Simpan Data Baru</button>
                            </div>
                        </div>
                    </div>

                    
                <?php echo form_close() ?>


<script type="text/javascript">
    
    $('select[name=master_data_aset_id]').change(function(event) {
        event.preventDefault();
        var targetObj = $('select[name=lokasi]');
        var send_data = { master_data_aset_id : $(this).val(),[csrfName]:csrfHash  };
        var url       = '<?php echo $this->areaUrl.'getLokasi' ?>';
        main.dropdownAjax(targetObj, send_data, url);
       
       $('#shb').empty();
       $('#tableRincianBelanja').empty();
      

    });

    $('select[name=lokasi]').change(function(event) {
        event.preventDefault();
        var targetObj = $('select[name=shb]');
        var send_data = { lokasi_id : $(this).val(), master_data_aset_id : $('#master_data_aset_id').val(),[csrfName]:csrfHash  };
        var url       = '<?php echo $this->areaUrl.'getShbRincian' ?>';
        main.dropdownAjax(targetObj, send_data, url);
        $('#tableRincianBelanja').empty();

        
    });

    $('select[name=aset_baru]').change(function(event) {
        event.preventDefault();
        var targetObj = $('select[name=barang_baru]');
        var send_data = { aset_baru_id : $(this).val(),[csrfName]:csrfHash  };
        var url       = '<?php echo $this->areaUrl.'getShbObjekAset' ?>';
        main.dropdownAjax(targetObj, send_data, url);
        
    });

 
      $('select[name=shb]').change(function (e) { 
        e.preventDefault();
        $.ajax({
            type: "POST",
            url:  "<?php echo $this->areaUrl.'getBarangAset' ?>",
            data: {shb_id : $(this).val(), master_data_aset_id : $('#master_data_aset_id').val(),lokasi_id : $('#lokasi').val(), [csrfName]:csrfHash},
            dataType: "json",
            success: function (res) {
                var col1 = 1; var col2 = 1; var col3 = 1; var col4 = 1; var col5 = 1; var col6 = 1; var col7 = 1; var col8 = 1; var col9 = 1; var col10 = 1; var col11 = 1; var col12 = 1; var col13 = 1; var col14 = 1; var col15 = 1; var col16 = 1; var col17 = 1; var col18 = 1; var col19 = 1; var col20 = 1; var col21 = 1; var col22 = 1; var col23 = 1; var col24 = 1; var col25 = 1; var col26 = 1; var col27 = 1; var col28 = 1; var col29 = 1; var col30 = 1;  var col31 = 1; var col32 = 1; var col33 = 1; var col34 = 1; var col35 = 1; var col36 = 1;var col37 = 1;var col38 = 1;
                    $('#tableRincianBelanja').html('')
                    $.each(res.rincian, function (i, v) { 
                        
                        var rin =   '<tr>'+
                                        '<td>'+
                                        '<input type="hidden" name="rincianId[]" value="'+ col1++ +'">'+
                                        '<input type="hidden" name="id_'+ col2++ +'[]" value="'+v.id+'">'+
                                        '<input type="hidden" name="kode_alat_'+ col3++ +'[]" value="'+v.kode_alat+'">'+
                                        '<input type="hidden" name="kode_lokasi_'+ col4++ +'[]" value="'+v.kode_lokasi+'">'+
                                        '<input type="hidden" name="nama_barang_'+ col5++ +'[]" value="'+v.nama_barang+'">'+
                                        '<input type="hidden" name="letak_'+ col6++ +'[]" value="'+v.letak+'">'+
                                        '<input type="hidden" name="luas_tanah_'+ col7++ +'[]" value="'+v.luas_tanah+'">'+
                                        '<input type="hidden" name="luas_bangunan_'+ col8++ +'[]" value="'+v.luas_bangunan+'">'+
                                        '<input type="hidden" name="kontruksi_'+ col9++ +'[]" value="'+v.kontruksi+'">'+
                                        '<input type="hidden" name="tingkat_'+ col10++ +'[]" value="'+v.tingkat+'">'+
                                        '<input type="hidden" name="pondasi_'+ col11++ +'[]" value="'+v.pondasi+'">'+
                                        '<input type="hidden" name="lantai_'+ col12++ +'[]" value="'+v.lantai+'">'+
                                        '<input type="hidden" name="dinding_'+ col13++ +'[]" value="'+v.dinding+'">'+
                                        '<input type="hidden" name="plafon_'+ col14++ +'[]" value="'+v.plafon+'">'+
                                        '<input type="hidden" name="atap_'+ col15++ +'[]" value="'+v.atap+'">'+
                                        '<input type="hidden" name="merk_'+ col16++ +'[]" value="'+v.merk+'">'+
                                        '<input type="hidden" name="tipe_'+ col17++ +'[]" value="'+v.tipe+'">'+
                                        '<input type="hidden" name="kapasitas_mesin_'+ col18++ +'[]" value="'+v.kapasitas_mesin+'">'+
                                        '<input type="hidden" name="warna_'+ col19++ +'[]" value="'+v.warna+'">'+
                                        '<input type="hidden" name="nomor_rangka_'+ col20++ +'[]" value="'+v.nomor_rangka+'">'+
                                        '<input type="hidden" name="nomor_mesin_'+ col21++ +'[]" value="'+v.nomor_mesin+'">'+
                                        '<input type="hidden" name="nomor_polisi_'+ col22++ +'[]" value="'+v.nomor_polisi+'">'+
                                        '<input type="hidden" name="nomor_bpkb_'+ col23++ +'[]" value="'+v.nomor_bpkb+'">'+
                                        '<input type="hidden" name="nilai_baru_'+ col24++ +'[]" value="'+v.nilai_baru+'">'+
                                        '<input type="hidden" name="nilai_perolehan_'+ col25++ +'[]" value="'+v.nilai_perolehan+'">'+
                                        '<input type="hidden" name="tahun_perolehan_'+ col26++ +'[]" value="'+v.tahun_perolehan+'">'+
                                        '<input type="hidden" name="gambar_barang_img_'+ col27++ +'[]" value="'+v.gambar_barang_img+'">'+
                                        '<input type="hidden" name="gambar_stnk_img_'+ col28++ +'[]" value="'+v.gambar_stnk_img+'">'+
                                        '<input type="hidden" name="gambar_bpkb_img_'+ col29++ +'[]" value="'+v.gambar_bpkb_img+'">'+
                                        '<input type="hidden" name="qrcode_'+ col30++ +'[]" value="'+v.qrcode+'">'+
                                        '<input type="hidden" name="satuan_'+ col31++ +'[]" value="'+v.satuan+'">'+
                                        '<input type="hidden" name="jumlah_'+ col32++ +'[]" value="'+v.jumlah+'">'+
                                        '<input type="hidden" name="kondisi_id_'+ col33++ +'[]" value="'+v.kondisi_id+'">'+
                                        '<input type="hidden" name="pegawai_id_'+ col34++ +'[]" value="'+v.pegawai_id+'">'+
                                        '<input type="hidden" name="ruangan_id_'+ col35++ +'[]" value="'+v.ruangan_id+'">'+
                                        '<input type="hidden" name="no_register_'+ col36++ +'[]" value="'+v.no_register+'">'+
                                        '<input type="hidden" name="tgl_bpkb_'+ col37++ +'[]" value="'+v.tgl_bpkb+'">'+
                                        '<input type="hidden" name="bahan_'+ col38++ +'[]" value="'+v.bahan+'">'+

                                            '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes " name="record" value="'+v.id+'"  /> <span></span> </label>'+
                                        '</td>'+
                                        '<td>'
                                            +v.nama_barang+
                                        '</td>'+
                                        '<td align="center">'
                                            +v.tahun_perolehan+
                                        '</td>'+
                                        '<td>'
                                            +v.keterangan+
                                        '</td>'+
                                    '</tr>'
                        $('#tableRincianBelanja').append(rin)

                       


                         $(".delete-row").click(function() {
                $("table tbody").find('input[name="record"]').each(function() {
                    if ($(this).is(":checked")) {
                        $(this).parents("tr").remove();
                    

                        }
                    });
                });
                    });
                
            }
        });
    });

     $('#check_all').click(function(event) {
          if(this.checked) {
              // Iterate each checkbox
              $(':checkbox').each(function() {
                  this.checked = true;
              });
          }
          else {
            $(':checkbox').each(function() {
                  this.checked = false;
              });
          }
        });
</script>

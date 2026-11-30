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
            
                <?php echo form_open($action, 'id="inputForm" class="form-horizontal"'); ?>

                    <div class='form-body'> 

                        <div class='row'>
                        
                            <div class='col-md-12'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Transaksi</label>
                                    <div class='col-md-5'>
                                        <select name='transaksi_id' class='form-control form-filter select2-ajax' data-url='<?php echo site_url('ReturPembelian/dd/transaksiModel') ?>'> </select>
                                    </div>
                                </div>
                            </div>
                            
                            
                        </div>

                           <div class='row'>
                            <div class='col-md-12'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Keterangan Pengembalian</label>
                                    <div class='col-md-5'>
                                       <textarea name="keterangan" id="keterangan" class="form-control"></textarea>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                            <div class='col-md-12'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Tgl Transaksi</label>
                                    <div class='col-md-5'>
                                       <div class='input-group date date-picker ' >
                                                <span class='input-group-btn'>
                                                    <button class='btn default' type='button'>
                                                        <i class='fa fa-calendar'></i> </button>
                                                </span>
                                                <input type='text' class='form-control ' readonly name="tgl_pengembalian" value="<?= date('d-m-Y') ?>" required>
                                            </div>
                                    </div>
                                </div>
                            </div>
                               
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="table-responsive">
                                   <table class="table table-bordered table-hover ">
                                <thead>
                                    <tr role="row" class="heading" id="tableHeader">
                                        <th width="2%"> </th>
                                
                                        <th>Nama Barang</th>
                                        <th>Harga Beli</th>
                                        <th>Jumlah Beli</th>
                                        <th>Stok Barang</th>
                                        <th>Pengembalian</th>
                                    </tr>
                                </thead>
                                <tbody id="tableRincianBelanja"> </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="6"headers="">
                                           <!--  <button type="submit" class="btn red btn-circle btn-sm btn-outline" id="btn-simpan-gu"><i class="fa fa-save fa-lg"></i>Simpan Pengembalian</button> -->
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                            </div>
                            </div>
                            
                        </div>

                     
              
                    </div>

            
                    <div class='form-actions'>
                        <div class='row'>
                            <div class='col-md-offset-5 col-md-7'>
                                <button type='submit' id="btn-simpan-gu" class='btn purple-seance btn-circle btn-outline'>Simpan Pengembalian</button>
                            </div>
                        </div>
                    </div>
                        
                <?php echo form_close() ?>
                
            </div>
        </div>
    </div>
</div> 


<script type="text/javascript">
    var i=1;
    $('select[name=transaksi_id]').change(function (e) { 
        e.preventDefault();
        $.ajax({
            type: "POST",
            url: "<?php echo site_url('ReturPembelian/getbelibyID') ?>",
            data: {transaksiId : $(this).val(), [csrfName]:csrfHash },
            dataType: "json",
            success: function (res) {
                $('#no-dpa').html(res.belanja.id_transaksi)
                $('#jumlah').html(res.belanja.total)
                //document.fpengembalian.uraian.value = res.belanja.id_transaksi
             
                // $('#status').html(res.belanja.status_belanja)

                if ( res.rincian != false )
                {
                    $('#tableRincianBelanja').html('')
                    $.each(res.rincian, function (i, v) { 
                        var maxjml = ( parseInt(v.jml_beli) <= parseInt(v.stokbarang) ) ? parseInt(v.jml_beli) : parseInt(v.stokbarang);
                        
                        var rin =   '<tr>'+
                                        '<td>'+
                                            '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes rincianId" name="rincianId[]" id="checkbox_'+v.master_barang_id+'" value="'+v.master_barang_id+'" /> <span></span> </label>'+
                                        '</td>'+
                                        '<td>'

                                            +v.nm_barang+
                                            
                                        '</td>'+
                                        '<td class="text-right">'
                                            +'<input type="hidden" value="'+v.master_barang_id+'" name="id_barang_'+ v.master_barang_id +'[]">'
                                            +'<input type="hidden" value="'+v.harga_beli+'" name="harga_'+v.master_barang_id+'[]">'
                                            +'<input type="hidden" value="'+v.nm_barang+'" name="nm_barang_'+v.master_barang_id+'[]">'
                                            +formatRupiah(v.harga_beli)+
                                        '</td>'+
                                
                                        '<td class="text-center ru">'+v.jml_beli+'</td>'+
                                         '<td class="text-center ru">'+v.stokbarang+'</td>'+
                                        '<td>'+
                                            '<input type="number" name="jml_pengembalian_'+v.master_barang_id+'[]" value="" class="form-control input-sm inp_pengajuan" min="1" max="'+maxjml+'" >'+
                                        '</td>'+
                                    '</tr>'
                        $('#tableRincianBelanja').append(rin)
                    });
                }
            }
        });
    });

        $('body').find('.table').bind('keyup', '.inp_pengajuan', function(event){
        var target = $(event.target);
        var nilai = target.val();
        var id = target.data('id');
        console.log(nilai);
        console.log(target.parent().parent().find('.checkboxes'));
        if(nilai != '' && nilai != 0)
            target.parent().parent().find('.checkboxes').prop('checked', true);
        else
            target.parent().parent().find('.checkboxes').prop('checked', false);
    });

    $('#inputForm').submit(function(e) {
        e.preventDefault();

        var arrRincianId = [];
        var i            = 0;
        $('.rincianId:checked').each(function () {
           arrRincianId[i++] = $(this).val();
        });
        if ( i == 0 ) {
            toastr.error('Pilih rincian');
            return
        }
        var tgl_pengembalian = $('input[name=tgl_pengembalian]').val();
        if ( tgl_pengembalian == '') {
            toastr.error('Tanggal Harus Diisi');
            return
        }

        var keterangan = $('#keterangan').val();
        if ( keterangan == '') {
            toastr.error('Keterangan Harus Diisi');
            return
        }
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            beforeSend: function (e) {
                $('#btn-simpan-gu').button('loading');
            }
        })
        .done(function(res) {
            console.log("success");
            window.location.href = res.url
        })
        .fail(function() {
            console.log("error");
        })
        .always(function() {
            console.log("complete");
            $('#btn-simpan-gu').button('reset');
        });
      
        
    });

    function formatRupiah(angka){
        nilai = angka;
      var number_string = nilai.toString(),
                        split   = number_string.split(','),
                        sisa    = split[0].length % 3,
                        rupiah  = split[0].substr(0, sisa),
                        ribuan  = split[0].substr(sisa).match(/\d{1,3}/gi);
                            
                    if (ribuan) {
                        separator = sisa ? '.' : '';
                        rupiah += separator + ribuan.join('.');
                    }
                    if(nilai == 0){
                        return 0;
                    }else{
                        return rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
                    }
    }

    
toastr.options = {
  "closeButton": false,
  "debug": false,
  "positionClass": "toast-bottom-right",
  "onclick": null,
  "showDuration": "1000",
  "hideDuration": "1000",
  "timeOut": "5000",
  "extendedTimeOut": "1000",
  "showEasing": "swing",
  "hideEasing": "linear",
  "showMethod": "fadeIn",
  "hideMethod": "fadeOut"
}


</script>
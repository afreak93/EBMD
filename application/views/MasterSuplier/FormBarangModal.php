<div class="modal fade" id="tujuan-modal" role="basic" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title">Form tambah barang</h4>
            </div>
            <form action="<?= $action ?>" method="POST" class="form-horizontal" id="form-tambah-tujuan">
                <div class="modal-body">
                 

                        <div class='form-group'>
                            <label class='col-md-4 control-label'>Nama Suplier <span class="required">*</span></label>
                            <div class='col-md-8'>
                                <input type="text" name="namawp" class="form-control"  value="<?php echo $row->nm_suplier?>" readonly>
                            </div>
                            
                        </div>
                 
                        <div class='form-group'>
                            <label class='col-md-4 control-label'>Nama Barang <span class="required">*</span></label>
                            <div class='col-md-8'>
                                  <select name='master_barang_id' id='pilih'  class='form-control form-filter select2-ajax' data-url='<?php echo site_url('MasterSuplier/ddbarang/MasterBarangModel') ?>'></select>
                            </div>
                            
                        </div>

                        
           
                   
                </div>
               
                     <div class="modal-footer">
                        <div class='col-md-12'>
                            <br>
                            <button type="button" class="btn dark btn-outline" data-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn red">Simpan Tujuan</button>
                        </div>
                    </div>
            
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>


<script>
    $('#tujuan-modal').modal('show');
    $('#btn-add-tujuan').show();

    

    $('#form-tambah-tujuan').submit(function(e) {
        e.preventDefault();
        main.submitAjax($(this), {f_success:load_bill});
    });


    // form tambah rekening

    function tambahRekening() {
        $('#tambah-rekening-modal').modal('show');
    }

    $('#form-tambah-rekening').submit(function(e) {
        e.preventDefault();
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            dataType: 'json',
            data: $(this).serialize(),
            beforeSend:function(){
                $('#btn-submit-rekening').button('loading')
            }
        })
        .done(function(data) {
            console.log("success");
            if (data.success) 
            {
                $('#notif-no-rekening').html('')
                $('select[name=kodeBankTujuan').val(data.rek.BankId)
                $('input[name=noRekeningTujuan').val(data.rek.NoRekeningTujuan)
                $('input[name=namaRekeningTujuan').val(data.rek.NamaRekeningTujuan)
                $('#tambah-rekening-modal').modal('hide');
            }
            else
            {
                $('#notif-no-rekening').html(data.message)
            }
        })
        .fail(function() {
            console.log("error");
        })
        .always(function() {
            $('#btn-submit-rekening').button('reset')
            console.log("complete");
        });
        
    });

    // plugin
    $(".mask-no-rekening").inputmask({
        "mask": "9",
        "repeat": 15,
        "greedy": false
    }); 
     $('.date-picker').datepicker({
                rtl: App.isRTL(),
                orientation: "left",
                format: 'dd-mm-yyyy',
                autoclose: true
            });
   

    $("#pilih").select2({
    allowClear: true,
    multiple: false,
    dropdownParent: $("#tujuan-modal").parent(),
    escapeMarkup: function (m) {
        return m;
    },
});
</script>
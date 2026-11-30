<div class="modal fade" id="tujuan-modal" role="basic" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title">Penyesuaian stok</h4>
            </div>

            <form action="<?php echo $action ?>" method="POST" class="form-horizontal" id="form-tambah-rekening" name="form">
              
                <div class="modal-body">
                    
                        <div class='form-group'>
                            <label class='col-md-4 control-label'>Kode barang<span class="required">*</span></label>
                            <div class='col-md-8'>
                                <input type="text" name="id_master_barang" id="id_master_barang" class="form-control" value="<?=$barang->id_master_barang?>" required readonly>
                            </div>
                        </div>
                        <div class='form-group'>
                            <label class='col-md-4 control-label'>Nama barang<span class="required">*</span></label>
                            <div class='col-md-8'>
                                <input type="text" name="nama_barang" id="nama_barang" class="form-control" value="<?=$barang->nm_barang?>" required readonly>
                            </div>
                        </div>
                        <div class='form-group'>
                            <label class='col-md-4 control-label'>Stok sebelumnya<span class="required">*</span></label>
                            <div class='col-md-5'>
                                <input type="text" name="stok_sebelum" id="stok_sebelum" class="form-control" value="<?=$barang->stokbarang?>" required readonly  >
                            </div>
                        </div>
                         <div class='form-group'>
                            <label class='col-md-4 control-label'><?= $penyesuaian?> stok<span class="required">*</span></label>
                            <div class='col-md-5'>
                                <input type="number" min='1' class="form-control" name="stok_barang" value="" required id="stok_barang">
                            
                                 <input type="hidden" name="operan" class="form-control" value="<?= $operan?>" required id="operan">
                            </div>
                        </div>
                        <div class='form-group'>
                            <label class='col-md-4 control-label'>Stok sekarang<span class="required">*</span></label>
                            <div class='col-md-5'>
                                <input type="text" name="stok_sekarang" class="form-control" value="" required readonly id="stok_sekarang">
                            </div>
                        </div>
                
                </div>
                
                     <div class="modal-footer">
                        <div class='col-md-12'>
                            <br>
                            <button type="button" class="btn dark btn-outline btn-circle" data-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn red btn-outline btn-circle" id="btn-submit-rekening"> Simpan</button>
                        </div>
                    </div>
                
            </form>
            
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>


<script>

$('#stok_barang').change(function(e){
    var operan       = $('#operan').val();
    var stok_sebelum = $('#stok_sebelum').val();
    var stok_barang  = $('#stok_barang').val();
    var stok

    if(operan=='bertambah'){
       stok = parseInt(stok_sebelum) + parseInt(stok_barang);
    }else{
       stok = parseInt(stok_sebelum) - parseInt(stok_barang);
    }
    if(stok < 0){
        alert('Stok tidak boleh kurang dari 0');
        form.stok_sekarang.value='';
    }else{
        form.stok_sekarang.value= stok;
    }
    
});

$('#tujuan-modal').modal('show');



  $('#form-tambah-rekening').submit(function(e) {
        e.preventDefault();
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            dataType: 'json',
            data: {id_master_barang:$('#id_master_barang').val(),nama_barang:$('#nama_barang').val(),stok_barang:$('#stok_barang').val(),operan : $('#operan').val(),stok_sekarang:$('#stok_sekarang').val(),[csrfName]:csrfHash},
            beforeSend:function(){
                $('#btn-submit-rekening').button('loading')
            }
        })
        .done(function(data) {
            console.log("success");
            if (data.success) 
            {
               load_dataTable();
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

</script>
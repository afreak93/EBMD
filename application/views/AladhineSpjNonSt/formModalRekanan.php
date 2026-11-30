
<div class="modal fade bs-modal-md" id="tujuan-modal" role="basic" aria-hidden="false">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title">Form Rekanan</h4>
            </div>
            
            <form action="<?= $action ?>" method="POST" class="form-horizontal" id="form-tambah-tujuan">
               
                 <div class='modal-body'> 

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Nik Rekanan</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="nik_rekanan" id="nik_rekanan" placeholder="Nik Rekanan" value="" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Nama Rekanan</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="nama_rekanan" id="nama_rekanan" placeholder="Nama Rekanan" value="" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Alamat</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="alamat" id="alamat" placeholder="Alamat" value="" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Telepon</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="telepon" id="telepon" placeholder="Telepon" value="" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Npwp</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="npwp" id="npwp" placeholder="Npwp" value="" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Nama Rek Bank</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="nama_rek_bank" id="nama_rek_bank" placeholder="Nama Rek Bank" value="" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>No Rek Bank</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="no_rek_bank" id="no_rek_bank" placeholder="No Rek Bank" value="" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>
              
                    </div>
            
               
                     <div class="modal-footer">
                        <div class='col-md-12'>
                            <br>
                           
                              <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                            <button type="button" class="btn dark btn-outline btn-circle" data-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn btn-outline btn-circle blue">Simpan</button>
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
  $('#form-tambah-tujuan').submit(function(e) {
        e.preventDefault();
        

        if($('#nik_rekanan').val() === ''){
            toastr.error('NIK tidak boleh kosong');
            return
        }

        if($('#nama_rekanan').val() === ''){
            toastr.error('Nama rekanan tidak boleh kosong');
            return
        }
        if($('#alamat').val() === ''){
            toastr.error('Alamat tidak boleh kosong');
            return
        }
        if($('#no_rek_bank').val() === ''){
            toastr.error('Nomor rekening bank tidak boleh kosong');
            return
        }
         if($('#nama_rek_bank').val() === ''){
            toastr.error('Nama rekening bank tidak boleh kosong');
            return
        }
        if($('#npwp').val() === ''){
            toastr.error('NPWP bank tidak boleh kosong');
            return
        }
        if($('#telepon').val() === ''){
            toastr.error('Telepon bank tidak boleh kosong');
            return
        }





        main.submitAjaxModal($(this), {f_modal:'ok'});
    });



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
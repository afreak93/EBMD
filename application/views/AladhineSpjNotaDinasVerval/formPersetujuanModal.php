<div class="modal fade" id="tujuan-modal" role="basic" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title"><?= $title ?></h4>
            </div>
            <form action="<?php echo $action ?>" method="POST" class="form-horizontal" id="form-tambah-tujuan">
                <div class="modal-body">
                    
                        <div class='form-group'>
                            <label class='col-md-4 control-label'>Tgl Persetujuan<span class="required">*</span></label>
                            <div class='col-md-8'>
                               <div class='input-group date date-picker' >
                                    <span class='input-group-btn'>
                                        <button class='btn default' type='button'>
                                            <i class='fa fa-calendar'></i> </button>
                                    </span>
                                    <input type='text' class='form-control ' readonly name="tgl_transaksi" value="<?= date('d-m-Y')?>" required>
                                </div>
                            </div>
                        </div>
                
                </div>
                
                     <div class="modal-footer">
                        <div class='col-md-12'>
                            <br>
                            <input type="hidden" name="referenceId" value="<?php echo $referenceId?>">
                            <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                            <button type="button" class="btn dark btn-outline btn-circle" data-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn green btn-outline btn-circle">Setujui</button>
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
        main.submitAjax($(this));
    });

           $('.date-picker').datepicker({
                rtl: App.isRTL(),
                orientation: "left",
                format: 'dd-mm-yyyy',
                autoclose: true
            });




</script>
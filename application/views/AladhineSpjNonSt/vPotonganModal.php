<div class="modal fade" id="potongan-modal" role="basic" aria-hidden="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title">Tambah Pajak / Potongan</h4>
            </div>
            <form action="<?= $action ?>" method="POST" class="form-horizontal" id="form-tambah-potongan">
                <div class="modal-body">
                  
                    
                    <div class='form-group'>
                        <label class='control-label col-md-4'>Pajak / Potongan<span class="required">*</span> </label>
                        <div class='col-md-8'>
                            <?= form_dropdown('pajakId', [''=>'pilih']+$pajak_dd, '','class="form-control" id="pajakId" required'); ?>
                        </div>
                    </div>
                    <div class='form-group'>
                        <label class='control-label col-md-4'>ID Billing <span class="required">*</span> </label>
                        <div class='col-md-8'>
                            <input type="text" class="form-control" name="idBillingPajak" id="idBilling"  required/>
                        </div>
                    </div>
                    
                    <div class='form-group'>
                        <label class='control-label col-md-4'>Jumlah <span class="required">*</span> </label>
                        <div class='col-md-8'>
                            <input type="number" class="form-control mask-currency" name="jumlahPotongan" id="jumlahPotongan"  required/>
                        </div>
                    </div>
                   

                 </div>
                 <div class="modal-footer">
                    <div class='col-md-12'>
                        <br>
                        <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                        <input type="hidden" name="rincId" value="<?= $rincId ?>">
                        <button type="submit" class="btn red">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<script>
    $('#potongan-modal').modal('show');

    $('#form-tambah-potongan').submit(function(e) {
        e.preventDefault();
        main.submitAjax($(this), {f_success:load_rincian_rekening});
    });

    $('#pajakId').change(function(event) {
        $('input[name=kd_rekening]').val($(this).find('option:selected').text());
    });

    // plugin
    $('.date-picker').datepicker({
                rtl: App.isRTL(),
                orientation: "left",
                format: 'dd-mm-yyyy',
                autoclose: true
            });

</script>
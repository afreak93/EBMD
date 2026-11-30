<div class="modal fade bs-modal-md" id="tujuan-modal" role="basic" aria-hidden="false">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title">Pilih Jenis Surat Tugas</h4>
            </div>
            <form  class="form-horizontal" id="form-tambah-tujuan">
                <!-- <?php echo form_open($action, 'id="input-form" class="form-horizontal" '); ?> -->
                <div class="modal-body">
                  <div class='row'> 
                          <div class='col-md-12'>
                            <div class='form-group'>
                             
                                <div class='col-md-6'>
                                      <button class="btn btn-lg btn-outline btn-circle green" type="button" onClick="pindah('StPengemudi')">Surat Tugas Pengemudi</button>
                                </div>
                                <div class='col-md-6'>
                                    <button class="btn btn-lg btn-outline btn-circle blue" type="button" onClick="pindah('StBiasa')">Surat Tugas Perdin</button>
                                </div>
                            
                            </div>
                        </div>
                    </div>
               
                   
                    
                   
                </div>
            
            </form>
            <!-- <?php echo form_close() ?> -->
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>



<script>




$('#tujuan-modal').modal('show');

function pindah(argument) {
    location.href = "<?php echo $this->areaUrl.'create/' ?>"+argument;
}


</script>

<!-- <script src="<?php echo base_url() ?>assets/pages/scripts/table-datatables-managed.min.js" type="text/javascript"></script> -->


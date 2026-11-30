<style type="text/css">
    #tujuan-modal .modal-dialog{
        width :90%;
        height:80%;
       padding: 0;
    }


</style>


<div class="modal fade" id="tujuan-modal" role="basic" aria-hidden="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title"> <i class="fa fa-lg fa-print"></i> DOKUMEN <?= strtoupper($nama_dokumen) ?></h4>
            </div>
            
                <div class="modal-body">
                 

                 <iframe src="<?= $cetak ?> " frameborder="no" width="100%" height="650"></iframe>
                 
                       
                   
                </div>
               
                   
            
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


   
</script>
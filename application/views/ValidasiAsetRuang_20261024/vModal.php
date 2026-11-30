<style type="text/css">

.modal-body th {
  text-align: center;
   background-color: #590C97 !important;
  color: white;
}

   
</style>


<div class="modal fade" id="tujuan-modal" role="" aria-hidden="false">
    <div class="modal-dialog modal-full">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title"><i class="fa fa-pencil"></i> DATA ASET LAINNYA</h4>
            </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table cellpadding="2px" class="table table-bordered table-hover table-striped table-responsive-sm ">
                            <thead>
                                <tr role="row" class="table-primary" id="tableHeader">
                                    <th width="10%">Nama data</th>
                                    <th width="20%">Rincian</th>
                                    <th width="10%">No Register</th>
                                    <th width="10%">Merk</th>
                                    <th width="10%">Tipe</th>
                                    <th width="10%">Tahun Perolehan</th>
                                    <th width="15%">Nilai</th>
                                    <th width="15%">Nama Ruangan</th>
                                    <th width="15%">QRCode</th>
                                </tr>
                            </thead>

                            <tbody class="tbl-font">
                                <?php foreach ($aset_lainnya as $key) {  

                                    if($key->qrcode === '1'){
                                        $nama_data = decimalToHexBcmath($key->nama_data);
                                    }else{
                                        $nama_data = $key->nama_data;
                                    }

                                    ?>
                                <tr>
                                    <td><?= $nama_data ?></td>
                                    <td><?= $key->nama_shb_sub_sub_rincian_objek?></td>
                                    <td align="center"><?= $key->no_register ?></td>
                                    <td><?= $key->merk ?></td>
                                    <td><?= $key->tipe ?></td>
                                    <td align="center"><?= $key->tahun_perolehan ?></td>
                                    <td align="right"><?= idr($key->nilai_baru) ?></td>
                                    <td><?= $key->nama_ruangan ?></td>
                                    <td><a data-fancybox="gallery" href="<?php echo load_image($key->qrcode); ?>">
                                        <img class="btn no-space" style="max-width: 100px; max-height: 100px;" src="<?php echo load_image($key->qrcode); ?>" alt="Image">
                                            </a></td>
                                </tr>
                                <?php }?>
    
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class='col-md-12'>
                        <br>
                        <button type="button" class="btn dark btn-outline" data-dismiss="modal" id="tutup-modal">Tutup</button>
                    </div>
                </div>
            
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>


<script>
 
 

    $('#tujuan-modal').modal('show');
    $('#tutup-modal').click(function(){
        window.location.reload();
    }
    );
   
   
  





    // plugin
    $(".mask-no-rekening").inputmask({
        "mask": "9",
        "repeat": 15,
        "greedy": false
    }); 
     $('.date-picker').datepicker({
                rtl: App.isRTL(),
                orientation: "left",
                format: 'yyyy-mm-dd',
                autoclose: true
            });

      
    
    
</script>
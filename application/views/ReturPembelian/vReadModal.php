<style type="text/css">
    #tujuan-modal .modal-dialog{
        width :60%;
            }
        th {
          color:white;
          font-size:12pt;
          text-align: center;
        }
   
</style>



<div class="modal fade" id="tujuan-modal" role="" aria-hidden="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title"><i class="fa fa-pencil"></i> DATA PENGEMBALIAN</h4>
            </div>
            <form action="" method="POST" class="form-horizontal" id="form-wp">
                <div class="modal-body">
                    <div class="col-lg-12">                                       
                        <div class="col-md-12">
                            <div class="portlet  box green">
                                <div class="portlet-title">
                                    <div class="caption">
                                        <i class="fa fa-cubes"></i>Detail pembelian barang </div>
                                    <div class="tools">
                                        <a href="javascript:;" class="collapse"> </a>
                                        <a href="#portlet-config" data-toggle="modal" class="config"> </a>
                                        <a href="javascript:;" class="reload"> </a>
                                        <a href="javascript:;" class="remove"> </a>
                                    </div>
                                </div>
                                <div class="portlet-body">
                                 
    <div class='row'>
        <div class='col-xs-12'>
            <div class='portlet light'>
                <div class='portlet-title'>
                    <div class='caption'>
                        <?php echo btnBack() ?>
                        <span class='caption-subject bold'></span>
                    </div>
                    <div class="actions">
                        
                    </div>
                </div>
                <div class='portlet-body'>
                    <table class="table">
                      
                        <tr>
                            <td>No Transaksi</td>
                            <td><?php echo $row->no_transaksi; ?></td>
                        </tr>
                        <tr>
                            <td>Tgl Transaksi</td>
                            <td><?php echo $row->tgl_transaksi; ?></td>
                        </tr>
                        <tr>
                            <td>Total Pengembalian</td>
                            <td><?php echo idr($row->total); ?></td>
                        </tr>
                        
                        <tr>
                            <td>Nm Suplier</td>
                            <td><?php echo $row->nm_suplier; ?></td>
                        </tr>
                        <tr>
                            <td>Alamat</td>
                            <td><?php echo $row->alamat; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class='row'>
        <div class="col-md-6">
            <div class="portlet  box green">
                <div class="portlet-title">
                    <div class="caption">
                        <i class="fa fa-cubes"></i>Detail pembelian barang </div>
                    <div class="tools">
                        <a href="javascript:;" class="collapse"> </a>
                        <a href="#portlet-config" data-toggle="modal" class="config"> </a>
                        <a href="javascript:;" class="reload"> </a>
                        <a href="javascript:;" class="remove"> </a>
                    </div>
                </div>
                <div class="portlet-body">
                    <div class="table-scrollable">
                        <table class="table table-striped table-bordered table-advance table-hover">
                            <thead>
                                <tr>
                                    <th><center>
                                        <i class="fa fa-briefcase"></i> Nama Barang </center> </th>
                                    <th class="hidden-xs"> <center>
                                        <i class="fa fa-money"></i> Harga </center> </th>
                                    <th> <center>
                                        <i class="fa fa-shopping-cart"></i> Jumlah </center> </th>
                                    <th> <center> <i class="fa fa-money"></i> Subtotal </center> </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pembelian as $k) { ?>
                                
                                
                                <tr>
                                    <td class="highlight">
                                        <div class="success"></div>
                                        <a href="javascript:;"> <?= $k->nm_barang?> </a>
                                    </td>
                                    <td align="right"> <?= idr($k->harga_debet)?> </td>
                                    <td align="center"> <?= idr($k->jml_debet)?> </td>
                                   <td align="right"> <?= idr($k->subtotal_debet)?> </td>
                                </tr>

                                <?php } ?>
                               
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>  
        </div>
        <div class="col-md-6">
            <div class="portlet  box green">
                <div class="portlet-title">
                    <div class="caption">
                        <i class="fa fa-cubes"></i>Detail pengembalian barang </div>
                    <div class="tools">
                        <a href="javascript:;" class="collapse"> </a>
                        <a href="#portlet-config" data-toggle="modal" class="config"> </a>
                        <a href="javascript:;" class="reload"> </a>
                        <a href="javascript:;" class="remove"> </a>
                    </div>
                </div>
                <div class="portlet-body">
                    <div class="table-scrollable">
                        <table class="table table-striped table-bordered table-advance table-hover">
                            <thead>
                                <tr>
                                    <th><center>
                                        <i class="fa fa-briefcase"></i> Nama Barang </center> </th>
                                    <th class="hidden-xs"> <center>
                                        <i class="fa fa-money"></i> Harga </center> </th>
                                    <th> <center>
                                        <i class="fa fa-shopping-cart"></i> Jumlah </center> </th>
                                    <th> <center> <i class="fa fa-money"></i> Subtotal </center> </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pengembalian as $k) { ?>
                                
                                
                                <tr>
                                    <td class="highlight">
                                        <div class="success"></div>
                                        <a href="javascript:;"> <?= $k->nm_barang?> </a>
                                    </td>
                                    <td align="right"> <?= idr($k->harga_kredit)?> </td>
                                    <td align="center"> <?= idr($k->jml_kredit)?> </td>
                                   <td align="right"> <?= idr($k->subtotal_kredit)?> </td>
                                </tr>

                                <?php } ?>
                               
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>  
        </div>
    </div>


                                </div>
                            </div>  
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class='col-md-12'>
                        <br>
                        <button type="button" class="btn dark btn-outline" data-dismiss="modal" id="tutup-modal">Tutup</button>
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
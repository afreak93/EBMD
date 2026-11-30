<section class='content'>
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

</section>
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
                          <a href="<?php echo site_url('penjualan/printreadmobile/'.$row->id_transaksi) ?>" ><i class="fa fa-print"></i> Cetak</a>
                          <a href="<?php echo site_url('penjualan/printread/'.$row->id_transaksi) ?>" ><i class="fa fa-print"></i> Cetak</a>
                    </div>
                </div>
                <div class='portlet-body'>
                    <table class="table">
                        <tr>
                            <td>Id Transaksi</td>
                            <td><?php echo $row->id_transaksi; ?></td>
                        </tr>
                        <tr>
                            <td>No Transaksi</td>
                            <td><?php echo $row->no_transaksi; ?></td>
                        </tr>
                        <tr>
                            <td>Tgl Transaksi</td>
                            <td><?php echo $row->tgl_transaksi; ?></td>
                        </tr>
                        <tr>
                            <td>Total</td>
                            <td><?php echo idr($row->total); ?></td>
                        </tr>
                        <tr>
                            <td>Nama</td>
                            <td><?php echo $row->nama; ?></td>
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
                    <div class="table-scrollable">
                        <table class="table table-striped table-bordered table-advance table-hover">
                            <thead>
                                <tr>
                                    <th><center>
                                        <i class="fa fa-briefcase"></i> Nama Barang </center> </th>
                                    <th > <center>
                                        <i class="fa fa-money"></i> Harga </center> </th>
                                    <th> <center>
                                        <i class="fa fa-shopping-cart"></i> Jumlah </center> </th>
                                    <th> <center> <i class="fa fa-money"></i> Subtotal </center> </th>
                                </tr>
                            </thead>
                            <tbody>
                                
                                <?php 
                                $subtotal[]='';
                                foreach ($pembelian as $k) {
                                    $subtotal[]=$k->subtotal_kredit;
                                 ?>
                                    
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
                                <tr>
                                    <td class="highlight" colspan="3" align="right">
                                       
                                        Total Pembelian 

                                    </td>
                                  
                                   <td align="right" class="warning"> <?= idr(array_sum($subtotal)) ?> </td>
                                </tr>
                               
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>  
        </div>
    </div>
</section>
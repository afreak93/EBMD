<?php if(empty($transaksi)) {?>
<script type="text/javascript">toastr.warning('Transaksi tidak ditemukan');</script>
<?php } else { ?>

 <div class="row">
 <?php foreach ($t as $k) { ?>
    <div class="col-md-6">
        <!-- BEGIN SAMPLE TABLE PORTLET-->
        <div class="portlet box purple-soft">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-comments"></i><?= $this->pemeliharaanJenisModel->get($k)->{$this->pemeliharaanJenisModel->label} ?></div>
                <div class="tools">
                    <a href="javascript:;" class="collapse"> </a>
                    <a href="#portlet-config" data-toggle="modal" class="config"> </a>
                    <a href="javascript:;" class="reload"> </a>
                    <a href="javascript:;" class="remove"> </a>
                </div>
            </div>
            <div class="portlet-body">
                <div class="table-scrollable">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th> # </th>
                                <th> Tanggal </th>
                                <th> Uraian </th>
                                <th> Jumlah</th>
                                <!-- <th> Status </th> -->
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; $total=[]; foreach ($transaksi as $t) { ?>

                                <?php if($k == $t->transaksi_pemeliharaan_jenis_id) { ?>
                                    <?php $total[]=$t->jumlah; ?>
                                    <tr>
                                        <td> <?= $no++ ?></td>
                                        <td> <?= convertDate($t->tgl_transaksi) ?></td>
                                        <td> <?= $t->uraian ?> </td>
                                        <td> <?= idr($t->jumlah)?> </td>
                                      <!--   <td>
                                            <span class="label label-sm label-success"> Approved </span>
                                        </td> -->
                                    </tr>
                                <?php } ?>
                            <?php } ?>
                                    <tr>
                                        <td colspan="3" align="center">Total</td>
                                        <td> <span class="label label-sm label-danger">Rp. <?= idr(array_sum($total))?> </span></td>
                                    </tr>
                           
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- END SAMPLE TABLE PORTLET-->
    </div>
    
    <?php } ?>
</div>

    
<?php } ?>


   


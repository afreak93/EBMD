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
                                    $subtotal[]=$k->subtotal_debet;
                                 ?>
                                    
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

    <div class='row'>
    <div class='col-md-12'>
        <div class='portlet light bordered'>
            <div class='portlet-title'>
                <div class="caption">
                    <span class="caption-subject font-dark sbold">Beban angkut pembelian</span>
                </div>
                <div class="actions">
                 
                    <button class="btn btn-circle btn-outline blue tambah" id="btn-add-tujuan" onClick="tambah('tujuan', '<?= $row->id_transaksi ?>')" title="Tambah Brang" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Saving..." ><i class="fa fa-lg fa-plus"></i> Beban </button>
                </div>
            </div>
            <div class='portlet-body'>
             
                <div class='table-container'>
                    <div class="table-actions-wrapper">
                        <select class="table-group-action-input form-control input-inline input-small input-sm">
                            <option value="">Pilih</option>
                            <?php echo btnDestroyTable() ?>
                        </select>
                        <button class="btn btn-sm blue btn-icon-only btn-circle btn-outline table-group-action-submit">
                            <i class="fa fa-check fa-lg"> </i> </button>
                            <span> </span>
                    </div>
                    <table class="table table-bordered table-hover" id="tableBeban">
                        <thead>
                            <tr role="row" class="heading" id="tableHeader">
                                <th width="2%"> 
                                    <label class="mt-checkbox mt-checkbox-outline">
                                        <input type="checkbox" class="group-checkable">
                                        <span></span>
                                    </label>    
                                </th>
                        
                                <th>Keterangan</th>
                                <th>Jumlah</th>
                                
                            </tr>
                        </thead>
                        <tbody> </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</section>

<div class="modal fade" id="tujuan-modal" role="basic" aria-hidden="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title">Form beban pembelian barang</h4>
            </div>
            <!-- <form action="<?= $action ?>" method="POST" class="form-horizontal" id="form-tambah-tujuan"> -->
                <?php echo form_open($action, 'id="input-form" class="form-horizontal" name="fpembelian"'); ?>
                <div class="modal-body">
                 

                        <div class='form-group'>
                            <label class='col-md-4 control-label'>Keterangan pengeluaran <span class="required">*</span></label>
                            <div class='col-md-8'>
                                <textarea name="keterangan" class="form-control" id="keterangan"></textarea>
                                <input type="hidden" name="id_trx" value="<?= $row->id_transaksi ?>">
                                <input type="hidden" name="tgl_transaksi" value="<?= $row->tgl_transaksi?>">
                            </div>
                            
                        </div>
                 
                    
                          <div class='form-group'>
                            <label class='col-md-4 control-label'>Jumlah <span class="required">*</span></label>
                            <div class='col-md-8'>
                                 <input type="number" name="jumlah" class="form-control" id="jumlah" required>
                            </div>
                            
                        </div>

                        
                   
                </div>
               
                     <div class="modal-footer">
                        <div class='col-md-12'>
                            <br>
                            <button type="button" class="btn dark btn-outline btn-circle" data-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn btn-outline btn-circle blue">Simpan</button>
                        </div>
                    </div>
            
            <!-- </form> -->
            <?php echo form_close() ?>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div id="modal-form"></div>

<script type="text/javascript">


      function tambah(tipe, referenceId, ) 
    {
       document.getElementById('keterangan').value='';
       document.getElementById('jumlah').value='';
        $('#tujuan-modal').modal('show');
    }
    var datatableAjax = new Datatable();

    datatableAjax.setDefaultParam('<?= $this->security->get_csrf_token_name() ?>', '<?= $this->security->get_csrf_hash() ?>');
    datatableAjax.init({
        src: $("#tableBeban"),
        dataTable: {
            "ajax": {
                "url": "<?php echo site_url('Beban/getDatatable/'.$row->id_transaksi) ?>"
            },
            "order": [
                [1, "asc"]
            ]
        }
    });
</script>
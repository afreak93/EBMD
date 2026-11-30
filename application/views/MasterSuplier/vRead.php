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
                        <?php echo btnEdit($row->id_master_suplier) ?>
                    </div>
                </div>
                <div class='portlet-body'>
                    <table class="table">
                        <tr>
                            <td>Nm Suplier</td>
                            <td><?php echo $row->nm_suplier; ?></td>
                        </tr>
                        <tr>
                            <td>Alamat</td>
                            <td><?php echo $row->alamat; ?></td>
                        </tr>
                        <tr>
                            <td>Telepon</td>
                            <td><?php echo $row->telepon; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class='row'>
        <div class='col-md-12'>
            <div class='portlet light bordered'>
                <div class='portlet-title'>
                    <div class="caption">
                        <span class="caption-subject font-dark sbold">Data barang</span>
                    </div>
                    <div class="actions">
                        <a class="accordion-toggle accordion-toggle-styled collapsed btn btn-circle btn-outline red-pink" data-toggle="collapse" data-parent="#accordion3" href="#collapse_filter" title="filter pencaran"> <i class="fa fa-search"></i> </a>
                          <button class="btn btn-circle btn-outline red-pink tambah" id="btn-add-tujuan" onClick="tambah('tujuan', '<?= $row->id_master_suplier ?>')" title="Tambah Brang" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Saving..." ><i class="fa fa-lg fa-plus"></i> Barang </button>
                    </div>
                </div>
                <div class='portlet-body'>
                    <div class="panel-group accordion" id="accordion3">
                        <div class="panel panel-default">
                            <div id="collapse_filter" class="panel-collapse collapse">       
                                <div class="panel-body">             
                                    <div class="row">
                                        <div class="form-group form-horizontal filter">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-md-4 control-label">Master Barang</label>
                                                    <div class="col-md-8">
                                                        <select name='master_barang_id' class='form-control form-filter select2-ajax' data-url='<?php echo site_url('form/dd/MasterBarangModel') ?>'></select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-md-4 control-label">Master Suplier</label>
                                                    <div class="col-md-8">
                                                        <select name='master_suplier_id' class='form-control form-filter select2-ajax' data-url='<?php echo site_url('form/dd/MasterSuplierModel') ?>'></select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6"> 
                                                <div class="form-group">
                                                    <label class="col-md-4 control-label">Harga</label>
                                                    <div class="col-md-8">
                                                        <input type="text" class="form-control form-filter input-sm" name="harga">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="col-md-6">
                                                    <button class="btn btn-sm red-pink btn-outline btn-circle filter-submit pull-right"> <i class="fa fa-search fa-lg"></i> Cari</button> </div>
                                                <div class="col-md-6 no-space">
                                                    <button class="btn btn-sm red btn-outline btn-circle filter-cancel pull-left"> <i class="fa fa-refresh fa-lg"></i> Reset</button> </div>
                                            </div>
                                        </div>  
                                    </div>  
                                </div>  
                            </div>
                        </div>
                    </div>
                    <div class='table-container'>
                        <div class="table-actions-wrapper">
                            <select class="table-group-action-input form-control input-inline input-small input-sm">
                                <option value="">Pilih</option>
                                <?php echo btnDestroyTable() ?>
                            </select>
                            <button class="btn btn-sm red-pink btn-icon-only btn-circle btn-outline table-group-action-submit">
                                <i class="fa fa-check fa-lg"> </i> </button>
                                <span> </span>
                        </div>
                        <table class="table table-bordered table-hover" id="tableMasterBarangSuplier">
                            <thead>
                                <tr role="row" class="heading" id="tableHeader">
                                    <th width="2%"> 
                                        <label class="mt-checkbox mt-checkbox-outline">
                                            <input type="checkbox" class="group-checkable">
                                            <span></span>
                                        </label>    
                                    </th>
                            
                                    <th>Kode SKU</th>
                                    <th>Nama Barang</th>
                                    <th>Harga</th>
                                    
                                    <th width="3%"></th>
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
                <h4 class="modal-title">Form tambah barang</h4>
            </div>
            <!-- <form action="<?= $action ?>" method="POST" class="form-horizontal" id="form-tambah-tujuan"> -->
                <?php echo form_open($action, 'id="input-form" class="form-horizontal" name="fpembelian"'); ?>
                <div class="modal-body">
                 

                        <div class='form-group'>
                            <label class='col-md-4 control-label'>Nama Suplier <span class="required">*</span></label>
                            <div class='col-md-8'>
                                <input type="text" name="namawp" class="form-control"  value="<?php echo $row->nm_suplier?>" readonly>
                                <input type="hidden" name="master_suplier_id" id="master_suplier_id" value="<?= $row->id_master_suplier?>">
                            </div>
                            
                        </div>
                 
                        <div class='form-group'>
                            <label class='col-md-4 control-label'>Nama Barang <span class="required">*</span></label>
                            <div class='col-md-8'>
                                  <select name='master_barang_id' id='pilih'  class='form-control form-filter select2-ajax' data-url='<?php echo site_url('MasterSuplier/ddbarang/MasterBarangModel/')?><?= $row->id_master_suplier ?>'></select>
                            </div>
                            
                        </div>

                          <div class='form-group'>
                            <label class='col-md-4 control-label'>Harga Pembelian <span class="required">*</span></label>
                            <div class='col-md-8'>
                                 <input type="number" name="harga" class="form-control" required>
                            </div>
                            
                        </div>

                        
           
                   
                </div>
               
                     <div class="modal-footer">
                        <div class='col-md-12'>
                            <br>
                            <button type="button" class="btn dark btn-outline btn-circle" data-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn btn-outline btn-circle red-pink">Simpan</button>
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
        // $('#modal-form').load('<?= $this->areaUrl."formTambahBarang" ?>',{ tipe: tipe, referenceId:referenceId,[csrfName]:csrfHash} , function(){});
        $('#tujuan-modal').modal('show');
    }
    var datatableAjax = new Datatable();

    datatableAjax.setDefaultParam('<?= $this->security->get_csrf_token_name() ?>', '<?= $this->security->get_csrf_hash() ?>');
    datatableAjax.init({
        src: $("#tableMasterBarangSuplier"),
        dataTable: {
            "ajax": {
                "url": "<?php echo site_url('MasterBarangSuplier/getDatatable/'.$row->id_master_suplier) ?>"
            },
            "order": [
                [1, "asc"]
            ]
        }
    });
      $('#form-tambah-rekening').submit(function(e) {
        e.preventDefault();
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            dataType: 'json',
            data: {master_suplier_id:$('#master_suplier_id'),master_barang_id:$('#master_barang_id'),harga:$('#harga'),[csrfName]:csrfHash},
            beforeSend:function(){
                $('#btn-submit-rekening').button('loading')
            }
        })
        .done(function(data) {
            console.log("success");
            if (data.success) 
            {
               datatableAjax.reload();
                $('#tambah-rekening-modal').modal('hide');
            }
            else
            {
                $('#notif-no-rekening').html(data.message)
            }
        })
        .fail(function() {
            console.log("error");
        })
        .always(function() {
            $('#btn-submit-rekening').button('reset')
            console.log("complete");
        });
        
    });
</script>
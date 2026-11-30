<div class='row'>
    <div class='col-md-12'>
        <div class='portlet light bordered'>
            <div class='portlet-title'>
                <div class="caption">
                    <span class="caption-subject font-dark sbold">Data</span>
                </div>
                <div class="actions">
                    <a class="accordion-toggle accordion-toggle-styled collapsed btn btn-circle btn-outline blue" data-toggle="collapse" data-parent="#accordion3" href="#collapse_filter" title="filter pencaran"> <i class="fa fa-search"></i> </a>
                    <?php echo btnCreate() ?>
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
                                                <label class="col-md-4 control-label">Wilayah</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="wilayah">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Luar Kota Pns</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="luar_kota_pns">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Luar Kota Non Pns</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="luar_kota_non_pns">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Dalam Kota</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="dalam_kota">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Diklat</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="diklat">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Kategori Uang Harian</label>
                                                <div class="col-md-8">
                                                    <select name='aladhine_kategori_uang_harian_id' class='form-control form-filter select2-ajax' data-url='<?php echo site_url('form/dd/AladhineKategoriUangHarianModel') ?>'></select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="col-md-6">
                                                <button class="btn btn-sm blue btn-outline btn-circle filter-submit pull-right"> <i class="fa fa-search fa-lg"></i> Cari</button> </div>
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
                        <button class="btn btn-sm blue btn-icon-only btn-circle btn-outline table-group-action-submit">
                            <i class="fa fa-check fa-lg"> </i> </button>
                            <span> </span>
                    </div>
                    <table class="table table-bordered table-hover" id="tableAladhineUangHarian">
                        <thead>
                            <tr role="row" class="heading" id="tableHeader">
                                <th width="2%"> 
                                    <label class="mt-checkbox mt-checkbox-outline">
                                        <input type="checkbox" class="group-checkable">
                                        <span></span>
                                    </label>    
                                </th>
                        
                                <th>Wilayah</th>
                                <th>Luar Kota Pns</th>
                                <th>Luar Kota Non Pns</th>
                                <th>Dalam Kota</th>
                                <th>Diklat</th>
                                <th>Kategori Uang Harian</th>
                                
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

<script type="text/javascript">
    var datatableAjax = new Datatable();

    datatableAjax.setDefaultParam('<?= $this->security->get_csrf_token_name() ?>', '<?= $this->security->get_csrf_hash() ?>');
    datatableAjax.init({
        src: $("#tableAladhineUangHarian"),
        dataTable: {
            "ajax": {
                "url": "<?php echo site_url('AladhineUangHarian/getDatatable/') ?>"
            },
            "order": [
                [1, "asc"]
            ],
              "columnDefs": [
                {
                    targets: [2,3,4,5],
                    className: 'dt-body-right',
                    orderable:true
                },
                {
                    targets: [0],
                    orderable:false
                },

            ]
        }
    });
</script>
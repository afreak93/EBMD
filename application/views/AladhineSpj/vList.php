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
                                                <label class="col-md-4 control-label">Aladhine Surat Tugas</label>
                                                <div class="col-md-8">
                                                    <select name='aladhine_surat_tugas_id' class='form-control form-filter select2-ajax' data-url='<?php echo site_url('form/dd/AladhineSuratTugasModel') ?>'></select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Uraian Spj</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="uraian_spj">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Tgl Spj</label>
                                                <div class="col-md-8">
                                                    <input class="form-control form-filter input-sm date-decade " readonly name="tgl_spj_start"  type="text" value="" />
                                                    <input class="form-control form-filter input-sm date-decade " readonly name="tgl_spj_end"  type="text" value="" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">No Spj</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="no_spj">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Nama Bendahara</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="nama_bendahara">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Nip Bendahara</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="nip_bendahara">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Pangkat Bendahara</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="pangkat_bendahara">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Golongan Bendahara</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="golongan_bendahara">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Status Terima</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="status_terima">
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
                    <table class="table table-bordered table-hover" id="tableAladhineSpj">
                        <thead>
                            <tr role="row" class="heading" id="tableHeader">
                                <th width="4%"> 
                                    <label class="mt-checkbox mt-checkbox-outline">
                                        <input type="checkbox" class="group-checkable">
                                        <span></span>
                                    </label>    
                                </th>
                         
                                <th width="65%">Uraian Spj</th>
                                       <th width="10%">Tgl Spj</th>
                                <th width="15%">No. Surat Tugas</th>
                                <th>Status</th>
                                <th width="6%"></th>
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
        src: $("#tableAladhineSpj"),
        dataTable: {
            "ajax": {
                "url": "<?php echo site_url('AladhineSpj/getDatatable/') ?>"
            },
            "order": [
                [3, "desc"]
            ]
        }
    });
</script>
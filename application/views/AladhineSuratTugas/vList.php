<div class='row'>
    <div class='col-md-12'>
        <div class='portlet light bordered'>
            <div class='portlet-title'>
                <div class="caption">
                    <span class="caption-subject font-dark sbold">Data</span>
                </div>
                <div class="actions">
                    <a class="accordion-toggle accordion-toggle-styled collapsed btn btn-circle btn-outline blue" data-toggle="collapse" data-parent="#accordion3" href="#collapse_filter" title="filter pencaran"> <i class="fa fa-search"></i> </a>
                    <?php 
                    $CI =& get_instance();
                    if ($CI->create) {
                    ?>
                    <button class="btn btn-circle btn-outline red tambah" id="btn-add-tujuan" onClick="tambah('JenisSuratTugas')" title="Tambah surat tugas" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Saving..." ><i class="fa fa-lg fa-plus"></i> </button>
                    <?php } ?>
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
                                                <label class="col-md-4 control-label">No Surat</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="no_surat">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Tgl Surat</label>
                                                <div class="col-md-8">
                                                    <input class="form-control form-filter input-sm date-decade " readonly name="tgl_surat_start"  type="text" value="" />
                                                    <input class="form-control form-filter input-sm date-decade " readonly name="tgl_surat_end"  type="text" value="" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Uraian Keperluan</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="uraian_keperluan">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Tgl Awal Pelaksanaan</label>
                                                <div class="col-md-8">
                                                    <input class="form-control form-filter input-sm date-decade " readonly name="tgl_awal_pelaksanaan_start"  type="text" value="" />
                                                    <input class="form-control form-filter input-sm date-decade " readonly name="tgl_awal_pelaksanaan_end"  type="text" value="" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Tgl Akhir Pelaksanaan</label>
                                                <div class="col-md-8">
                                                    <input class="form-control form-filter input-sm date-decade " readonly name="tgl_akhir_pelaksanaan_start"  type="text" value="" />
                                                    <input class="form-control form-filter input-sm date-decade " readonly name="tgl_akhir_pelaksanaan_end"  type="text" value="" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Kordinator Pegawai</label>
                                                <div class="col-md-8">
                                                    <select name='kordinator_pegawai_id' class='form-control form-filter select2-ajax' data-url='<?php echo site_url('form/dd/PegawaiModel') ?>'></select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Alamat Tujuan</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="alamat_tujuan">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Status Spj</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="status_spj">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Satker</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="satker_id">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Pptk</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="pptk_id">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Kd Sub Kegiatan</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="kd_sub_kegiatan">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Kd Rekening</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="kd_rekening">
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
                    <table class="table table-bordered table-hover" id="tableAladhineSuratTugas">
                        <thead>
                            <tr role="row" class="heading" id="tableHeader">
                                <th width="2%"> 
                                    <label class="mt-checkbox mt-checkbox-outline">
                                        <input type="checkbox" class="group-checkable">
                                        <span></span>
                                    </label>    
                                </th>
                        
                                <th width="10%">No Surat</th>
                                <th width="8%">Tgl Surat</th>
                                <th width="50%">Uraian Keperluan</th>
                                <th width="10%">Alamat Tujuan</th>
                                <th width="8%">Status</th>
                              
                                
                            </tr>
                        </thead>
                        <tbody> </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="modal-form"> </div>

<script type="text/javascript">
    var datatableAjax = new Datatable();

    datatableAjax.setDefaultParam('<?= $this->security->get_csrf_token_name() ?>', '<?= $this->security->get_csrf_hash() ?>');
    datatableAjax.init({
        src: $("#tableAladhineSuratTugas"),
        dataTable: {
            "ajax": {
                "url": "<?php echo site_url('AladhineSuratTugas/getDatatable/') ?>"
            },
            "order": [
                [2, "desc"]
            ]
        }
    });

     function tambah(tipe, referenceId) 
    {
        $('#modal-form').load('<?= $this->areaUrl."formModal" ?>',{ tipe: tipe, referenceId:referenceId,[csrfName]:csrfHash} , function(){});
        // $('#tujuan-modal').modal('show');
    }
</script>
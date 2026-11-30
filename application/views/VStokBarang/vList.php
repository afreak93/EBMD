<div class='row'>
    <div class='col-md-12'>
        <div class='portlet light bordered'>
            <div class='portlet-title'>
                <div class="caption">
                    <span class="caption-subject font-dark sbold">Data</span>
                </div>
                <div class="actions">
                    <a class="accordion-toggle accordion-toggle-styled collapsed btn btn-circle btn-outline purple-seance" data-toggle="collapse" data-parent="#accordion3" href="#collapse_filter" title="filter pencaran"> <i class="fa fa-search"></i> </a>
                     <a class="btn btn-circle btn-outline purple-seance" target="_blank" href="<?= $this->areaUrl.'cetak'?>" title="Cetak pdf"> <i class="fa fa-print"></i> </a>
                   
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
                                                <label class="col-md-4 control-label">Id Master Barang</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="id_master_barang">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Stokbarang</label>
                                                <div class="col-md-8">
                                                    <div class='input-group date date-picker ' >
                                                <span class='input-group-btn'>
                                                    <button class='btn default' type='button'>
                                                        <i class='fa fa-calendar'></i> </button>
                                                </span>
                                                <input type='text' class='form-control form-filter ' readonly name="stokbarang" value="<?= date('d-m-Y')?>" required>
                                            </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Nm Barang</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="nm_barang">
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-12">
                                            <div class="col-md-6">
                                                <button class="btn btn-sm purple-seance btn-outline btn-circle filter-submit pull-right"> <i class="fa fa-search fa-lg"></i> Cari</button> </div>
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
                        <button class="btn btn-sm purple-seance btn-icon-only btn-circle btn-outline table-group-action-submit">
                            <i class="fa fa-check fa-lg"> </i> </button>
                            <span> </span>
                    </div>
                    <table class="table table-bordered table-hover" id="tableVStokBarang">
                        <thead>
                            <tr role="row" class="heading" id="tableHeader">
                                <th width="2%"> 
                                    <label class="mt-checkbox mt-checkbox-outline">
                                        <input type="checkbox" class="group-checkable">
                                        <span></span>
                                    </label>    
                                </th>
                        
                                <th>Id Master Barang</th>
                                <th>Kd Sku</th>
                                <th>Nm Barang</th>
                                <th>Stokbarang</th>
                                <th>Penyesuaian Stok</th>
                                
                            </tr>
                        </thead>
                        <tbody> </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="modal"></div>

<script type="text/javascript">

	 function load_dataTable(){
        var container = document.getElementById("tableVStokBarang");
        var content = container.innerHTML;
        container.innerHTML= content;   
        console.log("Refreshed"); 
        location.reload();
    }

    var datatableAjax = new Datatable();

    datatableAjax.setDefaultParam('<?= $this->security->get_csrf_token_name() ?>', '<?= $this->security->get_csrf_hash() ?>');
    datatableAjax.init({
        src: $("#tableVStokBarang"),
        dataTable: {
            "ajax": {
                "url": "<?php echo site_url('VStokBarang/getDatatable/') ?>"
            },
            "order": [
                [1, "asc"]
            ],
             "columnDefs": [
                {
                    targets: [4],
                    className: 'dt-body-center',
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
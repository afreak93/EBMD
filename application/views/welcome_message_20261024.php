
                        <!-- END PAGE HEADER-->
                        <div class="row widget-row">
                           
                            <div class="col-md-3 col-xs-6">
                                <!-- BEGIN WIDGET THUMB -->
                                <div class="widget-thumb widget-bg-color-bluegradient text-uppercase margin-bottom-20 bordered">
                                    <h4 class="widget-thumb-heading">TOTAL KIB A</h4>
                                    <div class="widget-thumb-wrap">
                                        <i class="widget-thumb-icon bg-green icon-bulb hidden-xs"></i>
                                        <div class="widget-thumb-body">
                                            <span class="widget-thumb-subtitle">Rp.</span>
                                            <span class="widget-thumb-body-stat" data-counter="counterup" data-value="<?= rp($ttlkiba->total) ?>"><?= rp($ttlkiba->total) ?></span>
                                        </div>
                                    </div>
                                </div>
                                <!-- END WIDGET THUMB -->
                            </div>
                  
                            <div class="col-md-3 col-xs-6">
                                <!-- BEGIN WIDGET THUMB -->
                                <div class="widget-thumb widget-bg-color-redgradient text-uppercase margin-bottom-20 bordered">
                                    <h4 class="widget-thumb-heading">TOTAL KIB B</h4>
                                    <div class="widget-thumb-wrap">
                                        <i class="widget-thumb-icon bg-red icon-layers hidden-xs"></i>
                                        <div class="widget-thumb-body">
                                            <span class="widget-thumb-subtitle">Rp.</span>
                                            <span class="widget-thumb-body-stat" data-counter="counterup" data-value="<?= rp($ttlkibb->total) ?>"><?= rp($ttlkibb->total) ?></span>
                                        </div>
                                    </div>
                                </div>
                                <!-- END WIDGET THUMB -->
                            </div>
                          
                            <div class="col-md-3 col-xs-6">
                                <!-- BEGIN WIDGET THUMB -->
                                <div class="widget-thumb widget-bg-color-purplegradient text-uppercase margin-bottom-20 bordered">
                                    <h4 class="widget-thumb-heading">TOTAL KIB C</h4>
                                    <div class="widget-thumb-wrap">
                                        <i class="widget-thumb-icon bg-purple icon-screen-desktop hidden-xs"></i>
                                        <div class="widget-thumb-body">
                                            <span class="widget-thumb-subtitle">Rp.</span>
                                            <span class="widget-thumb-body-stat" data-counter="counterup" data-value="<?= rp($ttlkibc->total) ?>"><?= rp($ttlkibc->total) ?></span>
                                        </div>
                                    </div>
                                </div>
                                <!-- END WIDGET THUMB -->
                            </div>
                      
                            <a href="<?php echo site_url('dashboard/DashboardPiutang') ?>">
                            <div class="col-md-3 col-xs-6">
                                <!-- BEGIN WIDGET THUMB -->
                                <div class="widget-thumb widget-bg-color-bluegradient2 text-uppercase margin-bottom-20 bordered">
                                    <h4 class="widget-thumb-heading">TOTAL KIB D</h4>
                                    <div class="widget-thumb-wrap">
                                        <i class="widget-thumb-icon bg-blue icon-users hidden-xs"></i>
                                        <div class="widget-thumb-body">
                                            <span class="widget-thumb-subtitle">Rp.</span>
                                            <span class="widget-thumb-body-stat" data-counter="counterup" data-value="<?= rp($ttlkibd->total) ?>"><?= rp($ttlkibd->total) ?></span>
                                        </div>
                                    </div>
                                </div>
                                <!-- END WIDGET THUMB -->
                            </div>
                            </a>
                             <a href="<?php echo site_url('dashboard/DashboardPenjualan') ?>">
                            <div class="col-md-3 col-xs-6">
                                <!-- BEGIN WIDGET THUMB -->
                                <div class="widget-thumb widget-bg-color-orangegradient text-uppercase margin-bottom-20 bordered">
                                    <h4 class="widget-thumb-heading">TOTAL KIB E</h4>
                                    <div class="widget-thumb-wrap">
                                        <i class="widget-thumb-icon bg-yellow-gold icon-layers hidden-xs"></i>
                                        <div class="widget-thumb-body">
                                            <span class="widget-thumb-subtitle">Rp.</span>
                                            <span class="widget-thumb-body-stat" data-counter="counterup" data-value="<?= rp($ttlkibe->total) ?>"><?= rp($ttlkibe->total) ?></span>
                                        </div>
                                    </div>
                                </div>
                                <!-- END WIDGET THUMB -->
                            </div>
                            </a>
                           
                        </div>

                         <div class="row ">
                            <div class="col-lg-12 col-md-12 col-xs-12 col-sm-12">
                                <div class="portlet light bordered widget-gradient">
                                    <div class="portlet-title tabbable-line">
                                        <div class="caption">
                                            <i class="icon-bubbles font-dark hide"></i>
                                            <span class="caption-subject font-dark bold uppercase">Daftar Perpanjangan STNK Tahunan / Lima Tahunan</span>
                                        </div>
                                    </div>
                                    <div class="portlet-body">
                                        <table class="display  nowrap" id="tableDataAlatAngkutan" style="width:100%">
                                            <thead>
                                                <tr role="row" class="headingtable" id="tableHeader">
                                       
                                            
                                                    <th>Kendaraan</th>
                                                    <th>Merk</th>
                                                    <th>Tipe</th>
                                                    <th>Nopol</th>
                                                    <th>Penanggung Jawab</th>
                                                    <th>STNK Tahunan</th>
                                                    <th>STNK 5 Tahunan</th>
                                                    <th>Telepon</th> 
                                                </tr>
                                            </thead>
                                            <tbody> </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                           
                        </div>
                      
                        <div class="row">
                            <div class="col-lg-6 col-xs-12 col-sm-12">
                                <div class="portlet light bordered widget-gradient">
                                    <div class="portlet-title tabbable-line">
                                        <div class="caption">
                                            <i class="icon-bubbles font-dark hide"></i>
                                            <span class="caption-subject font-dark bold uppercase">Grafik penjualan per bulan</span>
                                        </div>
                                    </div>
                                    <div class="portlet-body">
                                        <canvas id="myChart"></canvas>
                                    </div>
                                </div>
                            </div>
                             <div class="col-lg-6 col-xs-12 col-sm-12">
                                <div class="portlet light bordered widget-gradient">
                                    <div class="portlet-title tabbable-line">
                                        <div class="caption">
                                            <i class="icon-bubbles font-dark hide"></i>
                                            <span class="caption-subject font-dark bold uppercase">Grafik transaksi</span>
                                        </div>
                                    </div>
                                    <div class="portlet-body">
                                        <canvas id="charttransaksi"></canvas>
                                    </div>
                                </div>
                            </div>
                           
                        </div>
                         <div class="row">
                            <div class="col-lg-6 col-xs-12 col-sm-12">
                                <div class="portlet light bordered widget-gradient">
                                    <div class="portlet-title tabbable-line">
                                        <div class="caption">
                                            <i class="icon-bubbles font-dark hide"></i>
                                            <span class="caption-subject font-dark bold uppercase">Grafik Tonasi Penjualan Bulanan</span>
                                        </div>
                                    </div>
                                    <div class="portlet-body">
                                        <canvas id="ChartTonBulanan"></canvas>
                                    </div>
                                </div>
                            </div>
                              <div class="col-lg-6 col-xs-12 col-sm-12">
                                <div class="portlet light bordered widget-gradient">
                                    <div class="portlet-title tabbable-line">
                                        <div class="caption">
                                            <i class="icon-bubbles font-dark hide"></i>
                                            <span class="caption-subject font-dark bold uppercase">Grafik Tonasi Pembelian Bulanan</span>
                                        </div>
                                    </div>
                                    <div class="portlet-body">
                                        <canvas id="ChartBeliTonBulanan"></canvas>
                                    </div>
                                </div>
                            </div>
                           
                        </div>

<script src="https://cdn.datatables.net/responsive/2.2.7/js/dataTables.responsive.min.js"></script>
<script type="text/javascript">
    var datatableAjax = new Datatable();

    datatableAjax.setDefaultParam('<?= $this->security->get_csrf_token_name() ?>', '<?= $this->security->get_csrf_hash() ?>');
    datatableAjax.init({
        src: $("#tableDataAlatAngkutan"),
        dataTable: {
            "ajax": {
                "url": "<?php echo site_url('dashboard/getDatatablePerpanjanganStnk/') ?>"
            },
            "order": [
                [1, "asc"]
            ],
              "columnDefs": [
                {
                    targets: [3,5,6,7],
                    className: 'dt-body-center',
                    orderable:true
                },
                {
                    targets: [4],
                    className: 'dt-body-left',
                    orderable:true
                },
                {
                    targets: [0],
                    orderable:false
                },
                { responsivePriority: 0, targets: 0 },
                
            { responsivePriority: 1, targets: 4 },
            { responsivePriority: 5, targets: -2 }

            ],
        }
    });
</script>
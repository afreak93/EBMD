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
                        <button class="btn green btn-outline btn-circle btn-md" id="btn-add-tujuan" onClick="cetak('SuratTugas', '<?= $row->id_aladhine_surat_tugas?>')" title="Cetak Surat Tugas" ><i class="fa fa-lg fa-print"></i></button>
                        <?php echo btnEdit($row->id_aladhine_surat_tugas) ?>
                    </div>
                </div>
                <div class='portlet-body'>
                    <table class="table">
                        <tr>
                            <td>No Surat</td>
                            <td><?php echo $row->no_surat; ?> <blink> <?php echo $status_spj = ($row->status_spj == 0) ? '<span class="badge badge-danger" id="peringatan"> Belum SPJ </span>' : '<span class="badge badge-success" id="peringatan"> Selesai SPJ </span>' ?></blink></td>
                        </tr>
                        <tr>
                            <td>Tgl Surat</td>
                            <td><?php echo convertDate($row->tgl_surat); ?></td>
                        </tr>
                        <tr>
                            <td>Uraian Keperluan</td>
                            <td><?php echo $row->uraian_keperluan; ?></td>
                        </tr>
                        <tr>
                            <td>Tgl Pelaksanaan</td>
                            <td><?php echo convertDate($row->tgl_awal_pelaksanaan); ?> s/d <?php echo convertDate($row->tgl_akhir_pelaksanaan); ?></td>
                        </tr>
                       
                        <?php
                            $kordinator_pegawai_id = $row->kordinator_pegawai_id;
                            if (!empty($kordinator_pegawai_id)) 
                            {
                                $kordinator_pegawai_id_name = $this->pegawaiModel->get($kordinator_pegawai_id)->{$this->pegawaiModel->label}.' - '.$this->pegawaiModel->get($kordinator_pegawai_id)->{$this->pegawaiModel->nama_pegawai};
                            }
                            else
                            {
                                $kordinator_pegawai_id_name = '';
                            }
                        ?>
                        <tr>
                            <td>Kordinator Pegawai</td>
                            <td><?php echo $kordinator_pegawai_id_name; ?></td>
                        </tr>
                        <tr>
                            <td>Alamat Tujuan</td>
                            <td><?php echo $row->alamat_tujuan; ?></td>
                        </tr>
                    
                        <tr>
                            <td>Kd Rekening</td>
                            <td><?php echo $row->kd_sub_kegiatan; ?> <?php echo $row->kd_rekening; ?></td>
                        </tr>
                      
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<div id="modal-form"> </div>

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
                    if ($CI->create && $row->status_spj == 0) {
                    ?>
                     <button class="btn btn-circle btn-outline red tambah" id="btn-add-tujuan" onClick="tambah('pelaksanaPengawasan','<?= $row->id_aladhine_surat_tugas ?>')" title="Tambah anggota" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Saving..." ><i class="fa fa-lg fa-plus"></i> </button>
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
                                                <label class="col-md-4 control-label">Id Aladhine Surat Tugas Pelaksana</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="id_aladhine_surat_tugas_pelaksana">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Pegawai</label>
                                                <div class="col-md-8">
                                                    <select name='pegawai_id' class='form-control form-filter select2-ajax' data-url='<?php echo site_url('form/dd/PegawaiModel') ?>'></select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Peran Dalam Tim</label>
                                                <div class="col-md-8">
                                                    <select name='peran_dalam_tim' class='form-control form-filter select2-ajax' data-url='<?php echo site_url('form/dd/AladhineMasterPeranDalamTimModel') ?>'></select>
                                                </div>
                                            </div>
                                        </div>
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
                                                <label class="col-md-4 control-label">Status Kordinator</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="status_kordinator">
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
                    <table class="table table-bordered table-hover" id="tableAladhineSuratTugasPelaksana">
                        <thead>
                            <tr role="row" class="heading" id="tableHeader">
                                <th width="2%"> 
                                    <label class="mt-checkbox mt-checkbox-outline">
                                        <input type="checkbox" class="group-checkable">
                                        <span></span>
                                    </label>    
                                </th>
                        
                                <th><center>NAMA / NIP /JABATAN</center> </th>
                                <th><center>PERAN DALAM TIM</center></th>
                                <th><center>WAKTU MONITORING</center></th>        
                            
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
    kedip();

    function tambah(tipe, referenceId) 
    {
        $('#modal-form').load('<?= $this->areaUrl."formModal" ?>',{ tipe: tipe, referenceId:referenceId,[csrfName]:csrfHash} , function(){});
        // $('#tujuan-modal').modal('show');
    }
      function cetak(tipe, referenceId, tahun, bulan, bayar,denda) 
    {
        $('#modal-form').load('<?= $this->areaUrl."CetakDokumenModal" ?>',{ tipe: tipe, referenceId:referenceId,[csrfName]:csrfHash } , function(){});
    }
    var datatableAjax = new Datatable();

    datatableAjax.setDefaultParam('<?= $this->security->get_csrf_token_name() ?>', '<?= $this->security->get_csrf_hash() ?>');
    datatableAjax.init({
        src: $("#tableAladhineSuratTugasPelaksana"),
        dataTable: {
            "ajax": {
                "url": "<?php echo site_url('AladhineSuratTugas/getDatatablePelaksana/'.$row->id_aladhine_surat_tugas) ?>"
            },
            "order": [
                [1, "asc"]
            ],
              "columnDefs": [
                {
                    targets: [2,3],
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

    function kedip() {
        var a = document.getElementById('peringatan');
        setInterval(function(){
            a.style.visibility = (a.style.visibility == 'hidden' ? '' : 'hidden');
        },800);
    }
</script>

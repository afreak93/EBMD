<div class='row'>
    <div class='col-md-12'>
        <div class='portlet light bordered'>
            <div class='portlet-title'>
                <div class="caption">
                    <span class="caption-subject font-dark sbold">Data</span>
                </div>
                <div class="actions">
                    <a class="accordion-toggle accordion-toggle-styled collapsed btn btn-circle btn-outline blue" data-toggle="collapse" data-parent="#accordion3" href="#collapse_filter" title="filter pencaran"> <i class="fa fa-search"></i> </a>
                    <?php  echo btnCreate() ?>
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
                                                <label class="col-md-4 control-label">Kode Tanah</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="kode_tanah">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Kode Lokasi</label>
                                                <div class="col-md-8">
                                                    <select name='kode_lokasi' class='form-control form-filter select2-ajax' data-url='<?php echo site_url('form/dd/MasterLokasiModel') ?>'></select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Shb Sub Sub Rincian Objek</label>
                                                <div class="col-md-8">
                                                    <select name='shb_sub_sub_rincian_objek_id' class='form-control form-filter select2-ajax' data-url='<?php echo site_url('form/dd/ShbSubSubRincianObjekModel') ?>'></select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">No Register</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="no_register">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Nama Tanah</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="nama_tanah">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Letak</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="letak">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Luas Tanah</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="luas_tanah">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Status Tanah</label>
                                                <div class="col-md-8">
                                                    <select name='status_tanah' class='form-control form-filter select2-ajax' data-url='<?php echo site_url('form/dd/MasterStatusTanahModel') ?>'></select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">No Sertifikat</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="no_sertifikat">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Tanggal Perolehan</label>
                                                <div class="col-md-8">
                                                    <input class="form-control form-filter input-sm date-decade " readonly name="tanggal_perolehan_start"  type="text" value="" />
                                                    <input class="form-control form-filter input-sm date-decade " readonly name="tanggal_perolehan_end"  type="text" value="" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Penggunaan</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="penggunaan">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Nop</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="nop">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Pemilik</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="pemilik">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Area</label>
                                                <div class="col-md-8">
                                                    <select name='area' class='form-control form-filter select2-ajax' data-url='<?php echo site_url('form/dd/MasterAreaModel') ?>'></select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Batas Barat</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="batas_barat">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Batas Timur</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="batas_timur">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Batas Utara</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="batas_utara">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Batas Selatan</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="batas_selatan">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Url Kordinat</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="url_kordinat">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Tahun Perolehan</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="tahun_perolehan">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Jumlah</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="jumlah">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Satuan</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="satuan">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Asal Usul</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="asal_usul">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Nilai Baru</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="nilai_baru">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Nilai Perolehan</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="nilai_perolehan">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Gambar Tanah</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="gambar_tanah_img">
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
                                                <label class="col-md-4 control-label">Ruangan</label>
                                                <div class="col-md-8">
                                                    <select name='ruangan_id' class='form-control form-filter select2-ajax' data-url='<?php echo site_url('form/dd/MasterRuanganModel') ?>'></select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Keterangan</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="keterangan">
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
                    <table class="table table-bordered table-hover" id="tableDataTanah">
                        <thead>
                            <tr role="row" class="headingtable" id="tableHeader">
                                <th width="2%"> 
                                    <label class="mt-checkbox mt-checkbox-outline">
                                        <input type="checkbox" class="group-checkable">
                                        <span></span>
                                    </label>    
                                </th>
                        
                                <th>Kode Tanah</th>
                                <th>Kode Lokasi</th>
                                <th>Shb Sub Sub Rincian Objek</th>
                                <th>No Register</th>
                                <th>Nama Tanah</th>
                                <th>Letak</th>
                                <th>Luas Tanah</th>
                                <th>Status Tanah</th>
                                <th>No Sertifikat</th>
                                <th>Tanggal Perolehan</th>
                                <th>Penggunaan</th>
                                <th>Nop</th>
                                <th>Pemilik</th>
                                <th>Area</th>
                                <th>Batas Barat</th>
                                <th>Batas Timur</th>
                                <th>Batas Utara</th>
                                <th>Batas Selatan</th>
                                <th>Url Kordinat</th>
                                <th>Tahun Perolehan</th>
                                <th>Jumlah</th>
                                <th>Satuan</th>
                                <th>Asal Usul</th>
                                <th>Nilai Baru</th>
                                <th>Nilai Perolehan</th>
                                <th>Gambar Tanah</th>
                                <th>Pegawai</th>
                                <th>Ruangan</th>
                                <th>Keterangan</th>
                                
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
        src: $("#tableDataTanah"),
        dataTable: {
            "ajax": {
                "url": "<?php echo site_url('DataTanah/getDatatable/') ?>"
            },
            "order": [
                [1, "asc"]
            ]
        }
    });
</script>
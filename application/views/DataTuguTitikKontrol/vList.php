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
                                                <label class="col-md-4 control-label">Kode Alat Bantu</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="kode_alat_bantu">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Kode Tugu Titik Kontrol</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="kode_tugu_titik_kontrol">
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
                                                <label class="col-md-4 control-label">Nama Tugu Titik Kontrol</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="nama_tugu_titik_kontrol">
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
                                                <label class="col-md-4 control-label">Luas Bangunan</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="luas_bangunan">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Kontruksi</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="kontruksi">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Tingkat</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="tingkat">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Pondasi</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="pondasi">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Lantai</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="lantai">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Dinding</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="dinding">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Plafon</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="plafon">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Atap</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="atap">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Tahun Pembuatan</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="tahun_pembuatan">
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
                                                <label class="col-md-4 control-label">Gambar</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="gambar_img">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Qrcode</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="qrcode">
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
                                                <label class="col-md-4 control-label">Kondisi</label>
                                                <div class="col-md-8">
                                                    <select name='kondisi_id' class='form-control form-filter select2-ajax' data-url='<?php echo site_url('form/dd/MasterKondisiModel') ?>'></select>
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
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Status</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="status">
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
                    <table class="table table-bordered table-hover" id="tableDataTuguTitikKontrol">
                        <thead>
                            <tr role="row" class="headingtable" id="tableHeader">
                                <th width="2%"> 
                                    <label class="mt-checkbox mt-checkbox-outline">
                                        <input type="checkbox" class="group-checkable">
                                        <span></span>
                                    </label>    
                                </th>
                        
                                <th>Kode Alat Bantu</th>
                                <th>Kode Tugu Titik Kontrol</th>
                                <th>Kode Lokasi</th>
                                <th>Shb Sub Sub Rincian Objek</th>
                                <th>No Register</th>
                                <th>Nama Tugu Titik Kontrol</th>
                                <th>Letak</th>
                                <th>Luas Tanah</th>
                                <th>Luas Bangunan</th>
                                <th>Kontruksi</th>
                                <th>Tingkat</th>
                                <th>Pondasi</th>
                                <th>Lantai</th>
                                <th>Dinding</th>
                                <th>Plafon</th>
                                <th>Atap</th>
                                <th>Tahun Pembuatan</th>
                                <th>Tahun Perolehan</th>
                                <th>Jumlah</th>
                                <th>Satuan</th>
                                <th>Asal Usul</th>
                                <th>Nilai Baru</th>
                                <th>Nilai Perolehan</th>
                                <th>Gambar</th>
                                <th>Qrcode</th>
                                <th>Pegawai</th>
                                <th>Ruangan</th>
                                <th>Kondisi</th>
                                <th>Keterangan</th>
                                <th>Status</th>
                                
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
        src: $("#tableDataTuguTitikKontrol"),
        dataTable: {
            "ajax": {
                "url": "<?php echo site_url('DataTuguTitikKontrol/getDatatable/') ?>"
            },
            "order": [
                [1, "asc"]
            ]
        }
    });
</script>
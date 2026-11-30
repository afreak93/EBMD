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
                                                <label class="col-md-4 control-label">Kode Alat Angkutan</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="kode_alat_angkutan">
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
                                                <label class="col-md-4 control-label">Nama Alat Angkutan</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="nama_alat_angkutan">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Merk</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="merk">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Tipe</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="tipe">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Kapasitas Mesin</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="kapasitas_mesin">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Warna</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="warna">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Nomor Rangka</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="nomor_rangka">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Nomor Mesin</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="nomor_mesin">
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
                                                <label class="col-md-4 control-label">Nomor Polisi</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="nomor_polisi">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Nomor Bpkb</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="nomor_bpkb">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Tgl Bpkb</label>
                                                <div class="col-md-8">
                                                    <input class="form-control form-filter input-sm date-decade " readonly name="tgl_bpkb_start"  type="text" value="" />
                                                    <input class="form-control form-filter input-sm date-decade " readonly name="tgl_bpkb_end"  type="text" value="" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Kondisi</label>
                                                <div class="col-md-8">
                                                       <select name='kondisi_id' class='form-control form-filter select2-ajax' data-url='<?php echo site_url('form/dd/masterKondisiModel') ?>'></select>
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
                                                <label class="col-md-4 control-label">Gambar Barang</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="gambar_barang_img">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Gambar Stnk</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="gambar_stnk_img">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Gambar Bpkb</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control form-filter input-sm" name="gambar_bpkb_img">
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
                    <table class="table table-bordered table-hover" id="tableDataAlatAngkutan">
                        <thead>
                            <tr role="row" class="headingtable" id="tableHeader">
                                <th width="2%"> 
                                    <label class="mt-checkbox mt-checkbox-outline">
                                        <input type="checkbox" class="group-checkable">
                                        <span></span>
                                    </label>    
                                </th>
                        
                                <th>Kode Aset</th>
                                <th>Lokasi</th>
                                <th>Nama</th>
                                <th>Merk</th>
                                <th>Tipe</th>
                                <th>Kapasitas Mesin</th>
                                <th>Warna</th>
                                <th>Nomor Rangka</th>
                                <th>Nomor Mesin</th>
                                <th>Tahun Pembuatan</th>
                                <th>Tahun Perolehan</th>
                                <th>Nomor Polisi</th>
                                <th>Nomor Bpkb</th>
                                <th>Tgl Bpkb</th>
                                <th>Kondisi</th>
                                <th>Asal Usul</th>
                                <th>Nilai Baru</th>
                                <th>Nilai Perolehan</th>
                                <th>Gambar Barang</th>
                                <th>Gambar Stnk</th>
                                <th>Gambar Bpkb</th>
                                <th>Satuan</th>
                                <th>Pegawai</th>
                                <th>Ruangan</th>
                                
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
        src: $("#tableDataAlatAngkutan"),
        dataTable: {
            "ajax": {
                "url": "<?php echo site_url('DataAlatAngkutan/getDatatable/') ?>"
            },
            "order": [
                [11, "asc"]
            ]
        }
    });
</script>
<div class='row'>
    <div class='col-md-12'>
        <div class='portlet light'>
            <div class='portlet-title'>
                <div class='caption'>
                    <?php echo btnBack() ?>
                    <span class='caption-subject bold '>Tambah Data</span>
                </div>
            </div>
            <div class='portlet-body form'>
            
                <?php echo form_open_multipart($action, 'id="input-form" class="form-horizontal"'); ?>

                    <div class='form-body'> 

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Kode Bangunan Air</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="kode_bangunan_air" id="kode_bangunan_air" placeholder="Kode Bangunan Air" value="" readonly/>
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Kode Lokasi</label>
                                    <div class='col-md-9'>
                                        <select name='kode_lokasi' class='form-control select2-ajax' data-url='<?php echo site_url('form/ddLokasi/'.$this->jwt->wilayah_id) ?>'> </select>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Shb Sub Sub Rincian Objek</label>
                                    <div class='col-md-9'>
                                        <select name='shb_sub_sub_rincian_objek_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/ddShbSubSubRincianObjek/13402') ?>'> </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>No Register</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="no_register" id="no_register" placeholder="No Register" value="" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Nama Bangunan Air</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="nama_bangunan_air" id="nama_bangunan_air" placeholder="Nama Bangunan Air" value="" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Letak</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="letak" id="letak" placeholder="Letak" value="" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Kontruksi</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="kontruksi" id="kontruksi" placeholder="Kontruksi" value="" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Bahan</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="bahan" id="bahan" placeholder="Bahan" value="" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Panjang</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="panjang" id="panjang" placeholder="Panjang" value="" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Lebar</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="lebar" id="lebar" placeholder="Lebar" value="" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Tinggi</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="tinggi" id="tinggi" placeholder="Tinggi" value="" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Tahun Pembuatan</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="tahun_pembuatan" id="tahun_pembuatan" placeholder="Tahun Pembuatan" value="" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Tahun Perolehan</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="tahun_perolehan" id="tahun_perolehan" placeholder="Tahun Perolehan" value="" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Jumlah</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control mask-number" name="jumlah" id="jumlah" placeholder="Jumlah" value="<?php echo (isset($row->jumlah)) ? $row->jumlah : ''; ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Satuan</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="satuan" id="satuan" placeholder="Satuan" value="" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Asal Usul</label>
                                    <div class='col-md-9'>
                                        <select name='asal_usul' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/masterAsalUsulModel') ?>'></select>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Nilai Baru</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="nilai_baru" id="nilai_baru" placeholder="Nilai Baru" value="" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Nilai Perolehan</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="nilai_perolehan" id="nilai_perolehan" placeholder="Nilai Perolehan" value="" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'> Gambar Barang</label>
                                    <div class='col-md-9'>
                                        <?php $gambar_barang_img = (isset($row)) ? $row->gambar_barang_img : ''; ?>
                                        <div class="fileinput fileinput-new" data-provides="fileinput">
                                            <div class="fileinput-preview thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                                                <img src="<?php echo load_image("data_bangunan_air_Gambar Barang/".$gambar_barang_img, "thumb") ?>" alt="">
                                            </div>
                                            <div>
                                                <span class="btn blue btn-outline btn-file">
                                                    <span class="fileinput-new"> Select image </span>
                                                    <span class="fileinput-exists"> Change </span>
                                                    <input type="file" name="image" value=""> </span>
                                                <a href="javascript:;" class="btn red fileinput-exists" data-dismiss="fileinput"> Remove </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Pegawai</label>
                                    <div class='col-md-9'>
                                        <?php if($this->jwt->wilayah_id == '1' || $this->jwt->wilayah_id=='401000000010007' ) { ?>
                                        <select name='pegawai_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/ddPegawai/'.$this->jwt->wilayah_id) ?>'>
                                         
                                        </select>
                                        <?php }else { ?>
                                        <select name='pegawai_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/ddPegawai/'.$this->jwt->wilayah_id) ?>'>
                                         
                                        </select>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Ruangan</label>
                                    <div class='col-md-9'>
                                        <?= form_dropdown('ruangan', @$a, '', 'class="form-control input-sm select2" id="kode_data" '); ?>
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Kondisi</label>
                                    <div class='col-md-9'>
                                        <select name='kondisi_id' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/masterKondisiModel') ?>'> </select>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Keterangan</label>
                                    <div class='col-md-9'>
                                        <textarea class="form-control" rows="3" name="keterangan" id="keterangan" placeholder="Keterangan"></textarea>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class="row">
                              <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Status</label>
                                    <div class='col-md-9'>
                                       
                                        <select name='status' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/masterStatusBarangModel') ?>'>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
              
                    </div>
            
                    <div class='form-actions'>
                        <div class='row'>
                            <div class='col-md-offset-5 col-md-7'>
                                <button type='submit' class='btn blue btn-circle btn-outline'>Simpan Data Baru</button>
                            </div>
                        </div>
                    </div>
                        
                <?php echo form_close() ?>
                
            </div>
        </div>
    </div>
</div> 

<script type="text/javascript">
    
    $('select[name=kode_lokasi]').change(function(event) {
        event.preventDefault();
        var targetObj = $('select[name=ruangan]');
        var send_data = { kode_lokasi : $(this).val(),[csrfName]:csrfHash  };
        var url       = '<?php echo $this->areaUrl.'getRuanganLokasi' ?>';
        main.dropdownAjax(targetObj, send_data, url);
       
       // $('#shb').empty();
       // $('#tableRincianBelanja').empty();
      

    });

</script>
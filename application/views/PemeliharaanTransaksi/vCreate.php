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
            
                <?php echo form_open_multipart($action, 'id="input-form" class="form-horizontal" name="ftrans"'); ?>

                    <div class='form-body'> 

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Pengajuan <span class="font-red">*</span> </label>
                                    <div class='col-md-9'>
                                        <select name='pemeliharaan_pengajuan_id' class='form-control select2-ajax' data-url='<?php echo site_url('pemeliharaanTransaksi/dd/pemeliharaanPengajuanModel') ?>'> </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Kendaraan <span class="font-red">*</span> </label>
                                  
                                    <div class='col-md-9'>
                                        <input type="hidden" name="transaksi_kendaraan_id">
                                        <input type="text"  name="no_polisi" class="form-control" readonly>
                                        
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Transaksi Pemeliharaan Jenis <span class="font-red">*</span> </label>
                                    <div class='col-md-9'>
                                        <input type="hidden" name="transaksi_pemeliharaan_jenis_id">
                                        <input type="text"  name="transaksi_pemeliharaan_jenis" class="form-control" readonly>
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Tgl Transaksi <span class="font-red">*</span> </label>
                                    <div class='col-md-9'>
                                        <div class='input-group date date-picker' >
                                            <span class='input-group-btn'>
                                                <button class='btn default' type='button'>
                                                    <i class='fa fa-calendar'></i> </button>
                                            </span>
                                            <input type='text' class='form-control ' readonly name="tgl_transaksi" value="<?= date('d-m-Y') ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Uraian <span class="font-red">*</span> </label>
                                    <div class='col-md-9'>
                                        <textarea class="form-control" rows="3" name="uraian" id="uraian" placeholder="Uraian"></textarea>
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Jumlah <span class="font-red">*</span> </label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="jumlah" id="jumlah" placeholder="Jumlah" value="" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'> <span class="font-red">*</span> </label>
                                    <div class='col-md-9'>
                                     
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'> Bukti Transaksi <span class="font-red">*</span> </label>
                                    <div class='col-md-9'>
                                        <?php $bukti_transaksi_img = (isset($row)) ? $row->bukti_transaksi_img : ''; ?>
                                        <div class="fileinput fileinput-new" data-provides="fileinput">
                                            <div class="fileinput-preview thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                                                <img src="<?php echo load_image("pemeliharaan_transaksi_Bukti Transaksi/".$bukti_transaksi_img, "thumb") ?>" alt="">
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

     $('select[name=pemeliharaan_pengajuan_id]').change(function (e) { 
        e.preventDefault();
        $.ajax({
            type: "POST",
            url: "<?php echo site_url('pemeliharaanTransaksi/getPengajuan') ?>",
            data: {pemeliharaan_pengajuan_id : $(this).val(), [csrfName]:csrfHash },
            dataType: "json",
            success: function (res) {
                // $('#id_master_suplier').html(res.barang.id_master_suplier)
                document.ftrans.no_polisi.value = res.pengajuandetail.nomor_polisi
                document.ftrans.transaksi_kendaraan_id.value = res.pengajuan.kendaraan_id

                document.ftrans.transaksi_pemeliharaan_jenis.value = res.pengajuandetail.id_pemeliharaan_jenis
                document.ftrans.transaksi_pemeliharaan_jenis_id.value = res.pengajuan.pemeliharaan_jenis_id


             
                // document.getElementById("#stokbarang").value = "";

               
                // $('#transaksi_id').empty();
                //  document.getElementById("hargabeli").value = "";
                //  document.getElementById("stokbarang").value = "";
                // $('#jmlbeli').empty();
                // $('#hargajual').empty();
                // $('#stokbarangjual').empty();

                 
             
                // $('#status').html(res.belanja.status_belanja)
            }
        });
    });

</script>
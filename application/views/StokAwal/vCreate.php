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
            	<div class="form-body">
				    <input type="text" name="cari" id="cari" class="form-control" autofocus placeholder="Masukkan kode barang">
				</div>
            
                <?php echo form_open($action, 'id="input-form" class="form-horizontal"'); ?>

                    <div class='form-body'> 

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Kode Barang <span class="font-red">*</span> </label>
                                    <div class='col-md-9'>
                                       <input type="text" class="form-control" name="master_barang_id" id="master_barang_id"  readonly >
                                    </div>
                                </div>
                            </div>

                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Stok Awal <span class="font-red">*</span> </label>
                                    <div class='col-md-9'>
                                         <input type="number" class="form-control" name="stokawal" id="stokawal" placeholder="Stok Awal" value="" min="1" />
                                    </div>
                                </div>
                            </div>


                            
                          
                            
                        </div>

                        <div class='row'>

                        	<div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Nama Barang <span class="font-red">*</span> </label>
                                    <div class='col-md-9'>
                                    	<input type="text" name="nm_barang" class="form-control" id="nm_barang" readonly>
                                    </div>
                                </div>
                            </div>

                        	 
                        
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>HPP <span class="font-red">*</span> </label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="harga" id="harga" placeholder="Harga Pokok Pembelian" value="" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>
              
                    </div>
            
                    <div class='form-actions'>
                        <div class='row'>
                            <div class='col-md-offset-5 col-md-7'>
                                <button type='submit' class='btn red-pink btn-circle btn-outline'>Simpan Data Baru</button>
                            </div>
                        </div>
                    </div>
                        
                <?php echo form_close() ?>
                
            </div>
        </div>
    </div>
</div> 

<script type="text/javascript">
 
    $('input[name=cari]').change(function (e) { 
        e.preventDefault();
        if ( this.value.length > 10 )
        {
        	$.ajax({
            type: "POST",
            url: "<?php echo site_url('StokAwal/getbarangbyID') ?>",
            data: {transaksiId : $(this).val(), [csrfName]:csrfHash },
            dataType: "json",
            success: function (res) {
                if(res.success == true){
                $('#master_barang_id').val(res.barang.id_master_barang)
                $('#nm_barang').val(res.barang.nm_barang)
                 document.getElementById("cari").value = "";
                }else{

                $("#stokbarangjual").empty();
                 $("#hargajual").empty();
                 $("#transaksi_id").empty();
                 toastr.error('barang belum masuk group penjualan');
                    return

                }
            }

        });
        }      
    });


</script>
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
            
                <?php echo form_open($action, 'id="input-form" class="form-horizontal"'); ?>

                    <div class='form-body'> 

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Kd Sku</label>
                                    <div class='col-md-9'>
                                        <div class='input-group' >
                                            <input type="text" class="form-control" name="kd_sku" id="kd_sku" autofocus placeholder="Kd Sku" value="" />
                                            <span class='input-group-btn'>
                                                <button type="button" id="generate-kode" class="btn btn-default" title="Buat kode SKU"><i class="fa fa-barcode"></i></button>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Nm Barang <span class="font-red">*</span> </label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="nm_barang" id="nm_barang" placeholder="Nm Barang" value="" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                             <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Harga Pembelian<span class="font-red">*</span> </label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control  text-right money" name="harga_pembelian" id="harga_pembelian" placeholder="Harga pembelian" value="" />
                                    </div>
                                </div>
                            </div>
                            
                         <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Keterangan</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="keterangan" id="keterangan" placeholder="Keterangan" value="" />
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

<script>
    $("#moneyInput, #money_input, .currency_input, .money").maskMoney({
            thousands: '.',
            decimal: ',',
            affixesStay: false,
            precision: 0
    });

    function generateKode17Digit() {
        let kode = '';
        for (let i = 0; i < 17; i++) {
            kode += Math.floor(Math.random() * 10); // angka 0-9
        }
        return kode;
    }

    function cekKodeKeServer(kode, callback) {
        $.ajax({
            url: '<?php echo site_url("masterBarang/cek_kode_sku"); ?>', 
            type: 'POST',
            data: { kode: kode,[csrfName]:csrfHash },
            dataType: 'json',
            success: function(response) {
                callback(response.exists === false, kode);
            },
            error: function() {
                toastr.error('Gagal memeriksa kode ke server.');
                return;
                callback(false, null);
            }
        });
    }

    function generateKodeUnik() {
        const cobaLagi = () => {
            const kode = generateKode17Digit();
            cekKodeKeServer(kode, function(isUnique, validKode) {
                if (isUnique) {
                    $('#kd_sku').val(validKode);
                } else {
                    cobaLagi(); // ulangi jika tidak unik
                }
            });
        };
        cobaLagi();
    }

    document.getElementById('generate-kode').addEventListener('click', function() {
        generateKodeUnik();
        document.getElementById('kd_sku').readOnly = true;

    });
</script>

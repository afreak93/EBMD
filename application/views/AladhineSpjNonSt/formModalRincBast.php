
<div class="modal fade bs-modal-md" id="tujuan-modal" role="basic" aria-hidden="false">
    <div class="modal-dialog modal-full">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title">Form rincian barang</h4>
            </div>
            
            <form action="<?= $action ?>" method="POST" class="form-horizontal" id="form-tambah-tujuan">
               
                <div class="modal-body">
                 

                          <div class='form-group'>
                            <label class='col-md-2 control-label'>Kode Rekening Belanja <span class="required">*</span></label>
                            <div class='col-md-8'>
                                  <select name='kd_rekening' class='form-control' id="kd_rekening"> 
                                        <?php foreach ($rek as $k) { ?>
                                            <option value="<?= $k->id_aladhine_spj_non_st_rincian ?>#<?= $k->jumlah_belanja ?>"><?= $k->kd_rekening ?> <?= $k->uraian ?> <?= idr($k->jumlah_belanja) ?> </option>
                                        <?php } ?>

                                  </select>
                            </div>
                            
                        </div>


                        <div class="form-group">
                            <div class="col-md-12">
                                <table class="table table-bordered table-hover " id="table-pesanan">
                                
                                    <thead>
                                        <tr>
                                            
                                
                                            <th width="45%">Uraian Rincian</th>
                                            <th width="10%">Jumlah</th>
                                            <th width="10%">Satuan</th>
                                            <th width="15%">Harga</th>
                                            <th width="15%">Subtotal</th>
                                            <th width="5%"><button type="button" class="add-row btn-success btn-xs btn-outline btn-circle"><i class="fa fa-plus"></i></button> </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                       
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="4" align="center"> Total Belanja</td>
                                            <td><div id="total" > </div></td>
                                        </tr>
                                    </tfoot>
                                </table>
                                
                            </div>
                        </div>
                 
                        
                    

                          <div class='form-group'>
                            <label class='col-md-2 control-label'>Tanggal Transaksi <span class="required">*</span></label>
                            <div class='col-md-8'>
                                  <div class='input-group date date-picker' >
                                                <span class='input-group-btn'>
                                                    <button class='btn default' type='button'>
                                                        <i class='fa fa-calendar'></i> </button>
                                                </span>
                                                <input type='text' class='form-control ' readonly name="tgl_transaksi" value="<?= date('d-m-Y') ?>" required>
                                            </div>
                            </div>
                            
                        </div>

                        
           
                   
                </div>
               
                     <div class="modal-footer">
                        <div class='col-md-12'>
                            <br>
                            <input type="hidden" name="spj_id" value="<?= $row->id_aladhine_spj ?>">
                              <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                            <button type="button" class="btn dark btn-outline btn-circle" data-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn btn-outline btn-circle blue">Simpan</button>
                        </div>
                    </div>
            
            </form>
           
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<script>

         $(document).ready(function(){
        var count = 1;
        $('.add-row').click(function(){
            count = count+1;
            var table = "<tr id='row"+count+"'>"+
                        "<input type='hidden' name='rincianId[]' value='"+ count +"'>"+
                
                        "<td>"+"<input type='text' name='jenispesanan_"+count+"[]' class='form-control' required>"+ 
                               "</td>"+
                        "<td>"+"<input type='number' class='form-control jmlqty' name='jmlqty_"+count+"[]' value='' min='1' required/>"+"</td>"+
                        "<td>"+"<input type='text' class='form-control jmlqty' name='satuan_"+count+"[]' value='' required/>"+"</td>"+
                        "<td>"+"<input type='number' class='form-control jmlharga' name='jmlharga_"+count+"[]' value='' min='1' required/>"+"</td>"+
                        "<td>"+"<input type='hidden' class='form-control subjmlpesanan' name='subjmlpesanan_"+count+"[]' value='' min='1' required readonly/> <div id='rpsubjumlahpesanan' class=' form-control '></div>"+"</td>"+
                        "<td>"+"<button type='button' class='btn btn-danger btn-xs btn-outline btn-circle remove' name='remove' data-row='row"+count+"'>"+
                        "<i class='fa fa-trash'></i></button>"+"</td>"+
                        "</tr>";

            $("#table-pesanan").append(table);
        });


        $(document).on('click','.remove',function(){
            var delete_row = $(this).data("row");
            $('#' + delete_row).remove();

                var arrRincianId = [];
                    var i            = 0;
                    $('.subjmlpesanan').each(function () {
                       arrRincianId[i++] = $(this).val();
                    });

                   
                    $('#total').html(rp(sum(arrRincianId)));
                   
        });


      

        $(document).on('change', '.jmlharga', function(e) {
            var row         = $(this).closest('tr');
            var jml_harga      = $('.jmlharga', row),
                    jml_qty    = $('.jmlqty', row),
               
                subjmlpesanan   = $('.subjmlpesanan', row),

                jmlharga       = parseFloat(jml_harga.val());
                jmlqty         = parseInt(jml_qty.val());
        
         
              
                TotSubjumlah= (jmlharga)*jmlqty;
                // TotPajak    = parseFloat((10/100)*TotSubjumlah).toFixed(0);
            if (!isNaN(jmlharga) && !isNaN(jmlqty)) {
                subjmlpesanan.val(TotSubjumlah);
                // pajak.val(TotPajak);
                 $('#rpsubjumlahpesanan',row).html(rp(TotSubjumlah));

                    var arrRincianId = [];
                    var i            = 0;
                    $('.subjmlpesanan').each(function () {
                       arrRincianId[i++] = $(this).val();
                    });

                  

                
                    $('#total').html(rp(sum(arrRincianId)));
                    
            }
        });

          $(document).on('change', '.jmlqty', function(e) {
            var row         = $(this).closest('tr');
            var jml_qty      = $('.jmlqty', row),
            jml_harga    = $('.jmlharga', row),
               
                subjmlpesanan   = $('.subjmlpesanan', row),

                jmlqty       = parseFloat(jml_qty.val());
                jmlharga       = parseFloat(jml_harga.val());
        
         
              
                TotSubjumlah= (jmlharga)*jmlqty;
                // TotPajak    = parseFloat((10/100)*TotSubjumlah).toFixed(0);
            if (!isNaN(jmlqty) && !isNaN(jmlharga)) {
                subjmlpesanan.val(TotSubjumlah);
                // pajak.val(TotPajak);
                 $('#rpsubjumlahpesanan',row).html(rp(TotSubjumlah));

                    var arrRincianId = [];
                    var i            = 0;
                    $('.subjmlpesanan').each(function () {
                       arrRincianId[i++] = $(this).val();
                    });

                  

                
                    $('#total').html(rp(sum(arrRincianId)));
                    
            }
        });

    });

    $('.date-picker').datepicker({
                rtl: App.isRTL(),
                orientation: "left",
                format: 'dd-mm-yyyy',
                autoclose: true
            });




    function sum(input){ 
             if (toString.call(input) !== "[object Array]")
                return false;
                var total =  0;
                for(var i=0;i<input.length;i++)
                  {                  
                    if(isNaN(input[i])){
                    continue;
                     }
                      total += Number(input[i]);
                   }
                 return total;
        }


 function rp(angka){
            nilai = angka;
            var number_string = nilai.toString(),
            split   = number_string.split(','),
            sisa    = split[0].length % 3,
            rupiah  = split[0].substr(0, sisa),
            ribuan  = split[0].substr(sisa).match(/\d{1,3}/gi);    
            if (ribuan) {
                separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }
            if(nilai == 0){
                return 0;
            }else{
                return rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            }
        }

$('#tujuan-modal').modal('show');
  $('#form-tambah-tujuan').submit(function(e) {
        e.preventDefault();

        let kd_rekening = $('#kd_rekening').val();
        if(kd_rekening === null){
            toastr.error('Rekening belanja tidak boleh kosong');
            return
        }
    
        let pisah = kd_rekening.split("#");

        let arrRincianId = [];
        let i            = 0;
        $('.subjmlpesanan').each(function () {
           arrRincianId[i++] = $(this).val();
        });

        let totalRincian = sum(arrRincianId);

       
           if(pisah[1] != totalRincian ){
                    toastr.error('Total rincian tidak sama dengan jumlah nominal kode rekening belanja');
                    return
                } 
        main.submitAjax($(this), {f_success:load_rincian_bast});
    });



  toastr.options = {
  "closeButton": false,
  "debug": false,
  "positionClass": "toast-bottom-right",
  "onclick": null,
  "showDuration": "1000",
  "hideDuration": "1000",
  "timeOut": "5000",
  "extendedTimeOut": "1000",
  "showEasing": "swing",
  "hideEasing": "linear",
  "showMethod": "fadeIn",
  "hideMethod": "fadeOut"
}


     


</script>
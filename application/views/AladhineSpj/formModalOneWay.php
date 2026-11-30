
<div class="modal fade bs-modal-md" id="tujuan-modal" role="basic" aria-hidden="false">
    <div class="modal-dialog modal-full">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title">Form biaya lain</h4>
            </div>
            
            <form action="<?= $action ?>" method="POST" class="form-horizontal" id="form-tambah-tujuan">
               
                <div class="modal-body">
                 

                          <div class='form-group'>
                            <label class='col-md-2 control-label'>Nama penerima <span class="required">*</span></label>
                            <div class='col-md-8'>
                                  <select name="penerima" class="form-control select2">
                                    <?php foreach ($penerima as $key) { ?>
                                        <option value="1#<?= $key->pegawai_id ?>"><?= $key->nama_penerima ?></option>
                                    <?php } ?>
                                    <?php foreach ($penerimaRekanan as $k) { ?>
                                        <option value="2#<?= $k->pegawai_id ?>"><?= $k->nama_penerima ?></option>
                                    <?php } ?>
                                  </select>
                            </div>
                            
                        </div>


                        <div class="form-group">
                            <div class="col-md-12">
                                <table class="table table-bordered table-hover " id="table-pesanan">
                                
                                    <thead>
                                        <tr>
                                            
                                
                                            <th width="65%">Uraian Rincian</th>
                                            <th width="15%">Harga</th>
                                            <th width="15%">Subtotal</th>
                                            <th width="5%"><button type="button" class="add-row btn-success btn-xs btn-outline btn-circle"><i class="fa fa-plus"></i></button> </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                       
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="2" align="center"> Total Belanja</td>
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
                
                        "<td>"+"<input type='text' name='jenispesanan_"+count+"[]' class='form-control select2'>"+ 
                               "</td>"+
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
               
                subjmlpesanan   = $('.subjmlpesanan', row),

                jmlharga       = parseFloat(jml_harga.val());
        
         
              
                TotSubjumlah= (jmlharga);
                // TotPajak    = parseFloat((10/100)*TotSubjumlah).toFixed(0);
            if (!isNaN(jmlharga)) {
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
        main.submitAjax($(this), {f_success:true});
    });


</script>

<div class="modal fade bs-modal-md" id="tujuan-modal" role="basic" aria-hidden="false">
    <div class="modal-dialog modal-full">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title">Form rincian lembur</h4>
            </div>
            
            <form action="<?= $action ?>" method="POST" class="form-horizontal" id="form-tambah-tujuan">
               
                <div class="modal-body">
                 

                        <div class="form-group">
                            <div class="col-md-12">
                                <table class="table table-bordered table-hover ">
                                
                                    <thead>
                                        <tr>
                                            
                                
                                            <th width="30%">Uraian Tugas</th>
                                            <th width="10%">Tanggal</th>
                                            <th width="5%">Jam Mulai</th>
                                            <th width="5%">Jam Akhir</th>
                                            <th width="5%">Volume(Jam)</th>
                                            <th width="5%">Satuan(Rp.)</th>
                                            <th width="15%">Jumlah</th>
                                            <th width="5%"> </th>
                                        </tr>
                                    </thead>
                                    <tbody id="table-pesanan">
                                       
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


    $.ajax({
            type: "POST",
            url: "<?php echo site_url('aladhineSuratTugas/getSuratTugasJadwal/') ?>",
            data: {transaksiId : '<?= $stId ?>', [csrfName]:csrfHash },
            dataType: "json",
            success: function (res) {
                if ( res.rincian != false )
                {
                    var count = 1;
                   $('#table-pesanan').html('');
                    $.each(res.rincian, function (i, v) {
                        count = count+1;
                   
                        btn_batal ='<button class="btn btn-xs btn-outline btn-circle dark" type="button" onClick=hapus("tipe","'+v.id_aladhine_surat_tugas_jadwal+'")><i class="fa fa-trash"></i></button>';
                    
                        rin =   '<tr id="row'+count+'">'+
                                '<input type="hidden" name="rincianId[]"" value="'+count+'">'+
                                '<td width="5%">'+
                                    '<textarea name="uraiantugas_'+count+'[]" class="form-control uraiantugas">'+v.uraian_tugas+'</textarea>'+
                                '</td>'+
                                '<td width="10%" class="text-center">'
                                  +v.tgl_pelaksana+
                                '</td>'+
                                '<td width="10%" class="text-center">'+
                                    '<select name="timestart_'+count+'[]" class="form-control timestart"> '+
                                        '<option value="00:00:00">00:00</option>'+
                                        '<option value="01:00:00">01:00</option>'+
                                        '<option value="02:00:00">02:00</option>'+
                                        '<option value="03:00:00">03:00</option>'+
                                        '<option value="04:00:00">04:00</option>'+
                                        '<option value="05:00:00">05:00</option>'+
                                        '<option value="06:00:00">06:00</option>'+
                                        '<option value="07:00:00">07:00</option>'+
                                        '<option value="08:00:00">08:00</option>'+
                                        '<option value="09:00:00">09:00</option>'+
                                        '<option value="10:00:00">10:00</option>'+
                                        '<option value="11:00:00">11:00</option>'+
                                        '<option value="12:00:00">12:00</option>'+
                                        '<option value="13:00:00">13:00</option>'+
                                        '<option value="14:00:00">14:00</option>'+
                                        '<option value="15:00:00">15:00</option>'+
                                        '<option value="16:00:00">16:00</option>'+
                                        '<option value="17:00:00">17:00</option>'+
                                        '<option value="18:00:00">18:00</option>'+
                                        '<option value="19:00:00">19:00</option>'+
                                        '<option value="20:00:00">20:00</option>'+
                                        '<option value="21:00:00">21:00</option>'+
                                        '<option value="22:00:00">22:00</option>'+
                                        '<option value="23:00:00">23:00</option>'+
                                        '</select>'
                                            
                                        +'</td>'+
                                        '<td width="10%" class="text-center">'+
                                        '<select name="timestop_'+count+'[]" class="form-control timestop ">'+
                                        '<option value="00:00:00">00:00</option>'+
                                        '<option value="01:00:00">01:00</option>'+
                                        '<option value="02:00:00">02:00</option>'+
                                        '<option value="03:00:00">03:00</option>'+
                                        '<option value="04:00:00">04:00</option>'+
                                        '<option value="05:00:00">05:00</option>'+
                                        '<option value="06:00:00">06:00</option>'+
                                        '<option value="07:00:00">07:00</option>'+
                                        '<option value="08:00:00">08:00</option>'+
                                        '<option value="09:00:00">09:00</option>'+
                                        '<option value="10:00:00">10:00</option>'+
                                        '<option value="11:00:00">11:00</option>'+
                                        '<option value="12:00:00">12:00</option>'+
                                        '<option value="13:00:00">13:00</option>'+
                                        '<option value="14:00:00">14:00</option>'+
                                        '<option value="15:00:00">15:00</option>'+
                                        '<option value="16:00:00">16:00</option>'+
                                        '<option value="17:00:00">17:00</option>'+
                                        '<option value="18:00:00">18:00</option>'+
                                        '<option value="19:00:00">19:00</option>'+
                                        '<option value="20:00:00">20:00</option>'+
                                        '<option value="21:00:00">21:00</option>'+
                                        '<option value="22:00:00">22:00</option>'+
                                        '<option value="23:00:00">23:00</option>'+
                                        '</select>'
                                        +
                                            
                                        '</td>'+
                                        '<td width="10%" class="text-center">'+
                                        '<input type="number" name="volumejam_'+count+'[]" class="form-control volumejam" readonly>'+
                                        '</td>'+
                                        '<td width="10%" class="text-center">'+
                                        '<input type="hidden" name="uang_harian_'+count+'[]" class="form-control uangharian" value="'+v.uang_harian+'">'
                                         +rp(v.uang_harian)+
                                            
                                        '</td>'+
                                        '<td width="10%" class="text-right">'+
                                            '<input type="hidden" name="subttllembur_'+count+'[]" class="form-control subttllembur">'
                                            +'<div id="rpsubttllembur"></div>'+
                                            
                                        '</td>'+
                                          '<td width="5%" class="text-right">'

                                            +btn_batal+
                                            
                                        '</td>'+
                                        
                                    '</tr>';

                        
                        $('#table-pesanan').append(rin)

                    });

                }

            }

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

          $(document).on('change', '.timestart',  function(e) {
            var row             = $(this).closest('tr');
            var valuetimestart  = $('.timestart', row),
                valuetimestop   = $('.timestop', row),
                volume_jam   = $('.volumejam', row),
                uang_harian   = $('.uangharian', row),
                subttllembur   = $('.subttllembur', row);

              
              var valuestart = valuetimestart.val();
              var valuestop = valuetimestop.val();
              var uangharians = uang_harian.val();

           
            var timeStart = new Date("01/01/2007 " + valuestart).getHours();
             var timeEnd = new Date("01/01/2007 " + valuestop).getHours();
             
             
             var hourDiff = timeEnd - timeStart;
             if (hourDiff < 0) {
                hourDiff = 24 + hourDiff;
             }

            SubTtlLembur = hourDiff*uangharians;            
            volume_jam.val(hourDiff);
            subttllembur.val(SubTtlLembur);
             $("#rpsubttllembur",row).html(rp(SubTtlLembur));      
        
         
              
        });

        $(document).on('change', '.timestop',  function(e) {
            var row             = $(this).closest('tr');
            var valuetimestart  = $('.timestart', row),
                valuetimestop   = $('.timestop', row),
                 volume_jam   = $('.volumejam', row),
                uang_harian   = $('.uangharian', row),
                subttllembur   = $('.subttllembur', row);
              
              var valuestart = valuetimestart.val();
              var valuestop = valuetimestop.val();
              var uangharians = uang_harian.val();
                
            var timeStart = new Date("01/01/2007 " + valuestart).getHours();
             var timeEnd = new Date("01/01/2007 " + valuestop).getHours();
            
             
             var hourDiff = timeEnd - timeStart;
             if (hourDiff < 0) {
                hourDiff = 24 + hourDiff;
             }

            SubTtlLembur = hourDiff*uangharians;
            volume_jam.val(hourDiff);
            subttllembur.val(SubTtlLembur);     
            $("#rpsubttllembur",row).html(rp(SubTtlLembur)); 
        
        
              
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

      
        main.submitAjax($(this));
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
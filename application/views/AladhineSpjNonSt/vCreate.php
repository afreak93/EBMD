<style>
    .disable-color{
        background-color: pink;
    }
</style>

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

                        <fieldset>

                        <legend> Data Perdin: </legend>
                            <div class="row">
                            
                            <div class='col-md-12'>
                                <div class='form-group'>
                                    <label class='col-md-1 control-label'>Lokasi</label>
                                    <div class='col-md-5'>

                                        <?php
                                        $kode_lokasi='';
                                        $kode_lokasi_name='';
                                            if(!empty($rowpptk->aladhine_no_surat_irban_id)){
                                                    $kode_lokasi = $rowpptk->aladhine_no_surat_irban_id;
                                                    $kode_lokasi_name = $kode_lokasi_name = $this->aladhineNoSuratIrbanModel->get($kode_lokasi)->{$this->aladhineNoSuratIrbanModel->label}; ?>
                                                     <select name='kode_lokasi' class='form-control select2-ajax'>
                                            <option value="<?php echo $kode_lokasi ?>" selected="selected"><?php echo $kode_lokasi_name ?></option>
                                        </select>
                                            <?php }else{ ?>

                                            <select name='kode_lokasi' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/aladhineNoSuratIrbanModel') ?>'>
                                            <option value="<?php echo $kode_lokasi ?>" selected="selected"><?php echo $kode_lokasi_name ?></option>
                                        </select>
                                        <?php  } ?>
                                        
                                       
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                        <div class="row">
                            
                            <div class='col-md-12'>
                                <div class='form-group'>
                                    <label class='col-md-1 control-label'>Kata Kunci</label>
                                    <div class='col-md-11'>
                                        <select name='kata_kunci' class='form-control select2-ajax' data-url='<?php echo site_url('form/ddKeyAnggaranKegiatan/'.$this->jwt->wilayah_id) ?>'>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                        <div class="row">
                            
                             <div class='col-md-12'>
                                <div class='form-group'>
                                    <label class='col-md-1 control-label'>Kegiatan</label>
                                    <div class='col-md-9'>
                                        <?= form_dropdown('kd_sub_kegiatan', @$spdDd, '', 'class="form-control input-sm select2" '); ?>
                                    </div>
                                </div>
                            </div>
                            
                        </div>


                        
                        <div class='row'>
                                                    
                            <div class='col-md-12'>
                                <div class='form-group'>
                                    <label class='col-md-1 control-label'>Pptk</label>
                                    <div class='col-md-9'>
                                         <?= form_dropdown('pptk_id', @$spdDd, '', 'class="form-control input-sm select2" '); ?>
                                    </div>
                                </div>
                            </div>
       
                        </div>

                        <div class="row">
                            
                            <div class='col-md-12'>
                                <div class='form-group'>
                                    <label class='col-md-1 control-label'>Uraian Spj</label>
                                    <div class='col-md-9'>
                                        <textarea class="form-control" rows="3" name="uraian_spj" id="uraian_spj" placeholder="Uraian Spj"></textarea>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class="row">
                            
                            <div class='col-md-12'>
                                <div class='form-group'>
                                    <label class='col-md-1 control-label'>Rekanan</label>
                                    <div class='col-md-9'>
                                        <div class="input-group">
                                                <select name='rekanan' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/masterRekananModel') ?>'>
                                                </select>
                                                 <span class="input-group-btn"><button type="button" class="btn green" onClick="cetak('rekanan')" title="Tambah rekanan"><i class="fa fa-plus"></i></button></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                         <div class="row">
                            
                            <div class='col-md-12'>
                                <div class='form-group'>
                                    <label class='col-md-1 control-label'>Kata Kunci</label>
                                    <div class='col-md-5'>
                                        <div class="input-group">
                                        
                                        <input type="text" name="kata_kunci_spj" id="kata_kunci_spj" maxlength="20" data-max-chars="20" class="form-control count-chars" placeholder="Kata Kunci SPJ">
                                        <span class="input-group-addon" id="basic-addon1"><i class="fa fa-key"></i></span>
                                        <div style="color:orange;"></div>
                                        </div>
                                        
                                      
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-2 control-label'>Tgl Spj</label>
                                    <div class='col-md-6'>
                                        <div class='input-group date date-picker' >
                                            <span class='input-group-btn'>
                                                <button class='btn default' type='button'>
                                                    <i class='fa fa-calendar'></i> </button>
                                            </span>
                                            <input type='text' class='form-control ' readonly name="tgl_spj" value="<?= date('d-m-Y') ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                             <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-2 control-label'>Tgl BAST</label>
                                    <div class='col-md-6'>
                                        <div class='input-group date date-picker' >
                                            <span class='input-group-btn'>
                                                <button class='btn default' type='button'>
                                                    <i class='fa fa-calendar'></i> </button>
                                            </span>
                                            <input type='text' class='form-control ' readonly name="tgl_bast" value="<?= date('d-m-Y') ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                      
                        <table class="table table-bordered table-hover heading">
                                <thead>
                                    <tr role="row" class="heading" id="tableHeader">
                                        <th width="5%"> </th>    
                                        <th width="10%">Kode Rekening</th>
                                        <th width="10%">Uraian</th>
                                        <th width="10%">Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody id="tableRincian"> </tbody>
                                <tfoot>
                                        <tr class="note note-success">
                                            <td colspan="3" align="center"> Total Belanja</td>
                                            <td><div id="total" >Rp. </div></td>
                                        </tr>
                                    </tfoot>
                        </table>

                        </fieldset>        

                  
              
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

<div id="modal-form"> </div>

<script type="text/javascript">


	 $('select[name=kata_kunci]').change(function(event) {
        event.preventDefault();
        var targetObj = $('select[name=kd_sub_kegiatan]');
        var send_data = { kd_sub_kegiatan_id : $(this).val(),[csrfName]:csrfHash };
        var url       = '<?php echo $this->areaUrl.'getKodeSubKegiatan' ?>';
        main.dropdownAjax(targetObj, send_data, url);
    });


    (function(){
    document.addEventListener("keyup", function(event){
        if(event.target.matches(".count-chars")){
            // get input value and length
            const value = event.target.value;
            const valueLength = event.target.value.length;
            // get data value
            const maxChars = parseInt(event.target.getAttribute("data-max-chars"));
            const remainingChars = maxChars - valueLength;
            if(valueLength > maxChars){
                // limit chars to maxChars
                event.target.value = value.substr(0, maxChars);
                return;  //end function execution
            }
            event.target.nextElementSibling.innerHTML = remainingChars + " karakter";
        }
    })
})();
 
 function kedip() {
        var a = document.getElementById('peringatan');
        setInterval(function(){
            a.style.visibility = (a.style.visibility == 'hidden' ? '' : 'hidden');
        },800);
    }

    $('select[name=kd_sub_kegiatan]').change(function (e) { 

          e.preventDefault();
        $.ajax({
            type: "POST",
            url: "<?php echo site_url('aladhineSpjNonSt/getKodeRekeningRincian') ?>",
            data: {kd_sub_kegiatan_id : $('select[name=kd_sub_kegiatan]').val(), [csrfName]:csrfHash },
            dataType: "json",
            success: function (res) {
           

                if ( res.rincian != false )
                {
                    
                    $('#tableRincian').html('')
                    var count = 1;
                  
                    $.each(res.rincian, function (i, v) {

                    count = count+1;
                        rin =   '<tr class="">'+
                                        '<td width="5%">'+
                                            '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes rincianId" name="rincianId[]" id="checkbox_'+v.id_anggaran+'" value="'+v.id_anggaran+'" /> <span></span> </label>'+
                                        '</td>'+
                                       
                                         '<td width="20%" class="text-center ">'
                                            +'<input type="hidden" name="kd_rekening_'+v.id_anggaran+'[]" value="'+v.kd_rekening+'"> '

                                            +v.kd_sub_kegiatan+' '+ v.kd_rekening+
                                            
                                        '</td>'+
                                         '<td width="55%" class="text-left">'
                                          +'<input type="hidden" name="nama_rekening_'+v.id_anggaran+'[]" value="'+v.nama_rekening+'"> '

                                            +v.nama_rekening+
                                            
                                        '</td>'+
                                          '<td width="20%" class="text-left">'

                                            + '<input type="number" name="jml_pembayaran_'+v.id_anggaran+'[]" value="" class="form-control input-sm inp_pengajuan" min="1" >'+
                                            
                                        '</td>'+

                                        
                                    '</tr>'

                        
                        $('#tableRincian').append(rin)

                         var arrRincianId = [];
                            var i            = 0;
                            $('.inp_pengajuan').each(function () {
                               arrRincianId[i++] = $(this).val();
                            });
                        
                              $('#total').html(idr(sum(arrRincianId)));

                              console.log(sum(arrRincianId));

                    });

                }

            }

        });


         $(document).on('change', '.inp_pengajuan', function(e) {

            var row         = $(this).closest('tr');
            var jml_harga      = $('.inp_pengajuan', row);

           
               
               
                jmlharga       = parseFloat(jml_harga.val());
                 console.log(jmlharga);
        
         
              
          
                
                // pajak.val(TotPajak);
                 

                    var arrRincianId = [];
                    var i            = 0;
                    $('.inp_pengajuan').each(function () {
                      
                       arrRincianId[i++] = $(this).val();
                    });

                  

                
                    $('#total').html(idr(sum(arrRincianId)));
                    
           
        });

       
        var targetObj = $('select[name=pptk_id]');
        var send_data = {kd_sub_kegiatan_id : $(this).val() ,[csrfName]:csrfHash };
        var url       = '<?php echo $this->areaUrl.'getPptk' ?>';
        main.dropdownAjax(targetObj, send_data, url);
        
    });

      

     $('body').find('.table').bind('keyup', '.inp_pengajuan', function(event){
        var target = $(event.target);
        var nilai = target.val();
        var id = target.data('id');
        // console.log(nilai);
        // console.log(target.parent().parent().find('.checkboxes'));
        if(nilai != '' && nilai != 0)
            target.parent().parent().find('.checkboxes').prop('checked', true);
        else
            target.parent().parent().find('.checkboxes').prop('checked', false);
    });



    function idr(angka){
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


 function cetak(tipe, referenceId, tahun, bulan, bayar,denda) 
    {
        $('#modal-form').load('<?= $this->areaUrl."formPotongan" ?>',{ tipe: tipe, referenceId:referenceId,[csrfName]:csrfHash } , function(){});
    }



</script>
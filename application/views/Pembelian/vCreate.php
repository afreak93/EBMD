<style type="text/css">
    
    
h1{
  font-size: 30px;
  
  text-transform: uppercase;
  font-weight: 300;
  text-align: center;
  margin-bottom: 15px;
}

.tbl-header{
  background-color:;
 }
.tbl-content{
  height:320px;
  overflow-x:auto;
  margin-top: 0px;
  
}

.pink-penjualan{
font-family: Arial, Helvetica, sans-serif;
font-size: 21px;
letter-spacing: -0.2px;
word-spacing: 2px;
color: #AD0589;
font-weight: 700;
text-decoration: none;
font-style: normal;
font-variant: normal;
text-transform: none;

color: #770a28;
text-shadow: 1px 1px 0 #bcbcbc, 2px 2px 0 #9c9c9c;
}


/* demo styles */

@import url(https://fonts.googleapis.com/css?family=Roboto:400,500,300,700);



/* follow me template */


/* for custom scrollbar for webkit browser*/

::-webkit-scrollbar {
    width: 6px;
} 
::-webkit-scrollbar-track {
    -webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.3); 
} 
::-webkit-scrollbar-thumb {
    -webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.3); 
}

</style>

<div class='row'>
    <div class='col-md-4'>
        <div class='portlet light'>
           
            <div class='portlet-body form'>
            
                <form class="form-horizontal" name='fpengembalian'>

                    <div class='form-body' > 
                   

                        <div class='row'>
                        
                              <div class='col-md-12'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Suplier</label>
                                    <div class='col-md-9'>
                                        <select name='suplier_id' id="suplier_id" class='form-control form-filter select2'>
                                            <?php  foreach ($suplier as $k) { ?>
                                               <option value="<?= $k->id_master_suplier ?>" <?= $k->utama ?> ><?= $k->nm_suplier ?></option> 
                                            <?php } ?>
                                        


                                        </select>
                                        <input type="hidden" class="form-control"  id="suplierid"/>
                                    </div>
                                </div>
                            </div>
                     
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-12'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Tgl Transaksi</label>
                                    <div class='col-md-9'>
                                         <div class='input-group date date-picker ' >
                                                <span class='input-group-btn'>
                                                    <button class='btn default' type='button'>
                                                        <i class='fa fa-calendar'></i> </button>
                                                </span>
                                                <input type='text' class='form-control ' readonly name="tgl_transaksi" value="<?= date('d-m-Y')?>" required>
                                            </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
              
                    </div>
                               
                </form>
         
                
            </div>
        </div>
    </div>

   
   

       <div class="col-lg-8 col-md-3 col-sm-6 col-xs-12">
            <div class="dashboard-stat dashboard-stat-v2 pink" >
                
                <button class=" btn  form-control btn-md font-red-pink" onclick="Pembelian()"> <i class="fa fa-barcode"></i> Total Transaksi Pembelian  <span class="badge badge-danger "> <?= $ttlpembelian ?> </span></button>
                <div class="visual">
                    <i class="fa fa-comments"></i>
                </div>
                <div class="details">
                    <div class="number">
                        <span data-counter="counterup" class="pink-penjualan"  ><div id="total"></div></span>
                    </div>
                    <div class="desc pink-penjualan"> Total Pembelian </div>
                </div>

            </div>

        </div>

</div>

<div class="row">
    <div class='col-md-4'>
        <div class='portlet light'>
           
            <div class='portlet-body form'>
            
                <form class="form-horizontal">

                    <div class='form-body'> 
                        <div class='row'>
                              <div class='col-md-12'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Kd Barang</label>
                                    <div class='col-md-9'>
                                        <select name='transaksi_id' id="transaksi_id" class='form-control form-filter select2-ajax' data-url='<?php echo site_url('pembelian/dd/transaksiModel') ?>'> </select>
                                        <input type="hidden" class="form-control"  id="idmasterbarang"/>
                                        <input type="hidden" class="form-control"  id="nmbarang"/>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class='row'>
                              <div class='col-md-12'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Harga Beli</label>
                                    <div class='col-md-7'>
                                        <label class="form-control" id="_hargabeli">Harga beli suplier</label>
                                         <input type="hidden" class="form-control"  id="hargabeli" placeholder="Harga Beli"/>
                                    </div>
                                    <span class="col-md-2">
                                            <button class="btn btn-xs btn-circle btn-outline yellow tambah" type="button" title="Perubahan harga beli" onClick="tambah()"> <i class="fa fa-pencil fa-sm"></i></button>
                                        </span>
                                </div>
                            </div>
                        </div>
                        <div class='row'>
                              <div class='col-md-12'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Jumlah Beli</label>
                                    <div class='col-md-9'>
                                        <input type="number" class="form-control"  id="jmlbeli" placeholder="Jumlah beli" value="" min="1" />
                                    </div>
                                </div>
                            </div>
                        </div>

                         <div class='row'>
                        
                            <div class='col-md-12'>
                                <div class='form-group'>
                                    <label class='col-md-5 control-label'></label>
                                     <div class='col-md-7'>
                                        <input type="button" class="btn red-pink btn-circle btn-outline add-row btn-sm" value="Tambah data">
                                    </div>
                                </div>

                            </div>
                           
                            
                        </div>
              
                    </div>
                 
                               
                </form>
         
                
            </div>
        </div>
    </div>
     <div class='col-md-8'>
        <div class='portlet light'>
         
            <div class='portlet-body form'>
            
                <?php echo form_open($action, 'id="input-form" class="form-horizontal" name="fpembelian"'); ?>

                    <div class='form-body'>
                        <div class="tbl-header"> 
                        <table  class="table table-striped table-hover table-borderless">
                            <thead>
                                <tr>
                                    <th width="10%"><input type="checkbox" id='check_all'> <button type="button" class="btn red btn-circle btn-outline btn-xs delete-row checkall"><i class="icon icon-trash"></i></button>
                                    </th>
                                    <th width="40%"><center>Nama barang</center></th>
                                    <th width="20%"><center>Harga</center></th>
                                    <th width="10%"><center>Jumlah</center></th>
                                    <th width="20%"><center>Subtotal</center></th>
                                </tr>
                            </thead>
                        </table>
                        </div>
                        <div class="tbl-content">
                        <table  class="table table-striped table-hover table-borderless">
                            <tbody>
                              
                                
                            </tbody>
                        
                        </table>
                        </div>
                       
                    </div>
            
                    <div class='form-actions'>
                        <div class='row'>
                            <div class='col-md-offset-5 col-md-7'>

                                <input type="hidden" name="idsuplier"  id="idsuplier" value="" />
                                <input type="hidden" name='tgl_pembelian' value="<?= date('d-m-Y') ?>">
                                <input type="hidden" name='ttl_pembelian' id="ttl_pembelian" value="">
                                 <input type="checkbox" class="make-switch" id="price_check" name="pricing" data-on-color="danger" data-off-color="danger" value="true" data-on-text="Hutang" data-off-text="Cass" data-size="small">
                                <button type='submit' class='btn red-pink btn-circle btn-outline'><i class="fa fa-save" style="font-size: 18px"></i> Simpan</button>
                                 
                            </div>
                        </div>
                    </div>
                        
                <?php echo form_close() ?>
                
            </div>
        </div>
    </div>

</div>

<div class="modal fade" id="tujuan-modal" role="basic" aria-hidden="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title">Form perubahan harga barang</h4>
            </div>
            <!-- <form action="<?= $action ?>" method="POST" class="form-horizontal" id="form-tambah-tujuan"> -->
                <?php echo form_open($actionPerubahan,'id="form-tambah-rekening" class="form-horizontal" name="fperubahanharga"'); ?>
                <div class="modal-body">

                          <div class='form-group'>
                            <label class='col-md-4 control-label'>Harga Pembelian <span class="required">*</span></label>
                            <div class='col-md-8'>
                                <input type="number" name="hargaperubahan" id="hargaperubahan" class="form-control" required>
                                <input type="hidden" name="master_suplier_id" id="master_suplier_id" value="">
                                <input type="hidden" name="master_barang_id" id="master_barang_id" value="">
                            </div>
                            
                        </div>

                        
           
                   
                </div>
               
                     <div class="modal-footer">
                        <div class='col-md-12'>
                            <br>
                            <button type="button" class="btn dark btn-outline btn-circle" data-dismiss="modal">Tutup</button>
                            <button type="submit" id="btn-submit-rekening" class="btn btn-outline btn-circle red-pink">Simpan</button>
                        </div>
                    </div>
            
            <!-- </form> -->
            <?php echo form_close() ?>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div id="modal-form"></div>




<script type="text/javascript">
    function Pembelian(){
        location.replace('<?= $this->areaUrl.'create' ?>')
    }
        $(document).ready(function() {
            document.fpembelian.idsuplier.value = $("#suplier_id").val(); 
            document.fperubahanharga.master_suplier_id.value = $("#suplier_id").val(); 
            var col1 = 1;
            var col2 = 1;
            var col3 = 1;
            var col4 = 1;
            var col5 = 1;
            var col6 = 1;
            $(".add-row").click(function() {
                var nm_barang       = $("#nmbarang").val();
                var id_barang       = $("#idmasterbarang").val();
                var hargabeli       = $("#hargabeli").val();
                var jmlbeli         = $("#jmlbeli").val();
                var suplierid       = $("#suplierid").val();
                var suplier_id       = $("#suplier_id").val();
                var idmastersuplier = $("#idmasterbarang").val();
                var subtotal        = hargabeli*jmlbeli;
                if(suplier_id === ''){
                    toastr.error('Suplier Harus Diisi');
                    return
                } else if(idmastersuplier === '') {
                    toastr.error('Silakan memilih barang ');
                    return
                } else if (hargabeli === ''){
                    toastr.error('Anda belum memasukkan harga beli');
                    return
                } else if (jmlbeli === ''){
                    toastr.error('Anda belum memasukkan jumlah barang');
                    return
                } else {
               
                    var markup = "<tr>"+
                                    "<td width='10%'>"+
                                        "<input type='checkbox' name='record'>"+
                                        "<input type='hidden' name='rincianId[]' value='"+ col1++ +"'></td>"+
                                        "<td width='40%'><input type='hidden' name='id_barang_"+ col2++ +"[]' class='idbarangrincianId' value='"+id_barang+"'> <input type='hidden' name='nm_barang_"+ col3++ +"[]' class='nmbarangrincianId' value='"+nm_barang+"'> " + nm_barang + "</td>"+
                                        "<td width='20%' align='right'><input type='hidden' name='harga_"+ col4++ +"[]' class='hargabelirincianId' value='"+hargabeli+"'>" + rp(hargabeli) + "</td>"+
                                        "<td width='10%' align='center'><input type='hidden' name='jml_"+ col5++ +"[]' class='jmlbelirincianId' value='"+jmlbeli+"'>" + rp(jmlbeli) + "</td>"+
                                        "<td width='20%' align='right'><input type='hidden' name='subtotal_"+ col6++ +"[]' class='subtotalrincianId' value='"+subtotal +"'>" + rp(subtotal) + "</td>"+
                                      
                                  "</tr>";
                    $("table tbody").append(markup);

                    var arrRincianId = [];
                    var i            = 0;
                    $('.subtotalrincianId').each(function () {
                       arrRincianId[i++] = $(this).val();
                    });

                }
                
                document.fpembelian.ttl_pembelian.value=sum(arrRincianId);
                $('#total').html(rp(sum(arrRincianId)));


            });
            /* Find and remove selected table rows */
            $(".delete-row").click(function() {
                $("table tbody").find('input[name="record"]').each(function() {
                    if ($(this).is(":checked")) {
                        $(this).parents("tr").remove();
                         var arrRincianId = [];
                            var i            = 0;
                            $('.subtotalrincianId').each(function () {
                               arrRincianId[i++] = $(this).val();
                            });
                        
                              $('#total').html(rp(sum(arrRincianId)));
                             document.fpembelian.ttl_pembelian.value=sum(arrRincianId);

                        }
                    });
                });

            });

        $('#check_all').click(function(event) {
          if(this.checked) {
              // Iterate each checkbox
              $(':checkbox').each(function() {
                  this.checked = true;
              });
          }
          else {
            $(':checkbox').each(function() {
                  this.checked = false;
              });
          }
        });
         $('input[name=tgl_transaksi]').change(function(event) {
            $('input[name=tgl_pembelian]').val($(this).val())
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
    $('select[name=transaksi_id]').change(function (e) { 
        e.preventDefault();
        $.ajax({
            type: "POST",
            url: "<?php echo site_url('Pembelian/getbelibyID') ?>",
            data: {transaksiId : $(this).val(), suplierId : $('#suplier_id').val(), [csrfName]:csrfHash },
            dataType: "json",
            success: function (res) {
                if(res.success == true){
                    $('#id_master_barang').html(res.barang.id_master_barang)
                    $('#idmasterbarang').val(res.barang.id_master_barang)
                    $('#nm_barang').html(res.barang.nm_barang)
                    $('#nmbarang').val(res.barang.nm_barang)
                    $('#hargabeli').val(res.barang.harga)
                    $('#_hargabeli').html(rp(res.barang.harga))
                    $('#jmlbeli').val('');
                    document.fperubahanharga.master_barang_id.value = res.barang.id_master_barang
                }else {
                     $('#_hargabeli').html('Harga beli suplier');
                document.getElementById('hargabeli').value='';
                $('#jmlbeli').val('');
                    toastr.error('Tidak ada barang di suplier yang dipilih');
                    return

                }
                //document.fpengembalian.uraian.value = res.belanja.id_transaksi
             
                // $('#status').html(res.belanja.status_belanja)
            }
        });
    });

        $('select[name=suplier_id]').change(function (e) { 
        e.preventDefault();
        $.ajax({
            type: "POST",
            url: "<?php echo site_url('Pembelian/getsuplierbyID') ?>",
            data: {suplierId : $(this).val(), [csrfName]:csrfHash },
            dataType: "json",
            success: function (res) {
                // $('#id_master_suplier').html(res.barang.id_master_suplier)
                document.fpengembalian.suplierid.value = res.suplier.id_master_suplier
                document.fpembelian.idsuplier.value = res.suplier.id_master_suplier
                document.fperubahanharga.master_suplier_id.value = res.suplier.id_master_suplier
                $('#transaksi_id').empty();
                $('#_hargabeli').html('Harga beli suplier');
                document.getElementById('hargabeli').value='';
                 $('#jmlbeli').val('');
             
                // $('#status').html(res.belanja.status_belanja)
            }
        });
    });


$(window).on("load resize ", function() {
  var scrollWidth = $('.tbl-content').width() - $('.tbl-content table').width();
  $('.tbl-header').css({'padding-right':scrollWidth});
}).resize();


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


function tambah(tipe, referenceId, ) 
    {
       
        $('#tujuan-modal').modal('show');
    }

      $('#form-tambah-rekening').submit(function(e) {
        e.preventDefault();
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            dataType: 'json',
            data: {master_suplier_id:$('#master_suplier_id').val(),master_barang_id:$('#master_barang_id').val(),hargaperubahan:$('#hargaperubahan').val(),[csrfName]:csrfHash},
            beforeSend:function(){
                $('#btn-submit-rekening').button('loading')
            }
        })
        .done(function(data) {
            console.log(data.success);
            if (data.success==true) 
            {
              
                $('#tujuan-modal').modal('hide');
                toastr.success('Berhasil merubah harga');
                 $('#transaksi_id').empty();
                $('#_hargabeli').html('Harga beli suplier');
                document.getElementById('hargabeli').value='';
                 $('#jmlbeli').val('');
                
            }
            else
            {
                toastr.error('Gagal merubah harga');
            }
        })
        .fail(function() {
            console.log("error");
        })
        .always(function() {
            $('#btn-submit-rekening').button('reset')
            console.log("complete");
        });
        
    });

    </script>
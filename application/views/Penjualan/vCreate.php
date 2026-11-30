<style type="text/css">
    .text-right{
        text-align: right;
    }
    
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
text-shadow: 1px 1px 0 #bcbcbc, 1px 1px 0 #ffffff;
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


    <div class='col-md-3'>
        <div class="row">
            <div class="col-md-12">
              <button class="btn red-pink form-control" onclick="Penjualan()"> <i class="fa fa-barcode"></i> Total Transaksi Penjualan  <span class="badge badge-success"> <?= $ttlpenjualan ?> </span></button>
            </div>
        </div>
        <div class="row">
            <div class='portlet light'>
           
            <div class='portlet-body form'>
            
                <form class="form-horizontal" name='fpengembalian'>

                    <div class='form-body' > 
                   

                        <div class='row'>
                        
                              <div class='col-md-12'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Pelanggan</label>
                                    <div class='col-md-9'>
                                        <select name='suplier_id' id="suplier_id" class='form-control select2'>
                                            <?php  foreach ($pelanggan as $k) { ?>
                                               <option value="<?= $k->id_master_pelanggan ?>" <?= $k->utama ?> ><?= $k->nama ?></option> 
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
                                    <label class='col-md-3 control-label'>Tanggal</label>
                                    <div class='col-md-9'>
                                         <div class='input-group <?= $date = ($toko->set_tgl_manual=='true') ? 'date' : '' ?>' >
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

                        <div class='row'>
                        
                            <div class='col-md-12'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Histori</label>
                                    <div class='col-md-9'>
                                            <button class="btn btn-md btn-circle btn-outline red-pink tambah" type="button" title="Histori transaksi terakhir " onClick="tambah()"> <i class="fa fa-history fa-md"></i></button>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                      
              
                    </div>
                               
                </form>
         
                
            </div>
            </div>
        </div>
        <div class="row">
            <div class='portlet light'>
            <div class='portlet-body form'>
                <form class="form-horizontal">
                    <div class='form-body'> 
                        <div class='row'>
                            <div class='col-md-12'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Barang</label>
                                    <div class='col-md-9'>
                                        <select name='transaksi_id' id="transaksi_id" class='form-control form-filter select2-ajax' data-url='<?php echo site_url('Penjualan/dd/transaksiModel') ?>'> </select>
                                        <input type="hidden" class="form-control"  id="idmasterbarang"/>
                                        <input type="hidden" class="form-control"  id="nmbarang"/>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class='row'>
                            <div class='col-md-12'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Harga</label>
                                    <div class='col-md-9'>
                                        <label class="form-control" id="hargajual"></label>
                                         <input type="hidden" class="form-control"  id="hargabeli" placeholder="Harga Beli" />
                                         <input type="hidden" class="form-control"  id="harga_pembelian" />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class='col-md-3 control-label'>Stok</label>
                                    <div class='col-md-9'>
                                        <label class="form-control" id="stokbarangjual"></label>
                                        <input type="hidden" class="form-control"  id="stokbarang" placeholder="Stok Barang"  />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class='col-md-3 control-label'>Jumlah</label>
                                    <div class='col-md-9'>
                                        <input type="number" class="form-control"  id="jmlbeli" placeholder="Jumlah penjualan" min="1" />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class='col-md-3 control-label'>Diskon</label>
                                    <div class='col-md-9'>
                                        <input type="number" class="form-control"  id="diskon" placeholder="Diskon (%)" min="1" max="100" />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                     <label class='col-md-5 control-label'></label>
                                     <div class='col-md-3'>
                                        <input type="button" class="btn red-pink btn-circle btn-outline add-row btn-sm" value="Tambah">
                                    </div>
                                </div>
                            </div>
                        </div>    
                    </div>                      
                </form>
            </div>
            </div>
        </div>
    </div>     
    <div class='col-md-9'>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="dashboard-stat dashboard-stat-v2 pink" >
                <div class="visual">
                    <i class="fa fa-comments"></i>
                </div>
                <div class="details">
                    <div class="number">
                        <span data-counter="counterup" class="pink-penjualan" ><div id="total"></div></span>
                    </div>
                    <div class="desc pink-penjualan"> Total Penjualan </div>
                </div>
            </div>
            </div>
        </div>
        <div class="row">
            <div class='col-md-12'>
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
                                            <th width="5%"><center>Jumlah</center></th>
                                            <th width="8%"><center>Diskon</center></th>
                                            <th width="15%"><center>Subtotal</center></th>
                                            <th width="2%"><center></center></th>
                                        </tr>
                                    </thead>
                                </table>
                                </div>
                                <div class="tbl-content">
                                <table  class="table table-striped table-hover table-borderless">
                                    <tbody id="tableRincianTransaksi">
                                      
                                        
                                    </tbody>
                                
                                </table>
                                </div>
                               
                            </div>
                    
                            <div class='form-actions'>
                              
                                 <div class="row">
                                     <div class='col-md-12'>
                                        <div class='form-group'>
                                            <label class='col-md-9 control-label'>Jumlah Bayar</label>
                                            <div class='col-md-3'>
                                               <input type="text" name="jmlblnj" class="form-control text-right money " >
                                              
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                 <div class="row">
                                     <div class='col-md-12'>
                                        <div class='form-group'>
                                            <label class='col-md-9 control-label'>Kembali</label>
                                            <div class='col-md-3'>
                                                <input type="text" name="kembali" id="kembali" class="form-control text-right" id="kembali">
                                               
                                            </div>
                                        </div>
                                    </div>
                                </div>



                                <div class='row'>
                                    <div class='col-md-offset-5 col-md-7'>
                                        <input type="hidden" name="uraian" value="Transaksi penjualan">
                                        <input type="hidden" name='group_pelanggan_id' id="group_pelanggan_id" value="<?=$grouppelanggan->master_group_harga_id?>">
                                         <input type="hidden" name='pelanggan_id' id="pelanggan_id" value="<?=$grouppelanggan->id_master_pelanggan?>">
                                        <input type="hidden" name="idsuplier"  id="idsuplier" value="" />
                                        <input type="hidden" name='tgl_pembelian' value="<?= date('d-m-Y') ?>">
                                        <input type="hidden" name='ttl_pembelian' id="ttl_pembelian" value="">
                                         <input type="checkbox" class="make-switch" id="price_check" name="pricing" data-on-color="danger" data-off-color="danger" value="true" data-on-text="Transfer" data-off-text="Tunai" data-size="small">
                                        <button type='submit' class='btn red-pink btn-circle btn-outline'>Simpan Data Baru</button>
                                         
                                    </div>
                                </div>
                            </div>
                                
                        <?php echo form_close() ?>
                        
                    </div>
                </div>
            </div>
        </div> 
    </div>


<div class="modal fade" id="tujuan-modal" role="basic" aria-hidden="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header pink">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title">Data histori transaksi terakhir</h4>
            </div>
            
                <div class="modal-body">

                      <table cellpadding="2px" class="table table-bordered table-hover table-striped table-responsive-sm ">
                            <thead class="">
                                <tr role="row" class="table-primary" id="tableHeader">
                                    <th width="20%" > <center>Keterangan<center></th>
                                    <th width="70%" > <center>Nama Produk<center></th>
                                    <th width="10%" > <center>Jumlah<center></th>
                                </tr>
                               
                            </thead>
                            <tbody id="tableRincianHistori" class="tbl-font">
                                <tr>
                                    <td colspan="3" align="center"> <i>Tidak ada data</i></td>
                                </tr>
                            </tbody>
                        </table>
                        
           
                   
                </div>
               
                     <div class="modal-footer">
                        <div class='col-md-12'>
                            <br>
                            <button type="button" class="btn dark red-pink btn-outline btn-circle" data-dismiss="modal">Tutup</button>
                          
                        </div>
                    </div>
            
          
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div id="modal-form"></div>

<script type="text/javascript">
    function Penjualan(){
        location.replace('<?= $this->areaUrl.'create' ?>')
    }
        $(document).ready(function() {
             // $( '#jmlblnj' ).mask('000.000.000', {reverse: true});
              // $("#jmlblnj").inputmask('000.000.000');
               $("#moneyInput, #money_input, .currency_input, .money").maskMoney({ thousands:'.', decimal:',', affixesStay: false, precision: 0});
            document.fpembelian.idsuplier.value = $("#suplier_id").val();
            var co = 1;
            var col = 1;
            var col1 = 1;
            var col2 = 1;
            var col3 = 1;
            var col4 = 1;
            var col5 = 1;
            var col6 = 1;
            var col7 = 1;
            var count = 1;
            $(".add-row").click(function() {
                   document.fpembelian.jmlblnj.value='' 
                   document.fpembelian.kembali.value='' 
                var stokbarang      = $("#stokbarang").val();
                var nm_barang       = $("#nmbarang").val();
                var id_barang       = $("#idmasterbarang").val();
                var hargabeli       = $("#hargabeli").val();
                var harga_pembelian = $("#harga_pembelian").val();
                var diskon          = $("#diskon").val();
                var jmlbeli         = $("#jmlbeli").val();
                var suplierid       = $("#suplierid").val();
                var suplier_id      = $("#suplier_id").val();
                var idmastersuplier = $("#idmasterbarang").val();
                var hargadiskon     = (hargabeli*diskon)/100;
                var hargajualdiskon = hargabeli-hargadiskon;
                var subtotal        = hargajualdiskon*jmlbeli;
                if(suplier_id === ''){
                    toastr.error('Suplier Harus Diisi');
                    return
                } else if(idmastersuplier === '') {
                    toastr.error('Silakan memilih barang');
                    return
                } else if (hargabeli === ''){
                    toastr.error('Anda belum memasukkan harga beli');
                    return
                }  else if (diskon > 100){
                    toastr.error('Diskon maksimal 100%');
                    return
                } else if (jmlbeli === ''){
                    toastr.error('Anda belum memasukkan jumlah barang');
                    return
                } else if ( parseInt(jmlbeli) > parseInt(stokbarang)) {
                    toastr.error('Stok barang tidak mencukupi');
                    return
                } else {
                    count = count+1;
                    var markup = "<tr id='row"+count+"'>"+
                                    "<td width='10%'>"+
                                        "<input type='checkbox' name='record'>"+
                                        "<input type='hidden' name='rincianId[]' value='"+ col1++ +"'></td>"+
                                        "<td width='40%'><input type='hidden' name='id_barang_"+ col2++ +"[]' class='idbarangrincianId' value='"+id_barang+"'> <input type='hidden' name='nm_barang_"+ col3++ +"[]' class='nmbarangrincianId' value='"+nm_barang+"'> " + nm_barang + "</td>"+
                                        "<td width='20%' align='right'><input type='hidden' name='harga_"+ col4++ +"[]' class='hargabelirincianId' value='"+hargabeli+"'><input type='hidden' name='harga_pembelian_"+ co++ +"[]' class='harga_pembelianrincianId' value='"+harga_pembelian+"'>" + rp(hargabeli) + "</td>"+
                                        "<td width='5%' align='right'><input type='hidden' name='jml_"+ col5++ +"[]' class='jmlbelirincianId' value='"+jmlbeli+"'>" + rp(jmlbeli) + "</td>"+
                                        "<td width='8%' align='right'><input type='hidden' name='diskon_"+ col6++ +"[]' class='diskonrincianId' value='"+diskon+"'><input type='hidden' name='hargajualdiskon_"+ col++ +"[]' class='hargajualrincianId' value='"+hargajualdiskon+"'>" + diskon+'%'+ "</td>"+
                                        "<td width='15%' align='right'><input type='hidden' name='subtotal_"+ col7++ +"[]' class='subtotalrincianId' value='"+subtotal +"'>" + rp(subtotal) + "</td>"+
                                        "<td width='2%'>"+"<button type='button' class='btn btn-danger btn-xs btn-outline btn-circle remove' name='remove' data-row='row"+count+"'>"+
                                        "<i class='fa fa-trash'></i></button>"+"</td>"+
                                      
                                  "</tr>";
                    $("#tableRincianTransaksi").append(markup);

                    var arrRincianId = [];
                    var i            = 0;
                    $('.subtotalrincianId').each(function () {
                       arrRincianId[i++] = $(this).val();
                    });

                }
                
                document.fpembelian.ttl_pembelian.value=sum(arrRincianId);
                $('#total').html(rp(sum(arrRincianId)));

                 document.getElementById("jmlbeli").value = "";
                document.getElementById("hargabeli").value = "";
                document.getElementById("diskon").value = "";
                 document.getElementById("stokbarang").value = "";
                 document.getElementById("idmasterbarang").value = "";
                 document.getElementById("nmbarang").value = "";
                 document.getElementById("transaksi_id").value = "";
                 $("#stokbarangjual").empty();
                 $("#hargajual").empty();
                 $("#transaksi_id").empty();


            });


            $(document).on('click','.remove',function(){
            var delete_row = $(this).data("row");
            $('#' + delete_row).remove();

                var arrRincianId = [];
                    var i            = 0;
                    $('.subtotalrincianId').each(function () {
                       arrRincianId[i++] = $(this).val();
                    });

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

        $('input[name=jmlblnj]').change(function(event) {
              var ttlpembelian = $('#ttl_pembelian').val();        
              var str = $(this).val();
              var bayar        = str.replace(/[^\w\s]|_/g, "");
              var kembali      = bayar-ttlpembelian
            if(kembali>=0){
                $('input[name=kembali]').val(rp(kembali));
            }else{
                $('input[name=kembali]').val('Kurang bayar');
            }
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
            url: "<?php echo site_url('Penjualan/getbarangbyID') ?>",
            data: {groupId : $('#group_pelanggan_id').val(), transaksiId : $(this).val(), [csrfName]:csrfHash },
            dataType: "json",
            success: function (res) {
                if(res.success == true){

                $('#id_master_barang').html(res.barang.id_master_barang)
                $('#idmasterbarang').val(res.barang.id_master_barang)
                $('#nm_barang').html(res.barang.nm_barang)
                $('#nmbarang').val(res.barang.nm_barang)

                $('#stokbarang').val(res.barang.stokbarang)
                $('#hargabeli').val(res.barang.harga)
                $('#harga_pembelian').val(res.barang.harga_pembelian)
                $('#hargajual').html(rp(res.barang.harga))
                $('#stokbarangjual').html(res.barang.stokbarang)
                document.getElementById("jmlbeli").value = "";
                //document.fpengembalian.uraian.value = res.belanja.id_transaksi
             
                // $('#status').html(res.belanja.status_belanja)
                }else{

                $("#stokbarangjual").empty();
                 $("#hargajual").empty();
                 $("#transaksi_id").empty();
                 toastr.error('barang belum masuk group penjualan');
                    return

                }
            }

        });
    });

        $('select[name=suplier_id]').change(function (e) { 
        e.preventDefault();
        $.ajax({
            type: "POST",
            url: "<?php echo site_url('Penjualan/getpelangganbyID') ?>",
            data: {pelangganId : $(this).val(), [csrfName]:csrfHash },
            dataType: "json",
            success: function (res) {
                // $('#id_master_suplier').html(res.barang.id_master_suplier)
              

                document.fpengembalian.suplierid.value = res.pelanggan.id_master_suplier
                document.fpembelian.idsuplier.value = res.pelanggan.id_master_suplier
                document.fpembelian.group_pelanggan_id.value = res.pelanggan.master_group_harga_id
                 document.fpembelian.pelanggan_id.value = res.pelanggan.id_master_pelanggan
                
                // document.getElementById("#stokbarang").value = "";
                $('#transaksi_id').empty();
                 document.getElementById("hargabeli").value = "";
                 document.getElementById("stokbarang").value = "";
                 document.getElementById("jmlbeli").value = "";
                $('#jmlbeli').empty();
                $('#hargajual').empty();
                $('#stokbarangjual').empty();

                $('#tableRincianHistori').html('');

            $.each(res.lasttransaksi, function(index, val) {
               
                
                var t = "<tr>"+
                            "<td align='left'>"+val.jenis+"</td>"+
                            "<td align='left'>"+val.nm_barang+"</td>"+
                            "<td align='center'>"+val.jumlah+"</td>"+
                           
                        "</tr>";
                $('#tableRincianHistori').append(t)
                
                 
            });

                 
             
                // $('#status').html(res.belanja.status_belanja)
            }
        });
    });


$(window).on("load resize ", function() {
  var scrollWidth = $('.tbl-content').width() - $('.tbl-content table').width();
  $('.tbl-header').css({'padding-right':scrollWidth});
}).resize();


$('.date').datepicker({
    format: 'dd-mm-yyyy',
    todayHighlight: true,
    orientation: "bottom auto",
    autoclose: true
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


     function tambah(tipe, referenceId, ) 
    {
       
        $('#tujuan-modal').modal('show');
    }
   


    </script>
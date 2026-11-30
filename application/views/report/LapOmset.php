<style type="text/css" media="screen">
   @media 
only screen and (max-width: 760px),
(min-device-width: 768px) and (max-device-width: 1024px)  {

    /* Force table to not be like tables anymore */
    .content .portlet .portlet-body .tabel-mobile table { 
        display: block; 
    }

     .content .portlet .portlet-body .tabel-mobile thead{ 
        display: block; 
    }

      .content .portlet .portlet-body .tabel-mobile tbody{ 
        display: block; 
    }

      .content .portlet .portlet-body .tabel-mobile th{ 
        display: block; 
    }

      .content .portlet .portlet-body .tabel-mobile td{ 
        display: block; 
    }

      .content .portlet .portlet-body .tabel-mobile tr{ 
        display: block; 
    }
    
    /* Hide table headers (but not display: none;, for accessibility) */
   .content .portlet .portlet-body .tabel-mobile  thead tr { 
        position: absolute;
        top: -9999px;
        left: -9999px;
    }
    
  .content .portlet .portlet-body .tabel-mobile  tr { border: 1px solid #ccc; }
    
    .content .portlet .portlet-body .tabel-mobile  td { 
        /* Behave  like a "row" */
        border: none;
        border-bottom: 1px solid #eee; 
        position: relative;
        padding-left: 50%; 
        text-align: center; 
        font-size: 10px;
    }
    
    .content .portlet .portlet-body .tabel-mobile td:before { 
        /* Now like a table header */
        position: absolute;
        /* Top/left values mimic padding */
        top: 6px;
        left: 6px;
        width: 45%; 
        padding-right: 10px; 
        white-space: nowrap;
    }
    
    /*
    Label the data
    */
.content .portlet .portlet-body .tabel-mobile td:nth-of-type(1):before { content: "Tanggal"; text-align: center ;}
 .content .portlet .portlet-body .tabel-mobile  td:nth-of-type(2):before { content: "Uraian";text-align: center; }
  .content .portlet .portlet-body .tabel-mobile  td:nth-of-type(3):before { content: "Akun"; text-align: center; }
   .content .portlet .portlet-body .tabel-mobile  td:nth-of-type(4):before { content: "Penerimaan";text-align: center;  }
   .content .portlet .portlet-body .tabel-mobile  td:nth-of-type(5):before { content: "Pengeluaran";text-align: center;  }
}

   
}

    .tebal {
       font-family: Tahoma, Geneva, sans-serif;
font-size: 24px;
letter-spacing: 2px;
word-spacing: 2px;
color: #000000;
font-weight: 700;
text-decoration: none;
font-style: normal;
font-variant: normal;
text-transform: none;
    }

    .print-area {padding:1em;margin:0 0 1em}

    
    
 
 
</style>

<section class='content'>
 
        <div class='col-md-12'>
            <div class='portlet light portlet-fit portlet-datatable bordered'>
                <div class='portlet-title'>
                    
                    <div class="caption font-dark" style="display: inline-block; ">
                        <form class="form-horizontal" id="form-mutasi" name="fmutasi">
                           <div class="input-group input-large" style="float: left; margin: 3px;">
                                 <select name='tahun' id='tahun' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/TahunModel') ?>' required>
                                <?php $selected = ($tahun=='') ? '' : 'selected'; ?>
                                    <option value="<?= $tahun ?>" selected="<?= $selected?>"><?= $tahun ?></option>
                                </select>
                            </div>
                            <div class="input-group input-large" style="float: left; margin: 2px;">
                              <select class="form-control " name="bulan">
                                    <?php foreach ($bulan as $key=>$value) {
                                        $selected = ($key==$bulanpilih) ? 'selected' : '';
                                     ?>
                                        <option value="<?= $key ?>" <?= $selected?> ><?= $value ?></option>
                                    <?php } ?>
                                </select>
                            </div>

                        <div style="float: left; margin: 5px;">
                             <button class="btn red-pink btn-outline btn-circle"><i class="icon-magnifier"></i></button>
                        </div>  

                    </form>                     
                    </div>
                    <div class="actions">

                          <a class="no-print btn btn-xs btn-outline btn-circle red-pink" href="javascript:printDiv('print-area-1');"><i class="fa fa-print"></i></a>

                            <span class="badge badge-danger"><b id="totalrealtime">Laba rugi</b></span>
                      
                    </div>
                </div>
                <div class='portlet-body'>
              
                  
                      
                        <table cellpadding="2px" class="table table-bordered table-hover table-striped table-responsive-sm " >
                            <thead class="">
                                <tr role="row" class="table-primary" id="tableHeader">
                                    <th width="100%" colspan="3"> <center>QUEEN ESTETIKA<center></th>
                                </tr>
                                <tr role="row" class="table-primary" id="tableHeader">
                                    <th width="100%" colspan="3"> <center>LAPORAN OMSET BULANAN<center></th>
                                </tr>
                            </thead>
                            <tbody id="tableRincianMutasi" class="tbl-font">
                                <tr>
                                    <td colspan="3" align="center"> <i>Tidak ada data</i></td>
                                </tr>
                            </tbody>
                        </table>
               

                    <div id="print-area-1"  class="print-area" style="display: none;">
                      
                        <table cellpadding="2px" class="table table-bordered table-hover table-striped table-responsive-sm " width="600px" style="margin-left:auto;margin-right:auto">
                            <thead class="">
                                <tr role="row" class="table-primary" id="tableHeader">
                                    <th width="90%" colspan="3"> <center>QUEEN ESTETIKA<center></th>
                                </tr>
                                <tr role="row" class="table-primary" id="tableHeader">
                                    <th width="90%" colspan="3"> <center>LAPORAN OMSET BULANAN<center></th>
                                </tr>
                            </thead>
                            <tbody id="tableRincianMutasiPrint" class="tbl-font">
                                <tr>
                                    <td colspan="3" align="center"> <i>Tidak ada data</i></td>
                                </tr>
                            </tbody>
                        </table>
                    
                    </div>

                </div>
            </div>
        </div>

  
</section>


<textarea id="printing-css" style="display:none;">
      body {
        width: 100%;
        height: 100%;
        margin: 0;
        padding: 0;
        background-color: #FAFAFA;
        font: 12pt "Tahoma";
    }
    * {
        box-sizing: border-box;
        -moz-box-sizing: border-box;
    }
    .page {
        width: 210mm;
        min-height: 297mm;
        padding: 20mm;
        margin: 10mm auto;
        border: 1px #D3D3D3 solid;
        border-radius: 5px;
        background: white;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
    }
    .subpage {
        padding: 1cm;
        border: 5px red solid;
        height: 257mm;
        outline: 2cm #FFEAEA solid;
    }
    
    @page {
        size: A4;
        margin: 0;
    }
    @media print {
        html, body {
            width: 210mm;
            height: 297mm;        
        }
        .page {
            margin: 0;
            border: initial;
            border-radius: initial;
            width: initial;
            min-height: initial;
            box-shadow: initial;
            background: initial;
            page-break-after: always;
        }
    }
.no-print{display:none}</textarea>
<iframe id="printing-frame" name="print_frame" src="about:blank" style="display:none;"></iframe>

<script type="text/javascript">  

function printDiv(elementId) {
    var a = document.getElementById('printing-css').value;
    var b = document.getElementById(elementId).innerHTML;
    window.frames["print_frame"].document.title = document.title;
    window.frames["print_frame"].document.body.innerHTML = '<style>' + a + '</style>' + b;
    window.frames["print_frame"].window.focus();
    window.frames["print_frame"].window.print();
}  
    $('#form-mutasi').submit(function(event) 
    {
        event.preventDefault()

        $.ajax({
            url: '<?= $this->areaUrl.'cekOmset' ?>',
            type: 'GET',
            data : $(this).serialize(),
            beforeSend: function (e) {
                App.blockUI({
                    target: '#tableRincianMutasi',
                    animate: true
                });
            }
        })
        .done(function(res) {
            console.log("success");
            $('#tableRincianMutasi').html('');
            $('#tableRincianMutasiPrint').html('');
            // if(res.total==null){
            //     $('#total').html('0');
            //     $('#totalrealtime').html(idr(res.totalrealtime));    
            // }else{
            //     if(res.total < 0){
            //         $('#total').html('-'+idr(Math.abs(res.total)));
            //     }else{
            //         $('#total').html(idr(res.total));
            //     }
            //     if(res.totalrealtime<0){
            //         $('#totalrealtime').html('-'+idr(Math.abs(res.totalrealtime)));
            //     }else{
            //         $('#totalrealtime').html(idr(res.totalrealtime));    
            //     }
                    
            // }
            
            var from    = $('#from').val();
            var to      = $('#to').val();
            var totalPendapatan = [];
            var a = 0;
            var totalBeban = [];
            var b=0;

            var t = "<tr>"+
                            "<td align='center' colspan='3' height='80px'>PERIODE "+res.bulan+" "+res.tahun+" </td>"+
                          
                   
                        "</tr>";
                $('#tableRincianMutasi').append(t)
                $('#tableRincianMutasiPrint').append(t)


            var t = "<tr class='danger tebal'>"+
                            "<td align='left' colspan='2'>Saldo Awal</td>"+
                            "<td align='right'> Rp. "+idr(res.datasaldoawal)+"</td>"+
                   
                        "</tr>";
                $('#tableRincianMutasi').append(t)
                $('#tableRincianMutasiPrint').append(t)

            $.each(res.dataPendapatan, function(index, val) {
               
                
                var t = "<tr>"+
                            "<td align='left'>"+val.jenis+"</td>"+
                            "<td></td>"+
                            "<td align='right'> Rp. "+idr(val.pendapatan)+"</td>"+
                   
                        "</tr>";
                $('#tableRincianMutasi').append(t)
                $('#tableRincianMutasiPrint').append(t)
                totalPendapatan[a++] = val.pendapatan; 
                 
            });

             var t = "<tr class='danger tebal'>"+
                            "<td align='center' colspan='2'>Total Pendapatan</td>"+
                            "<td align='right'> Rp. "+idr(sum(totalPendapatan))+"</td>"+
                   
                        "</tr>";
                $('#tableRincianMutasi').append(t)
                $('#tableRincianMutasiPrint').append(t)

           

            $.each(res.dataBeban, function(index, val) {
                var t = "<tr>"+
                            "<td align='center'>"+val.keterangan+"</td>"+
                            "<td align='right'> Rp. "+idr(val.jumlah)+"</td>"+
                            "<td align='center'> </td>"+
                   
                        "</tr>";
                $('#tableRincianMutasi').append(t)
                $('#tableRincianMutasiPrint').append(t)
            totalBeban[b++]= val.jumlah;
                 
            });

                var t = "<tr class='tebal danger'>"+
                            "<td align='center' colspan='2'>Total Beban Usaha</td>"+
                            "<td align='right'> (Rp. "+idr(sum(totalBeban))+")</td>"+
                   
                        "</tr>";
                $('#tableRincianMutasi').append(t)
                $('#tableRincianMutasiPrint').append(t)
                var laba_usaha = (res.datasaldoawal+sum(totalPendapatan))-sum(totalBeban);
                var ket;
                if(laba_usaha>0){
                    ket='Untung';
                }else{
                    ket='Rugi';
                }
                var t = "<tr class='danger tebal'>"+
                            "<td align='center' colspan='2'>Laba Usaha</td>"+
                            "<td align='right'> "+ket+" Rp. "+idr(laba_usaha)+"</td>"+
                   
                        "</tr>";
                $('#tableRincianMutasi').append(t)
                $('#tableRincianMutasiPrint').append(t)

                $('#totalrealtime').html(ket+' Rp. '+idr(laba_usaha));   

          
        })
        .fail(function() {
            console.log("error");
            $('.help-block').html('terjadi kesalahan')
        })
        .always(function() {
            console.log("complete");
            App.unblockUI('#tableRincianMutasi');

        });
    })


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
    /* Fungsi formatRupiah */
function idr(angka){
        nilai = angka;
      var number_string = nilai.toString(),

                        split   = number_string.split(','),
                        sisa    = split[0].length % 3,
                        rupiah  = split[0].substr(0, sisa),
                        ribuan  = split[0].substr(sisa).match(/\d{1,3}/gi);

        
                            console.log(ribuan);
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

    
</script>


<style>

body {
  background: rgb(204,204,204); 
}
page[size="A4"] {
  background: white;
  width: 21cm;
  height: 29.7cm;
  display: block;
  margin: 0 auto;
  margin-bottom: 0.5cm;
  box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
}
@media print {
  body, page[size="A4"] {
    margin: 0;
    box-shadow: 0;
  }
}



@media print {
  body * {
    visibility: hidden;
  }

  .page-head{
    display: none;
  }
  #section-to-print, #section-to-print * {
    visibility: visible;
  }
  #section-to-print {
   margin: 0;
   padding: 0;
    box-shadow: 0;
    position: center;
   
  }
}


#tabel
{
font-size:12px;
border-collapse:collapse;
}
#tabel  td
{
padding-left:1px;
border: 1px solid black;
}
</style>


  <div id='section-to-print'>

<center>
<table style='width:550px; font-size:8pt; font-family:calibri; border-collapse: collapse;' border = '0'>

  <!-- <img style="max-width: 50px; max-height: 50px" src="<?php echo base_url('uploads/setting_toko_logo/'.$toko->logo_img) ?>"  title="Klik untuk perbesar gambar" alt="image">  -->
   
  <td width='70%' align='left' style='padding-right:80px; vertical-align:top'>
    <span style='font-size:12pt'><b><?php echo $toko->nama_toko?></b></span>
    </br>
    <?php echo $toko->alamat_toko?>
    </br>
    Telp : <?php echo $toko->telepon_toko?>
  </td>
  <td style='vertical-align:top' width='30%' align='left'>
    <b><span style='font-size:12pt'>FAKTUR PENJUALAN</span></b></br>
    No Trans. : <?= $transaksi->no_transaksi?></br>
    Tanggal : <?= convertDate(substr($transaksi->tgl_transaksi,0,10))?></br>
  </td>
</table>

<table style='width:550px; font-size:8pt; font-family:calibri; border-collapse: collapse;' border = '0'>
  <td width='70%' align='left' style='padding-right:80px; vertical-align:top'>
    Nama Pelanggan : <?php echo $pelanggan->nama?></br>
    Alamat : <?php echo $pelanggan->alamat?>
  </td>
  <td style='vertical-align:top' width='30%' align='left'>
    No Telp : <?php echo $pelanggan->telepon?>
  </td>
</table>

<table cellspacing='0' style='width:550px; font-size:8pt; font-family:calibri;  border-collapse: collapse;' border='1'> 
  <tr align='center'>
    <td width='10%'>Kode Barang</td>
    <td width='20%'>Nama Barang</td>
    <td width='13%'>Harga</td>
    <td width='4%'>Qty</td>
    <td width='7%'>Discount</td>
    <td width='13%'>Total Harga</td>
  </tr>
  <?php 
    $subtotalarray=[];

   foreach ($transaksi_detail as $k) { 
      $subtotalarray[]=$k->subtotal;

    ?>
    <tr>
    <td><?= $k->master_barang_id?></td>
    <td><?= $k->nm_barang?></td>
    <td  style='text-align:right'> Rp. <?= idr($k->harga)?></td>
    <td  style='text-align:center'><?= $k->jml?></td>
    <td  style='text-align:right'>Rp. 0,00</td>
    <td style='text-align:right'>Rp. <?= idr($k->subtotal)?></td>
  </tr>
    
  <?php } ?>
 
 
  <tr>
    <td colspan = '5'><div style='text-align:right'>Total Yang Harus Di Bayar Adalah : </div></td>
    <td style='text-align:right'>Rp. <?= idr(array_sum($subtotalarray)); ?></td>
  </tr>
  <tr>
    <td colspan = '6'><div style='text-align:right'>Terbilang : <?= terbilang(array_sum($subtotalarray))?> Rupiah</div></td>
  </tr>
  <tr>
    <td colspan = '5'><div style='text-align:right'>Cash : </div></td>
    <td style='text-align:r

    \ight'>Rp. <?= idr($transaksi->bayar) ?></td>
  </tr>
  <tr>
    <td colspan = '5'><div style='text-align:right'>Kembalian : </div></td><td style='text-align:right'>Rp. <?= idr($transaksi->kembali) ?></td>
  </tr>

</table>
 
<table style=' font-size:7pt;' >
  <tr>
    <td  align='center' width="25%">Diterima Oleh,</br></br><u>(............) </u> </td>
    <td width="25%" ></td>
    <td align='center' width="25%">TTD,</br></br><u>(...........)</u> </td>
  </tr>
</table>
</center>

</div>




<div class="modal fade" id="tujuan-modal" role="basic" aria-hidden="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header pink">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
              
            </div>
            
                <div class="modal-body">       
                    <button class="btn red-pink btn-block btn-outline " onclick="cetakNota()"> <i class="fa fa-print"></i>CETAK NOTA</button>

                    <button class="btn green-jungle btn-block btn-outline sbold uppercase" onclick="kirimWa()"><i class="fa fa-phone-square"></i> KIRIM WHATSAPP</button>


                    <?php 
                    $tr = "";
                      $hrg_jual = [];
                      $pot_harga = [];
                      $subttljual = [];
                      foreach($transaksiwa as $t) {
                        $hrg_jual[] = $t->subtotaljualawal;
                        $pot_harga[] = $t->subtotalpotonganharga;
                        $subttljual[] = $t->subtotaljual;

                         $tr .= $t->nm_barang."%0A++++++++++++".$t->jumlah."x"."+++++++".idr($t->harga_jual)."+++++++".idr($t->subtotaljualawal)."%0A";
                        };

                      $pesan = "https://api.whatsapp.com/send/?phone=".$pelanggan->telepon."&text=Nota Online%0A++++++++++++++++".ucwords($toko->nama_toko)."%0A"."++".ucwords($toko->alamat_toko)."%0A ++++++++++++Telp+:+".$toko->telepon_toko." %0A--------------------------------------------%0A".$transaksi->no_transaksi."+++".convertDate(substr($transaksi->tgl_transaksi,0,10))."%0AItem+++++Jml++++++++Harga+++++++++Sub Total%0A".$tr."%0A--------------------------------------------%0A++++++++++++++++++Harga Jual+:+Rp.+".idr(array_sum($hrg_jual))."%0A++++++++++++++++++++++++Diskon+:+Rp.+".idr(array_sum($pot_harga))."%0A+++++++++++++++++++++++++++Total+:+Rp.+".idr(array_sum($subttljual))."%0A++++++++++++++++++++++++++Bayar+:+Rp.+".idr($transaksi->bayar)."%0A++++++++++++++++++++++Kembali+:+Rp.+".idr($transaksi->kembali)."%0A%0ATerimakasih Telah Berkunjung Di+".$toko->nama_toko."%0ASolusi+Cantik+dan+Sehat+Untuk+Kulit+Anda.&type=phone_number&app_absent=0";
                    ?>
                </div>
               
                     <div class="modal-footer">
                        <div class='col-md-12'>
                            <br>
                            <button type="button" class="btn dark red-pink btn-outline btn-circle " onclick="closePrintView()" data-dismiss="modal">Tutup</button>
                          
                        </div>
                    </div>
            
          
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div id="modal-form"></div>

<script>
$(document).ready(function(){

    $('#tujuan-modal').modal('show');

      // 
      // window.location.href = 'your page';

});

function cetakNota(){
    window.print();
    setTimeout("closePrintView()", 3000);
    window.close();
}

function kirimWa(){
 window.open('<?= $pesan?>');
 setTimeout("closePrintView()", 1000);
}


  function closePrintView() {
        document.location.href = '<?= $this->areaUrl.'read/'.$id_transaksi ?>';
    }
  
</script>
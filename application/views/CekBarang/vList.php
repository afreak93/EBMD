<div class="faq-page faq-content-1">
    <div class="search-bar bordered">
        
        <div class="input-group">
            <input type="text" name="cari" id="cari" class="form-control" autofocus placeholder="Masukkan kode barang"> 
        </div>
    
    </div>
    <div class="faq-content-container">
      <div id="show-detail-barang">
      </div>
    </div>
</div>


<script type="text/javascript">
     function load_btn_verifikasi(id) 
    {
        $('#show-detail-barang').load('<?= $this->areaUrl."getPage" ?>',{Id:id,[csrfName]:csrfHash } , function(){});
    }
    
    $('input[name=cari]').change(function (e) { 
        e.preventDefault();
        var id_barang = $(this).val();
        
        if ( this.value.length > 10 )
        {

            load_btn_verifikasi(id_barang)
            document.getElementById("cari").value = "";
        }      
    });


</script>
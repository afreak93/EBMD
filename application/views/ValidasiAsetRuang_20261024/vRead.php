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

    load_data_detail_ruang();
    function load_data_detail_ruang(){
        $('#show-detail-barang').load('<?= $this->areaUrl."getDataDetailCek" ?>',{Id:<?= $row->id_validasi_aset_ruang ?>,[csrfName]:csrfHash } , function(){});   
    }
    function load_btn_verifikasi(id) 
    {
        $('#show-detail-barang').load('<?= $this->areaUrl."getPage" ?>',{Id:id,[csrfName]:csrfHash } , function(){});
    }
    
    document.querySelector('#cari').addEventListener("keyup", function(e)
        { 
   // $('input[name=cari]').change(function (e) { 
    e.preventDefault();
    var kode = $(this).val();

    if (kode.length > 25) {
        $.ajax({
            type: 'POST',
            url: '<?= $this->areaUrl."updateAdaByBarcode" ?>',
            data: {
                kode: kode,
                id_validasi: <?= $row->id_validasi_aset_ruang ?>,
                [csrfName]: csrfHash
            },
            dataType: 'json',
            success: function(response) {
                if(response.success){
                    load_data_detail_ruang();
                    document.getElementById('cari').value='';
                } else {
                    alert(response.message || 'Gagal memperbarui data.');
                    document.getElementById('cari').value='';
                }
            },
            error: function(xhr, status, error) {
                alert('Terjadi kesalahan: ' + error);
            }
        });
    }
});



</script>
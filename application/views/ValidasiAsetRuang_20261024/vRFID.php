<style>
.upload-box {
    background-color: #f5f5f5;
    border: 1px solid #ddd;
    padding: 15px;
    border-radius: 4px;
    margin-top: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.input-group .form-control {
    border-right: 0;
}

.input-group-btn .btn {
    border-left: 0;
}

@media (max-width: 765px) {
    .input-group {
        display: block;
        width: 100%;
    }
    .input-group .form-control,
    .input-group-btn {
        display: block;
        width: 100%;
    }
    .input-group-btn .btn {
        margin-top: 10px;
    }
}
</style>


<div class="faq-page faq-content-1">
    <form method="POST" action="<?= site_url('validasiAsetRuang/excel') ?>" enctype="multipart/form-data" id="form-tambah-tujuan">
   <div class="form-group upload-box">
    <div class="row">
        <div class="col-xs-12 col-sm-9">
            <input type="file" class="form-control" name="file" id="file" accept=".xls, .xlsx" required>
            <input type="hidden" name="id_validasi" value="<?= $row->id_validasi_aset_ruang ?>">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
        </div>
        <div class="col-xs-12 col-sm-3">
            <button type="submit" class="btn btn-primary btn-block mt-xs-10">
                <i class="glyphicon glyphicon-upload"></i> Upload
            </button>
        </div>
    </div>
</div>

    </form>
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
    
    $('#form-tambah-tujuan').submit(function(e) {
        e.preventDefault();
        main.submitAjax($(this));
    });



</script>
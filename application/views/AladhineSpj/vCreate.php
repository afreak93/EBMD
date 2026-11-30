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
                                    <label class='col-md-2 control-label'>Lokasi</label>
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
                      

                        <div class='row'>
                        
                            <div class='col-md-12'>
                                <div class='form-group'>
                                    <label class='col-md-2 control-label'>Aladhine Surat Tugas</label>
                                    <div class='col-md-9'>
                                        <select name='aladhine_surat_tugas_id' class='form-control select2-ajax' data-url='<?php echo site_url('aladhineSpj/ddSuratTugas/'.$this->jwt->wilayah_id) ?>'> </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            
                            <div class='col-md-12'>
                                <div class='form-group'>
                                    <label class='col-md-2 control-label'>Uraian Spj</label>
                                    <div class='col-md-9'>
                                        <textarea class="form-control" rows="3" name="uraian_spj" id="uraian_spj" placeholder="Uraian Spj"></textarea>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                         <div class="row">
                            
                            <div class='col-md-12'>
                                <div class='form-group'>
                                    <label class='col-md-2 control-label'>Kata Kunci</label>
                                    <div class='col-md-9'>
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
                        
                            <div class='col-md-12'>
                                <div class='form-group'>
                                    <label class='col-md-2 control-label'>Tgl Spj</label>
                                    <div class='col-md-5'>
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
                        </div>


                        <div id="tabel-perdin"></div>

                        </fieldset>


                   <div id="laporan-perdin"></div>
                      

                    

                  
              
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

<script type="text/javascript">

    function isEmpty(value) {
        return value && Object.keys(value).length === 0;
    }


     function laporan_perdin(referenceId) 
    {
        $('#laporan-perdin').load('<?= $this->areaUrl."LaporanPerdin" ?>',{stId:referenceId,[csrfName]:csrfHash } , function(){});
    }

    function tabel_perdin(referenceId) 
    {
        $('#tabel-perdin').load('<?= $this->areaUrl."TabelPerdin" ?>',{stId:referenceId,[csrfName]:csrfHash } , function(){});
    }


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

    $('select[name=aladhine_surat_tugas_id]').change(function (e) { 

        e.preventDefault();
        $.ajax({
            type: "POST",
            url: "<?php echo site_url('aladhineSpj/getSuratTugasJadwal/') ?>",
            data: {transaksiId : $('select[name=aladhine_surat_tugas_id]').val(), [csrfName]:csrfHash },
            dataType: "json",
             beforeSend: function (e) {
                App.blockUI({
                    target: '#tabel-perdin',
                    animate: true
                });
            },
            success: function (res) {
                const jenis_st = ['1','2','3','4'];
                const jenis_stl = ['5','6'];
                
                if((isEmpty(res.rincian) == false) && jenis_st.includes(res.st.jenis_surat_tugas)==true){ 
                    laporan_perdin($('select[name=aladhine_surat_tugas_id]').val());
                    tabel_perdin($('select[name=aladhine_surat_tugas_id]').val());
                   
                }else if((isEmpty(res.rincian) == false) && jenis_stl.includes(res.st.jenis_surat_tugas)==true){
                    laporan_perdin($('select[name=aladhine_surat_tugas_id]').val());
                    tabel_perdin($('select[name=aladhine_surat_tugas_id]').val());
                }
                else{
                    window.location.reload();
                }
                

            }

        });


        
    });

         function formatRupiah(angka){
            angka=(angka==null) ? 0 : angka;
        nilai = angka;
      var number_string = nilai
      .toString(),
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



      function hapus(tipe, referenceId) {
       
         var pesan = 'Hapus Transaksi SPJ ?';
        
        swal({
                html : pesan,
                type: "question",
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                cancelButtonText: 'Batal',
                confirmButtonText: 'Ya'
            }).then(function(){
                
                $.post('<?= $this->areaUrl.'destroySpjJadwalPelaksana' ?>', { tipe: tipe, referenceId: referenceId,[csrfName]:csrfHash}, function(data, textStatus, xhr) {
                    if (data.success) {
                        swal({
                              type:"success",
                              title: data.message,
                            showConfirmButton: false ,
                              timer: 1000
                            })
                    }else{
                        swal("Opps!", data.message, "warning")
                    }
                    $('select[name=aladhine_surat_tugas_id]').trigger('change');
                });
            });
    }

   
  
    

</script>
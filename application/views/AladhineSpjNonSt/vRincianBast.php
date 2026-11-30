
<div class='row'>
    <div class='col-md-12'>
        <div class='portlet light bordered'>
            <div class='portlet-title'>
                <div class="caption">
                    <span class="caption-subject font-dark sbold">Daftar Rincian Barang</span>
                </div>
                <div class="actions">
                 <?php 
                    $CI =& get_instance();
                    if ($CI->create && $spj->status_terima == 1) {
                    ?>
                    <button class="btn green-dark btn-sm btn-circle btn-outline" id="btn-add-tujuan" onClick="tambah('oneway', '<?= $spj->id_aladhine_spj ?>')" title="Tambah biaya lain" ><i class="fa fa-lg fa-plus"></i>Tambah rincian barang</button>
                    <?php } ?>
                </div>
            </div>
            <div class='portlet-body'>
            
                <div class='table-container'>
                    <div class="table-actions-wrapper">
                        <select class="table-group-action-input form-control input-inline input-small input-sm">
                            <option value="">Pilih</option>
                            <?php echo btnDestroyTable() ?>
                        </select>
                        <button class="btn btn-sm blue btn-icon-only btn-circle btn-outline table-group-action-submit">
                            <i class="fa fa-check fa-lg"> </i> </button>
                            <span> </span>
                    </div>
                    <table class="table table-bordered table-hover" id="tableAladhineSpjJadwalOneWay">
                        <thead>
                            <tr role="row" class="heading" id="tableHeader">
                             
                        
                            
                                <th width="53%">Nama Barang</th>
                                <th width="5%">Jumlah</th>
                                <th width="10%">Satuan</th>
                                <th width="15%">Harga</th>
                                <th width="15%">Subtotal</th>
                                <th width="2%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody> 
                            <?php if(!empty($rincianBast)) { ?>
                            <?php $nextkdrek= ''; foreach ($rincianBast as $k) { ?>
                                <?php if ($nextkdrek != $k->aladhine_spj_non_st_rincian_id) {?>
                                <tr>
                                    <td colspan="6"><?= $k->kd_rekening?> <?= $k->uraian?></td>
                                
                                </tr>
                                <?php }  $nextkdrek = $k->aladhine_spj_non_st_rincian_id ?>
                                <tr>
                                    <td ><?= $k->nama_barang?></td>
                                    <td class="text-center"><?=$k->jumlah?></td>
                                    <td class="text-center"><?=$k->satuan?></td>
                                    <td class="text-right"><?=idr($k->harga)?></td>
                                    <td class="text-right"><?=idr($k->subtotal)?></td>
                                    <td class="text-center"> <button class="btn red btn-outline btn-circle btn-xs " title="Hapus rincian bast" onclick="hapus('bast', '<?= $k->id_aladhine_spj_non_st_rincian_bast ?>')"><i class="fa fa-lg fa-trash"></i></button></td>
                                </tr>

                            <?php } ?>
                            <?php }else{ ?>
                                <tr>
                                    <td colspan="6" class="text-center">Data tidak ada</td>
                                </tr>
                            <?php }?>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="modal-form"> </div>

<script type="text/javascript">
     function tambah(tipe, referenceId ) 
    {
      
        $('#modal-form').load('<?= $this->areaUrl."formPotongan" ?>',{ tipe: tipe, referenceId:referenceId,[csrfName]:csrfHash } , function(){});
    }

       function hapus(tipe, referenceId) {
        var pesan = 'Hapus rincian belanja ?';
        if (tipe == 'tujuan') 
        {
            pesan = 'Hapus Tujuan Transfer ?';
        }
        swal({
                html : pesan,
                type: "question",
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                cancelButtonText: 'Batal',
                confirmButtonText: 'Ya'
            }).then(function(){
                
                $.post('<?= $this->areaUrl.'destroyRincianBast' ?>', { tipe: tipe, referenceId: referenceId, [csrfName]:csrfHash }, function(data, textStatus, xhr) {
                    if (data.success) {
                        swal("Berhasil", data.message, "success")
                    }else{
                        swal("Opps!", data.message, "warning")
                    }
                    load_rincian_bast()
                });
            });
    }



</script>
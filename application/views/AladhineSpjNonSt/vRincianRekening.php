<div class='row'>
    <div class='col-md-12'>
        <div class='portlet light bordered'>
            <div class='portlet-title'>
                <div class="caption">
                    <span class="caption-subject font-dark sbold">Data Rekening Belanja</span>
                </div>
                <div class="actions">
               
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
                    <table class="table table-bordered table-hover" >
                        <thead>
                            <tr role="row" class="heading" id="tableHeader">
                                <th width="2%" > 
                                    <label class="mt-checkbox mt-checkbox-outline">
                                        <input type="checkbox" class="group-checkable">
                                        <span></span>
                                    </label>    
                                </th>
                        
                                <th width="10%">Kode Rekening</th>
                                <th width="50%">Uraian Rincian</th>
                                <th width="10%">Total Belanja</th>
                                <th width="10%">Pajak</th>
                                <th width="10%">ID Billing</th>
                                <th width="10%">Jumlah Pajak</th>
                                <th width="10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rincian as $r) { ?>
                                <tr>
                                        <td></td>
                                        <td><?= $r->kd_rekening?></td>
                                        <td><?= $r->uraian?></td>
                                        <td align="right"><?= idr($r->jumlah)?></td>  
                                        <td colspan="3" class="text-center">  <button class="btn blue btn-outline btn-circle btn-xs " onclick="tambah('potongan', '<?= $r->id_aladhine_spj_non_st_rincian ?>')" title="Tambah Potongan"><i class="fa fa-lg fa-plus"></i> Tambah potongan dan pajak</button></td> 
                                        <td></td> 
                                </tr>
                                <?php if(!empty($pot)) { foreach ($pot as $p) { ?>
                                <?php if($r->id_aladhine_spj_non_st_rincian == $p->id_aladhine_spj_non_st_rincian) { ?>

                                <tr>
                                        <td colspan="4"></td>
                                     
                                        <td><?= $p->nama_rekening_pajak ?></td>
                                        <td><?= $p->idbillingPajak ?></td>
                                        <td class="text-right"><?= idr($p->JumlahPotongan) ?></td>
                                        <td><button class="btn red btn-outline btn-circle btn-xs " title="Hapus rincian bast" onclick="hapus_potongan('potongan', '<?= $p->id_aladhine_spj_non_st_potongan_pajak ?>')"><i class="fa fa-lg fa-trash"></i></button></td>        
                                        
                                </tr>

                                <?php } ?>
                            


                                <?php } } ?>
                            <?php } ?>
                                
                         </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="modal-potongan"></div>

<script>

    function tambah(tipe, referenceId) 
    {
        $('#modal-potongan').load('<?= $this->areaUrl."formPotongan" ?>',{ tipe: tipe, referenceId:referenceId,[csrfName]:csrfHash } , function(){});
    }

      function hapus_potongan(tipe, referenceId) {
        var pesan = 'Hapus pajak / potongan ?';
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
                
                $.post('<?= $this->areaUrl.'destroyPotongan' ?>', { tipe: tipe, referenceId: referenceId, [csrfName]:csrfHash }, function(data, textStatus, xhr) {
                    if (data.success) {
                        swal("Berhasil", data.message, "success")
                    }else{
                        swal("Opps!", data.message, "warning")
                    }
                    load_rincian_rekening()
                });
            });
    }


</script>


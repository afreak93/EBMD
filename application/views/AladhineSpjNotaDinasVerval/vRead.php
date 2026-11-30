<section class='content'>
    <div class='row'>
        <div class='col-xs-12'>
            <div class='portlet light'>
                <div class='portlet-title'>
                    <div class='caption'>
                        <?php echo btnBack() ?>
                        <span class='caption-subject bold'></span>
                    </div>
                    <div class="actions">
                        <?php if($row->status_nota_dinas > 1) { ?>
                        <button class="btn green btn-outline btn-circle btn-xs" id="btn-add-tujuan" onClick="cetak('VervalNotaDinas','<?= $row->id_aladhine_spj_nota_dinas ?>')" title="Cetak nota dinas" ><i class="fa fa-lg fa-print"></i></button>
                        <?php } ?>
                        <?php echo btnEdit($row->id_aladhine_spj_nota_dinas) ?>
                    </div>
                </div>
                <div class='portlet-body'>
                    <table class="table">
                        <tr>
                            <td>No Nota Dinas</td>
                            <td><?php echo $row->no_nota_dinas; ?></td>
                        </tr>
                        <tr>
                            <td>Satker</td>
                            <td><?php echo $row->satker_id; ?></td>
                        </tr>
                        <tr>
                            <td>Kd Sub Kegiatan</td>
                            <td><?php echo $row->kd_sub_kegiatan; ?></td>
                        </tr>
                        <tr>
                            <td>Pptk</td>
                            <td><?php echo $row->pptk_id; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<div id="modal-form"> </div>

<script type="text/javascript">
      function cetak(tipe, referenceId) 
    {
        $('#modal-form').load('<?= $this->areaUrl."CetakDokumenModal" ?>',{ tipe: tipe, referenceId:referenceId,[csrfName]:csrfHash } , function(){});
    }

</script>
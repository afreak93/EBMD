<div class='row'>
    <div class='col-md-12'>
        <div class='portlet light bordered'>
            <div class='portlet-title'>
                <div class="caption">
                    <span class="caption-subject font-dark sbold">Data</span>
                </div>
                <div class="actions">
                   
                </div>
            </div>
            <div class='portlet-body'>

                <div class="alert alert-info">
                    <h3>Terakhir singkron tanggal <?= tglid(substr($get->tgl_singkronisasi,0,10))  ?> Jam <?=substr($get->tgl_singkronisasi,11,8) ?> </h3>
                </div>
                <?php echo form_open_multipart($action, 'id="input-form" class="form-horizontal"'); ?>
                   <div class='form-body'> 
                    <div class='form-actions'>
                            <div class='row'>
                                <div class='col-md-offset-5 col-md-7'>
                                    <button type='submit' class='btn red-haze btn-circle btn-outline btn-lg'>Singkronisasi</button>
                                </div>
                            </div>
                        </div>
                     </div>
                <?php echo form_close() ?>
                
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    var datatableAjax = new Datatable();

    datatableAjax.setDefaultParam('<?= $this->security->get_csrf_token_name() ?>', '<?= $this->security->get_csrf_hash() ?>');
    datatableAjax.init({
        src: $("#tablePegawai"),
        dataTable: {
            "ajax": {
                "url": "<?php echo site_url('Pegawai/getDatatable/') ?>"
            },
            "order": [
                [1, "asc"]
            ]
        }
    });
</script>
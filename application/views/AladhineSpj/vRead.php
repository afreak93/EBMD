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
                         <button class="btn green btn-outline btn-circle btn-md" id="btn-add-tujuan" onClick="cetak('SPJ', '<?= $row->id_aladhine_spj?>')" title="Cetak Surat Tugas" ><i class="fa fa-lg fa-print"></i></button>
                        <?php echo btnEdit($row->id_aladhine_spj) ?>
                    </div>
                </div>
                <div class='portlet-body'>
                    <table class="table">
                        <?php
                            $aladhine_surat_tugas_id = $row->aladhine_surat_tugas_id;
                            if (!empty($aladhine_surat_tugas_id)) 
                            {
                                $aladhine_surat_tugas_id_name = $this->aladhineSuratTugasModel->get($aladhine_surat_tugas_id)->{$this->aladhineSuratTugasModel->label};
                            }
                            else
                            {
                                $aladhine_surat_tugas_id_name = '';
                            }
                        ?>
                        <tr>
                            <td>Aladhine Surat Tugas</td>
                            <td><?php echo $aladhine_surat_tugas_id_name; ?></td>
                        </tr>
                        <tr>
                            <td>Uraian Spj</td>
                            <td><?php echo $row->uraian_spj; ?></td>
                        </tr>
                        <tr>
                            <td>Tgl Spj</td>
                            <td><?php echo $row->tgl_spj; ?></td>
                        </tr>
                        <tr>
                            <td>No Spj</td>
                            <td><?php echo $row->no_spj; ?></td>
                        </tr>
                        <tr>
                            <td>Nama Bendahara</td>
                            <td><?php echo $row->nama_bendahara; ?></td>
                        </tr>
                        <tr>
                            <td>Nip Bendahara</td>
                            <td><?php echo $row->nip_bendahara; ?></td>
                        </tr>
                        <tr>
                            <td>Pangkat Bendahara</td>
                            <td><?php echo $row->pangkat_bendahara; ?></td>
                        </tr>
                        <tr>
                            <td>Golongan Bendahara</td>
                            <td><?php echo $row->golongan_bendahara; ?></td>
                        </tr>
                        <tr>
                            <td>Status Terima</td>
                            <td><?php echo $row->status_terima; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
<div class='row'>
    <div class='col-md-12'>
        <div class='portlet light bordered'>
         
            <div class='portlet-body'>
         
                <div class='table-container'>
                    <div class="table-actions-wrapper">
                        <select class="table-group-action-input form-control input-inline input-small input-sm">
                            <option value="">Pilih</option>
                            <?php if($row->status_terima == 1) {  ?>
                            <?php  echo btnDestroyTable()  ?>
                            <?php } ?>
                        </select>
                        <button class="btn btn-sm blue btn-icon-only btn-circle btn-outline table-group-action-submit">
                            <i class="fa fa-check fa-lg"> </i> </button>
                            <span> </span>
                    </div>
                 
                    <table class="table table-bordered table-hover" id="tableAladhineSpjJadwal">
                        <thead>
                            <tr role="row" class="heading" id="tableHeader">
                                <th width="2%"> 
                                    <label class="mt-checkbox mt-checkbox-outline">
                                        <input type="checkbox" class="group-checkable">
                                        <span></span>
                                    </label>    
                                </th>
                        
                                <th>Nama Penerima</th>
                                <th>Npwp</th>
                                <th>Nama Bank</th>
                                <th>No Rek Bank</th>
                                <th>Tgl Pelaksana</th>
                                <th>Jumlah</th>
                                <th>Satuan</th>
                                <th>Uang Harian</th>
                                <th>Uang Representasi</th>
                            
                            </tr>
                        </thead>
                        <tbody> </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class='row'>
    <div class='col-md-12'>
        <div class='portlet light bordered'>
            <div class='portlet-title'>
                <div class="caption">
                    <span class="caption-subject font-dark sbold">Data One Way</span>
                </div>
                <div class="actions">
                 <?php 
                    $CI =& get_instance();
                    if ($CI->create && $row->status_terima == 1) {
                    ?>
                    <button class="btn green-dark btn-sm btn-circle btn-outline" id="btn-add-tujuan" onClick="tambah('oneway', '<?= $row->id_aladhine_spj ?>')" title="Tambah biaya lain" ><i class="fa fa-lg fa-plus"></i>Tambah biaya lain</button>
                    <?php } ?>
                </div>
            </div>
            <div class='portlet-body'>
            
                <div class='table-container'>
                    <div class="table-actions-wrapper">
                        <select class="table-group-action-input form-control input-inline input-small input-sm">
                            <option value="">Pilih</option>
                            <?php if($row->status_terima == 1) {  ?>
                            <?php  echo btnDestroyTable()  ?>
                            <?php } ?>
                        </select>
                        <button class="btn btn-sm blue btn-icon-only btn-circle btn-outline table-group-action-submit">
                            <i class="fa fa-check fa-lg"> </i> </button>
                            <span> </span>
                    </div>
                    <table class="table table-bordered table-hover" id="tableAladhineSpjJadwalOneWay">
                        <thead>
                            <tr role="row" class="heading" id="tableHeader">
                                <th width="2%" > 
                                    <label class="mt-checkbox mt-checkbox-outline">
                                        <input type="checkbox" class="group-checkable">
                                        <span></span>
                                    </label>    
                                </th>
                        
                                <th width="28%">Nama Penerima</th>
                                <th width="55%">Uraian Rincian</th>
                                <th width="15%">Total</th>
                            </tr>
                        </thead>
                        <tbody> </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="modal-form"> </div>


<script type="text/javascript">
    function cetak(tipe, referenceId, tahun, bulan, bayar,denda) 
    {
        $('#modal-form').load('<?= $this->areaUrl."CetakDokumenModal" ?>',{ tipe: tipe, referenceId:referenceId,[csrfName]:csrfHash } , function(){});
    }

     function tambah(tipe, referenceId ) 
    {
      
        $('#modal-form').load('<?= $this->areaUrl."formModal" ?>',{ tipe: tipe, referenceId:referenceId,[csrfName]:csrfHash } , function(){});
    }

    var datatableAjax = new Datatable();
    var datatableAjaxWay = new Datatable();

    datatableAjax.setDefaultParam('<?= $this->security->get_csrf_token_name() ?>', '<?= $this->security->get_csrf_hash() ?>');
    datatableAjax.init({
        src: $("#tableAladhineSpjJadwal"),
        dataTable: {
            "ajax": {
                "url": "<?php echo site_url('AladhineSpj/getDatatableSpjJadwal/'.$row->id_aladhine_spj) ?>"
            },
            "order": [
                [1, "asc"]
            ],
              "columnDefs": [
                {
                    targets: [2,3,4,5,6,7],
                    className: 'dt-body-center',
                    orderable:true
                },
                {
                    targets: [8,9],
                    className: 'dt-body-right',
                    orderable:true
                },
                {
                    targets: [0],
                    orderable:false
                },

            ]
        }
    });

    

    datatableAjaxWay.setDefaultParam('<?= $this->security->get_csrf_token_name() ?>', '<?= $this->security->get_csrf_hash() ?>');
    datatableAjaxWay.init({
        src: $("#tableAladhineSpjJadwalOneWay"),
        dataTable: {
            "ajax": {
                "url": "<?php echo site_url('AladhineSpj/getDatatableOneWay/'.$row->id_aladhine_spj) ?>"
            },
            "order": [
                [1, "asc"]
            ],
              "columnDefs": [
                {
                    targets: [1,2],
                    className: 'dt-body-left',
                    orderable:true
                },
                {
                    targets: [3],
                    className: 'dt-body-right',
                    orderable:true
                },
               
                {
                    targets: [0],
                    orderable:false
                },

            ]
        }
    });



</script>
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

                         <tr>
                            <td>Tgl Spj</td>
                            <td><?php echo tglid($row->tgl_spj); ?></td>
                        </tr>
                     
                        <tr>
                            <td>Uraian Spj</td>
                            <td><?php echo $row->uraian_spj; ?></td>
                        </tr>
                       
                        <tr>
                            <td>Bendahara</td>
                            <td><?php echo $row->nip_bendahara; ?> <?php echo $row->nama_bendahara; ?></td>
                        </tr>
                   
                    
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<div id="rincian_rekening"> </div>
<div id="rincian_bast"> </div>





<script type="text/javascript">

    load_rincian_rekening()
    load_rincian_bast()

    function load_rincian_rekening() 
    {
        $('#rincian_rekening').load('<?= $this->areaUrl."getPageRincianRekening" ?>',{ spjId: "<?= $row->id_aladhine_spj ?>",[csrfName]:csrfHash } , function(){});
    }


    function load_rincian_bast() 
    {
        $('#rincian_bast').load('<?= $this->areaUrl."getPageRincianBast" ?>',{ spjId: "<?= $row->id_aladhine_spj ?>",[csrfName]:csrfHash } , function(){});
    }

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
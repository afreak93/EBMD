<div class="modal fade bs-modal-md" id="tujuan-modal" role="basic" aria-hidden="false">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title">Form tambah pelaksana</h4>
            </div>
            <form action="<?= $action ?>" method="POST" class="form-horizontal" id="form-tambah-tujuan">
                <!-- <?php echo form_open($action, 'id="input-form" class="form-horizontal" '); ?> -->
                <div class="modal-body">
                  <div class='row'> 
                          <div class='col-md-12'>
                            <div class='form-group'>
                                <label class='col-md-3 control-label'>Kordinator Pegawai</label>
                                <div class='col-md-9'>
                                  
                                    <select name='kordinator_pegawai_id' class='form-control select2-ajax' data-url='<?php echo site_url('aladhineSuratTugas/ddPegawai/'.$st->id_aladhine_surat_tugas) ?>'>
                                                                               </select>
                                  
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class='col-md-12'>
                            <div class='form-group'>
                                <label class='col-md-3 control-label'>Peran Kordinator</label>
                                <div class='col-md-9'>
                                 
                                    <select name='peran_dalam_tim' class='form-control select2-ajax' data-url='<?php echo site_url('form/dd/aladhineMasterPeranDalamTimModel') ?>'>
                                       
                                    </select>
                                 
                                </div>
                            </div>
                        </div>
                        
                    </div>
                   
                </div>
               
                     <div class="modal-footer">
                        <div class='col-md-12'>
                            
                            <input type="hidden" name="id_aladhine_surat_tugas" value="<?= $st->id_aladhine_surat_tugas?>" >
                             <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                            <button type="button" class="btn dark btn-outline btn-circle" data-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn btn-outline btn-circle blue">Simpan</button>
                        </div>
                    </div>
            
            </form>
            <!-- <?php echo form_close() ?> -->
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>



<script>

 $('select[name=kordinator_pegawai_id]').change(function(event) {
        event.preventDefault();

         $.ajax({
            type: "POST",
            url: "<?php echo $this->areaUrl.'getPegawai' ?>",
            data: { pegawaiId : $(this).val(), [csrfName]:csrfHash },
            dataType: "json",
            success: function (res) {
                if(res.success == true){
                $('#uang_representasi_luar_kota').val(res.uang_representasi.uang_harian_luar_kota)
                $('#uang_representasi_dalam_kota').val(res.uang_representasi.uang_harian_dalam_kota)
                $('#status_pegawai').val(res.status_pegawai)
              
                }else{

                 toastr.error('pegawai belum memilih uang representasi');
                    return

                }
            }

        });
      });
  
    $('#form-tambah-tujuan').submit(function(e) {
        e.preventDefault();
        main.submitAjax($(this), {f_success:true});
    });


  function formatRepo(repo) {
                if (repo.loading) return repo.text;

                var markup = "<div class='select2-result-repository clearfix'>";
                if (repo.img !== undefined) {
                    markup += "<div class='select2-result-repository__avatar'><img src='" + repo.img + "' /></div>";
                }
                if (repo.title !== undefined) {
                    markup += "<div class='select2-result-repository__title'>" + repo.title + "</div>";
                }
                if (repo.desc !== undefined) {
                    markup += "<div class='select2-result-repository__description'>" + repo.desc + "</div>";
                }
                if (repo.rating !== undefined) {
                    markup += "<div class='select2-result-repository__stargazers'>" + repo.rating + " <span class='glyphicon glyphicon-star'></span></div></div>";
                }

                return markup;
            }

            function formatRepoSelection(repo) {
                return repo.title || repo.text;
            }


$(".select2-ajax").each(function() {
                var dropdown = $(this);
                var url = $(this).attr('data-url');
                if ($(this).attr('data-allowClear') == 'false') {
                    var allowClear = false;
                } else {
                    var allowClear = true;
                }
                //  console.log(url);
                dropdown.select2({
                    placeholder: "Pilih",
                    allowClear: allowClear,
                    width: "off",
                    ajax: {
                        url: url,
                        dataType: 'json',
                        delay: 100,
                        data: function(params) {
                            return {
                                q: params.term, // search term
                                page: params.page
                            };
                        },
                        processResults: function(data, params) {
                            // parse the results into the format expected by Select2.
                            // since we are using custom formatting functions we do not need to
                            // alter the remote JSON data
                            params.page = params.page || 1;
                            return {
                                results: data.items,
                                pagination: {
                                    more: (params.page * 30) < data.total_count
                                }
                            };
                        },
                        cache: true
                    },
                    escapeMarkup: function(markup) {
                        return markup;
                    }, // let our custom formatter work
                    minimumInputLength: 0,
                    templateResult: formatRepo,
                    templateSelection: formatRepoSelection
                });
            });

$('#tujuan-modal').modal('show');

 $('#check_all').click(function(event) {
          if(this.checked) {
              // Iterate each checkbox
              $('input[name="record[]"]').each(function() {
                  this.checked = true;
              });
          }
          else {
            $('input[name="record[]"]').each(function() {
                  this.checked = false;
              });
          }
        });
var e=$("#sample_1");
        e.dataTable();


</script>

<!-- <script src="<?php echo base_url() ?>assets/pages/scripts/table-datatables-managed.min.js" type="text/javascript"></script> -->


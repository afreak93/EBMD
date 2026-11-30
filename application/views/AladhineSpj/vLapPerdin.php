<fieldset>

<legend> Laporan perdin : </legend>
 <div class='row'>

    <div class='col-md-12'>
        <div class='form-group'>
            <label class='col-md-2 control-label'>Hadir Dalam Pertemuan</label>
            <div class='col-md-9'>
                <textarea class="form-control summernote" rows="3" name="hadir_dalam_pertemuan" id="hadir_dalam_pertemuan" placeholder="Hadir Dalam Pertemuan"></textarea>
            </div>
        </div>
    </div>
    
</div>

 <div class='row'>

    <div class='col-md-12'>
        <div class='form-group'>
            <label class='col-md-2 control-label'>Petunjuk</label>
            <div class='col-md-9'>
                <textarea class="form-control summernote" rows="3" name="petunjuk" id="petunjuk" placeholder="Petunjuk / Arahan yang diberikan"></textarea>
            </div>
        </div>
    </div>

</div>

 <div class='row'>
    
    <div class='col-md-12'>
        <div class='form-group'>
            <label class='col-md-2 control-label'>Masalah</label>
            <div class='col-md-9'>
                <textarea class="form-control summernote" rows="3" name="masalah" id="masalah" placeholder="Masalah / Temuan"></textarea>
            </div>
        </div>
    </div>
    
</div>

<div class='row'>

    <div class='col-md-12'>
        <div class='form-group'>
            <label class='col-md-2 control-label'>Saran Tindakan</label>
            <div class='col-md-9'>
                <textarea class="form-control summernote" rows="3" name="saran_tindakan" id="saran_tindakan" placeholder="Saran Tindakan"></textarea>
            </div>
        </div>
    </div>

</div>

<div class="row">
    
    <div class='col-md-12'>
        <div class='form-group'>
            <label class='col-md-2 control-label'>Lain Lain</label>
            <div class='col-md-9'>
                <textarea class="form-control summernote" rows="3" name="lain_lain" id="lain_lain" placeholder="Lain Lain"></textarea>
            </div>
        </div>
    </div>
    
</div>

<div class="row">
    
    <div class='col-md-12'>
        <div class='form-group'>
            <label class='col-md-2 control-label'>Pelapor</label>
            <div class='col-md-9'>
            <select name='pelapor' class='form-control select2-ajax' data-url='<?php echo site_url('aladhineSpj/getPelapor/'.$stId) ?>'> </select>
        </div>
    </div>
    
</div>

</fieldset>

<script type="text/javascript">
    
     $('.summernote').summernote({
                height: 150,
                toolbar: [
                    ['font', ['bold', 'underline']],
                    ['fontsize', ['fontsize']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link', 'video', 'picture']],
                    ['view', ['fullscreen']]
                ]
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
                        delay: 250,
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
            
</script>

                      

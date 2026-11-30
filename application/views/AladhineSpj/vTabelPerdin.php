<table class="table table-bordered table-hover heading">
                                <thead>
                                    <tr role="row" class="heading" id="tableHeader">
                                        <th width="5%"> </th>
                                      
                                        <th width="10%">Tgl Tugas</th>
                                        <th width="10%">U. Harian</th>
                                        <th width="10%">U. Representasi</th>
                                        <th width="10%"></th>
                                        <th width="10%">No. SPJ</th>
                                        <th width="10%">U. Harian</th>
                                        <th width="10%">U. Representasi</th>
                                    </tr>
                                </thead>
                                <tbody id="tableRincian"> </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="9"headers="">
                                           <!--  <button type="submit" class="btn red btn-circle btn-sm btn-outline" id="btn-simpan-gu"><i class="fa fa-save fa-lg"></i>Simpan Pengembalian</button> -->
                                        </td>
                                    </tr>
                                </tfoot>
                        </table>

<script type="text/javascript">
    $( document ).ready(function(e) {
        
        $.ajax({
            type: "POST",
            url: "<?php echo site_url('aladhineSpj/getSuratTugasJadwal/') ?>",
            data: {transaksiId : '<?= $stId ?>', [csrfName]:csrfHash },
            dataType: "json",
            success: function (res) {
           
              

                $('#uraian_spj').val(res.st.uraian_keperluan);
                $('#pptk_id').val(res.st.pptk_id);
                if ( res.rincian != false )
                {
                     
                   

                   $('#tableRincian').html('');
                    var next_id_pegawai = 0;
                    $.each(res.rincian, function (i, v) {

                    var no_spj = (v.no_spj==null) ? '' : v.no_spj; 
                    var uh_spj  = (v.no_spj==null) ? '' : v.uh_spj;
                    var ur_spj  = (v.no_spj==null) ? '' : v.ur_spj;
                    var checked = (v.no_spj==null) ? 'checked' : 'disabled';
                    var disablecolor = (v.no_spj==null) ? '' : 'disable-color';

                    var btn_batal ;
                    if((v.no_spj==null) || (v.status_terima != 1)){
                        btn_batal = "";
                    }else{
                        btn_batal ='<button class="btn btn-xs btn-outline btn-circle dark" type="button" onClick=hapus("tipe","'+v.id_aladhine_spj_jadwal+'")><i class="fa fa-trash"></i></button>';
                    
                    }
                    if(v.tgl_libur == null){
                        tgl_tugas = v.tgl_pelaksana_surat_tugas;
                    }else{
                        tgl_tugas = v.tgl_pelaksana_surat_tugas+ ' <i title="'+v.keterangan+'" class="  badge badge-danger fa fa-calendar-times-o"></i>';
                    }

                    
                        if(next_id_pegawai != v.id_pegawai){
                            var rin =   '<tr class="'+disablecolor+'">'+
                                        '<td width="5%"></td>'+
                                        '<td width="15%" class="text-left" colspan="8">'

                                            +v.nip+' '+v.nama_pegawai+
                                            
                                        '</td>'+
                                        
                                    '</tr>'
                                    next_id_pegawai = v.id_pegawai;
                        }
                        
                        rin +=   '<tr class="'+disablecolor+'">'+
                                        '<td width="5%">'+
                                            '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes rincianId" name="rincianId[]" id="checkbox_'+v.id_aladhine_surat_tugas_jadwal+'" value="'+v.id_aladhine_surat_tugas_jadwal+'" '+checked+'   /> <span></span> </label>'+
                                        '</td>'+
                                       
                                         '<td width="10%" class="text-left red ">'

                                            +tgl_tugas+
                                            
                                        '</td>'+
                                         '<td width="10%" class="text-right">'

                                            +formatRupiah(v.uh_st)+
                                            
                                        '</td>'+
                                        '<td width="15%" class="text-right">'

                                            +formatRupiah(v.ur_st)+
                                            
                                        '</td>'+
                                        '<td width="10%" class="text-center">'+btn_batal+'</td>'+
                                        '<td width="25%" class="text-center">'

                                            +no_spj+
                                            
                                        '</td>'+
                                        '<td width="10%" class="text-right">'

                                            +formatRupiah(uh_spj)+
                                            
                                        '</td>'+
                                          '<td width="15%" class="text-right">'

                                            +formatRupiah(ur_spj)+
                                            
                                        '</td>'+
                                        
                                    '</tr>'

                        
                        $('#tableRincian').append(rin)

                    });

                }

            }

        });

    });
</script>
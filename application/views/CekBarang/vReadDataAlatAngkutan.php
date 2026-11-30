<style type="text/css">
    @media screen {
    #printSection {
        display: none;
    }
}
@media print {

    body * {
        visibility:hidden;
    }
    #printSection, #printSection * {
        visibility:visible;
    }
    #printSection {
        position:absolute;
        left:0;
        top:0;
    }
}

#modal table{ border-collapse:collapse; }
    tr:first-child td,
        tr td:first-child {
            font-weight: bold;
        }
#modal td {
        border-style:solid;
        border-width:3px;
        border-color:#333333;
        padding:2px;
    }


</style>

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
                        <?php echo btnEditCekBarang($row->id_data_alat_angkutan,$table) ?>
                    </div>
                </div>
                <div class='portlet-body'>
                    <div class="row">
                    <div class="col-md-2">
                        <table class="table">
                            <tr>
                                <?php $qrcode = (isset($row)) ? $row->qrcode: ''; ?>
                                <td  align="center">  
                                    <a data-fancybox="gallery" href="<?php echo load_image('qrbarang/'.$qrcode); ?>">
                                    <img class="btn no-space" style="max-width: 100px; max-height: 100px;" src="<?php echo load_image('qrbarang/'.$qrcode); ?>" alt="Image">
                                        </a>
                                </td>
                            </tr>
                            <tr>
                                <td align="center"><a href="" onclick="printPageArea('printThis')" class="btn btn-circle btn-outline blue btn-xs">Cetak Lebel</a></td>
                            </tr>
                            
                        </table>
                    </div>
                    <div class="col-md-10">
                        <table class="table">
                            <tr>
                                <td>Kode Alat Angkutan</td>
                                <td><?php echo $row->kode_alat_angkutan; ?></td>
                            </tr>
                            <tr>
                                    <?php $qrcode = (isset($row)) ? $row->qrcode: ''; ?>
                                    <td>Kode RFID</td>
                                    <td>
                                        <span id="kodeRFID">
                                            <?php echo decimalToHexBcmath($row->kode_alat_angkutan); ?>
                                        </span> 
                                        <button type="button" class="btn btn-xs btn-outline btn-circle blue" onclick="copyKodeRFID(this)"data-toggle="tooltip" data-placement="top" title="Copy ke clipboard"><i class="fa fa-copy"></i></button>
                                    </td>
                                </tr>
                            <?php
                                $kode_lokasi = $row->kode_lokasi;
                                if (!empty($kode_lokasi)) 
                                {
                                    $kode_lokasi_name = $this->masterLokasiModel->get($kode_lokasi)->{$this->masterLokasiModel->label};
                                }
                                else
                                {
                                    $kode_lokasi_name = '';
                                }
                            ?>
                            <tr>
                                <td>Kode Lokasi</td>
                                <td><?php echo $kode_lokasi_name; ?></td>
                            </tr>
                            <?php
                                $shb_sub_sub_rincian_objek_id = $row->shb_sub_sub_rincian_objek_id;
                                if (!empty($shb_sub_sub_rincian_objek_id)) 
                                {
                                    $shb_sub_sub_rincian_objek_id_name = $this->shbSubSubRincianObjekModel->get($shb_sub_sub_rincian_objek_id)->{$this->shbSubSubRincianObjekModel->label};
                                }
                                else
                                {
                                    $shb_sub_sub_rincian_objek_id_name = '';
                                }
                            ?>
                            <tr>
                                <td>Shb Sub Sub Rincian Objek</td>
                                <td><?php echo $shb_sub_sub_rincian_objek_id_name; ?></td>
                            </tr>
                            <tr>
                                <td>Nama Alat Angkutan</td>
                                <td><?php echo $row->nama_alat_angkutan; ?></td>
                            </tr>
                            <tr>
                                <td>Merk</td>
                                <td><?php echo $row->merk; ?></td>
                            </tr>
                            <tr>
                                <td>Tipe</td>
                                <td><?php echo $row->tipe; ?></td>
                            </tr>
                            <tr>
                                <td>Kapasitas Mesin</td>
                                <td><?php echo $row->kapasitas_mesin; ?></td>
                            </tr>
                            <tr>
                                <td>Warna</td>
                                <td><?php echo $row->warna; ?></td>
                            </tr>
                            <tr>
                                <td>Nomor Rangka</td>
                                <td><?php echo $row->nomor_rangka; ?></td>
                            </tr>
                            <tr>
                                <td>Nomor Mesin</td>
                                <td><?php echo $row->nomor_mesin; ?></td>
                            </tr>
                            <tr>
                                <td>Tahun Pembuatan</td>
                                <td><?php echo $row->tahun_pembuatan; ?></td>
                            </tr>
                            <tr>
                                <td>Tahun Perolehan</td>
                                <td><?php echo $row->tahun_perolehan; ?></td>
                            </tr>
                            <tr>
                                <td>Nomor Polisi</td>
                                <td><?php echo $row->nomor_polisi; ?></td>
                            </tr>
                            <tr>
                                <td>Nomor Bpkb</td>
                                <td><?php echo $row->nomor_bpkb; ?></td>
                            </tr>
                            <tr>
                                <td>Tgl Bpkb</td>
                                <td><?php echo convertDate($row->tgl_bpkb); ?></td>
                            </tr>
                            <tr>
                                <?php
                                    $kondisi = $row->kondisi_id;
                                    if (!empty($kondisi)) 
                                    {
                                        $kondisi_name = $this->masterKondisiModel->get($kondisi)->{$this->masterKondisiModel->label};
                                    }
                                    else
                                    {
                                        $kondisi_name = '';
                                    }
                                ?>
                                <td>Kondisi</td>
                                <td><?php echo $kondisi_name; ?></td>
                            </tr>
                            <tr>
                                <?php
                                    $asal_usul = $row->asal_usul;
                                    if (!empty($asal_usul)) 
                                    {
                                        $asal_usul_name = $this->masterAsalUsulModel->get($asal_usul)->{$this->masterAsalUsulModel->label};
                                    }
                                    else
                                    {
                                        $asal_usul_name = '';
                                    }
                                ?>
                                <td>Asal Usul</td>
                                <td><?php echo $asal_usul_name; ?></td>
                            </tr>
                            <tr>
                                <td>Nilai Baru</td>
                                <td><?php echo idr($row->nilai_baru); ?></td>
                            </tr>
                            <tr>
                                <td>Nilai Perolehan</td>
                                <td><?php echo idr($row->nilai_perolehan); ?></td>
                            </tr>
                            <?php $gambar_barang_img = (isset($row)) ? $row->gambar_barang_img : ''; ?>

                            <tr>
                                <td>Gambar Barang</td>
                                <td>
                                   <a data-fancybox="gallery" href="<?php echo load_image('data_alat_angkutan_gambar_barang/'.$gambar_barang_img); ?>">
                                    <img class="btn no-space" style="max-width: 100px; max-height: 100px;" src="<?php echo load_image('data_alat_angkutan_gambar_barang/'.$gambar_barang_img); ?>" alt="Image">
                                        </a>
                                </td>
                            </tr>
                            <?php  $gambar_stnk_img = (isset($row)) ? $row->gambar_stnk_img : ''; ?>
                            <tr>
                                <td>Gambar Stnk</td>
                                <td>
                                    <a data-fancybox="gallery" href="<?php echo load_image('data_alat_angkutan_gambar_barang/'.$gambar_stnk_img); ?>">
                                    <img class="btn no-space" style="max-width: 100px; max-height: 100px;" src="<?php echo load_image('data_alat_angkutan_gambar_barang/'.$gambar_stnk_img); ?>" alt="Image">
                                    </a>
                                </td>
                            </tr>
                            <?php $gambar_bpkb_img = (isset($row)) ? $row->gambar_bpkb_img : ''; ?>
                            <tr>
                                <td>Gambar Bpkb</td>
                                <td>
                                       <a data-fancybox="gallery" href="<?php echo load_image('data_alat_angkutan_gambar_barang/'.$gambar_bpkb_img); ?>">
                                    <img class="btn no-space" style="max-width: 100px; max-height: 100px;" src="<?php echo load_image('data_alat_angkutan_gambar_barang/'.$gambar_bpkb_img); ?>" alt="Image">
                                        </a>
                                </td>
                            </tr>
                            <tr>
                                <td>Satuan</td>
                                <td><?php echo $row->satuan; ?></td>
                            </tr>
                            <?php
                                $pegawai_id = $row->pegawai_id;
                                if (!empty($pegawai_id)) 
                                {
                                    $pegawai_id_name = $this->pegawaiModel->get($pegawai_id)->{$this->pegawaiModel->label};
                                }
                                else
                                {
                                    $pegawai_id_name = '';
                                }
                            ?>
                            <tr>
                                <td>Pegawai</td>
                                <td><?php echo $pegawai_id_name; ?></td>
                            </tr>
                            <?php
                                $ruangan_id = $row->ruangan_id;
                                if (!empty($ruangan_id)) 
                                {
                                    $ruangan_id_name = $this->masterRuanganModel->get($ruangan_id)->{$this->masterRuanganModel->label};
                                }
                                else
                                {
                                    $ruangan_id_name = '';
                                }
                            ?>
                            <tr>
                                <td>Ruangan</td>
                                <td><?php echo $ruangan_id_name; ?></td>
                            </tr>

                            <tr>
                                <td>Keterangan</td>
                                <td><?php echo $row->keterangan; ?></td>
                            </tr>
                            <tr>
                                <?php
                                    $status = $row->status;
                                    if (!empty($status)) 
                                    {
                                        $status_name = $this->masterStatusBarangModel->get($status)->{$this->masterStatusBarangModel->label};
                                    }
                                    else
                                    {
                                        $status_name = '';
                                    }
                                ?>
                                <td>Status</td>
                                <td><?php echo $status_name; ?></td>
                            </tr>
                            <tr>
                                    <?php
                                        if ($row->status_label == 1) {
                                            $status_name = 'Sudah Label';
                                        } else {
                                            $status_name = 'Belum Label';
                                        }
                                    ?>
                                    <td>Status label</td>
                                    <td><?php echo $status_name; ?></td>
                            </tr>
                        </table>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


 <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" >
    <div class="modal-dialog modal-sm" >
        <div class="modal-content">
            <div id="printThis" class="modal-body">
            <table style="border-collapse:collapse;">
                <tr>
                    <td style=" border-style:solid;
        border-width:3px;
        border-color:#333333;
        padding:2px;" >
                  <table  cellpadding="2" cellspacing="2" style="border-collapse:collapse;" >
               
                <tbody>
                     <tr >
                        <td rowspan="2" style=" border-style:solid;border-width:3px;border-color:#333333;padding:2px;">
                            <img class="btn no-space" style="max-width: 70px; max-height: 70px;" src="<?php echo load_image($label->qrcode); ?>" alt="Image"></td>
                        <td align="center" valign="middle" style=" border-style:solid;border-width:3px;border-color:#333333;padding:2px;"><?= $label->label1;?></td>
                         <td rowspan="2" style=" border-style:solid;
        border-width:3px;
        border-color:#333333;
        padding:2px;"><img class="btn no-space" style="max-width: 70px; max-height: 70px;" src="<?php echo base_url('assets/global/img/sumenep.jpg')?>" alt="Image"></td>
                    </tr>
                    <tr >
                        <td  align="center" valign="middle" style=" border-style:solid;
        border-width:3px;
        border-color:#333333;
        padding:2px;"><?= $label->label2;?></td>
                    </tr>
                     <tr>
                        <td align="center" valign="middle" colspan="3" style=" border-style:solid;
        border-width:3px;
        border-color:#333333;
        padding:2px;"><font style="font-family: Arial, Helvetica, sans-serif; font-size:70%">SEKRETARIAT DAERAH <?= $label->nama_lokasi;?></font> </td>
                    </tr>
                </tbody>
            </table>
                </td>
            </tr>
        </table>
            </div>
         
        </div>
    </div>
</div>


<script type="text/javascript">
    function printPageArea(areaID){
        var printContent = document.getElementById(areaID).innerHTML;
        var originalContent = document.body.innerHTML;
        document.body.innerHTML = printContent;
        window.print();
        document.body.innerHTML = originalContent;
    }

    $(function () {
        $('[data-toggle="tooltip"]').tooltip();
    });

    function copyKodeRFID(btn) {
        var text = document.getElementById("kodeRFID").textContent.trim();

        navigator.clipboard.writeText(text).then(function () {
            $(btn)
                .attr('data-original-title', 'Copied!')
                .tooltip('show');

            setTimeout(function () {
                $(btn)
                    .attr('data-original-title', 'Copy ke clipboard')
                    .tooltip('hide');
            }, 1200);
        });
    }


</script>
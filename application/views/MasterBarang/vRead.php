<!-- STYLE CETAK -->
<style>
    .label-table {
        border: 1px dashed #aaa;
        width: 100px;
        height: auto;
        margin: auto;
        background-color: #fff;
        padding: 5px;
    }

    @media print {
        @page {
            size: auto; /* default, akan diganti lewat JS */
            margin: 5mm;
        }

        body * {
            visibility: hidden;
        }

        #printThis, #printThis * {
            visibility: visible;
        }

        #printThis {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
    }

    table { border-collapse: collapse; }
    td { border: 1px solid #444; padding: 4px; font-size: 12px; }

    .label-table td {
        border: none;
        padding: 2px;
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
                        <a href="javascript:void(0);" onclick="openSettingModal()" class="btn btn-circle btn-outline blue">
                            <i class="fa fa-print"></i> Cetak Label
                        </a>
                        <?php echo btnEdit($row->id_master_barang) ?>
                    </div>
                </div>
                 <div class='portlet-body'>
                    <div class='row'>
                        <div class='col-md-6'>
                            <div class='form-group'>
                                <label class='col-md-3 control-label'>Kd Sku</label>
                                <div class='col-md-9'>
                                    <label class="form-control"><?php echo $row->kd_sku; ?></label>
                                </div>
                            </div>
                        </div>
                        <div class='col-md-6'>
                            <div class='form-group'>
                                <label class='col-md-3 control-label'>Nama barang</label>
                                <div class='col-md-9'>
                                    <label class="form-control"><?php echo $row->nm_barang; ?></label>
                                </div>
                            </div>
                        </div>
                    </div>

                      <div class='row'>
                        <div class='col-md-6'>
                            <div class='form-group'>
                                <label class='col-md-3 control-label'>Keterangan</label>
                                <div class='col-md-9'>
                                    <label class="form-control"><?php echo $row->keterangan; ?></label>
                                </div>
                            </div>
                        </div>
                     
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<!-- TOMBOL CETAK -->


<!-- MODAL PENGATURAN -->
<div class="modal fade" id="settingModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Pengaturan Cetak</h5></div>
      <div class="modal-body text-center">
        <div class='row'>
            <div class='col-md-12'>
                <div class='form-group'>
                    <label>Jumlah Label</label>
                    <input type="number" id="jumlahLabel" class="form-control text-center" value="1" min="1">
                </div>
            </div>
        </div>

        <div class='row'>
            <div class='col-md-12'>
                <div class='form-group'>
                    <label class="mt-2">Jumlah Kolom per Baris</label>
                    <input type="number" id="jumlahKolom" class="form-control text-center" value="2" min="1">
                </div>
            </div>
        </div>

        <div class='row'>
            <div class='col-md-12'>
                <div class='form-group'>
                    <label class="mt-2">Lebar Kertas (mm)</label>
                    <input type="number" id="lebarKertas" class="form-control text-center" value="70" min="10">
                </div>
            </div>
        </div>

        <div class='row'>
            <div class='col-md-12'>
                <div class='form-group'>
                    <label class="mt-2">Tinggi Kertas (mm)</label>
                    <input type="number" id="tinggiKertas" class="form-control text-center" value="35" min="10">
                </div>
            </div>
        </div>

        <div class='row'>
            <div class='col-md-12'>
                <div class='form-group'>
                    <button class="btn btn-primary mt-3" onclick="submitCetak()"><i class="fa fa-print"></i> Cetak</button>
                </div>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- MODAL BARCODE -->
<div class="modal fade" id="barcodeModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-body" id="printThis"></div>
    </div>
  </div>
</div>

<!-- SCRIPT -->
<script>
function openSettingModal() {
    $('#settingModal').modal('show');
}

function submitCetak() {
    let jumlah = parseInt(document.getElementById("jumlahLabel").value);
    let kolom = parseInt(document.getElementById("jumlahKolom").value);
    let lebar = parseInt(document.getElementById("lebarKertas").value);
    let tinggi = parseInt(document.getElementById("tinggiKertas").value);

    if (isNaN(jumlah) || jumlah < 1) jumlah = 1;
    if (isNaN(kolom) || kolom < 1) kolom = 2;
    if (isNaN(lebar) || lebar < 10) lebar = 70;
    if (isNaN(tinggi) || tinggi < 10) tinggi = 35;

    // Buat style @page baru
    let style = document.createElement('style');
    style.innerHTML = `@page { size: ${lebar}mm ${tinggi}mm; margin: 5mm; }`;
    document.head.appendChild(style);

    // Bangun konten barcode
    let html = '<table>';
    for (let i = 0; i < jumlah; i++) {
        if (i % kolom === 0) html += '<tr>';

        html += `
<td>
    <table class="label-table" style="text-align: center; width: 100px;">
        <tr>
            <td style="">
                <img src="<?= site_url('masterBarang/cetakBarcode/' . $row->kd_sku); ?>" 
                     alt="barcode" style="max-width:200px; height:auto;font-size: 5px; font-weight: bold; padding-top: 2px;" />
            </td>
        </tr>
        <tr>
            <td style="font-size: 5px; font-weight: bold; padding-top: 2px;">
                <?= $row->kd_sku; ?>
            </td>
        </tr>
    
    </table>
</td>
`;


        if ((i + 1) % kolom === 0) html += '</tr>';
    }
    html += '</table>';

    document.getElementById("printThis").innerHTML = html;
    $('#settingModal').modal('hide');
    $('#barcodeModal').modal('show');

    setTimeout(() => {
        window.print();
    }, 500);
}
</script>

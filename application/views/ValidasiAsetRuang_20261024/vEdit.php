

<style type="text/css">
    @media (max-width: 767px) {
        .hide-mobile {
                display: none !important;
        }
        .table td, .table th {
                font-size: 8px;
               
        }

    }
    
    .table td, .table th {
        font-size: 14px;
    }

.stroke-white {
    color: #ED1F99;
    font-weight: bold;
   
}







</style>

<style>
/* Sembunyikan tabel di mobile */
@media (max-width: 767px) {
    .table-responsive {
        display: none !important;
    }

    .mobile-card-container {
        display: block;
    }

    .asset-card {
        background: #ffffff;
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 18px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.08);
        border: 1px solid #eee;
        cursor: pointer;
        transition: 0.2s ease;
    }

    .asset-card:hover {
        transform: scale(1.02);
    }

    .asset-card-header {
        display: flex;
        padding: 10px;
        background: #f3e5f5;
        align-items: center;
    }

    .thumb {
        width: 60px;
        height: 60px;
        border-radius: 10px;
        object-fit: cover;
        margin-right: 12px;
        border: 2px solid #ddd;
    }

    .asset-title {
        font-size: 15px;
        font-weight: 700;
        color: #5e35b1;
        margin-bottom: 3px;
    }

    .badge-kondisi {
        padding: 3px 10px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
        color: white;
    }

    .badge-baik { background: #4caf50; }
    .badge-rusak { background: #f44336; }
    .badge-rusak-berat { background: #b71c1c; }
    .badge-rusak-ring { background: #fb8c00; }

    .asset-detail {
        padding: 12px 15px;
        display: none;
        font-size: 13px;
        animation: fadeIn 0.3s ease;
    }

    .asset-detail p {
        margin: 4px 0;
    }

    .asset-card-footer {
        padding: 10px 15px;
        text-align: right;
        border-top: 1px solid #eee;
    }

    .status-icon {
        font-size: 22px;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-4px); }
        to { opacity: 1; transform: translateY(0); }
    }
}

/* Desktop hide card */
@media (min-width: 768px) {
    .mobile-card-container {
        display: none !important;
    }
}
</style>


<style>
/* Sembunyikan tabel di mobile */
@media (max-width: 767px) {
    .table-responsive {
        display: none !important;
    }

    .mobile-card-container {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        grid-gap: 12px;
        padding: 10px;
    }

    .asset-card {
        background: #ffffff;
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid #e0d7f8;
        box-shadow: 0 4px 14px rgba(149,117,205,0.15);
        transition: 0.25s;
        cursor: pointer;
    }

    .asset-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 20px rgba(123,31,162,0.2);
    }

    .card-thumb-wrapper {
        width: 100%;
        aspect-ratio: 1/1;
        overflow: hidden;
        background: #f2eaff;
    }

    .thumb {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .asset-card-header {
        padding: 10px 12px 0 12px;
    }

    .asset-title {
        font-size: 14px;
        font-weight: 700;
        color: #5e35b1;
        min-height: 36px;
    }

    .badge-kondisi {
        font-size: 10px;
        font-weight: 600;
        padding: 4px 8px;
        border-radius: 10px;
        display: inline-block;
        margin-top: 4px;
    }

    .badge-baik {
        background: #e8f5e9;
        color: #2e7d32;
        border: 1px solid #c8e6c9;
    }

    .badge-rusak {
        background: #ffebee;
        color: #c62828;
        border: 1px solid #ffcdd2;
    }

    .badge-rusak-berat {
        background: #ffebee;
        color: #8e0000;
        border: 1px solid #ffcdd2;
    }

    .badge-rusak-ring {
        background: #fff3e0;
        color: #ef6c00;
        border: 1px solid #ffe0b2;
    }

    .expand-area {
        padding: 0 12px;
        display: none;
        font-size: 12px;
        color: #444;
        margin-top: 8px;
        animation: fadeIn 0.3s ease;
    }

    .expand-area p {
        margin: 2px 0;
    }

    .asset-card-footer {
        padding: 8px 12px 12px;
        text-align: right;
    }

    .status-icon {
        font-size: 18px;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-4px); }
        to   { opacity: 1; transform: translateY(0); }
    }
}

/* Desktop hide card */
@media (min-width: 768px) {
    .mobile-card-container {
        display: none !important;
    }
}
</style>

<style>
@media (max-width: 767px) {

    /* Light Mode */
    :root {
        --bg: #ffffff;
        --card: #ffffff;
        --text: #333;
        --border: #e0d7f8;
        --shadow: rgba(149,117,205,0.15);
    }

    /* Dark Mode */
    @media (prefers-color-scheme: dark) {
        :root {
            --bg: #1e1e1e;
            --card: #2b2b2b;
            --text: #eaeaea;
            --border: #4a3f6b;
            --shadow: rgba(0,0,0,0.6);
        }
    }

    body {
        background: var(--bg);
    }

    .asset-card {
        background: var(--card);
        border: 1px solid var(--border);
        color: var(--text);
        box-shadow: 0 4px 12px var(--shadow);
    }
}


@keyframes fadeSlideDown {
    0% {
        opacity: 0;
        transform: translateY(-10px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
    }
}

    @media (max-width: 600px) {
        .header-bar {
            flex-direction: column;
            align-items: flex-start;
        }
        .filter-bar {
            margin-top: 8px;
        }
    }
    @media (max-width: 600px) {
        .header-bar {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }
        .filter-bar {
            width: 100%;
            justify-content: flex-start;
        }
        .filter-bar select {
            width: 100%;
        }
    }

    @media (max-width: 600px) {
    .filter-bar {
        flex-direction: column;
        align-items: stretch;
        width: 100%;
        background: #fff;
        border: 1px solid #eee;
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
        position: relative;
        overflow: hidden;
        border-radius: 10px;
        padding: 0;
    }

    /* Tombol untuk toggle filter */
    .filter-toggle {
        display: flex;
        justify-content: space-between;
        align-items: center;
        /*background: linear-gradient(to right, #a00000, #c00000);*/
        /*background: linear-gradient(to right, #e6e6fa, #d8bfd8);*/
        background: linear-gradient(to right, #7e57c2, #7e57c2);


        color: #fff;
        font-weight: 600;
        font-size: 14px;
        padding: 10px 14px;
        border-radius: 10px 10px 10px 10px;
        cursor: pointer;
    }

    .filter-toggle span {
        font-size: 16px;
        transition: transform 0.3s;
    }

    /* Konten filter (tersembunyi di awal) */
    .filter-content {
        display: none;
        flex-direction: column;
        padding: 10px 14px 14px;
        animation: fadeSlideDown 0.4s ease;
        background: #fff;
    }

    .filter-content label {
        margin-top: 8px;
        font-size: 13px;
        color: #444;
    }

    .filter-content select {
        width: 100%;
        margin-top: 4px;
        margin-bottom: 10px;
    }

    /* Toggle aktif */
    .filter-bar.active .filter-content {
        display: flex;
    }

    .filter-bar.active .filter-toggle span {
        transform: rotate(180deg);
    }

    .filter-bar .filter-inline {
        display: none;
    }
}

@media (min-width: 599px) {
    .filter-toggle,
    .filter-content {
        display: none !important;
    }
}


</style>




<?php 
$ttl_nilai_ada=0;
$ttl_all_nilai=0;
$kondisi_1  = 0;
$all_kondisi= 0;
$all_kondisi_lain= 0;
    foreach ($rowdata as $key){
        if($key->kondisi_ada == '1'){
            $kondisi_1++;
            $ttl_nilai_ada += $key->nilai_baru;
        }
        $all_kondisi++;
        $ttl_all_nilai += $key->nilai_baru; 
    }

if(!empty($rowdatalain)){
    foreach ($rowdatalain as $keylain){
        $all_kondisi_lain++; 
    }
}
$prs_kondisi_1 = ($all_kondisi > 0) ? round(($kondisi_1 / $all_kondisi) * 100, 2) : 0;

?>


<div class="row widget-row">
    <div class="col-md-6">
        <div class="widget-thumb shadow rounded-lg p-3 text-white" style="background: linear-gradient(to right, #e6e6fa, #d8bfd8);">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="small stroke-white" style="opacity: 0.8;">Status Aset</span><br>
                    <span class=" font-weight-bold stroke-white">
                        <span class="counterup" data-count="<?= $kondisi_1 ?>"><?= $kondisi_1 ?></span> Dari <span class="counterup" data-count="<?= $all_kondisi ?>"><?= $all_kondisi ?></span> Total
                        <span class="counterup" data-count="<?= $kondisi_1 ?>"><?= idr($ttl_nilai_ada) ?></span> Dari <span class="counterup" data-count="<?= $all_kondisi ?>"><?= idr($ttl_all_nilai) ?></span>
                    </span>
                    <div class="progress mt-2" style="height: 6px; background-color: rgba(255,255,255,0.2);">
                        <div class="progress-bar" style="width: <?= $prs_kondisi_1 ?>%; background-color: #fff;"></div>
                    </div>
                </div>
              
            </div>
        </div>
    </div>

   
    <div class="col-md-6">
        <a href="javascript:void(0)" onClick="modal('<?=$ruang_cek_id?>')">
      
        <div class="widget-thumb shadow rounded-lg p-3 text-white" style=" background: linear-gradient(to right, #e6e6fa, #d8bfd8);">

            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="small stroke-white" style="opacity: 0.8;">Aset lainnya</span><br>
                    <span class=" font-weight-bold stroke-white">
                        <span class="counterup stroke-white" data-count="<?= $all_kondisi_lain ?>"><?= $all_kondisi_lain ?></span> 
                    </span>
                    <div class="progress mt-2" style="height: 6px; background-color: rgba(255,255,255,0.2);">
                    
                    </div>
                </div>
              
            </div>
        </div>

        </a>
         
    </div>
   
    
</div>

<div class='row'>
    
    <div class='col-md-12'>
        <div class='portlet light'>
            <div class='portlet-title'>
                <div class='caption'>
                    <?php echo btnBack() ?>
                    <span class='caption-subject bold'>Edit Data</span>
                </div>
            </div>
            <div class='portlet-body form'>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover">
                        <thead class="thead-dark">
                            <tr>
                                    <th class="hide-mobile">Kode Data</th>
                                    <th class="hide-mobile">Nama Data</th>
                                    <th>Rincian Objek</th>
                                    <th class="hide-mobile">No Reg</th>
                                    <th class="hide-mobile">Merk</th>
                                    <th class="hide-mobile">Tipe</th>
                                    <th class="hide-mobile">Thn Perolehan</th>
                                    <th class="hide-mobile">Kondisi</th>
                                    <th>Hasil</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rowdata as $key): ?>
                                <?php $hasil = ($key->kondisi_ada == '0') 
                                    ? '<i class="fa fa-close font-red-mint"></i>' 
                                    : '<i class="fa fa-check font-green-jungle"></i>'; ?> 
                                <tr>
                                    <td class="hide-mobile"><?= $key->kode_data ?></td>
                                    <td class="hide-mobile"><?= $key->nama_data ?></td>
                                    <td><?= $key->nama_shb_sub_sub_rincian_objek ?></td>
                                    <td class="hide-mobile"><?= $key->no_register ?></td>
                                    <td class="hide-mobile"><?= $key->merk ?></td>
                                    <td class="hide-mobile"><?= $key->tipe ?></td>
                                    <td class="hide-mobile"><?= $key->tahun_perolehan ?></td>
                                    <td class="hide-mobile"><?= $key->kondisi ?></td>
                                    <td><?= $hasil ?></td> 
                                </tr>    
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>

<div class="mobile-search-wrapper d-md-none d-lg-none filter-bar" id="filterBar" style="padding: 10px;">

    <div class="filter-toggle" onclick="toggleFilter()">
            <span>⚙️</span> <strong>Filter</strong>
            <span id="arrow">▼</span>
    </div>

    <div class="filter-content">
    <input type="text" id="searchMobile" class="form-control" 
           placeholder="Cari aset..." 
           onkeyup="searchMobileCards()">

    <select id="filterKondisi" class="form-control mt-2" onchange="searchMobileCards()">
        <option value="">Semua Kondisi</option>
        <option value="baik">Baik</option>
        <option value="Rusak Ringan">Rusak Ringan</option>
        <option value="Rusak">Rusak</option>
        <option value="Rusak Berat">Rusak Berat</option>
    </select>
    </div>
</div>


               <div class="mobile-card-container">
<?php foreach ($rowdata as $key): ?>

    <?php 
        $statusIcon = ($key->kondisi_ada == '0') 
            ? '<i class="fa fa-close font-red-mint status-icon"></i>' 
            : '<i class="fa fa-check font-green-jungle status-icon"></i>';

        $badgeClass = "badge-baik";
        if ($key->kondisi == "Rusak") $badgeClass = "badge-rusak";
        if ($key->kondisi == "Rusak Berat") $badgeClass = "badge-rusak-berat";
        if ($key->kondisi == "Rusak Ringan") $badgeClass = "badge-rusak-ring";

        $foto = (!empty($key->gambar)) 
                ? load_image($key->gambar)
                : "";
    ?>

    <div class="asset-card" data-title="<?= strtolower($key->nama_shb_sub_sub_rincian_objek) ?>"
     data-kondisi="<?= $key->kondisi ?>" onclick="toggleExpand(this)">
        
        <div class="card-thumb-wrapper">
            <img src="<?= $foto ?>" class="thumb">
        </div>
        
        <div class="asset-card-header">
            <div class="asset-title"><?= $key->nama_shb_sub_sub_rincian_objek ?></div>
            <span class="badge-kondisi <?= $badgeClass ?>"><?= $key->kondisi ?></span>
        </div>

        <div class="expand-area">
            <p><strong>Kode:</strong> <?= $key->kode_data ?></p>
            <p><strong>Nama Data:</strong> <?= $key->nama_data ?></p>
            <p><strong>No Reg:</strong> <?= $key->no_register ?></p>
            <p><strong>Merk:</strong> <?= $key->merk ?></p>
            <p><strong>Tipe:</strong> <?= $key->tipe ?></p>
            <p><strong>Tahun:</strong> <?= $key->tahun_perolehan ?></p>
        </div>

        <div class="asset-card-footer">
            <?= $statusIcon ?>
        </div>

    </div>

<?php endforeach ?>
</div>


            </div>
        </div>
    </div>
</div>

<div id="modal-page"></div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/waypoints/4.0.1/jquery.waypoints.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/counterup2@1.0.7/dist/index.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const counters = document.querySelectorAll('.counterup');
        counters.forEach(counter => {
            const countTo = parseInt(counter.getAttribute('data-count'));
            counterUp(counter, {
                duration: 1000,
                delay: 16,
            });
        });
    });

    // function modal(referenceId) 
    // {
    //     $('#modal-page').load('<?= $this->areaUrl."viewDetailLainnya" ?>',{ referenceId:referenceId,[csrfName]:csrfHash  } , function(){});

    // }



        function modal(referenceId) {
            $('#modal-page').html('<div class="text-center p-5"><div class="spinner-border text-primary"></div></div>');

            $.ajax({
                url: '<?= $this->areaUrl."viewDetailLainnya" ?>',
                type: 'POST',
                data: {
                    referenceId: referenceId,
                    [csrfName]: csrfHash
                },
                success: function(response) {
                    try {
                        // Cek apakah response adalah JSON error
                        const res = JSON.parse(response);
                        if (res.status === 'error') {
                            toastr.error(res.message);
                            $('#modal-page').empty(); // Kosongkan modal jika error
                            return;
                        }
                    } catch (e) {
                        // Jika response bukan JSON error, berarti sukses, tampilkan di modal
                        $('#modal-page').html(response);
                    }
                },
                error: function(xhr) {
                    toastr.error('Terjadi kesalahan saat mengambil data.');
                    $('#modal-page').empty();
                }
            });
        }


function toggleDetail(card) {
    let detail = card.querySelector(".asset-detail");
    detail.style.display = (detail.style.display === "block") ? "none" : "block";
}


</script>

<script>
function toggleExpand(card) {
    let area = card.querySelector(".expand-area");
    area.style.display = (area.style.display === "block") ? "none" : "block";
}
</script>

<script>
function searchMobileCards() {
    let input = document.getElementById("searchMobile").value.toLowerCase();
    let kondisi = document.getElementById("filterKondisi").value;
    let cards = document.querySelectorAll(".asset-card");

    cards.forEach(card => {
        let title = card.getAttribute("data-title");
        let cond  = card.getAttribute("data-kondisi");


        title = title.toString().toLowerCase();

        let matchText = title.includes(input);
        let matchKondisi = (!kondisi || kondisi === cond);

        card.style.display = (matchText && matchKondisi) ? "block" : "none";
    });
}

  function toggleFilter() {
        const bar = document.getElementById('filterBar');
        bar.classList.toggle('active');
    }

</script>






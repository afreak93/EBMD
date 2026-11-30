<style>
    .bast-hero {
        background: linear-gradient(135deg, #07162b 0%, #3b0764 55%, #5b21b6 100%);
        color: #ffffff;
        border-radius: 20px;
        padding: 18px;
        margin-bottom: 14px;
        box-shadow: 0 10px 24px rgba(59, 7, 100, 0.24);
    }

    .bast-hero h2 {
        font-size: 18px;
        font-weight: 800;
        margin-top: 3px;
    }

    .bast-hero p {
        font-size: 12px;
        color: #e9d5ff;
        margin-top: 3px;
    }

    .bast-filter-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 12px;
        margin-bottom: 14px;
        box-shadow: 0 3px 10px rgba(15, 23, 42, 0.03);
    }

    .bf-search-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .bf-search-wrap .fa-search {
        position: absolute;
        left: 14px;
        color: #94a3b8;
        font-size: 14px;
    }

    .bf-search-input {
        width: 100%;
        height: 44px;
        padding: 0 36px 0 40px;
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        background: #f8fafc;
        font-family: inherit;
        font-size: 14.5px;
        color: #0f172a;
        outline: none;
    }

    .bf-search-input:focus {
        background: #ffffff;
        border-color: #7c3aed;
    }

    .bf-clear {
        position: absolute;
        right: 8px;
        width: 26px;
        height: 26px;
        border-radius: 50%;
        border: none;
        background: #e2e8f0;
        color: #475569;
        display: none;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .bf-tabs {
        display: flex;
        gap: 8px;
        margin-top: 11px;
        overflow-x: auto;
        scrollbar-width: none;
    }

    .bf-tabs::-webkit-scrollbar { display: none; }

    .bf-tab {
        flex-shrink: 0;
        border: 1.5px solid #e2e8f0;
        background: #f8fafc;
        color: #475569;
        padding: 7px 13px;
        border-radius: 999px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .bf-tab.active {
        background: #5b21b6;
        border-color: #5b21b6;
        color: #ffffff;
    }

    .bf-meta {
        margin-top: 10px;
        font-size: 11.5px;
        color: #64748b;
        font-weight: 600;
        display: flex;
        justify-content: space-between;
    }

    .bast-feed {
        display: flex;
        flex-direction: column;
        gap: 11px;
    }

    .bast-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-left: 4px solid #7c3aed;
        border-radius: 16px;
        padding: 14px;
        box-shadow: 0 3px 10px rgba(15, 23, 42, 0.04);
    }

    .bast-card.aktif { border-left-color: #10b981; }
    .bast-card.draft { border-left-color: #f59e0b; }
    .bast-card.selesai { border-left-color: #64748b; }

    .bc-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .bc-no {
        font-size: 12px;
        font-weight: 800;
        color: #0f172a;
    }

    .bc-badge {
        font-size: 10px;
        font-weight: 800;
        padding: 3px 9px;
        border-radius: 999px;
        text-transform: uppercase;
    }

    .bc-badge.aktif { background: #dcfce7; color: #15803d; }
    .bc-badge.draft { background: #fef3c7; color: #b45309; }
    .bc-badge.selesai { background: #e2e8f0; color: #475569; }

    .bc-aset {
        margin-top: 6px;
        font-size: 13.5px;
        font-weight: 800;
        color: #0f172a;
    }

    .bc-sub {
        margin-top: 2px;
        font-size: 12px;
        color: #64748b;
    }

    .bc-docs {
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px dashed #e2e8f0;
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .bc-doc-link {
        font-size: 11px;
        font-weight: 700;
        padding: 5px 10px;
        border-radius: 8px;
        background: #eff6ff;
        color: #1d4ed8;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .bc-doc-link.done {
        background: #dcfce7;
        color: #15803d;
    }

    .bc-doc-missing {
        font-size: 11px;
        font-weight: 600;
        padding: 5px 9px;
        border-radius: 8px;
        background: #f1f5f9;
        color: #94a3b8;
    }

    .bf-state {
        margin-top: 14px;
        text-align: center;
        font-size: 13px;
        color: #64748b;
        padding: 16px;
        display: none;
    }

    .bf-more-btn {
        width: 100%;
        height: 46px;
        margin-top: 14px;
        border: 1.5px solid #cbd5e1;
        border-radius: 14px;
        background: #ffffff;
        color: #5b21b6;
        font-family: inherit;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        display: none;
    }
</style>

<section class="bast-hero">
    <small style="font-size:11px; color:#ddd6fe; font-weight:700;">DOKUMEN SERAH TERIMA BMD</small>
    <h2>BAST &amp; Pakta Integritas</h2>
    <p>Pantau serah terima aktif dan arsip dokumen BAST yang sudah selesai dikembalikan.</p>
</section>

<div class="bast-filter-card">
    <div class="bf-search-wrap">
        <i class="fa fa-search"></i>
        <input type="text" id="bfSearch" class="bf-search-input" placeholder="Cari nomor BAST, pegawai, nama/kode aset..." />
        <button type="button" id="bfClear" class="bf-clear" aria-label="Hapus">&times;</button>
    </div>

    <div class="bf-tabs">
        <button type="button" class="bf-tab active" data-status="">Semua</button>
        <button type="button" class="bf-tab" data-status="aktif">Aktif</button>
        <button type="button" class="bf-tab" data-status="draft">Draft</button>
        <button type="button" class="bf-tab" data-status="selesai">Selesai (Arsip)</button>
    </div>

    <div class="bf-meta">
        <span>Menampilkan <strong id="bfLoaded">0</strong> dari <strong id="bfTotal">0</strong> dokumen</span>
        <span>Arsip BAST</span>
    </div>
</div>

<div id="bfFeed" class="bast-feed"></div>
<div id="bfLoading" class="bf-state"><i class="fa fa-circle-o-notch fa-spin"></i> Memuat data BAST...</div>
<button type="button" id="bfLoadMore" class="bf-more-btn"><i class="fa fa-chevron-down"></i> Muat 20 Data Berikutnya</button>
<div id="bfEmpty" class="bf-state"><i class="fa fa-file-text-o" style="font-size:22px; display:block; margin-bottom:6px;"></i> Belum ada data BAST pada filter ini.</div>
<div id="bfEnd" class="bf-state"><i class="fa fa-check-circle" style="color:#10b981;"></i> Seluruh data BAST telah ditampilkan.</div>

<script>
    (function($) {
        var csrfName = '<?= $this->security->get_csrf_token_name() ?>';
        var csrfHash = '<?= $this->security->get_csrf_hash() ?>';
        var start = 0;
        var length = 20;
        var total = 0;
        var loading = false;
        var hasMore = true;
        var statusFilter = '';
        var searchQuery = '';
        var searchTimer = null;

        function esc(str) {
            return $('<div>').text(str == null ? '' : String(str)).html();
        }

        function fetchBast(reset) {
            if (reset) {
                start = 0;
                hasMore = true;
                $('#bfFeed').empty();
                $('#bfEmpty, #bfEnd, #bfLoadMore').hide();
            }
            if (loading || !hasMore) return;

            loading = true;
            $('#bfLoading').show();
            $('#bfLoadMore').hide();

            var payload = {
                start: start,
                length: length,
                status: statusFilter,
                fsearch: searchQuery
            };
            payload[csrfName] = csrfHash;

            $.ajax({
                url: '<?= site_url('mobile/getBastFeed') ?>',
                type: 'POST',
                dataType: 'json',
                data: payload,
                success: function(res) {
                    loading = false;
                    $('#bfLoading').hide();

                    var items = (res && res.items) ? res.items : [];
                    total = (res && res.total !== undefined) ? parseInt(res.total, 10) : 0;
                    $('#bfTotal').text(total);

                    if (items.length === 0) {
                        hasMore = false;
                        if (start === 0) $('#bfEmpty').show(); else $('#bfEnd').show();
                        $('#bfLoaded').text($('#bfFeed .bast-card').length);
                        return;
                    }

                    var html = '';
                    for (var i = 0; i < items.length; i++) {
                        var b = items[i];
                        var badgeLabel = b.status === 'aktif' ? 'Aktif' : (b.status === 'selesai' ? 'Selesai' : 'Draft');
                        var docsHtml = ''
                            + '<a href="<?= site_url('mobile/cetakBast/') ?>' + b.id_bast + '" target="_blank" class="bc-doc-link" style="background:#ede9fe; color:#5b21b6;"><i class="fa fa-file-pdf-o"></i> PDF BAST</a>'
                            + '<a href="<?= site_url('mobile/cetakPakta/') ?>' + b.id_bast + '" target="_blank" class="bc-doc-link" style="background:#ede9fe; color:#5b21b6;"><i class="fa fa-file-pdf-o"></i> PDF Pakta</a>'
                            + '<a href="<?= site_url('mobile/cetakBastKembali/') ?>' + b.id_bast + '" target="_blank" class="bc-doc-link" style="background:#fef3c7; color:#b45309;"><i class="fa fa-file-pdf-o"></i> PDF Kembali</a>';
                        docsHtml += b.url_bast_penyerahan
                            ? '<a href="' + esc(b.url_bast_penyerahan) + '" target="_blank" class="bc-doc-link"><i class="fa fa-file-o"></i> Scan BAST</a>'
                            : '<span class="bc-doc-missing">Scan BAST: Belum</span>';
                        docsHtml += b.url_pakta_integritas
                            ? '<a href="' + esc(b.url_pakta_integritas) + '" target="_blank" class="bc-doc-link"><i class="fa fa-shield"></i> Scan Pakta</a>'
                            : '<span class="bc-doc-missing">Scan Pakta: Belum</span>';
                        if (b.url_bast_pengembalian) {
                            docsHtml += '<a href="' + esc(b.url_bast_pengembalian) + '" target="_blank" class="bc-doc-link done"><i class="fa fa-check-circle"></i> Scan Pengembalian</a>';
                        }

                        html += '<article class="bast-card ' + esc(b.status) + '">'
                            + '<div class="bc-top">'
                                + '<span class="bc-no">' + esc(b.nomor_bast) + '</span>'
                                + '<span class="bc-badge ' + esc(b.status) + '">' + badgeLabel + '</span>'
                            + '</div>'
                            + '<div class="bc-aset">' + esc(b.nama_aset) + ' <span style="font-size:11px; color:#64748b;">(' + esc(b.kode_aset) + ')</span></div>'
                            + '<div class="bc-sub"><i class="fa fa-user-o"></i> Pemegang: <strong>' + esc(b.pegawai_nama) + '</strong></div>'
                            + '<div class="bc-sub"><i class="fa fa-calendar-o"></i> Serah: ' + esc(b.tanggal_serah) + (b.tanggal_kembali ? ' &rarr; Kembali: ' + esc(b.tanggal_kembali) : '') + '</div>'
                            + '<div class="bc-docs">' + docsHtml + '</div>'
                        + '</article>';
                    }

                    $('#bfFeed').append(html);
                    start += items.length;
                    var loaded = $('#bfFeed .bast-card').length;
                    $('#bfLoaded').text(loaded);

                    if (loaded >= total || items.length < length) {
                        hasMore = false;
                        $('#bfEnd').show();
                    } else {
                        $('#bfLoadMore').show();
                    }
                },
                error: function() {
                    loading = false;
                    hasMore = false;
                    $('#bfLoading').hide();
                    $('#bfLoadMore').show().text('Gagal memuat. Ketuk untuk coba lagi');
                }
            });
        }

        fetchBast(true);

        $('#bfLoadMore').on('click', function() {
            hasMore = true;
            fetchBast(false);
        });

        $('.bf-tab').on('click', function() {
            $('.bf-tab').removeClass('active');
            $(this).addClass('active');
            statusFilter = $(this).data('status') || '';
            fetchBast(true);
        });

        $('#bfSearch').on('input', function() {
            var val = $(this).val().trim();
            $('#bfClear').css('display', val.length ? 'flex' : 'none');
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function() {
                searchQuery = val;
                fetchBast(true);
            }, 350);
        });

        $('#bfClear').on('click', function() {
            $('#bfSearch').val('');
            $(this).hide();
            searchQuery = '';
            fetchBast(true);
        });
    })(jQuery);
</script>

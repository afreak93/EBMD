<?php
$cfg = isset($cfg) ? $cfg : array('kib'=>'KIB','title'=>'Data Aset','icon'=>'fa-cubes','color'=>'#0b4f78','bg'=>'#eff6ff');
$total_items = isset($total_items) ? (int) $total_items : 0;
$total_nilai = isset($total_nilai) ? (float) $total_nilai : 0;
?>

<style>
    .al-back-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
    }

    .al-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        border-radius: 11px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #0f172a;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none;
    }

    .al-kib-pill {
        font-size: 11.5px;
        font-weight: 800;
        padding: 5px 11px;
        border-radius: 999px;
        background: <?= $cfg['bg'] ?>;
        color: <?= $cfg['color'] ?>;
    }

    .al-summary-card {
        background: linear-gradient(140deg, #07162b 0%, #0d2c54 60%, #0e5a74 100%);
        color: #ffffff;
        border-radius: 20px;
        padding: 18px;
        margin-bottom: 14px;
        box-shadow: 0 10px 24px rgba(7, 22, 43, 0.22);
    }

    .al-sum-top {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .al-sum-icon {
        width: 44px;
        height: 44px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .al-sum-title {
        font-size: 16px;
        font-weight: 800;
        line-height: 1.25;
    }

    .al-sum-sub {
        font-size: 12px;
        color: #bae6fd;
        margin-top: 2px;
    }

    .al-sum-val {
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px solid rgba(255, 255, 255, 0.14);
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 8px;
    }

    .al-sum-val span {
        font-size: 11.5px;
        color: #cbd5e1;
    }

    .al-sum-val strong {
        font-size: 17px;
        font-weight: 800;
        color: #ffffff;
    }

    /* Search box */
    .al-search-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 12px;
        margin-bottom: 14px;
        box-shadow: 0 3px 10px rgba(15, 23, 42, 0.03);
    }

    .al-search-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .al-search-wrap .fa-search {
        position: absolute;
        left: 14px;
        color: #94a3b8;
        font-size: 14px;
    }

    .al-search-input {
        width: 100%;
        height: 44px;
        padding: 0 38px 0 40px;
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        background: #f8fafc;
        font-family: inherit;
        font-size: 15px;
        color: #0f172a;
        outline: none;
    }

    .al-search-input:focus {
        background: #ffffff;
        border-color: #0284c7;
    }

    .al-clear-btn {
        position: absolute;
        right: 8px;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: none;
        background: #e2e8f0;
        color: #475569;
        font-size: 15px;
        display: none;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .al-meta {
        margin-top: 9px;
        font-size: 11.5px;
        color: #64748b;
        font-weight: 600;
        display: flex;
        justify-content: space-between;
    }

    /* Asset Cards */
    .al-feed {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .al-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 14px;
        box-shadow: 0 3px 10px rgba(15, 23, 42, 0.04);
        cursor: pointer;
        transition: transform 0.12s ease, border-color 0.15s ease;
    }

    .al-card:active {
        transform: scale(0.985);
        border-color: #38bdf8;
    }

    .al-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .al-code {
        font-size: 11px;
        font-weight: 800;
        color: <?= $cfg['color'] ?>;
        background: <?= $cfg['bg'] ?>;
        padding: 3px 9px;
        border-radius: 7px;
        max-width: 72%;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .al-year {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        background: #f1f5f9;
        padding: 3px 8px;
        border-radius: 7px;
    }

    .al-name {
        margin-top: 8px;
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.3;
    }

    .al-sub {
        margin-top: 3px;
        font-size: 12px;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .al-card-foot {
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px dashed #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .al-price {
        font-size: 13.5px;
        font-weight: 800;
        color: #0b2d52;
    }

    .al-detail-hint {
        font-size: 11.5px;
        font-weight: 700;
        color: #0284c7;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .al-state {
        margin-top: 14px;
        text-align: center;
        font-size: 13px;
        color: #64748b;
        padding: 16px;
        display: none;
    }

    .al-load-btn {
        width: 100%;
        height: 46px;
        margin-top: 14px;
        border: 1.5px solid #cbd5e1;
        border-radius: 14px;
        background: #ffffff;
        color: #0b2d52;
        font-family: inherit;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        display: none;
    }

    /* ================= DETAIL BOTTOM SHEET ================= */
    .bs-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(7, 22, 43, 0.56);
        backdrop-filter: blur(3px);
        z-index: 90;
        display: none;
        align-items: flex-end;
        justify-content: center;
    }

    .bs-backdrop.open {
        display: flex;
    }

    .bs-sheet {
        width: 100%;
        max-width: 480px;
        max-height: 82vh;
        background: #ffffff;
        border-radius: 26px 26px 0 0;
        padding: 12px 20px calc(env(safe-area-inset-bottom, 14px) + 20px);
        overflow-y: auto;
        box-shadow: 0 -12px 36px rgba(0, 0, 0, 0.28);
        animation: bsSlideUp 0.25s ease-out;
    }

    .bs-handle {
        width: 42px;
        height: 5px;
        border-radius: 99px;
        background: #cbd5e1;
        margin: 0 auto 14px;
    }

    .bs-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f1f5f9;
    }

    .bs-header h3 {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.3;
    }

    .bs-close {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        border: none;
        background: #f1f5f9;
        color: #475569;
        font-size: 18px;
        flex-shrink: 0;
        cursor: pointer;
    }

    .bs-price-bar {
        margin: 12px 0;
        padding: 12px 14px;
        border-radius: 14px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .bs-price-bar span {
        font-size: 12px;
        color: #64748b;
        font-weight: 600;
    }

    .bs-price-bar strong {
        font-size: 15.5px;
        font-weight: 800;
        color: #0b2d52;
    }

    .bs-rows {
        display: flex;
        flex-direction: column;
    }

    .bs-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
    }

    .bs-row:last-child {
        border-bottom: none;
    }

    .bs-row-lbl {
        color: #64748b;
        font-weight: 600;
        flex-shrink: 0;
    }

    .bs-row-val {
        color: #0f172a;
        font-weight: 700;
        text-align: right;
        word-break: break-word;
    }

    .bs-map-btn {
        margin-top: 14px;
        width: 100%;
        height: 46px;
        border-radius: 13px;
        background: linear-gradient(135deg, #0b2d52 0%, #0284c7 100%);
        color: #ffffff;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none;
        display: none;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    @keyframes bsSlideUp {
        from { transform: translateY(30px); opacity: 0.6; }
        to { transform: translateY(0); opacity: 1; }
    }
</style>

<!-- TOP NAVIGATION ROW -->
<div class="al-back-row">
    <a href="<?= site_url('mobile/aset') ?>" class="al-back-btn">
        <i class="fa fa-arrow-left"></i> Kembali
    </a>
    <span class="al-kib-pill"><?= htmlspecialchars($cfg['kib'], ENT_QUOTES, 'UTF-8') ?></span>
</div>

<!-- SUMMARY CARD -->
<section class="al-summary-card">
    <div class="al-sum-top">
        <div class="al-sum-icon"><i class="fa <?= htmlspecialchars($cfg['icon'], ENT_QUOTES, 'UTF-8') ?>"></i></div>
        <div>
            <div class="al-sum-title"><?= htmlspecialchars($cfg['title'], ENT_QUOTES, 'UTF-8') ?></div>
            <div class="al-sum-sub"><?= number_format($total_items, 0, ',', '.') ?> item aset terdaftar</div>
        </div>
    </div>
    <div class="al-sum-val">
        <span>Total Nilai Perolehan</span>
        <strong>Rp <?= number_format($total_nilai, 0, ',', '.') ?></strong>
    </div>
</section>

<!-- SEARCH -->
<div class="al-search-card">
    <div class="al-search-wrap">
        <i class="fa fa-search"></i>
        <input type="text" id="alSearch" class="al-search-input" placeholder="Cari nama, kode, register, lokasi..." />
        <button type="button" id="alClear" class="al-clear-btn" aria-label="Hapus pencarian">&times;</button>
    </div>
    <div class="al-meta">
        <span>Menampilkan <strong id="alLoaded">0</strong> dari <strong id="alTotal"><?= $total_items ?></strong> aset</span>
        <span>Ketuk kartu untuk detail</span>
    </div>
</div>

<!-- FEED -->
<div id="alFeed" class="al-feed"></div>

<div id="alLoading" class="al-state">
    <i class="fa fa-circle-o-notch fa-spin"></i> Memuat data aset...
</div>

<button type="button" id="alLoadMore" class="al-load-btn">
    <i class="fa fa-chevron-down"></i> Muat 20 Data Berikutnya
</button>

<div id="alEmpty" class="al-state">
    <i class="fa fa-folder-open-o" style="font-size: 24px; display: block; margin-bottom: 6px;"></i>
    Data aset tidak ditemukan.
</div>

<div id="alEnd" class="al-state">
    <i class="fa fa-check-circle" style="color:#10b981;"></i> Seluruh data telah ditampilkan.
</div>

<!-- DETAIL BOTTOM SHEET MODAL -->
<div id="asetDetailSheet" class="bs-backdrop" role="dialog" aria-modal="true">
    <div class="bs-sheet">
        <div class="bs-handle"></div>
        <div class="bs-header">
            <div>
                <span id="bsCode" class="al-code" style="display:inline-block; margin-bottom:6px;">-</span>
                <h3 id="bsTitle">-</h3>
            </div>
            <button type="button" id="bsClose" class="bs-close" aria-label="Tutup">&times;</button>
        </div>

        <div class="bs-price-bar">
            <span>Nilai Perolehan</span>
            <strong id="bsPrice">Rp 0</strong>
        </div>

        <div id="bsRows" class="bs-rows"></div>

        <a id="bsMapBtn" href="#" target="_blank" class="bs-map-btn">
            <i class="fa fa-map-marker"></i> Buka Lokasi / Koordinat
        </a>
    </div>
</div>

<script>
    (function($) {
        var csrfName = '<?= $this->security->get_csrf_token_name() ?>';
        var csrfHash = '<?= $this->security->get_csrf_hash() ?>';
        var start = 0;
        var length = 20;
        var total = 0;
        var loading = false;
        var hasMore = true;
        var searchQuery = '';
        var searchTimer = null;
        var itemCache = [];

        function esc(str) {
            return $('<div>').text(str == null ? '' : String(str)).html();
        }

        function openDetail(idx) {
            var item = itemCache[idx];
            if (!item) return;

            $('#bsCode').text(item.code || '-');
            $('#bsTitle').text(item.name || '-');
            $('#bsPrice').text(item.nilai_fmt || 'Rp 0');

            var rowsHtml = '';
            var details = item.details || [];
            for (var i = 0; i < details.length; i++) {
                rowsHtml += '<div class="bs-row">'
                    + '<span class="bs-row-lbl">' + esc(details[i].label) + '</span>'
                    + '<span class="bs-row-val">' + esc(details[i].value) + '</span>'
                    + '</div>';
            }
            $('#bsRows').html(rowsHtml);

            if (item.coords_url) {
                $('#bsMapBtn').attr('href', item.coords_url).css('display', 'flex');
            } else {
                $('#bsMapBtn').hide();
            }

            $('#asetDetailSheet').addClass('open');
        }

        function closeDetail() {
            $('#asetDetailSheet').removeClass('open');
        }

        $('#bsClose').on('click', closeDetail);
        $('#asetDetailSheet').on('click', function(e) {
            if (e.target === this) closeDetail();
        });

        function fetchAset(reset) {
            if (reset) {
                start = 0;
                hasMore = true;
                itemCache = [];
                $('#alFeed').empty();
                $('#alEmpty, #alEnd, #alLoadMore').hide();
            }
            if (loading || !hasMore) return;

            loading = true;
            $('#alLoading').show();
            $('#alLoadMore').hide();

            var payload = {
                start: start,
                length: length,
                fsearch: searchQuery
            };
            payload[csrfName] = csrfHash;

            $.ajax({
                url: '<?= site_url('mobile/getAsetFeed/' . $jenis) ?>',
                type: 'POST',
                dataType: 'json',
                data: payload,
                success: function(res) {
                    loading = false;
                    $('#alLoading').hide();

                    var items = (res && res.items) ? res.items : [];
                    total = (res && res.total !== undefined) ? parseInt(res.total, 10) : 0;
                    $('#alTotal').text(total);

                    if (items.length === 0) {
                        hasMore = false;
                        if (start === 0) {
                            $('#alEmpty').show();
                        } else {
                            $('#alEnd').show();
                        }
                        $('#alLoaded').text($('#alFeed .al-card').length);
                        return;
                    }

                    var html = '';
                    for (var i = 0; i < items.length; i++) {
                        var v = items[i];
                        var cacheIdx = itemCache.push(v) - 1;
                        html += '<article class="al-card" data-idx="' + cacheIdx + '">'
                            + '<div class="al-card-top">'
                                + '<span class="al-code">' + esc(v.code) + '</span>'
                                + '<span class="al-year"><i class="fa fa-calendar-o"></i> ' + esc(v.tahun) + '</span>'
                            + '</div>'
                            + '<div class="al-name">' + esc(v.name) + '</div>'
                            + '<div class="al-sub"><i class="fa fa-info-circle"></i> ' + esc(v.subtitle) + '</div>'
                            + '<div class="al-card-foot">'
                                + '<span class="al-price">' + esc(v.nilai_fmt) + '</span>'
                                + '<span class="al-detail-hint">Detail <i class="fa fa-angle-right"></i></span>'
                            + '</div>'
                            + '</article>';
                    }

                    $('#alFeed').append(html);
                    start += items.length;

                    var loadedCount = $('#alFeed .al-card').length;
                    $('#alLoaded').text(loadedCount);

                    if (loadedCount >= total || items.length < length) {
                        hasMore = false;
                        $('#alEnd').show();
                    } else {
                        $('#alLoadMore').show().html('<i class="fa fa-chevron-down"></i> Muat 20 Data Berikutnya');
                    }
                },
                error: function() {
                    loading = false;
                    hasMore = false;
                    $('#alLoading').hide();
                    $('#alLoadMore').show().html('<i class="fa fa-refresh"></i> Gagal memuat. Ketuk untuk coba lagi');
                }
            });
        }

        fetchAset(true);

        $('#alFeed').on('click', '.al-card', function() {
            openDetail(parseInt($(this).data('idx'), 10));
        });

        $('#alLoadMore').on('click', function() {
            hasMore = true;
            fetchAset(false);
        });

        $('#alSearch').on('input', function() {
            var val = $(this).val().trim();
            $('#alClear').css('display', val.length ? 'flex' : 'none');
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function() {
                searchQuery = val;
                fetchAset(true);
            }, 350);
        });

        $('#alClear').on('click', function() {
            $('#alSearch').val('');
            $(this).hide();
            searchQuery = '';
            fetchAset(true);
        });
    })(jQuery);
</script>

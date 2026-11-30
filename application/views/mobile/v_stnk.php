<style>
    .stnk-filter-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 14px;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        margin-bottom: 14px;
    }

    .m-search-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .m-search-wrap .fa-search {
        position: absolute;
        left: 14px;
        color: #94a3b8;
        font-size: 14px;
    }

    .m-search-input {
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

    .m-search-input:focus {
        background: #ffffff;
        border-color: #0284c7;
    }

    .m-clear-btn {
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

    .filter-pills {
        display: flex;
        gap: 8px;
        margin-top: 12px;
        overflow-x: auto;
        scrollbar-width: none;
    }

    .filter-pills::-webkit-scrollbar {
        display: none;
    }

    .f-pill {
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
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .f-pill.active {
        background: #0b2d52;
        border-color: #0b2d52;
        color: #ffffff;
    }

    .stnk-meta-row {
        margin-top: 11px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 11.5px;
        color: #64748b;
        font-weight: 600;
    }

    .stnk-feed {
        display: flex;
        flex-direction: column;
        gap: 11px;
    }

    .v-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-left: 4px solid #ef4444;
        border-radius: 16px;
        padding: 14px;
        box-shadow: 0 3px 10px rgba(15, 23, 42, 0.04);
    }

    .v-card.warn {
        border-left-color: #f59e0b;
    }

    .v-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
    }

    .v-nopol {
        display: inline-block;
        background: #0f172a;
        color: #ffffff;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.5px;
        padding: 3px 9px;
        border-radius: 7px;
    }

    .v-title {
        margin-top: 6px;
        font-size: 13px;
        font-weight: 700;
        color: #0f172a;
    }

    .v-pj {
        margin-top: 2px;
        font-size: 12px;
        color: #64748b;
    }

    .v-wa {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 8px 12px;
        border-radius: 11px;
        background: #10b981;
        color: #ffffff;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        flex-shrink: 0;
    }

    .v-dates {
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px dashed #e2e8f0;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }

    .v-dbox {
        background: #f8fafc;
        border-radius: 10px;
        padding: 7px 9px;
    }

    .v-dlbl {
        font-size: 10px;
        font-weight: 600;
        color: #64748b;
        display: block;
    }

    .v-dval {
        margin-top: 2px;
        font-size: 11.5px;
        font-weight: 700;
        color: #0f172a;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 4px;
    }

    .v-tag {
        font-size: 10px;
        font-weight: 800;
        padding: 2px 6px;
        border-radius: 6px;
    }

    .v-tag.danger { background: #fee2e2; color: #dc2626; }
    .v-tag.warn { background: #fef3c7; color: #d97706; }

    .m-state-box {
        margin-top: 14px;
        text-align: center;
        font-size: 13px;
        color: #64748b;
        padding: 16px;
        display: none;
    }

    .m-load-more-btn {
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
</style>

<div class="stnk-filter-card">
    <div class="m-search-wrap">
        <i class="fa fa-search"></i>
        <input type="text" id="stnkSearch" class="m-search-input" placeholder="Cari nopol, kendaraan, pegawai..." />
        <button type="button" id="stnkClear" class="m-clear-btn" aria-label="Hapus pencarian">&times;</button>
    </div>

    <div class="filter-pills">
        <button type="button" class="f-pill active" data-status="">
            <i class="fa fa-list"></i> Semua
        </button>
        <button type="button" class="f-pill" data-status="danger">
            <i class="fa fa-exclamation-triangle" style="color:#ef4444;"></i> Lewat Tempo
        </button>
        <button type="button" class="f-pill" data-status="warning">
            <i class="fa fa-clock-o" style="color:#f59e0b;"></i> Mendekati
        </button>
    </div>

    <div class="stnk-meta-row">
        <span>Menampilkan <strong id="stnkLoaded">0</strong> dari <strong id="stnkTotal">0</strong> kendaraan</span>
        <span>Perpanjangan STNK</span>
    </div>
</div>

<div id="stnkFeed" class="stnk-feed"></div>

<div id="stnkLoading" class="m-state-box">
    <i class="fa fa-circle-o-notch fa-spin"></i> Memuat data kendaraan...
</div>

<button type="button" id="stnkLoadMore" class="m-load-more-btn">
    <i class="fa fa-chevron-down"></i> Muat 20 Data Berikutnya
</button>

<div id="stnkEmpty" class="m-state-box">
    <i class="fa fa-search" style="font-size: 22px; display: block; margin-bottom: 6px;"></i>
    Tidak ada kendaraan yang sesuai filter.
</div>

<div id="stnkEnd" class="m-state-box">
    <i class="fa fa-check-circle" style="color:#10b981;"></i> Seluruh data telah ditampilkan.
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
        var statusFilter = '';
        var searchQuery = '';
        var searchTimer = null;

        function esc(str) {
            return $('<div>').text(str == null ? '' : String(str)).html();
        }

        function fetchStnk(reset) {
            if (reset) {
                start = 0;
                hasMore = true;
                $('#stnkFeed').empty();
                $('#stnkEmpty, #stnkEnd, #stnkLoadMore').hide();
            }
            if (loading || !hasMore) return;

            loading = true;
            $('#stnkLoading').show();
            $('#stnkLoadMore').hide();

            var payload = {
                start: start,
                length: length,
                fsearch: searchQuery,
                fstatus: statusFilter
            };
            payload[csrfName] = csrfHash;

            $.ajax({
                url: '<?= site_url('mobile/getStnkFeed') ?>',
                type: 'POST',
                dataType: 'json',
                data: payload,
                success: function(res) {
                    loading = false;
                    $('#stnkLoading').hide();

                    var items = (res && res.items) ? res.items : [];
                    total = (res && res.total !== undefined) ? parseInt(res.total, 10) : 0;
                    $('#stnkTotal').text(total);

                    if (items.length === 0) {
                        hasMore = false;
                        if (start === 0) {
                            $('#stnkEmpty').show();
                        } else {
                            $('#stnkEnd').show();
                        }
                        $('#stnkLoaded').text($('#stnkFeed .v-card').length);
                        return;
                    }

                    var html = '';
                    for (var i = 0; i < items.length; i++) {
                        var v = items[i];
                        var waBtn = v.wa_url
                            ? '<a href="' + esc(v.wa_url) + '" target="_blank" class="v-wa"><i class="fa fa-whatsapp"></i> WA</a>'
                            : '';

                        html += '<article class="v-card ' + (v.is_overdue ? '' : 'warn') + '">'
                            + '<div class="v-top">'
                                + '<div>'
                                    + '<span class="v-nopol">' + esc(v.nopol) + '</span>'
                                    + '<div class="v-title">' + esc(v.nama + (v.merk ? ' · ' + v.merk : '') + (v.tipe ? ' ' + v.tipe : '')) + '</div>'
                                    + '<div class="v-pj"><i class="fa fa-user-o"></i> ' + esc(v.pegawai) + '</div>'
                                + '</div>'
                                + waBtn
                            + '</div>'
                            + '<div class="v-dates">'
                                + '<div class="v-dbox">'
                                    + '<span class="v-dlbl">STNK Tahunan</span>'
                                    + '<div class="v-dval"><span>' + esc(v.tgl_tahunan) + '</span>'
                                    + '<span class="v-tag ' + (v.selisih_tahunan < 0 ? 'warn' : 'danger') + '">' + esc(v.selisih_tahunan) + 'h</span></div>'
                                + '</div>'
                                + '<div class="v-dbox">'
                                    + '<span class="v-dlbl">STNK 5 Tahunan</span>'
                                    + '<div class="v-dval"><span>' + esc(v.tgl_lima_tahunan) + '</span>'
                                    + '<span class="v-tag ' + (v.selisih_lima_tahunan < 0 ? 'warn' : 'danger') + '">' + esc(v.selisih_lima_tahunan) + 'h</span></div>'
                                + '</div>'
                            + '</div>'
                            + '</article>';
                    }

                    $('#stnkFeed').append(html);
                    start += items.length;

                    var loadedCount = $('#stnkFeed .v-card').length;
                    $('#stnkLoaded').text(loadedCount);

                    if (loadedCount >= total || items.length < length) {
                        hasMore = false;
                        $('#stnkEnd').show();
                    } else {
                        $('#stnkLoadMore').show().html('<i class="fa fa-chevron-down"></i> Muat 20 Data Berikutnya');
                    }
                },
                error: function() {
                    loading = false;
                    hasMore = false;
                    $('#stnkLoading').hide();
                    $('#stnkLoadMore').show().html('<i class="fa fa-refresh"></i> Gagal memuat. Ketuk untuk coba lagi');
                }
            });
        }

        // Load awal sekali saja
        fetchStnk(true);

        $('#stnkLoadMore').on('click', function() {
            hasMore = true;
            fetchStnk(false);
        });

        $('.f-pill').on('click', function() {
            $('.f-pill').removeClass('active');
            $(this).addClass('active');
            statusFilter = $(this).data('status') || '';
            fetchStnk(true);
        });

        $('#stnkSearch').on('input', function() {
            var val = $(this).val().trim();
            $('#stnkClear').css('display', val.length ? 'flex' : 'none');
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function() {
                searchQuery = val;
                fetchStnk(true);
            }, 350);
        });

        $('#stnkClear').on('click', function() {
            $('#stnkSearch').val('');
            $(this).hide();
            searchQuery = '';
            fetchStnk(true);
        });
    })(jQuery);
</script>

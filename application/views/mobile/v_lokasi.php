<style>
    .lok-hero {
        background: linear-gradient(135deg, #07162b 0%, #0e4a5c 60%, #0d9488 100%);
        color: #ffffff;
        border-radius: 20px;
        padding: 18px;
        margin-bottom: 14px;
        box-shadow: 0 10px 24px rgba(7, 22, 43, 0.22);
    }

    .lok-hero h2 {
        font-size: 18px;
        font-weight: 800;
        margin-top: 2px;
    }

    .lok-hero p {
        font-size: 12px;
        color: #ccfbf1;
        margin-top: 3px;
    }

    .lok-search-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 10px 12px;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .lok-search-box input {
        width: 100%;
        border: none;
        outline: none;
        font-family: inherit;
        font-size: 14.5px;
        color: #0f172a;
        background: transparent;
    }

    .lok-feed {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .lok-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-left: 4px solid #0d9488;
        border-radius: 18px;
        padding: 15px;
        box-shadow: 0 3px 10px rgba(15, 23, 42, 0.04);
    }

    .lk-title {
        font-size: 14.5px;
        font-weight: 800;
        color: #0f172a;
    }

    .lk-code {
        font-size: 11px;
        color: #64748b;
        margin-top: 2px;
    }

    .lk-roles {
        margin-top: 11px;
        padding-top: 10px;
        border-top: 1px dashed #e2e8f0;
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .lk-role-row {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        font-size: 12px;
    }

    .lk-role-lbl {
        color: #64748b;
        font-weight: 600;
        flex-shrink: 0;
    }

    .lk-role-val {
        color: #0f172a;
        font-weight: 700;
        text-align: right;
    }

    .lk-edit-btn {
        margin-top: 12px;
        width: 100%;
        height: 40px;
        border: 1.5px solid #0d9488;
        border-radius: 12px;
        background: #f0fdfa;
        color: #0f766e;
        font-family: inherit;
        font-size: 12.5px;
        font-weight: 800;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .lk-state {
        text-align: center;
        font-size: 13px;
        color: #64748b;
        padding: 20px;
        display: none;
    }

    /* Bottom Sheet Edit Pejabat Lokasi */
    .ls-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(7, 22, 43, 0.56);
        backdrop-filter: blur(3px);
        z-index: 90;
        display: none;
        align-items: flex-end;
        justify-content: center;
    }

    .ls-backdrop.open { display: flex; }

    .ls-sheet {
        width: 100%;
        max-width: 480px;
        max-height: 88vh;
        background: #ffffff;
        border-radius: 26px 26px 0 0;
        padding: 12px 20px calc(env(safe-area-inset-bottom, 14px) + 20px);
        overflow-y: auto;
        box-shadow: 0 -12px 36px rgba(0, 0, 0, 0.28);
    }

    .ls-handle {
        width: 42px;
        height: 5px;
        border-radius: 99px;
        background: #cbd5e1;
        margin: 0 auto 14px;
    }

    .ls-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f1f5f9;
        margin-bottom: 14px;
    }

    .ls-head h3 {
        font-size: 15.5px;
        font-weight: 800;
        color: #0f172a;
    }

    .ls-head small {
        display: block;
        font-size: 11.5px;
        color: #64748b;
        margin-top: 2px;
    }

    .ls-close {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        border: none;
        background: #f1f5f9;
        color: #475569;
        font-size: 18px;
        cursor: pointer;
        flex-shrink: 0;
    }

    .ls-role-card {
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        padding: 11px 13px;
        margin-bottom: 10px;
    }

    .ls-role-card.active {
        border-color: #0d9488;
        background: #f0fdfa;
    }

    .ls-rc-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .ls-rc-lbl {
        font-size: 11px;
        font-weight: 800;
        color: #0f766e;
        text-transform: uppercase;
    }

    .ls-rc-val {
        margin-top: 3px;
        font-size: 13.5px;
        font-weight: 800;
        color: #0f172a;
    }

    .ls-pick-btn {
        border: none;
        border-radius: 9px;
        padding: 7px 11px;
        background: #0b2d52;
        color: #ffffff;
        font-family: inherit;
        font-size: 11.5px;
        font-weight: 700;
        cursor: pointer;
        flex-shrink: 0;
    }

    .ls-picker-box {
        display: none;
        margin: 10px 0 12px;
        padding: 12px;
        border-radius: 14px;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
    }

    .ls-picker-search {
        width: 100%;
        height: 40px;
        padding: 0 12px;
        border-radius: 10px;
        border: 1.5px solid #cbd5e1;
        background: #ffffff;
        font-family: inherit;
        font-size: 14px;
        outline: none;
    }

    .ls-picker-list {
        margin-top: 8px;
        max-height: 180px;
        overflow-y: auto;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
    }

    .ls-peg-opt {
        padding: 9px 11px;
        border-bottom: 1px solid #f1f5f9;
        cursor: pointer;
        font-size: 12.5px;
    }

    .ls-peg-opt:last-child { border-bottom: none; }
    .ls-peg-opt strong { display: block; color: #0f172a; }
    .ls-peg-opt span { font-size: 11px; color: #64748b; }

    .ls-actions {
        margin-top: 14px;
        display: flex;
        gap: 8px;
    }

    .ls-cancel {
        flex: 0.4;
        height: 46px;
        border-radius: 12px;
        border: 1.5px solid #cbd5e1;
        background: #ffffff;
        color: #475569;
        font-family: inherit;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
    }

    .ls-save {
        flex: 0.6;
        height: 46px;
        border-radius: 12px;
        border: none;
        background: linear-gradient(135deg, #0b2d52 0%, #0d9488 100%);
        color: #ffffff;
        font-family: inherit;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
    }
</style>

<section class="lok-hero">
    <small style="font-size:11px; color:#99f6e4; font-weight:700;">PENGATURAN PEJABAT OPD</small>
    <h2>Lokasi &amp; Pejabat Penandatangan</h2>
    <p>Atur Kepala OPD, Bendahara, dan Pengurus Barang (otomatis tampil di PDF BAST &amp; Pakta).</p>
</section>

<div class="lok-search-box">
    <i class="fa fa-search" style="color:#94a3b8;"></i>
    <input type="text" id="lokSearch" placeholder="Cari nama lokasi / OPD..." />
</div>

<div id="lokFeed" class="lok-feed"></div>
<div id="lokLoading" class="lk-state"><i class="fa fa-circle-o-notch fa-spin"></i> Memuat data lokasi...</div>
<div id="lokEmpty" class="lk-state">Data lokasi tidak ditemukan.</div>

<!-- BOTTOM SHEET UBAH PEJABAT LOKASI -->
<div id="lokSheet" class="ls-backdrop" role="dialog" aria-modal="true">
    <div class="ls-sheet">
        <div class="ls-handle"></div>
        <div class="ls-head">
            <div>
                <h3 id="lsLokName">-</h3>
                <small>Ubah Kepala OPD, Bendahara, &amp; Pengurus Barang</small>
            </div>
            <button type="button" id="lsClose" class="ls-close" aria-label="Tutup">&times;</button>
        </div>

        <input type="hidden" id="ls_id_lokasi" value="" />
        <input type="hidden" id="ls_kepala_id" value="" />
        <input type="hidden" id="ls_bendahara_id" value="" />
        <input type="hidden" id="ls_pengurus_id" value="" />

        <div class="ls-role-card" data-role-card="kepala">
            <div class="ls-rc-top">
                <div>
                    <div class="ls-rc-lbl">Kepala OPD</div>
                    <div id="lsKepalaNama" class="ls-rc-val">Belum ditetapkan</div>
                </div>
                <button type="button" class="ls-pick-btn" data-pick-role="kepala"><i class="fa fa-user"></i> Pilih</button>
            </div>
        </div>

        <div class="ls-role-card" data-role-card="bendahara">
            <div class="ls-rc-top">
                <div>
                    <div class="ls-rc-lbl">Bendahara</div>
                    <div id="lsBendaharaNama" class="ls-rc-val">Belum ditetapkan</div>
                </div>
                <button type="button" class="ls-pick-btn" data-pick-role="bendahara"><i class="fa fa-user"></i> Pilih</button>
            </div>
        </div>

        <div class="ls-role-card" data-role-card="pengurus">
            <div class="ls-rc-top">
                <div>
                    <div class="ls-rc-lbl">Pengurus Barang</div>
                    <div id="lsPengurusNama" class="ls-rc-val">Belum ditetapkan</div>
                </div>
                <button type="button" class="ls-pick-btn" data-pick-role="pengurus"><i class="fa fa-user"></i> Pilih</button>
            </div>
        </div>

        <!-- Picker Pegawai bersama untuk role yang sedang dipilih -->
        <div id="lsPickerBox" class="ls-picker-box">
            <div style="font-size:11.5px; font-weight:800; color:#1d4ed8; margin-bottom:6px;">
                Pilih Pegawai untuk: <span id="lsPickerRoleTitle">-</span>
            </div>
            <input type="text" id="lsPegSearch" class="ls-picker-search" placeholder="Ketik nama pegawai atau NIP..." />
            <div id="lsPegList" class="ls-picker-list"></div>
        </div>

        <div class="ls-actions">
            <button type="button" id="lsCancel" class="ls-cancel">Batal</button>
            <button type="button" id="lsSaveBtn" class="ls-save"><i class="fa fa-save"></i> Simpan Pejabat</button>
        </div>
    </div>
</div>

<script>
    (function($) {
        var csrfName = '<?= $this->security->get_csrf_token_name() ?>';
        var csrfHash = '<?= $this->security->get_csrf_hash() ?>';
        var lokCache = [];
        var activeRole = '';
        var searchTimer = null;
        var pegTimer = null;

        function esc(str) {
            return $('<div>').text(str == null ? '' : String(str)).html();
        }

        function fetchLokasi(q) {
            $('#lokFeed').empty();
            $('#lokEmpty').hide();
            $('#lokLoading').show();

            var payload = { fsearch: q || '' };
            payload[csrfName] = csrfHash;

            $.ajax({
                url: '<?= site_url('mobile/getLokasiFeed') ?>',
                type: 'POST',
                dataType: 'json',
                data: payload,
                success: function(res) {
                    $('#lokLoading').hide();
                    lokCache = (res && res.items) ? res.items : [];
                    if (lokCache.length === 0) {
                        $('#lokEmpty').show();
                        return;
                    }
                    var html = '';
                    for (var i = 0; i < lokCache.length; i++) {
                        var l = lokCache[i];
                        html += '<article class="lok-card">'
                            + '<div class="lk-title">' + esc(l.nama_lokasi) + '</div>'
                            + (l.kode_sipd ? '<div class="lk-code">Kode SIPD: ' + esc(l.kode_sipd) + '</div>' : '')
                            + '<div class="lk-roles">'
                                + '<div class="lk-role-row"><span class="lk-role-lbl">Kepala OPD</span><span class="lk-role-val">' + esc(l.kepala_nama) + '</span></div>'
                                + '<div class="lk-role-row"><span class="lk-role-lbl">Bendahara</span><span class="lk-role-val">' + esc(l.bendahara_nama) + '</span></div>'
                                + '<div class="lk-role-row"><span class="lk-role-lbl">Pengurus Barang</span><span class="lk-role-val">' + esc(l.pengurus_nama) + '</span></div>'
                            + '</div>'
                            + '<button type="button" class="lk-edit-btn js-lok-edit" data-idx="' + i + '"><i class="fa fa-pencil"></i> Ubah Pejabat Lokasi</button>'
                        + '</article>';
                    }
                    $('#lokFeed').html(html);
                },
                error: function() {
                    $('#lokLoading').hide();
                    $('#lokEmpty').show().text('Gagal memuat data lokasi.');
                }
            });
        }

        function loadPegOptions(q) {
            $('#lsPegList').html('<div style="padding:10px; text-align:center; font-size:12px; color:#64748b;"><i class="fa fa-spinner fa-spin"></i> Memuat pegawai...</div>');
            var payload = { q: q || '' };
            payload[csrfName] = csrfHash;

            $.ajax({
                url: '<?= site_url('mobile/getPegawaiList') ?>',
                type: 'POST',
                dataType: 'json',
                data: payload,
                success: function(res) {
                    var list = (res && res.items) ? res.items : [];
                    var html = '<div class="ls-peg-opt" data-peg-id="" data-peg-nama="Belum ditetapkan"><strong style="color:#dc2626;">— Kosongkan Pejabat —</strong></div>';
                    for (var i = 0; i < list.length; i++) {
                        var p = list[i];
                        var sub = [p.nip, p.jabatan].filter(Boolean).join(' · ');
                        html += '<div class="ls-peg-opt" data-peg-id="' + esc(p.id) + '" data-peg-nama="' + esc(p.nama) + '">'
                            + '<strong>' + esc(p.nama) + '</strong>'
                            + (sub ? '<span>' + esc(sub) + '</span>' : '')
                        + '</div>';
                    }
                    $('#lsPegList').html(html);
                }
            });
        }

        function openLokSheet(idx) {
            var l = lokCache[idx];
            if (!l) return;
            activeRole = '';
            $('.ls-role-card').removeClass('active');
            $('#lsPickerBox').hide();

            $('#lsLokName').text(l.nama_lokasi);
            $('#ls_id_lokasi').val(l.id_master_lokasi);
            $('#ls_kepala_id').val(l.kepala_id);
            $('#ls_bendahara_id').val(l.bendahara_id);
            $('#ls_pengurus_id').val(l.pengurus_barang_id);

            $('#lsKepalaNama').text(l.kepala_nama);
            $('#lsBendaharaNama').text(l.bendahara_nama);
            $('#lsPengurusNama').text(l.pengurus_nama);

            $('#lokSheet').addClass('open');
        }

        function closeLokSheet() {
            $('#lokSheet').removeClass('open');
            $('#lsPickerBox').hide();
        }

        $('#lokFeed').on('click', '.js-lok-edit', function() {
            openLokSheet(parseInt($(this).data('idx'), 10));
        });

        $('#lsClose, #lsCancel').on('click', closeLokSheet);
        $('#lokSheet').on('click', function(e) {
            if (e.target === this) closeLokSheet();
        });

        $('.ls-pick-btn').on('click', function() {
            activeRole = $(this).data('pick-role');
            $('.ls-role-card').removeClass('active');
            $('.ls-role-card[data-role-card="' + activeRole + '"]').addClass('active');

            var titleMap = { kepala: 'Kepala OPD', bendahara: 'Bendahara', pengurus: 'Pengurus Barang' };
            $('#lsPickerRoleTitle').text(titleMap[activeRole] || '-');
            $('#lsPegSearch').val('');
            $('#lsPickerBox').show();
            loadPegOptions('');
        });

        $('#lsPegSearch').on('input', function() {
            var q = $(this).val().trim();
            clearTimeout(pegTimer);
            pegTimer = setTimeout(function() {
                loadPegOptions(q);
            }, 300);
        });

        $('#lsPegList').on('click', '.ls-peg-opt', function() {
            var pid = String($(this).attr('data-peg-id') || '');
            var pnm = String($(this).attr('data-peg-nama') || 'Belum ditetapkan');
            if (activeRole === 'kepala') {
                $('#ls_kepala_id').val(pid);
                $('#lsKepalaNama').text(pnm);
            } else if (activeRole === 'bendahara') {
                $('#ls_bendahara_id').val(pid);
                $('#lsBendaharaNama').text(pnm);
            } else if (activeRole === 'pengurus') {
                $('#ls_pengurus_id').val(pid);
                $('#lsPengurusNama').text(pnm);
            }
            $('#lsPickerBox').hide();
            $('.ls-role-card').removeClass('active');
        });

        $('#lsSaveBtn').on('click', function() {
            var $btn = $(this);
            var orig = $btn.html();
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');

            var payload = {
                id_master_lokasi: $('#ls_id_lokasi').val(),
                kepala_id: $('#ls_kepala_id').val(),
                bendahara_id: $('#ls_bendahara_id').val(),
                pengurus_barang_id: $('#ls_pengurus_id').val()
            };
            payload[csrfName] = csrfHash;

            $.ajax({
                url: '<?= site_url('mobile/updateLokasiPejabat') ?>',
                type: 'POST',
                dataType: 'json',
                data: payload,
                success: function(res) {
                    if (res && res.success) {
                        closeLokSheet();
                        fetchLokasi($('#lokSearch').val().trim());
                        if (typeof swal === 'function') {
                            swal({ title: 'Berhasil!', text: res.message, type: 'success', timer: 1300, showConfirmButton: false });
                        }
                    } else if (typeof swal === 'function') {
                        swal({ title: 'Gagal', text: (res && res.message) ? res.message : 'Gagal menyimpan.', type: 'error', confirmButtonColor: '#0b2d52' });
                    }
                },
                error: function() {
                    if (typeof swal === 'function') {
                        swal({ title: 'Error', text: 'Terjadi kesalahan koneksi.', type: 'error', confirmButtonColor: '#0b2d52' });
                    }
                },
                complete: function() {
                    $btn.prop('disabled', false).html(orig);
                }
            });
        });

        $('#lokSearch').on('input', function() {
            var q = $(this).val().trim();
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function() {
                fetchLokasi(q);
            }, 350);
        });

        fetchLokasi('');
    })(jQuery);
</script>

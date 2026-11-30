<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mobile extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(['DashboardModel']);
    }

    /**
     * Render view di dalam Mobile App Shell (terpisah penuh dari template desktop Metronic)
     */
    private function _render_mobile($view, $data = array(), $active_tab = 'home', $page_title = 'E-BMD Mobile')
    {
        $user = isset($this->data['user']) ? $this->data['user'] : null;
        $display_name = 'Pengguna';
        if ($user) {
            $full = trim((string) ($user->first_name ?? '') . ' ' . (string) ($user->last_name ?? ''));
            $display_name = $full !== '' ? $full : ($user->username ?? ($user->email ?? 'Pengguna'));
        }

        $shell_data = array_merge($data, array(
            'page_title'   => $page_title,
            'active_tab'   => $active_tab,
            'user_info'    => $user,
            'display_name' => $display_name,
            'wilayah_id'   => isset($this->jwt->wilayah_id) ? $this->jwt->wilayah_id : '',
            'content_view' => $view,
        ));

        $this->load->view('mobile/layout/app_shell', $shell_data);
    }

    /**
     * Hitung ringkasan KIB A-E
     */
    private function _get_kib_summary()
    {
        $wilayahId = isset($this->jwt->wilayah_id) ? $this->jwt->wilayah_id : '1';
        $ttlkiba = $this->DashboardModel->getTtlKibA($wilayahId);
        $ttlkibb = $this->DashboardModel->getTtlKibB($wilayahId);
        $ttlkibc = $this->DashboardModel->getTtlKibC($wilayahId);
        $ttlkibd = $this->DashboardModel->getTtlKibD($wilayahId);
        $ttlkibe = $this->DashboardModel->getTtlKibE($wilayahId);

        $val_a = isset($ttlkiba->total) ? (float) $ttlkiba->total : 0;
        $val_b = isset($ttlkibb->total) ? (float) $ttlkibb->total : 0;
        $val_c = isset($ttlkibc->total) ? (float) $ttlkibc->total : 0;
        $val_d = isset($ttlkibd->total) ? (float) $ttlkibd->total : 0;
        $val_e = isset($ttlkibe->total) ? (float) $ttlkibe->total : 0;
        $total = $val_a + $val_b + $val_c + $val_d + $val_e;

        return array(
            'val_a' => $val_a,
            'val_b' => $val_b,
            'val_c' => $val_c,
            'val_d' => $val_d,
            'val_e' => $val_e,
            'total' => $total,
            'pct_a' => $total > 0 ? round(($val_a / $total) * 100, 1) : 0,
            'pct_b' => $total > 0 ? round(($val_b / $total) * 100, 1) : 0,
            'pct_c' => $total > 0 ? round(($val_c / $total) * 100, 1) : 0,
            'pct_d' => $total > 0 ? round(($val_d / $total) * 100, 1) : 0,
            'pct_e' => $total > 0 ? round(($val_e / $total) * 100, 1) : 0,
        );
    }

    /**
     * Format 1 item kendaraan STNK menjadi JSON terstruktur untuk mobile
     */
    private function _format_stnk_row($d)
    {
        $nama_pegawai = (string) ($d->nama_pegawai ?? '');
        $merk         = (string) ($d->merk ?? '');
        $tipe         = (string) ($d->tipe ?? '');
        $kapasitas    = (string) ($d->kapasitas_mesin ?? '');
        $warna        = (string) ($d->warna ?? '');
        $no_rangka    = (string) ($d->nomor_rangka ?? '');
        $no_mesin     = (string) ($d->nomor_mesin ?? '');
        $nopol        = (string) ($d->nomor_polisi ?? '');
        $telepon      = trim((string) ($d->telepon ?? ''));

        $wa_url = '';
        if ($telepon !== '') {
            $wa_url = 'https://wa.me/' . $telepon . '?text=*INFORMASI%20PERPANJANGAN%20STNK*'
                . '%0AKEPADA%20%3A%20' . rawurlencode(ucwords($nama_pegawai))
                . '%0ATanggal%20STNK%20Tahunan%20%3A%20' . rawurlencode((string) tglid($d->tgl_stnk_tahunan))
                . '%0ATanggal%20STNK%205%20Tahunan%20%3A%20' . rawurlencode((string) tglid($d->tgl_stnk_lima_tahunan))
                . '%0ANOPOL%20%3A%20*' . rawurlencode($nopol) . '*'
                . '%0AMERK%20%3A%20' . rawurlencode(ucwords($merk))
                . '%0ATIPE%20%3A%20' . rawurlencode(ucwords($tipe))
                . '%0AKAPASITAS%20MESIN%20%3A%20' . rawurlencode(ucwords($kapasitas))
                . '%0AWARNA%20%3A%20' . rawurlencode(ucwords($warna))
                . '%0ANOMOR%20RANGKA%20%3A%20' . rawurlencode(ucwords($no_rangka))
                . '%0ANOMOR%20MESIN%20%3A%20' . rawurlencode(ucwords($no_mesin))
                . '%0A_*MOHON%20PERHATIANNYA%20SEGERA%20MENYERAHKAN%20SURAT-SURAT%20KENDARAAN%20KEPADA%20PENGURUS%20BARANG%20AGAR%20DILAKUKAN%20PROSES%20PERPANJANGAN.%20TERIMA%20KASIH*_';
        }

        $s1 = isset($d->selisih_tahunan) ? (int) $d->selisih_tahunan : 0;
        $s5 = isset($d->selisih_lima_tahunan) ? (int) $d->selisih_lima_tahunan : 0;

        return array(
            'id'                   => $d->id_data_alat_angkutan ?? '',
            'nama'                 => (string) ($d->nama_alat_angkutan ?? '-'),
            'merk'                 => $merk,
            'tipe'                 => $tipe,
            'nopol'                => $nopol !== '' ? $nopol : '-',
            'pegawai'              => $nama_pegawai !== '' ? $nama_pegawai : 'Belum ditetapkan',
            'tgl_tahunan'          => (string) convertDate($d->tgl_stnk_tahunan),
            'selisih_tahunan'      => $s1,
            'tgl_lima_tahunan'     => (string) convertDate($d->tgl_stnk_lima_tahunan),
            'selisih_lima_tahunan' => $s5,
            'is_overdue'           => ($s1 >= 0 || $s5 >= 0),
            'wa_url'               => $wa_url,
        );
    }

    /**
     * Tab 1: Beranda Mobile
     */
    public function index()
    {
        $data = array();
        $data['kib'] = $this->_get_kib_summary();

        // Ambil 5 kendaraan STNK paling mendesak langsung dari server (tanpa extra AJAX di awal)
        $_POST['start']  = 0;
        $_POST['length'] = 5;
        $stnk = $this->DashboardModel->getDataPerpanjanganStnk();
        $urgent = array();
        if (!empty($stnk['rows'])) {
            foreach ($stnk['rows'] as $row) {
                $urgent[] = $this->_format_stnk_row($row);
            }
        }
        $data['stnk_urgent'] = $urgent;
        $data['stnk_total']  = (int) ($stnk['total_rows'] ?? 0);

        $this->_render_mobile('mobile/v_dashboard', $data, 'home', 'Beranda · E-BMD Mobile');
    }

    /**
     * Tab 2: Aset KIB A-E
     */
    public function aset()
    {
        $data = array();
        $data['kib'] = $this->_get_kib_summary();
        $this->_render_mobile('mobile/v_aset', $data, 'aset', 'Data Aset KIB · E-BMD Mobile');
    }

    /**
     * Registry konfigurasi seluruh sub-jenis aset KIB A-E untuk tampilan mobile
     */
    private function _get_aset_registry()
    {
        return array(
            'tanah' => array(
                'kib'         => 'KIB A',
                'title'       => 'Data Tanah',
                'icon'        => 'fa-map-o',
                'color'       => '#059669',
                'bg'          => '#ecfdf5',
                'table'       => 'data_tanah',
                'pk'          => 'id_data_tanah',
                'code_col'    => 'kode_tanah',
                'name_col'    => 'nama_tanah',
                'sub_col'     => 'letak',
                'search_cols' => array('kode_tanah', 'nama_tanah', 'no_register', 'letak', 'no_sertifikat', 'penggunaan'),
                'details'     => array(
                    'no_register'   => 'No. Register',
                    'letak'         => 'Letak / Alamat',
                    'luas_tanah'    => 'Luas Tanah (m²)',
                    'no_sertifikat' => 'No. Sertifikat',
                    'penggunaan'    => 'Penggunaan',
                    'pemilik'       => 'Pemilik',
                    'asal_usul'     => 'Asal Usul',
                    'tahun_perolehan' => 'Tahun Perolehan',
                    'keterangan'    => 'Keterangan',
                ),
            ),
            'kendaraan' => array(
                'kib'         => 'KIB B',
                'title'       => 'Alat Angkutan / Kendaraan',
                'icon'        => 'fa-car',
                'color'       => '#2563eb',
                'bg'          => '#eff6ff',
                'table'       => 'data_alat_angkutan',
                'pk'          => 'id_data_alat_angkutan',
                'code_col'    => 'kode_alat_angkutan',
                'name_col'    => 'nama_alat_angkutan',
                'sub_col'     => 'nomor_polisi',
                'search_cols' => array('kode_alat_angkutan', 'nama_alat_angkutan', 'merk', 'tipe', 'nomor_polisi', 'nomor_bpkb'),
                'details'     => array(
                    'nomor_polisi'    => 'Nomor Polisi',
                    'merk'            => 'Merk',
                    'tipe'            => 'Tipe',
                    'warna'           => 'Warna',
                    'kapasitas_mesin' => 'Kapasitas Mesin',
                    'nomor_rangka'    => 'No. Rangka',
                    'nomor_mesin'     => 'No. Mesin',
                    'nomor_bpkb'      => 'No. BPKB',
                    'tahun_perolehan' => 'Tahun Perolehan',
                    'asal_usul'       => 'Asal Usul',
                ),
            ),
            'komputer' => array(
                'kib'         => 'KIB B',
                'title'       => 'Data Komputer',
                'icon'        => 'fa-laptop',
                'color'       => '#2563eb',
                'bg'          => '#eff6ff',
                'table'       => 'data_komputer',
                'pk'          => 'id_data_komputer',
                'code_col'    => 'kode_komputer',
                'name_col'    => 'nama_komputer',
                'sub_col'     => 'merk',
                'search_cols' => array('kode_komputer', 'nama_komputer', 'no_register', 'merk', 'tipe'),
                'details'     => array(
                    'no_register'     => 'No. Register',
                    'merk'            => 'Merk',
                    'tipe'            => 'Tipe',
                    'bahan'           => 'Bahan',
                    'tahun_perolehan' => 'Tahun Perolehan',
                    'asal_usul'       => 'Asal Usul',
                    'keterangan'      => 'Keterangan',
                ),
            ),
            'alat_kantor' => array(
                'kib'         => 'KIB B',
                'title'       => 'Alat Kantor & Rumah Tangga',
                'icon'        => 'fa-print',
                'color'       => '#2563eb',
                'bg'          => '#eff6ff',
                'table'       => 'data_alat_kantor',
                'pk'          => 'id_data_alat_kantor',
                'code_col'    => 'kode_alat_kantor',
                'name_col'    => 'nama_alat_kantor',
                'sub_col'     => 'merk',
                'search_cols' => array('kode_alat_kantor', 'nama_alat_kantor', 'no_register', 'merk', 'tipe'),
                'details'     => array(
                    'no_register'     => 'No. Register',
                    'merk'            => 'Merk',
                    'tipe'            => 'Tipe',
                    'bahan'           => 'Bahan',
                    'tahun_perolehan' => 'Tahun Perolehan',
                    'asal_usul'       => 'Asal Usul',
                    'keterangan'      => 'Keterangan',
                ),
            ),
            'alat_kedokteran' => array(
                'kib'         => 'KIB B',
                'title'       => 'Alat Kedokteran',
                'icon'        => 'fa-medkit',
                'color'       => '#2563eb',
                'bg'          => '#eff6ff',
                'table'       => 'data_alat_kedokteran',
                'pk'          => 'id_data_alat_kedokteran',
                'code_col'    => 'kode_alat_kedokteran',
                'name_col'    => 'nama_alat_kedokteran',
                'sub_col'     => 'merk',
                'search_cols' => array('kode_alat_kedokteran', 'nama_alat_kedokteran', 'no_register', 'merk', 'tipe'),
                'details'     => array(
                    'no_register'     => 'No. Register',
                    'merk'            => 'Merk',
                    'tipe'            => 'Tipe',
                    'bahan'           => 'Bahan',
                    'tahun_perolehan' => 'Tahun Perolehan',
                    'asal_usul'       => 'Asal Usul',
                    'keterangan'      => 'Keterangan',
                ),
            ),
            'alat_besar' => array(
                'kib'         => 'KIB B',
                'title'       => 'Alat Besar',
                'icon'        => 'fa-cogs',
                'color'       => '#2563eb',
                'bg'          => '#eff6ff',
                'table'       => 'data_alat_besar',
                'pk'          => 'id_data_alat_besar',
                'code_col'    => 'kode_alat_besar',
                'name_col'    => 'nama_alat_besar',
                'sub_col'     => 'merk',
                'search_cols' => array('kode_alat_besar', 'nama_alat_besar', 'no_register', 'merk', 'tipe'),
                'details'     => array(
                    'no_register'     => 'No. Register',
                    'merk'            => 'Merk',
                    'tipe'            => 'Tipe',
                    'tahun_pembuatan' => 'Tahun Pembuatan',
                    'tahun_perolehan' => 'Tahun Perolehan',
                    'asal_usul'       => 'Asal Usul',
                    'keterangan'      => 'Keterangan',
                ),
            ),
            'gedung' => array(
                'kib'         => 'KIB C',
                'title'       => 'Gedung & Bangunan',
                'icon'        => 'fa-building-o',
                'color'       => '#d97706',
                'bg'          => '#fffbeb',
                'table'       => 'data_bangunan_gedung',
                'pk'          => 'id_data_bangunan_gedung',
                'code_col'    => 'kode_bangunan_gedung',
                'name_col'    => 'nama_bangunan_gedung',
                'sub_col'     => 'letak',
                'search_cols' => array('kode_bangunan_gedung', 'nama_bangunan_gedung', 'no_register', 'letak'),
                'details'     => array(
                    'no_register'     => 'No. Register',
                    'letak'           => 'Letak / Alamat',
                    'luas_bangunan'   => 'Luas Bangunan (m²)',
                    'luas_tanah'      => 'Luas Tanah (m²)',
                    'kontruksi'       => 'Konstruksi',
                    'tingkat'         => 'Tingkat',
                    'tahun_perolehan' => 'Tahun Perolehan',
                    'asal_usul'       => 'Asal Usul',
                    'keterangan'      => 'Keterangan',
                ),
            ),
            'monumen' => array(
                'kib'         => 'KIB C',
                'title'       => 'Bangunan Monumen',
                'icon'        => 'fa-university',
                'color'       => '#d97706',
                'bg'          => '#fffbeb',
                'table'       => 'data_monumen',
                'pk'          => 'id_data_monumen',
                'code_col'    => 'kode_monumen',
                'name_col'    => 'nama_monumen',
                'sub_col'     => 'letak',
                'search_cols' => array('kode_monumen', 'nama_monumen', 'no_register', 'letak'),
                'details'     => array(
                    'no_register'     => 'No. Register',
                    'letak'           => 'Letak',
                    'luas_tanah'      => 'Luas Tanah',
                    'luas_bangunan'   => 'Luas Bangunan',
                    'tahun_perolehan' => 'Tahun Perolehan',
                    'asal_usul'       => 'Asal Usul',
                    'keterangan'      => 'Keterangan',
                ),
            ),
            'jalan' => array(
                'kib'         => 'KIB D',
                'title'       => 'Data Jalan',
                'icon'        => 'fa-road',
                'color'       => '#7c3aed',
                'bg'          => '#f5f3ff',
                'table'       => 'data_jalan',
                'pk'          => 'id_data_jalan',
                'code_col'    => 'kode_jalan',
                'name_col'    => 'nama_jalan',
                'sub_col'     => 'letak',
                'search_cols' => array('kode_jalan', 'nama_jalan', 'no_register', 'letak'),
                'details'     => array(
                    'no_register'     => 'No. Register',
                    'letak'           => 'Letak',
                    'panjang_ruas'    => 'Panjang Ruas',
                    'tahun_pembuatan' => 'Tahun Pembuatan',
                    'tahun_perolehan' => 'Tahun Perolehan',
                    'asal_usul'       => 'Asal Usul',
                    'keterangan'      => 'Keterangan',
                ),
            ),
            'jembatan' => array(
                'kib'         => 'KIB D',
                'title'       => 'Data Jembatan',
                'icon'        => 'fa-exchange',
                'color'       => '#7c3aed',
                'bg'          => '#f5f3ff',
                'table'       => 'data_jembatan',
                'pk'          => 'id_data_jembatan',
                'code_col'    => 'kode_jembatan',
                'name_col'    => 'nama_jembatan',
                'sub_col'     => 'letak',
                'search_cols' => array('kode_jembatan', 'nama_jembatan', 'no_register', 'letak'),
                'details'     => array(
                    'no_register'     => 'No. Register',
                    'letak'           => 'Letak',
                    'panjang'         => 'Panjang',
                    'tahun_perolehan' => 'Tahun Perolehan',
                    'asal_usul'       => 'Asal Usul',
                    'keterangan'      => 'Keterangan',
                ),
            ),
            'jaringan' => array(
                'kib'         => 'KIB D',
                'title'       => 'Data Jaringan',
                'icon'        => 'fa-sitemap',
                'color'       => '#7c3aed',
                'bg'          => '#f5f3ff',
                'table'       => 'data_jaringan',
                'pk'          => 'id_data_jaringan',
                'code_col'    => 'kode_jaringan',
                'name_col'    => 'nama_jaringan',
                'sub_col'     => 'letak',
                'search_cols' => array('kode_jaringan', 'nama_jaringan', 'no_register', 'letak'),
                'details'     => array(
                    'no_register'     => 'No. Register',
                    'letak'           => 'Letak',
                    'bahan'           => 'Bahan',
                    'panjang'         => 'Panjang',
                    'tahun_perolehan' => 'Tahun Perolehan',
                    'asal_usul'       => 'Asal Usul',
                    'keterangan'      => 'Keterangan',
                ),
            ),
            'instalasi' => array(
                'kib'         => 'KIB D',
                'title'       => 'Data Instalasi',
                'icon'        => 'fa-plug',
                'color'       => '#7c3aed',
                'bg'          => '#f5f3ff',
                'table'       => 'data_instalasi',
                'pk'          => 'id_data_instalasi',
                'code_col'    => 'kode_instalasi',
                'name_col'    => 'nama_instalasi',
                'sub_col'     => 'letak',
                'search_cols' => array('kode_instalasi', 'nama_instalasi', 'no_register', 'letak'),
                'details'     => array(
                    'no_register'     => 'No. Register',
                    'letak'           => 'Letak',
                    'kontruksi'       => 'Konstruksi',
                    'bahan'           => 'Bahan',
                    'tahun_perolehan' => 'Tahun Perolehan',
                    'asal_usul'       => 'Asal Usul',
                    'keterangan'      => 'Keterangan',
                ),
            ),
            'buku' => array(
                'kib'         => 'KIB E',
                'title'       => 'Buku & Perpustakaan',
                'icon'        => 'fa-book',
                'color'       => '#db2777',
                'bg'          => '#fdf2f8',
                'table'       => 'data_buku',
                'pk'          => 'id_data_buku',
                'code_col'    => 'kode_buku',
                'name_col'    => 'nama_buku',
                'sub_col'     => 'judul',
                'search_cols' => array('kode_buku', 'nama_buku', 'no_register', 'judul'),
                'details'     => array(
                    'no_register'     => 'No. Register',
                    'judul'           => 'Judul',
                    'tahun_pembuatan' => 'Tahun Terbit',
                    'tahun_perolehan' => 'Tahun Perolehan',
                    'asal_usul'       => 'Asal Usul',
                    'keterangan'      => 'Keterangan',
                ),
            ),
            'kesenian' => array(
                'kib'         => 'KIB E',
                'title'       => 'Barang Kesenian / Kebudayaan',
                'icon'        => 'fa-picture-o',
                'color'       => '#db2777',
                'bg'          => '#fdf2f8',
                'table'       => 'data_barang_kesenian',
                'pk'          => 'id_data_barang_kesenian',
                'code_col'    => 'kode_barang_kesenian',
                'name_col'    => 'nama_barang_kesenian',
                'sub_col'     => 'merk',
                'search_cols' => array('kode_barang_kesenian', 'nama_barang_kesenian', 'no_register', 'merk', 'tipe'),
                'details'     => array(
                    'no_register'     => 'No. Register',
                    'merk'            => 'Merk',
                    'tipe'            => 'Tipe',
                    'bahan'           => 'Bahan',
                    'tahun_perolehan' => 'Tahun Perolehan',
                    'asal_usul'       => 'Asal Usul',
                    'keterangan'      => 'Keterangan',
                ),
            ),
        );
    }

    /**
     * Halaman daftar aset khusus mobile per sub-jenis KIB (tanpa redirect ke desktop)
     */
    public function aset_list($jenis = 'tanah')
    {
        $registry = $this->_get_aset_registry();
        if (!isset($registry[$jenis])) {
            redirect('mobile/aset');
            return;
        }

        $cfg = $registry[$jenis];
        $wilayahId = isset($this->jwt->wilayah_id) ? $this->jwt->wilayah_id : '1';

        $where_sql = '';
        if ($wilayahId != '1') {
            $where_sql = ' WHERE kode_lokasi = ' . $this->db->escape($wilayahId);
        }

        $summary = $this->db->query("SELECT COUNT(*) AS jml, COALESCE(SUM(nilai_perolehan), 0) AS total_nilai FROM {$cfg['table']}{$where_sql}")->row();

        $data = array(
            'jenis'       => $jenis,
            'cfg'         => $cfg,
            'total_items' => $summary ? (int) $summary->jml : 0,
            'total_nilai' => $summary ? (float) $summary->total_nilai : 0,
        );

        $this->_render_mobile('mobile/v_aset_list', $data, 'aset', $cfg['kib'] . ' · ' . $cfg['title']);
    }

    /**
     * Endpoint JSON feed daftar aset khusus mobile
     */
    public function getAsetFeed($jenis = 'tanah')
    {
        $registry = $this->_get_aset_registry();
        if (!isset($registry[$jenis])) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array('success' => false, 'total' => 0, 'items' => array())));
            return;
        }

        $cfg       = $registry[$jenis];
        $wilayahId = isset($this->jwt->wilayah_id) ? $this->jwt->wilayah_id : '1';
        $start     = max(0, (int) $this->input->post('start'));
        $length    = (int) $this->input->post('length');
        if ($length <= 0) {
            $length = 20;
        }
        $fsearch = trim((string) $this->input->post('fsearch'));

        $where = array();
        if ($wilayahId != '1') {
            $where[] = 'a.kode_lokasi = ' . $this->db->escape($wilayahId);
        }

        if ($fsearch !== '' && !empty($cfg['search_cols'])) {
            $kw = $this->db->escape_like_str(strtolower($fsearch));
            $likes = array();
            foreach ($cfg['search_cols'] as $col) {
                $likes[] = "LOWER(COALESCE(a.{$col}, '')) LIKE '%{$kw}%'";
            }
            $likes[] = "LOWER(COALESCE(p.nama_pegawai, '')) LIKE '%{$kw}%'";
            $likes[] = "LOWER(COALESCE(r.nama_ruangan, '')) LIKE '%{$kw}%'";
            $where[] = '(' . implode(' OR ', $likes) . ')';
        }

        $where_sql = count($where) > 0 ? (' WHERE ' . implode(' AND ', $where)) : '';

        $count_row = $this->db->query(
            "SELECT COUNT(*) AS cnt FROM {$cfg['table']} a "
            . "LEFT JOIN pegawai p ON p.id_pegawai = a.pegawai_id "
            . "LEFT JOIN master_ruangan r ON r.id_master_ruangan = a.ruangan_id"
            . "{$where_sql}"
        )->row();
        $total     = $count_row ? (int) $count_row->cnt : 0;

        $rows = $this->db->query(
            "SELECT a.*, p.nama_pegawai AS _pegawai_nama, p.nip AS _pegawai_nip, r.nama_ruangan AS _ruangan_nama "
            . "FROM {$cfg['table']} a "
            . "LEFT JOIN pegawai p ON p.id_pegawai = a.pegawai_id "
            . "LEFT JOIN master_ruangan r ON r.id_master_ruangan = a.ruangan_id"
            . "{$where_sql} "
            . "ORDER BY CAST(COALESCE(a.tahun_perolehan, 0) AS UNSIGNED) DESC, a.{$cfg['pk']} DESC "
            . "LIMIT {$start}, {$length}"
        )->result();

        $items = array();
        foreach ($rows as $r) {
            $code_col = $cfg['code_col'];
            $name_col = $cfg['name_col'];
            $sub_col  = $cfg['sub_col'];

            $details = array();
            foreach ($cfg['details'] as $col => $label) {
                $val = isset($r->$col) && trim((string) $r->$col) !== '' ? (string) $r->$col : '-';
                $details[] = array('label' => $label, 'value' => $val);
            }

            $nilai    = isset($r->nilai_perolehan) ? (float) $r->nilai_perolehan : 0;
            $peg_nama = isset($r->_pegawai_nama) && trim((string) $r->_pegawai_nama) !== '' ? trim((string) $r->_pegawai_nama) : '';
            $ruang_nm = isset($r->_ruangan_nama) && trim((string) $r->_ruangan_nama) !== '' ? trim((string) $r->_ruangan_nama) : '';

            $item = array(
                'id'           => isset($r->{$cfg['pk']}) ? $r->{$cfg['pk']} : '',
                'code'         => isset($r->$code_col) && $r->$code_col !== '' ? (string) $r->$code_col : '-',
                'name'         => isset($r->$name_col) && $r->$name_col !== '' ? (string) $r->$name_col : 'Tanpa Nama',
                'subtitle'     => isset($r->$sub_col) && trim((string) $r->$sub_col) !== '' ? (string) $r->$sub_col : '-',
                'tahun'        => isset($r->tahun_perolehan) && $r->tahun_perolehan !== '' ? (string) $r->tahun_perolehan : '-',
                'register'     => isset($r->no_register) && $r->no_register !== '' ? (string) $r->no_register : '',
                'nilai'        => $nilai,
                'nilai_fmt'    => 'Rp ' . number_format($nilai, 0, ',', '.'),
                'coords_url'   => isset($r->url_kordinat) && trim((string) $r->url_kordinat) !== '' ? trim((string) $r->url_kordinat) : '',
                'pegawai_id'   => isset($r->pegawai_id) ? (int) $r->pegawai_id : 0,
                'pegawai_nama' => $peg_nama !== '' ? $peg_nama : 'Belum ditetapkan',
                'ruangan_id'   => isset($r->ruangan_id) ? (int) $r->ruangan_id : 0,
                'ruangan_nama' => $ruang_nm !== '' ? $ruang_nm : 'Belum ditetapkan',
                'details'      => $details,
            );

            if ($jenis === 'kendaraan') {
                $fb = isset($r->gambar_barang_img) ? trim((string) $r->gambar_barang_img) : '';
                $fs = isset($r->gambar_stnk_img) ? trim((string) $r->gambar_stnk_img) : '';
                $fk = isset($r->gambar_bpkb_img) ? trim((string) $r->gambar_bpkb_img) : '';
                $fq = isset($r->qrcode) ? trim((string) $r->qrcode) : '';

                $item['img_barang'] = ($fb !== '' && is_file(FCPATH . 'uploads/data_alat_angkutan_gambar_barang/' . $fb))
                    ? base_url('uploads/data_alat_angkutan_gambar_barang/' . $fb) : '';
                $item['img_stnk'] = ($fs !== '' && is_file(FCPATH . 'uploads/data_alat_angkutan_gambar_barang/' . $fs))
                    ? base_url('uploads/data_alat_angkutan_gambar_barang/' . $fs) : '';
                $item['img_bpkb'] = ($fk !== '' && is_file(FCPATH . 'uploads/data_alat_angkutan_gambar_barang/' . $fk))
                    ? base_url('uploads/data_alat_angkutan_gambar_barang/' . $fk) : '';
                $item['img_qr'] = ($fq !== '' && is_file(FCPATH . 'uploads/qrbarang/' . $fq))
                    ? base_url('uploads/qrbarang/' . $fq) : '';
            }

            $items[] = $item;
        }

        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'success' => true,
            'total'   => $total,
            'items'   => $items,
        )));
    }

    /**
     * Cari daftar pegawai untuk pilihan ubah pemegang aset di mobile
     */
    public function getPegawaiList()
    {
        $q = trim((string) $this->input->post('q'));
        $where_sql = '';
        if ($q !== '') {
            $kw = $this->db->escape_like_str(strtolower($q));
            $where_sql = " WHERE LOWER(COALESCE(nama_pegawai, '')) LIKE '%{$kw}%' OR LOWER(COALESCE(nip, '')) LIKE '%{$kw}%' OR LOWER(COALESCE(jabatan, '')) LIKE '%{$kw}%'";
        }

        $rows = $this->db->query(
            "SELECT id_pegawai, nama_pegawai, nip, jabatan FROM pegawai{$where_sql} ORDER BY nama_pegawai ASC LIMIT 60"
        )->result();

        $list = array();
        foreach ($rows as $r) {
            $list[] = array(
                'id'      => (int) $r->id_pegawai,
                'nama'    => (string) ($r->nama_pegawai ?? ''),
                'nip'     => (string) ($r->nip ?? ''),
                'jabatan' => (string) ($r->jabatan ?? ''),
            );
        }

        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'success' => true,
            'items'   => $list,
        )));
    }

    /**
     * Update pemegang (pegawai_id) pada tabel aset KIB (mis. data_komputer, data_tanah, dll.)
     */
    public function updateAsetPegawai($jenis = '')
    {
        $registry = $this->_get_aset_registry();
        if (!isset($registry[$jenis])) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Jenis aset tidak valid.',
            )));
            return;
        }

        $cfg        = $registry[$jenis];
        $id         = trim((string) $this->input->post('id'));
        $pegawai_id = (int) $this->input->post('pegawai_id');
        $wilayahId  = isset($this->jwt->wilayah_id) ? $this->jwt->wilayah_id : '1';

        if ($id === '' || $pegawai_id <= 0) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Pilih pegawai terlebih dahulu.',
            )));
            return;
        }

        $peg = $this->db->query("SELECT id_pegawai, nama_pegawai FROM pegawai WHERE id_pegawai = " . $pegawai_id)->row();
        if (!$peg) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Data pegawai tidak ditemukan.',
            )));
            return;
        }

        $this->db->where($cfg['pk'], $id);
        if ($wilayahId != '1') {
            $this->db->where('kode_lokasi', $wilayahId);
        }
        $ok = $this->db->update($cfg['table'], array('pegawai_id' => $pegawai_id));

        if ($ok) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success'      => true,
                'message'      => 'Pemegang aset berhasil diperbarui.',
                'pegawai_id'   => (int) $peg->id_pegawai,
                'pegawai_nama' => (string) $peg->nama_pegawai,
            )));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Gagal menyimpan perubahan pemegang aset.',
            )));
        }
    }

    /**
     * Cari daftar ruangan untuk pilihan ubah ruang aset di mobile
     */
    public function getRuanganList()
    {
        $q         = trim((string) $this->input->post('q'));
        $wilayahId = isset($this->jwt->wilayah_id) ? $this->jwt->wilayah_id : '1';
        $where     = array();

        if ($wilayahId != '1') {
            $where[] = 'master_lokasi_id = ' . $this->db->escape($wilayahId);
        }

        if ($q !== '') {
            $kw = $this->db->escape_like_str(strtolower($q));
            $where[] = "(LOWER(COALESCE(nama_ruangan, '')) LIKE '%{$kw}%' OR LOWER(COALESCE(keterangan, '')) LIKE '%{$kw}%')";
        }

        $where_sql = count($where) > 0 ? (' WHERE ' . implode(' AND ', $where)) : '';

        $rows = $this->db->query(
            "SELECT id_master_ruangan, nama_ruangan, keterangan FROM master_ruangan{$where_sql} ORDER BY nama_ruangan ASC LIMIT 60"
        )->result();

        $list = array();
        foreach ($rows as $r) {
            $list[] = array(
                'id'         => (int) $r->id_master_ruangan,
                'nama'       => (string) ($r->nama_ruangan ?? ''),
                'keterangan' => (string) ($r->keterangan ?? ''),
            );
        }

        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'success' => true,
            'items'   => $list,
        )));
    }

    /**
     * Update ruangan (ruangan_id) pada tabel aset KIB (mis. data_komputer, data_tanah, dll.)
     */
    public function updateAsetRuangan($jenis = '')
    {
        $registry = $this->_get_aset_registry();
        if (!isset($registry[$jenis])) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Jenis aset tidak valid.',
            )));
            return;
        }

        $cfg        = $registry[$jenis];
        $id         = trim((string) $this->input->post('id'));
        $ruangan_id = (int) $this->input->post('ruangan_id');
        $wilayahId  = isset($this->jwt->wilayah_id) ? $this->jwt->wilayah_id : '1';

        if ($id === '' || $ruangan_id <= 0) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Pilih ruangan terlebih dahulu.',
            )));
            return;
        }

        $ruang = $this->db->query("SELECT id_master_ruangan, nama_ruangan FROM master_ruangan WHERE id_master_ruangan = " . $ruangan_id)->row();
        if (!$ruang) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Data ruangan tidak ditemukan.',
            )));
            return;
        }

        $this->db->where($cfg['pk'], $id);
        if ($wilayahId != '1') {
            $this->db->where('kode_lokasi', $wilayahId);
        }
        $ok = $this->db->update($cfg['table'], array('ruangan_id' => $ruangan_id));

        if ($ok) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success'      => true,
                'message'      => 'Ruangan aset berhasil diperbarui.',
                'ruangan_id'   => (int) $ruang->id_master_ruangan,
                'ruangan_nama' => (string) $ruang->nama_ruangan,
            )));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Gagal menyimpan perubahan ruangan aset.',
            )));
        }
    }

    /**
     * Upload foto kendaraan (gambar_barang, gambar_stnk, gambar_bpkb) dari kamera/galeri mobile
     */
    public function uploadKendaraanFoto()
    {
        $id        = trim((string) $this->input->post('id'));
        $field     = trim((string) $this->input->post('field'));
        $wilayahId = isset($this->jwt->wilayah_id) ? $this->jwt->wilayah_id : '1';

        $allowed_fields = array(
            'gambar_barang' => 'gambar_barang_img',
            'gambar_stnk'   => 'gambar_stnk_img',
            'gambar_bpkb'   => 'gambar_bpkb_img',
        );

        if ($id === '' || !isset($allowed_fields[$field])) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Parameter foto tidak valid.',
            )));
            return;
        }

        if (empty($_FILES['photo']['name'])) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Tidak ada file foto yang dipilih.',
            )));
            return;
        }

        $upload_dir = FCPATH . 'uploads/data_alat_angkutan_gambar_barang/';
        if (!is_dir($upload_dir)) {
            @mkdir($upload_dir, 0755, true);
        }

        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, array('jpg', 'jpeg', 'png', 'webp', 'gif'), true)) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Format file harus JPG, PNG, atau WEBP.',
            )));
            return;
        }

        $safe_id  = preg_replace('/[^a-zA-Z0-9_-]/', '', $id);
        $filename = $field . '_' . $safe_id . '_' . time() . '.' . $ext;

        $config = array(
            'upload_path'   => $upload_dir,
            'allowed_types' => 'jpg|jpeg|png|webp|gif',
            'max_size'      => 10240,
            'file_name'     => $filename,
            'overwrite'     => true,
        );

        $this->load->library('upload');
        $this->upload->initialize($config);

        if (!$this->upload->do_upload('photo')) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => strip_tags($this->upload->display_errors('', '')),
            )));
            return;
        }

        $up       = $this->upload->data();
        $saved    = $up['file_name'];
        $db_col   = $allowed_fields[$field];

        $this->db->where('id_data_alat_angkutan', $id);
        if ($wilayahId != '1') {
            $this->db->where('kode_lokasi', $wilayahId);
        }
        $ok = $this->db->update('data_alat_angkutan', array($db_col => $saved));

        if ($ok) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success'  => true,
                'message'  => 'Foto berhasil diunggah.',
                'field'    => $field,
                'filename' => $saved,
                'url'      => base_url('uploads/data_alat_angkutan_gambar_barang/' . $saved) . '?t=' . time(),
            )));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Gagal menyimpan nama file foto ke database.',
            )));
        }
    }

    /**
     * Buat / perbarui QR Code kendaraan seperti DataAlatAngkutan ($this->qr())
     */
    public function generateKendaraanQr()
    {
        $id        = trim((string) $this->input->post('id'));
        $wilayahId = isset($this->jwt->wilayah_id) ? $this->jwt->wilayah_id : '1';

        if ($id === '') {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'ID kendaraan tidak valid.',
            )));
            return;
        }

        $this->db->where('id_data_alat_angkutan', $id);
        if ($wilayahId != '1') {
            $this->db->where('kode_lokasi', $wilayahId);
        }
        $row = $this->db->get('data_alat_angkutan')->row();

        if (!$row) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Data kendaraan tidak ditemukan.',
            )));
            return;
        }

        $kode = !empty($row->kode_alat_angkutan) ? trim((string) $row->kode_alat_angkutan) : $id;

        $qr_dir = FCPATH . 'uploads/qrbarang/';
        if (!is_dir($qr_dir)) {
            @mkdir($qr_dir, 0755, true);
        }

        // Gunakan helper MY_Controller::qr() yang sudah ada
        $this->qr($kode);

        $qr_file = $kode . '.png';
        $this->db->where('id_data_alat_angkutan', $id);
        if ($wilayahId != '1') {
            $this->db->where('kode_lokasi', $wilayahId);
        }
        $this->db->update('data_alat_angkutan', array('qrcode' => $qr_file));

        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'success' => true,
            'message' => 'QR Code kendaraan berhasil dibuat.',
            'code'    => $kode,
            'url'     => base_url('uploads/qrbarang/' . $qr_file) . '?t=' . time(),
        )));
    }

    /**
     * Tab 4: Monitoring STNK Kendaraan Dinas
     */
    public function stnk()
    {
        $data = array();
        $this->_render_mobile('mobile/v_stnk', $data, 'stnk', 'Perpanjangan STNK · E-BMD Mobile');
    }

    /**
     * Endpoint JSON terstruktur khusus feed STNK mobile
     */
    public function getStnkFeed()
    {
        $stnk = $this->DashboardModel->getDataPerpanjanganStnk();
        $items = array();
        if (!empty($stnk['rows'])) {
            foreach ($stnk['rows'] as $row) {
                $items[] = $this->_format_stnk_row($row);
            }
        }

        $res = array(
            'success' => true,
            'total'   => (int) ($stnk['total_rows'] ?? 0),
            'items'   => $items,
        );

        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

    /**
     * Tab 5: Menu & Profil Mobile
     */
    public function menu()
    {
        $data = array();
        $data['menus'] = isset($this->menus) ? $this->menus : array();
        $this->_render_mobile('mobile/v_menu', $data, 'menu', 'Menu & Profil · E-BMD Mobile');
    }
}

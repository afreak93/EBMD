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
                'img_col'     => 'gambar_barang_img',
                'img_dir'     => 'data_alat_angkutan_gambar_barang',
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
                'img_col'     => 'gambar_komputer_img',
                'img_dir'     => 'data_komputer_gambar_komputer',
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
                'img_col'     => 'gambar_barang_img',
                'img_dir'     => 'data_alat_kantor_gambar_barang',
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
                'img_col'     => 'gambar_barang_img',
                'img_dir'     => 'data_alat_kedokteran_gambar_barang',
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
                'img_col'     => 'gambar_barang_img',
                'img_dir'     => 'data_alat_besar_gambar_barang',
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

        $has_status_label = $this->db->field_exists('status_label', $cfg['table']);
        if ($has_status_label) {
            $summary = $this->db->query(
                "SELECT COUNT(*) AS jml, "
                    . "COALESCE(SUM(nilai_perolehan), 0) AS total_nilai, "
                    . "COALESCE(SUM(CASE WHEN status_label = 1 THEN 1 ELSE 0 END), 0) AS jml_label, "
                    . "COALESCE(SUM(CASE WHEN status_label = 1 THEN nilai_perolehan ELSE 0 END), 0) AS nilai_label "
                    . "FROM {$cfg['table']}{$where_sql}"
            )->row();
        } else {
            $summary = $this->db->query("SELECT COUNT(*) AS jml, COALESCE(SUM(nilai_perolehan), 0) AS total_nilai FROM {$cfg['table']}{$where_sql}")->row();
        }

        $total_items   = $summary ? (int) $summary->jml : 0;
        $total_nilai   = $summary ? (float) $summary->total_nilai : 0;
        $labeled_items = ($has_status_label && $summary) ? (int) $summary->jml_label : 0;
        $labeled_nilai = ($has_status_label && $summary) ? (float) $summary->nilai_label : 0;

        $mapped_count = 0;
        if ($jenis === 'tanah') {
            $mRow = $this->db->query(
                "SELECT COUNT(*) AS cnt FROM data_tanah"
                . ($where_sql !== '' ? ($where_sql . " AND ") : " WHERE ")
                . "url_kordinat IS NOT NULL AND TRIM(url_kordinat) != ''"
            )->row();
            $mapped_count = $mRow ? (int) $mRow->cnt : 0;
        }

        $data = array(
            'jenis'            => $jenis,
            'cfg'              => $cfg,
            'total_items'      => $total_items,
            'total_nilai'      => $total_nilai,
            'has_status_label' => $has_status_label,
            'labeled_items'    => $labeled_items,
            'labeled_nilai'    => $labeled_nilai,
            'pct_label_items'  => $total_items > 0 ? round(($labeled_items / $total_items) * 100, 1) : 0,
            'pct_label_nilai'  => $total_nilai > 0 ? round(($labeled_nilai / $total_nilai) * 100, 1) : 0,
            'mapped_count'     => $mapped_count,
            'kondisi_list'     => ($jenis === 'kendaraan') ? $this->db->query("SELECT id_master_kondisi, nama_kondisi FROM master_kondisi ORDER BY id_master_kondisi ASC")->result() : array(),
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

        $focus_id  = trim((string) $this->input->post('focus_id'));
        $focus_ord = ($focus_id !== '' && $start === 0)
            ? ("CASE WHEN a.{$cfg['pk']} = " . $this->db->escape($focus_id) . " THEN 0 ELSE 1 END ASC, ")
            : '';

        $rows = $this->db->query(
            "SELECT a.*, p.nama_pegawai AS _pegawai_nama, p.nip AS _pegawai_nip, r.nama_ruangan AS _ruangan_nama "
                . "FROM {$cfg['table']} a "
                . "LEFT JOIN pegawai p ON p.id_pegawai = a.pegawai_id "
                . "LEFT JOIN master_ruangan r ON r.id_master_ruangan = a.ruangan_id"
                . "{$where_sql} "
                . "ORDER BY {$focus_ord}CAST(COALESCE(a.tahun_perolehan, 0) AS UNSIGNED) DESC, a.{$cfg['pk']} DESC "
                . "LIMIT {$start}, {$length}"
        )->result();

        // Ambil status BAST terbaru (aktif / draft / selesai / belum) secara batch untuk 20 item halaman ini
        $bastStatusMap = array();
        if (!empty($rows) && $this->db->table_exists('bast_aset')) {
            $idList = array();
            foreach ($rows as $r) {
                $aid = isset($r->{$cfg['pk']}) ? (string) $r->{$cfg['pk']} : '';
                if ($aid !== '') $idList[] = $this->db->escape($aid);
            }
            if (!empty($idList)) {
                $bRows = $this->db->query(
                    "SELECT aset_id, status FROM bast_aset "
                        . "WHERE jenis_aset = " . $this->db->escape($jenis)
                        . " AND aset_id IN (" . implode(',', $idList) . ") "
                        . "ORDER BY FIELD(status, 'aktif', 'draft', 'selesai'), id_bast DESC"
                )->result();
                foreach ($bRows as $br) {
                    $k = (string) $br->aset_id;
                    if (!isset($bastStatusMap[$k])) {
                        $bastStatusMap[$k] = (string) $br->status;
                    }
                }
            }
        }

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
            $aid_str  = isset($r->{$cfg['pk']}) ? (string) $r->{$cfg['pk']} : '';

            $item = array(
                'id'           => $aid_str,
                'code'         => isset($r->$code_col) && $r->$code_col !== '' ? (string) $r->$code_col : '-',
                'name'         => isset($r->$name_col) && $r->$name_col !== '' ? (string) $r->$name_col : 'Tanpa Nama',
                'subtitle'     => isset($r->$sub_col) && trim((string) $r->$sub_col) !== '' ? (string) $r->$sub_col : '-',
                'tahun'        => isset($r->tahun_perolehan) && $r->tahun_perolehan !== '' ? (string) $r->tahun_perolehan : '-',
                'register'     => isset($r->no_register) && $r->no_register !== '' ? (string) $r->no_register : '',
                'nilai'        => $nilai,
                'nilai_fmt'    => 'Rp ' . number_format($nilai, 0, ',', '.'),
                'coords_url'   => isset($r->url_kordinat) && trim((string) $r->url_kordinat) !== '' ? trim((string) $r->url_kordinat) : '',
                'pegawai_id'   => isset($r->pegawai_id) ? trim((string) $r->pegawai_id) : '',
                'pegawai_nama' => $peg_nama !== '' ? $peg_nama : 'Belum ditetapkan',
                'ruangan_id'   => isset($r->ruangan_id) ? trim((string) $r->ruangan_id) : '',
                'ruangan_nama' => $ruang_nm !== '' ? $ruang_nm : 'Belum ditetapkan',
                'bast_status'  => isset($bastStatusMap[$aid_str]) ? $bastStatusMap[$aid_str] : 'belum',
                'details'      => $details,
            );

            if ($jenis === 'tanah') {
                $parsedCoord = $this->_parse_lat_lng($item['coords_url']);
                $item['lat']        = $parsedCoord ? $parsedCoord['lat'] : null;
                $item['lng']        = $parsedCoord ? $parsedCoord['lng'] : null;
                $item['letak']      = isset($r->letak) ? trim((string) $r->letak) : '';
                $item['luas_tanah'] = isset($r->luas_tanah) && $r->luas_tanah !== '' ? (string) $r->luas_tanah : '-';
                $kml_f              = isset($r->kml_file) ? trim((string) $r->kml_file) : '';
                $item['kml_file']   = $kml_f;
                $item['kml_url']    = ($kml_f !== '' && is_file(FCPATH . 'uploads/data_tanah_kml/' . $kml_f))
                    ? base_url('uploads/data_tanah_kml/' . $kml_f) : '';
                $poly_raw           = isset($r->polygon_geojson) ? trim((string) $r->polygon_geojson) : '';
                $item['polygon_geojson'] = ($poly_raw !== '') ? json_decode($poly_raw, true) : null;
            }

            if ($cfg['kib'] === 'KIB B') {
                $img_col = isset($cfg['img_col']) ? $cfg['img_col'] : 'gambar_barang_img';
                $img_dir = isset($cfg['img_dir']) ? $cfg['img_dir'] : ($cfg['table'] . '_gambar_barang');
                $fb = isset($r->$img_col) ? trim((string) $r->$img_col) : '';
                $fq = isset($r->qrcode) ? trim((string) $r->qrcode) : '';

                $item['img_barang'] = ($fb !== '' && is_file(FCPATH . 'uploads/' . $img_dir . '/' . $fb))
                    ? base_url('uploads/' . $img_dir . '/' . $fb) : '';
                $item['img_qr'] = ($fq !== '' && is_file(FCPATH . 'uploads/qrbarang/' . $fq))
                    ? base_url('uploads/qrbarang/' . $fq) : '';
                $item['status_label'] = isset($r->status_label) ? (int) $r->status_label : 0;
            }

            if ($jenis === 'kendaraan') {
                $fs = isset($r->gambar_stnk_img) ? trim((string) $r->gambar_stnk_img) : '';
                $fk = isset($r->gambar_bpkb_img) ? trim((string) $r->gambar_bpkb_img) : '';

                $item['img_stnk'] = ($fs !== '' && is_file(FCPATH . 'uploads/data_alat_angkutan_gambar_barang/' . $fs))
                    ? base_url('uploads/data_alat_angkutan_gambar_barang/' . $fs) : '';
                $item['img_bpkb'] = ($fk !== '' && is_file(FCPATH . 'uploads/data_alat_angkutan_gambar_barang/' . $fk))
                    ? base_url('uploads/data_alat_angkutan_gambar_barang/' . $fk) : '';

                $clean_date = function ($val) {
                    $s = trim((string) ($val ?? ''));
                    return ($s !== '' && $s !== '0000-00-00') ? substr($s, 0, 10) : '';
                };

                $item['raw'] = array(
                    'nama_alat_angkutan'    => (string) ($r->nama_alat_angkutan ?? ''),
                    'merk'                  => (string) ($r->merk ?? ''),
                    'tipe'                  => (string) ($r->tipe ?? ''),
                    'kapasitas_mesin'       => (string) ($r->kapasitas_mesin ?? ''),
                    'warna'                 => (string) ($r->warna ?? ''),
                    'nomor_polisi'          => (string) ($r->nomor_polisi ?? ''),
                    'nomor_rangka'          => (string) ($r->nomor_rangka ?? ''),
                    'nomor_mesin'           => (string) ($r->nomor_mesin ?? ''),
                    'nomor_bpkb'            => (string) ($r->nomor_bpkb ?? ''),
                    'tgl_bpkb'              => $clean_date($r->tgl_bpkb ?? ''),
                    'tgl_stnk_tahunan'      => $clean_date($r->tgl_stnk_tahunan ?? ''),
                    'tgl_stnk_lima_tahunan' => $clean_date($r->tgl_stnk_lima_tahunan ?? ''),
                    'tahun_pembuatan'       => (string) ($r->tahun_pembuatan ?? ''),
                    'tahun_perolehan'       => (string) ($r->tahun_perolehan ?? ''),
                    'kondisi_id'            => isset($r->kondisi_id) ? (int) $r->kondisi_id : 0,
                    'asal_usul'             => (string) ($r->asal_usul ?? ''),
                    'nilai_baru'            => isset($r->nilai_baru) ? (float) $r->nilai_baru : 0,
                    'nilai_perolehan'       => isset($r->nilai_perolehan) ? (float) $r->nilai_perolehan : 0,
                    'calon_penghapusan'     => isset($r->calon_penghapusan) ? (int) $r->calon_penghapusan : 0,
                    'status_label'          => isset($r->status_label) ? (int) $r->status_label : 0,
                    'keterangan'            => (string) ($r->keterangan ?? ''),
                );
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
        $where = array('(status_aktif = 1 OR status_aktif IS NULL)');
        if ($q !== '') {
            $kw = $this->db->escape_like_str(strtolower($q));
            $where[] = "(LOWER(COALESCE(nama_pegawai, '')) LIKE '%{$kw}%' OR LOWER(COALESCE(nip, '')) LIKE '%{$kw}%' OR LOWER(COALESCE(jabatan, '')) LIKE '%{$kw}%')";
        }
        $where_sql = ' WHERE ' . implode(' AND ', $where);

        $rows = $this->db->query(
            "SELECT id_pegawai, nama_pegawai, nip, jabatan FROM pegawai{$where_sql} ORDER BY nama_pegawai ASC LIMIT 60"
        )->result();

        $list = array();
        foreach ($rows as $r) {
            $list[] = array(
                'id'      => (string) $r->id_pegawai,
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
        $pegawai_id = trim((string) $this->input->post('pegawai_id'));
        $wilayahId  = isset($this->jwt->wilayah_id) ? $this->jwt->wilayah_id : '1';

        if ($id === '' || $pegawai_id === '' || $pegawai_id === '0') {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Pilih pegawai terlebih dahulu.',
            )));
            return;
        }

        $peg = $this->db->query("SELECT id_pegawai, nama_pegawai FROM pegawai WHERE id_pegawai = " . $this->db->escape($pegawai_id))->row();
        if (!$peg) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Data pegawai tidak ditemukan.',
            )));
            return;
        }

        // Cek apakah aset masih memiliki BAST aktif/draft atas nama pegawai lain
        if ($this->db->table_exists('bast_aset')) {
            $activeBast = $this->db->query(
                "SELECT id_bast, pegawai_id, nomor_bast FROM bast_aset "
                    . "WHERE jenis_aset = " . $this->db->escape($jenis)
                    . " AND aset_id = " . $this->db->escape($id)
                    . " AND status IN ('draft', 'aktif') LIMIT 1"
            )->row();
            if ($activeBast && trim((string) $activeBast->pegawai_id) !== $pegawai_id) {
                $this->output->set_content_type('application/json')->set_output(json_encode(array(
                    'success' => false,
                    'message' => 'Aset masih terikat BAST (' . $activeBast->nomor_bast . '). Selesaikan BAST lama dengan mengunggah BAST Pengembalian terlebih dahulu.',
                )));
                return;
            }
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
                'pegawai_id'   => (string) $peg->id_pegawai,
                'pegawai_nama' => (string) $peg->nama_pegawai,
            )));
        } else {
            $dbErr = $this->db->error();
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Gagal menyimpan perubahan pemegang aset.' . (!empty($dbErr['message']) ? ' (' . $dbErr['message'] . ')' : ''),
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
                'id'         => (string) $r->id_master_ruangan,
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
        $ruangan_id = trim((string) $this->input->post('ruangan_id'));
        $wilayahId  = isset($this->jwt->wilayah_id) ? $this->jwt->wilayah_id : '1';

        if ($id === '' || $ruangan_id === '' || $ruangan_id === '0') {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Pilih ruangan terlebih dahulu.',
            )));
            return;
        }

        $ruang = $this->db->query(
            "SELECT id_master_ruangan, nama_ruangan FROM master_ruangan WHERE id_master_ruangan = " . $this->db->escape($ruangan_id)
        )->row();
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
        $ok = $this->db->update($cfg['table'], array('ruangan_id' => (string) $ruang->id_master_ruangan));

        if ($ok) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success'      => true,
                'message'      => 'Ruangan aset berhasil diperbarui.',
                'ruangan_id'   => (string) $ruang->id_master_ruangan,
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
     * Parse koordinat latitude,longitude dari string "lat,lng" atau URL Google Maps
     */
    private function _parse_lat_lng($raw)
    {
        $s = trim((string) $raw);
        if ($s === '') return null;

        if (preg_match('/(-?\d{1,2}\.\d+)\s*,\s*(-?\d{1,3}\.\d+)/', $s, $m)) {
            $lat = (float) $m[1];
            $lng = (float) $m[2];
            if ($lat >= -90 && $lat <= 90 && $lng >= -180 && $lng <= 180) {
                return array('lat' => $lat, 'lng' => $lng);
            }
        }
        return null;
    }

    /**
     * Simpan koordinat peta (url_kordinat) dan letak untuk Data Tanah
     */
    public function updateTanahLokasi()
    {
        $id        = trim((string) $this->input->post('id'));
        $lat_raw   = trim((string) $this->input->post('latitude'));
        $lng_raw   = trim((string) $this->input->post('longitude'));
        $letak     = trim((string) $this->input->post('letak'));
        $wilayahId = isset($this->jwt->wilayah_id) ? $this->jwt->wilayah_id : '1';

        if ($id === '' || !is_numeric($lat_raw) || !is_numeric($lng_raw)) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Koordinat latitude dan longitude tidak valid.',
            )));
            return;
        }

        $lat = round((float) $lat_raw, 6);
        $lng = round((float) $lng_raw, 6);
        if ($lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Nilai koordinat di luar batas yang valid.',
            )));
            return;
        }

        $coord_str = $lat . ',' . $lng;
        $update = array('url_kordinat' => $coord_str);
        if ($letak !== '') {
            $update['letak'] = $letak;
        }

        $this->db->where('id_data_tanah', $id);
        if ($wilayahId != '1') {
            $this->db->where('kode_lokasi', $wilayahId);
        }
        $ok = $this->db->update('data_tanah', $update);

        if ($ok) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success'    => true,
                'message'    => 'Titik lokasi peta tanah berhasil disimpan.',
                'coords_url' => $coord_str,
                'lat'        => $lat,
                'lng'        => $lng,
                'letak'      => $letak,
            )));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Gagal menyimpan titik lokasi peta tanah.',
            )));
        }
    }

    /**
     * Ambil seluruh titik & polygon peta Data Tanah yang sudah memiliki koordinat/KML valid
     */
    public function getTanahMapPoints()
    {
        $wilayahId = isset($this->jwt->wilayah_id) ? $this->jwt->wilayah_id : '1';
        $hasPoly   = $this->db->field_exists('polygon_geojson', 'data_tanah');
        $where     = array();
        if ($hasPoly) {
            $where[] = "((url_kordinat IS NOT NULL AND TRIM(url_kordinat) != '') OR (polygon_geojson IS NOT NULL AND TRIM(polygon_geojson) != ''))";
        } else {
            $where[] = "(url_kordinat IS NOT NULL AND TRIM(url_kordinat) != '')";
        }
        if ($wilayahId != '1') {
            $where[] = 'kode_lokasi = ' . $this->db->escape($wilayahId);
        }

        $selectPoly = $hasPoly ? ", polygon_geojson" : "";
        $rows = $this->db->query(
            "SELECT id_data_tanah, kode_tanah, nama_tanah, letak, luas_tanah, nilai_perolehan, tahun_perolehan, url_kordinat{$selectPoly} "
            . "FROM data_tanah WHERE " . implode(' AND ', $where) . " ORDER BY nama_tanah ASC"
        )->result();

        $points = array();
        foreach ($rows as $r) {
            $c    = $this->_parse_lat_lng($r->url_kordinat);
            $poly = ($hasPoly && !empty($r->polygon_geojson)) ? json_decode($r->polygon_geojson, true) : null;
            if (!$c && !$poly) continue;
            $nilai = isset($r->nilai_perolehan) ? (float) $r->nilai_perolehan : 0;
            $points[] = array(
                'id'              => (string) $r->id_data_tanah,
                'code'            => (string) ($r->kode_tanah ?? '-'),
                'name'            => (string) ($r->nama_tanah ?? 'Tanpa Nama'),
                'letak'           => (string) ($r->letak ?? '-'),
                'luas'            => isset($r->luas_tanah) && $r->luas_tanah !== '' ? (string) $r->luas_tanah : '-',
                'tahun'           => (string) ($r->tahun_perolehan ?? '-'),
                'nilai_fmt'       => 'Rp ' . number_format($nilai, 0, ',', '.'),
                'lat'             => $c ? $c['lat'] : null,
                'lng'             => $c ? $c['lng'] : null,
                'polygon_geojson' => $poly,
            );
        }

        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'success' => true,
            'total'   => count($points),
            'points'  => $points,
        )));
    }

    /**
     * Parse teks <coordinates> KML ("lng,lat[,alt] ...") menjadi array [[lng, lat], ...]
     */
    private function _parse_kml_coords($raw)
    {
        $tokens = preg_split('/\s+/', trim((string) $raw));
        $coords = array();
        if (!is_array($tokens)) return $coords;
        foreach ($tokens as $tok) {
            $tok = trim($tok);
            if ($tok === '') continue;
            $parts = explode(',', $tok);
            if (count($parts) < 2) continue;
            if (!is_numeric($parts[0]) || !is_numeric($parts[1])) continue;
            $lng = (float) $parts[0];
            $lat = (float) $parts[1];
            if ($lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) continue;
            $coords[] = array($lng, $lat);
        }
        return $coords;
    }

    /**
     * Konversi isi XML file KML menjadi GeoJSON FeatureCollection + titik tengah (centroid)
     */
    private function _parse_kml_to_geojson($xmlString)
    {
        $prev = libxml_use_internal_errors(true);
        $xml  = simplexml_load_string($xmlString);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);

        if (!$xml) return null;

        $features = array();
        $allPts   = array();

        // 1. Polygon
        $polygons = $xml->xpath('//*[local-name()="Polygon"]');
        if (is_array($polygons)) {
            foreach ($polygons as $poly) {
                $rings = array();
                $outer = $poly->xpath('.//*[local-name()="outerBoundaryIs"]//*[local-name()="coordinates"]');
                if (is_array($outer) && !empty($outer)) {
                    $c = $this->_parse_kml_coords((string) $outer[0]);
                    if (count($c) >= 3) {
                        if ($c[0] !== $c[count($c) - 1]) {
                            $c[] = $c[0];
                        }
                        $rings[] = $c;
                        foreach ($c as $pt) $allPts[] = $pt;
                    }
                }
                $inners = $poly->xpath('.//*[local-name()="innerBoundaryIs"]//*[local-name()="coordinates"]');
                if (is_array($inners)) {
                    foreach ($inners as $inn) {
                        $c = $this->_parse_kml_coords((string) $inn);
                        if (count($c) >= 3) {
                            if ($c[0] !== $c[count($c) - 1]) {
                                $c[] = $c[0];
                            }
                            $rings[] = $c;
                        }
                    }
                }
                if (!empty($rings)) {
                    $features[] = array(
                        'type'       => 'Feature',
                        'properties' => array(),
                        'geometry'   => array(
                            'type'        => 'Polygon',
                            'coordinates' => $rings,
                        ),
                    );
                }
            }
        }

        // 2. LineString
        $lines = $xml->xpath('//*[local-name()="LineString"]//*[local-name()="coordinates"]');
        if (is_array($lines)) {
            foreach ($lines as $ln) {
                $c = $this->_parse_kml_coords((string) $ln);
                if (count($c) >= 2) {
                    foreach ($c as $pt) $allPts[] = $pt;
                    $features[] = array(
                        'type'       => 'Feature',
                        'properties' => array(),
                        'geometry'   => array(
                            'type'        => 'LineString',
                            'coordinates' => $c,
                        ),
                    );
                }
            }
        }

        // 3. Point
        $points = $xml->xpath('//*[local-name()="Point"]//*[local-name()="coordinates"]');
        if (is_array($points)) {
            foreach ($points as $ptNode) {
                $c = $this->_parse_kml_coords((string) $ptNode);
                if (!empty($c)) {
                    $allPts[] = $c[0];
                    $features[] = array(
                        'type'       => 'Feature',
                        'properties' => array(),
                        'geometry'   => array(
                            'type'        => 'Point',
                            'coordinates' => $c[0],
                        ),
                    );
                }
            }
        }

        if (empty($features) || empty($allPts)) {
            return null;
        }

        $minLat =  90.0; $maxLat = -90.0;
        $minLng = 180.0; $maxLng = -180.0;
        foreach ($allPts as $p) {
            if ($p[1] < $minLat) $minLat = $p[1];
            if ($p[1] > $maxLat) $maxLat = $p[1];
            if ($p[0] < $minLng) $minLng = $p[0];
            if ($p[0] > $maxLng) $maxLng = $p[0];
        }

        return array(
            'geojson' => array(
                'type'     => 'FeatureCollection',
                'features' => $features,
            ),
            'lat' => round(($minLat + $maxLat) / 2, 6),
            'lng' => round(($minLng + $maxLng) / 2, 6),
        );
    }

    /**
     * Import file .kml untuk Data Tanah (simpan file KML, GeoJSON polygon, dan centroid lat,lng)
     */
    public function uploadTanahKml()
    {
        $id        = trim((string) $this->input->post('id'));
        $wilayahId = isset($this->jwt->wilayah_id) ? $this->jwt->wilayah_id : '1';

        if ($id === '') {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'ID data tanah tidak valid.',
            )));
            return;
        }

        if (!$this->db->field_exists('kml_file', 'data_tanah') || !$this->db->field_exists('polygon_geojson', 'data_tanah')) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Kolom kml_file & polygon_geojson belum ada di tabel data_tanah. Jalankan file SQL database/data_tanah_kml.sql terlebih dahulu.',
            )));
            return;
        }

        if (empty($_FILES['kml_file']['name']) || empty($_FILES['kml_file']['tmp_name'])) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Pilih file .kml terlebih dahulu.',
            )));
            return;
        }

        $ext = strtolower(pathinfo($_FILES['kml_file']['name'], PATHINFO_EXTENSION));
        if ($ext !== 'kml') {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Format file harus .kml (Keyhole Markup Language).',
            )));
            return;
        }

        $xmlContent = @file_get_contents($_FILES['kml_file']['tmp_name']);
        if ($xmlContent === false || trim($xmlContent) === '') {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'File KML kosong atau tidak dapat dibaca.',
            )));
            return;
        }

        $parsed = $this->_parse_kml_to_geojson($xmlContent);
        if (!$parsed) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Tidak ditemukan koordinat Polygon, LineString, atau Point yang valid di dalam file KML.',
            )));
            return;
        }

        $upload_dir = FCPATH . 'uploads/data_tanah_kml/';
        if (!is_dir($upload_dir)) {
            @mkdir($upload_dir, 0755, true);
        }
        $safe_id  = preg_replace('/[^a-zA-Z0-9_-]/', '', $id);
        $filename = 'tanah_' . $safe_id . '_' . time() . '.kml';
        if (!@move_uploaded_file($_FILES['kml_file']['tmp_name'], $upload_dir . $filename)) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Gagal menyimpan file KML ke server.',
            )));
            return;
        }

        $coord_str   = $parsed['lat'] . ',' . $parsed['lng'];
        $geojson_str = json_encode($parsed['geojson']);

        $this->db->where('id_data_tanah', $id);
        if ($wilayahId != '1') {
            $this->db->where('kode_lokasi', $wilayahId);
        }
        $ok = $this->db->update('data_tanah', array(
            'kml_file'        => $filename,
            'polygon_geojson' => $geojson_str,
            'url_kordinat'    => $coord_str,
        ));

        if ($ok) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success'         => true,
                'message'         => 'File KML berhasil diimpor dan batas bidang tanah telah dipetakan.',
                'kml_file'        => $filename,
                'kml_url'         => base_url('uploads/data_tanah_kml/' . $filename),
                'polygon_geojson' => $parsed['geojson'],
                'lat'             => $parsed['lat'],
                'lng'             => $parsed['lng'],
                'coords_url'      => $coord_str,
            )));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Gagal menyimpan data KML ke database.',
            )));
        }
    }

    /**
     * Konversi array titik [[lng, lat], ...] menjadi dokumen XML KML standar Google Earth
     */
    private function _polygon_ring_to_kml($ring, $name = 'Bidang Tanah', $desc = '')
    {
        $safeName = htmlspecialchars((string) $name, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $safeDesc = htmlspecialchars((string) $desc, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $coordLines = array();
        foreach ($ring as $pt) {
            $coordLines[] = $pt[0] . ',' . $pt[1] . ',0';
        }
        $coordStr = implode(' ', $coordLines);

        return "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n"
            . "<kml xmlns=\"http://www.opengis.net/kml/2.2\">\n"
            . "  <Document>\n"
            . "    <name>{$safeName}</name>\n"
            . "    <Style id=\"tanahStyle\">\n"
            . "      <LineStyle><color>ff15ccfa</color><width>2.5</width></LineStyle>\n"
            . "      <PolyStyle><color>5981b910</color></PolyStyle>\n"
            . "    </Style>\n"
            . "    <Placemark>\n"
            . "      <name>{$safeName}</name>\n"
            . "      <description>{$safeDesc}</description>\n"
            . "      <styleUrl>#tanahStyle</styleUrl>\n"
            . "      <Polygon>\n"
            . "        <tessellate>1</tessellate>\n"
            . "        <outerBoundaryIs>\n"
            . "          <LinearRing>\n"
            . "            <coordinates>{$coordStr}</coordinates>\n"
            . "          </LinearRing>\n"
            . "        </outerBoundaryIs>\n"
            . "      </Polygon>\n"
            . "    </Placemark>\n"
            . "  </Document>\n"
            . "</kml>\n";
    }

    /**
     * Simpan polygon yang digambar / diedit langsung di peta mobile sekaligus generate file .kml baru
     */
    public function saveTanahPolygon()
    {
        $id        = trim((string) $this->input->post('id'));
        $pts_raw   = trim((string) $this->input->post('points'));
        $wilayahId = isset($this->jwt->wilayah_id) ? $this->jwt->wilayah_id : '1';

        if ($id === '') {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'ID data tanah tidak valid.',
            )));
            return;
        }

        if (!$this->db->field_exists('kml_file', 'data_tanah') || !$this->db->field_exists('polygon_geojson', 'data_tanah')) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Kolom kml_file & polygon_geojson belum ada di tabel data_tanah. Jalankan database/data_tanah_kml.sql terlebih dahulu.',
            )));
            return;
        }

        $decoded = json_decode($pts_raw, true);
        if (!is_array($decoded) || count($decoded) < 3) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Minimal diperlukan 3 titik sudut untuk membentuk polygon bidang tanah.',
            )));
            return;
        }

        $ring   = array();
        $minLat =  90.0; $maxLat = -90.0;
        $minLng = 180.0; $maxLng = -180.0;

        foreach ($decoded as $p) {
            if (!is_array($p) || !isset($p['lat'], $p['lng']) || !is_numeric($p['lat']) || !is_numeric($p['lng'])) {
                continue;
            }
            $lat = round((float) $p['lat'], 6);
            $lng = round((float) $p['lng'], 6);
            if ($lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) continue;
            $ring[] = array($lng, $lat);
            if ($lat < $minLat) $minLat = $lat;
            if ($lat > $maxLat) $maxLat = $lat;
            if ($lng < $minLng) $minLng = $lng;
            if ($lng > $maxLng) $maxLng = $lng;
        }

        if (count($ring) < 3) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Koordinat polygon tidak valid (minimal 3 titik valid).',
            )));
            return;
        }

        if ($ring[0] !== $ring[count($ring) - 1]) {
            $ring[] = $ring[0];
        }

        $geojson = array(
            'type'     => 'FeatureCollection',
            'features' => array(
                array(
                    'type'       => 'Feature',
                    'properties' => array(),
                    'geometry'   => array(
                        'type'        => 'Polygon',
                        'coordinates' => array($ring),
                    ),
                ),
            ),
        );

        $row = $this->db->query(
            "SELECT nama_tanah, letak FROM data_tanah WHERE id_data_tanah = " . $this->db->escape($id)
        )->row();
        $tanahName = ($row && !empty($row->nama_tanah)) ? $row->nama_tanah : ('Tanah ' . $id);
        $tanahDesc = ($row && !empty($row->letak)) ? $row->letak : '';

        $kmlXml = $this->_polygon_ring_to_kml($ring, $tanahName, $tanahDesc);
        $upload_dir = FCPATH . 'uploads/data_tanah_kml/';
        if (!is_dir($upload_dir)) {
            @mkdir($upload_dir, 0755, true);
        }
        $safe_id  = preg_replace('/[^a-zA-Z0-9_-]/', '', $id);
        $filename = 'tanah_' . $safe_id . '_' . time() . '.kml';
        if (@file_put_contents($upload_dir . $filename, $kmlXml) === false) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Gagal menulis file KML ke server.',
            )));
            return;
        }

        $centerLat = round(($minLat + $maxLat) / 2, 6);
        $centerLng = round(($minLng + $maxLng) / 2, 6);
        $coord_str = $centerLat . ',' . $centerLng;

        $this->db->where('id_data_tanah', $id);
        if ($wilayahId != '1') {
            $this->db->where('kode_lokasi', $wilayahId);
        }
        $ok = $this->db->update('data_tanah', array(
            'kml_file'        => $filename,
            'polygon_geojson' => json_encode($geojson),
            'url_kordinat'    => $coord_str,
        ));

        if ($ok) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success'         => true,
                'message'         => 'Polygon & file KML berhasil disimpan.',
                'kml_file'        => $filename,
                'kml_url'         => base_url('uploads/data_tanah_kml/' . $filename),
                'polygon_geojson' => $geojson,
                'lat'             => $centerLat,
                'lng'             => $centerLng,
                'coords_url'      => $coord_str,
            )));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Gagal menyimpan polygon ke database.',
            )));
        }
    }

    /**
     * Upload foto aset untuk seluruh KIB B (kendaraan, komputer, alat_kantor, alat_kedokteran, alat_besar)
     */
    public function uploadAsetFoto($jenis = 'kendaraan')
    {
        $registry = $this->_get_aset_registry();
        if (!isset($registry[$jenis]) || $registry[$jenis]['kib'] !== 'KIB B') {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Jenis aset tidak mendukung unggah foto.',
            )));
            return;
        }

        $cfg       = $registry[$jenis];
        $id        = trim((string) $this->input->post('id'));
        $field     = trim((string) $this->input->post('field'));
        $wilayahId = isset($this->jwt->wilayah_id) ? $this->jwt->wilayah_id : '1';
        $img_col   = isset($cfg['img_col']) ? $cfg['img_col'] : 'gambar_barang_img';
        $img_dir   = isset($cfg['img_dir']) ? $cfg['img_dir'] : ($cfg['table'] . '_gambar_barang');

        $allowed_fields = array('gambar_barang' => $img_col);
        if ($jenis === 'kendaraan') {
            $allowed_fields['gambar_stnk'] = 'gambar_stnk_img';
            $allowed_fields['gambar_bpkb'] = 'gambar_bpkb_img';
        }

        if ($id === '' || !isset($allowed_fields[$field]) || empty($_FILES['photo']['name'])) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Parameter atau file foto tidak valid.',
            )));
            return;
        }

        $upload_dir = FCPATH . 'uploads/' . $img_dir . '/';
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

        $this->load->library('upload');
        $this->upload->initialize(array(
            'upload_path'   => $upload_dir,
            'allowed_types' => 'jpg|jpeg|png|webp|gif',
            'max_size'      => 10240,
            'file_name'     => $filename,
            'overwrite'     => true,
        ));

        if (!$this->upload->do_upload('photo')) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => strip_tags($this->upload->display_errors('', '')),
            )));
            return;
        }

        $up     = $this->upload->data();
        $saved  = $up['file_name'];
        $db_col = $allowed_fields[$field];

        $this->db->where($cfg['pk'], $id);
        if ($wilayahId != '1') {
            $this->db->where('kode_lokasi', $wilayahId);
        }
        $ok = $this->db->update($cfg['table'], array($db_col => $saved));

        if ($ok) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success'  => true,
                'message'  => 'Foto aset berhasil diunggah.',
                'field'    => $field,
                'filename' => $saved,
                'url'      => base_url('uploads/' . $img_dir . '/' . $saved) . '?t=' . time(),
            )));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Gagal menyimpan nama file foto ke database.',
            )));
        }
    }

    /**
     * Buat / perbarui QR Code untuk seluruh aset KIB B
     */
    public function generateAsetQr($jenis = 'kendaraan')
    {
        $registry = $this->_get_aset_registry();
        if (!isset($registry[$jenis]) || $registry[$jenis]['kib'] !== 'KIB B') {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Jenis aset tidak valid.',
            )));
            return;
        }

        $cfg       = $registry[$jenis];
        $id        = trim((string) $this->input->post('id'));
        $wilayahId = isset($this->jwt->wilayah_id) ? $this->jwt->wilayah_id : '1';

        if ($id === '') {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'ID aset tidak valid.',
            )));
            return;
        }

        $this->db->where($cfg['pk'], $id);
        if ($wilayahId != '1') {
            $this->db->where('kode_lokasi', $wilayahId);
        }
        $row = $this->db->get($cfg['table'])->row();
        if (!$row) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Data aset tidak ditemukan.',
            )));
            return;
        }

        $code_col = $cfg['code_col'];
        $kode     = !empty($row->$code_col) ? trim((string) $row->$code_col) : $id;

        $qr_dir = FCPATH . 'uploads/qrbarang/';
        if (!is_dir($qr_dir)) {
            @mkdir($qr_dir, 0755, true);
        }

        $this->qr($kode);

        $qr_file = $kode . '.png';
        $this->db->where($cfg['pk'], $id);
        if ($wilayahId != '1') {
            $this->db->where('kode_lokasi', $wilayahId);
        }
        $this->db->update($cfg['table'], array('qrcode' => $qr_file));

        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'success' => true,
            'message' => 'QR Code aset berhasil dibuat.',
            'code'    => $kode,
            'url'     => base_url('uploads/qrbarang/' . $qr_file) . '?t=' . time(),
        )));
    }

    /**
     * Toggle cepat status_label (0 = Belum Label, 1 = Sudah Label) untuk seluruh KIB B
     */
    public function toggleAsetLabel($jenis = 'kendaraan')
    {
        $registry = $this->_get_aset_registry();
        if (!isset($registry[$jenis]) || $registry[$jenis]['kib'] !== 'KIB B') {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Jenis aset tidak valid.',
            )));
            return;
        }

        $cfg          = $registry[$jenis];
        $id           = trim((string) $this->input->post('id'));
        $status_label = ((int) $this->input->post('status_label') === 1) ? 1 : 0;
        $wilayahId    = isset($this->jwt->wilayah_id) ? $this->jwt->wilayah_id : '1';

        if ($id === '') {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'ID aset tidak valid.',
            )));
            return;
        }

        $this->db->where($cfg['pk'], $id);
        if ($wilayahId != '1') {
            $this->db->where('kode_lokasi', $wilayahId);
        }
        $ok = $this->db->update($cfg['table'], array(
            'status_label' => $status_label,
            'updated_at'   => date('Y-m-d H:i:s'),
            'updated_by'   => isset($this->jwt->user_id) ? $this->jwt->user_id : null,
        ));

        if ($ok) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success'      => true,
                'status_label' => $status_label,
                'message'      => $status_label === 1 ? 'Barang ditandai Sudah Label.' : 'Status diubah menjadi Belum Label.',
            )));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Gagal memperbarui status label.',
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
     * Toggle cepat status_label (0 = Belum Label, 1 = Sudah Label) pada data_alat_angkutan
     */
    public function toggleKendaraanLabel()
    {
        $id           = trim((string) $this->input->post('id'));
        $status_label = ((int) $this->input->post('status_label') === 1) ? 1 : 0;
        $wilayahId    = isset($this->jwt->wilayah_id) ? $this->jwt->wilayah_id : '1';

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
        $ok = $this->db->update('data_alat_angkutan', array(
            'status_label' => $status_label,
            'updated_at'   => date('Y-m-d H:i:s'),
            'updated_by'   => isset($this->jwt->user_id) ? $this->jwt->user_id : null,
        ));

        if ($ok) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success'      => true,
                'status_label' => $status_label,
                'message'      => $status_label === 1 ? 'Kendaraan ditandai Sudah Label.' : 'Status diubah menjadi Belum Label.',
            )));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Gagal memperbarui status label.',
            )));
        }
    }

    /**
     * Perbarui data kendaraan pada tabel data_alat_angkutan dari tampilan mobile
     */
    public function updateKendaraanData()
    {
        $id        = trim((string) $this->input->post('id'));
        $wilayahId = isset($this->jwt->wilayah_id) ? $this->jwt->wilayah_id : '1';
        $nama      = trim((string) $this->input->post('nama_alat_angkutan'));

        if ($id === '' || $nama === '') {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Nama kendaraan wajib diisi.',
            )));
            return;
        }

        $parse_date = function ($val) {
            $s = trim((string) $val);
            return preg_match('/^\d{4}-\d{2}-\d{2}$/', $s) ? $s : null;
        };

        $nilai_raw      = str_replace(array('.', ','), array('', '.'), trim((string) $this->input->post('nilai_perolehan')));
        $nilai          = is_numeric($nilai_raw) ? (float) $nilai_raw : 0;
        $nilai_baru_raw = str_replace(array('.', ','), array('', '.'), trim((string) $this->input->post('nilai_baru')));
        $nilai_baru     = is_numeric($nilai_baru_raw) ? (float) $nilai_baru_raw : 0;

        $update = array(
            'nama_alat_angkutan'    => $nama,
            'merk'                  => trim((string) $this->input->post('merk')),
            'tipe'                  => trim((string) $this->input->post('tipe')),
            'kapasitas_mesin'       => trim((string) $this->input->post('kapasitas_mesin')),
            'warna'                 => trim((string) $this->input->post('warna')),
            'nomor_polisi'          => trim((string) $this->input->post('nomor_polisi')),
            'nomor_rangka'          => trim((string) $this->input->post('nomor_rangka')),
            'nomor_mesin'           => trim((string) $this->input->post('nomor_mesin')),
            'nomor_bpkb'            => trim((string) $this->input->post('nomor_bpkb')),
            'tgl_bpkb'              => $parse_date($this->input->post('tgl_bpkb')),
            'tgl_stnk_tahunan'      => $parse_date($this->input->post('tgl_stnk_tahunan')),
            'tgl_stnk_lima_tahunan' => $parse_date($this->input->post('tgl_stnk_lima_tahunan')),
            'tahun_pembuatan'       => trim((string) $this->input->post('tahun_pembuatan')),
            'tahun_perolehan'       => (int) $this->input->post('tahun_perolehan'),
            'kondisi_id'            => (int) $this->input->post('kondisi_id'),
            'asal_usul'             => trim((string) $this->input->post('asal_usul')),
            'nilai_baru'            => $nilai_baru,
            'nilai_perolehan'       => $nilai,
            'calon_penghapusan'     => (int) $this->input->post('calon_penghapusan'),
            'status_label'          => (int) $this->input->post('status_label'),
            'keterangan'            => trim((string) $this->input->post('keterangan')),
            'updated_at'            => date('Y-m-d H:i:s'),
            'updated_by'            => isset($this->jwt->user_id) ? $this->jwt->user_id : null,
        );

        $this->db->where('id_data_alat_angkutan', $id);
        if ($wilayahId != '1') {
            $this->db->where('kode_lokasi', $wilayahId);
        }
        $ok = $this->db->update('data_alat_angkutan', $update);

        if (!$ok) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Gagal memperbarui data kendaraan.',
            )));
            return;
        }

        $registry = $this->_get_aset_registry();
        $cfg      = $registry['kendaraan'];
        $details  = array();
        foreach ($cfg['details'] as $col => $label) {
            $v = isset($update[$col]) && trim((string) $update[$col]) !== '' ? (string) $update[$col] : '-';
            $details[] = array('label' => $label, 'value' => $v);
        }

        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'success'   => true,
            'message'   => 'Data kendaraan berhasil diperbarui.',
            'name'      => $update['nama_alat_angkutan'],
            'subtitle'  => $update['nomor_polisi'] !== '' ? $update['nomor_polisi'] : '-',
            'tahun'     => $update['tahun_perolehan'] > 0 ? (string) $update['tahun_perolehan'] : '-',
            'nilai'     => $nilai,
            'nilai_fmt' => 'Rp ' . number_format($nilai, 0, ',', '.'),
            'details'   => $details,
            'raw'       => array(
                'nama_alat_angkutan'    => $update['nama_alat_angkutan'],
                'merk'                  => $update['merk'],
                'tipe'                  => $update['tipe'],
                'kapasitas_mesin'       => $update['kapasitas_mesin'],
                'warna'                 => $update['warna'],
                'nomor_polisi'          => $update['nomor_polisi'],
                'nomor_rangka'          => $update['nomor_rangka'],
                'nomor_mesin'           => $update['nomor_mesin'],
                'nomor_bpkb'            => $update['nomor_bpkb'],
                'tgl_bpkb'              => (string) ($update['tgl_bpkb'] ?? ''),
                'tgl_stnk_tahunan'      => (string) ($update['tgl_stnk_tahunan'] ?? ''),
                'tgl_stnk_lima_tahunan' => (string) ($update['tgl_stnk_lima_tahunan'] ?? ''),
                'tahun_pembuatan'       => $update['tahun_pembuatan'],
                'tahun_perolehan'       => $update['tahun_perolehan'] > 0 ? (string) $update['tahun_perolehan'] : '',
                'kondisi_id'            => $update['kondisi_id'],
                'asal_usul'             => $update['asal_usul'],
                'nilai_baru'            => $nilai_baru,
                'nilai_perolehan'       => $nilai,
                'calon_penghapusan'     => $update['calon_penghapusan'],
                'status_label'          => $update['status_label'],
                'keterangan'            => $update['keterangan'],
            ),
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
     * Format 1 baris BAST & Pakta Integritas menjadi JSON terstruktur
     */
    private function _format_bast_row($r)
    {
        $base = base_url('uploads/bast_aset/');
        $f_serah = trim((string) ($r->file_bast_penyerahan ?? ''));
        $f_pakta = trim((string) ($r->file_pakta_integritas ?? ''));
        $f_kemb  = trim((string) ($r->file_bast_pengembalian ?? ''));

        return array(
            'id_bast'               => (int) $r->id_bast,
            'nomor_bast'            => (string) ($r->nomor_bast ?? ''),
            'nomor_pakta'           => (string) ($r->nomor_pakta ?? ''),
            'jenis_aset'            => (string) ($r->jenis_aset ?? ''),
            'aset_id'               => (string) ($r->aset_id ?? ''),
            'kode_aset'             => (string) ($r->kode_aset ?? '-'),
            'nama_aset'             => (string) ($r->nama_aset ?? '-'),
            'pegawai_id'            => (int) ($r->pegawai_id ?? 0),
            'pegawai_nama'          => (string) ($r->_pegawai_nama ?? 'Belum ditetapkan'),
            'pengurus_barang_id'    => (int) ($r->pengurus_barang_id ?? 0),
            'pengurus_nama'         => (string) ($r->_pengurus_nama ?? '-'),
            'tanggal_serah'         => (string) ($r->tanggal_serah ?? ''),
            'status'                => (string) ($r->status ?? 'draft'),
            'nomor_bast_kembali'    => (string) ($r->nomor_bast_kembali ?? ''),
            'tanggal_kembali'       => (string) ($r->tanggal_kembali ?? ''),
            'kondisi_kembali'       => (string) ($r->kondisi_kembali ?? ''),
            'keterangan'            => (string) ($r->keterangan ?? ''),
            'url_bast_penyerahan'   => ($f_serah !== '' && is_file(FCPATH . 'uploads/bast_aset/' . $f_serah)) ? $base . $f_serah : '',
            'url_pakta_integritas'  => ($f_pakta !== '' && is_file(FCPATH . 'uploads/bast_aset/' . $f_pakta)) ? $base . $f_pakta : '',
            'url_bast_pengembalian' => ($f_kemb !== '' && is_file(FCPATH . 'uploads/bast_aset/' . $f_kemb)) ? $base . $f_kemb : '',
        );
    }

    /**
     * Ambil BAST aktif & riwayat BAST selesai untuk 1 aset
     */
    public function getAsetBast($jenis = '')
    {
        $registry = $this->_get_aset_registry();
        $aset_id  = trim((string) $this->input->post('aset_id'));
        if (!isset($registry[$jenis]) || $aset_id === '' || !$this->db->table_exists('bast_aset')) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => true,
                'active'  => null,
                'history' => array(),
            )));
            return;
        }

        $rows = $this->db->query(
            "SELECT b.*, p1.nama_pegawai AS _pegawai_nama, p2.nama_pegawai AS _pengurus_nama "
                . "FROM bast_aset b "
                . "LEFT JOIN pegawai p1 ON p1.id_pegawai = b.pegawai_id "
                . "LEFT JOIN pegawai p2 ON p2.id_pegawai = b.pengurus_barang_id "
                . "WHERE b.jenis_aset = " . $this->db->escape($jenis)
                . " AND b.aset_id = " . $this->db->escape($aset_id)
                . " ORDER BY b.id_bast DESC"
        )->result();

        $active  = null;
        $history = array();
        foreach ($rows as $r) {
            $fmt = $this->_format_bast_row($r);
            if ($r->status !== 'selesai' && $active === null) {
                $active = $fmt;
            } else {
                $history[] = $fmt;
            }
        }

        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'success' => true,
            'active'  => $active,
            'history' => $history,
        )));
    }

    /**
     * Buat BAST Penyerahan & Pakta Integritas baru saat pemegang aset sudah terisi
     */
    public function createBast($jenis = '')
    {
        $registry = $this->_get_aset_registry();
        if (!isset($registry[$jenis])) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Jenis aset tidak valid.',
            )));
            return;
        }

        $cfg         = $registry[$jenis];
        $aset_id     = trim((string) $this->input->post('aset_id'));
        $nomor_bast  = trim((string) $this->input->post('nomor_bast'));
        $nomor_pakta = trim((string) $this->input->post('nomor_pakta'));
        $tgl_serah   = trim((string) $this->input->post('tanggal_serah'));
        $pengurus    = trim((string) $this->input->post('pengurus_barang_id'));
        $keterangan  = trim((string) $this->input->post('keterangan'));
        $wilayahId   = isset($this->jwt->wilayah_id) ? $this->jwt->wilayah_id : '1';

        if ($aset_id === '' || $nomor_bast === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl_serah)) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Nomor BAST dan Tanggal Serah wajib diisi.',
            )));
            return;
        }

        $this->db->where($cfg['pk'], $aset_id);
        if ($wilayahId != '1') {
            $this->db->where('kode_lokasi', $wilayahId);
        }
        $aset = $this->db->get($cfg['table'])->row();
        if (!$aset) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Data aset tidak ditemukan.',
            )));
            return;
        }

        $pegawai_id = isset($aset->pegawai_id) ? trim((string) $aset->pegawai_id) : '';
        if ($pegawai_id === '' || $pegawai_id === '0') {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Pemegang aset (pegawai) harus diisi terlebih dahulu sebelum membuat BAST.',
            )));
            return;
        }

        $exists = $this->db->query(
            "SELECT id_bast FROM bast_aset WHERE jenis_aset = " . $this->db->escape($jenis)
                . " AND aset_id = " . $this->db->escape($aset_id)
                . " AND status IN ('draft', 'aktif') LIMIT 1"
        )->row();
        if ($exists) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Aset ini sudah memiliki BAST aktif/draft.',
            )));
            return;
        }

        $code_col    = $cfg['code_col'];
        $name_col    = $cfg['name_col'];
        $kode_lokasi = (isset($aset->kode_lokasi) && trim((string) $aset->kode_lokasi) !== '') ? trim((string) $aset->kode_lokasi) : (string) $wilayahId;

        // Ambil kepala_id & pengurus_barang_id otomatis dari master_lokasi
        $lokRow = $this->db->query(
            "SELECT kepala_id, pengurus_barang_id FROM master_lokasi WHERE id_master_lokasi = " . $this->db->escape($kode_lokasi) . " LIMIT 1"
        )->row();

        $lok_pengurus = ($lokRow && !empty($lokRow->pengurus_barang_id)) ? trim((string) $lokRow->pengurus_barang_id) : '';
        $lok_kepala   = ($lokRow && !empty($lokRow->kepala_id)) ? trim((string) $lokRow->kepala_id) : '';

        $final_pengurus = ($pengurus !== '' && $pengurus !== '0') ? $pengurus : ($lok_pengurus !== '' ? $lok_pengurus : null);
        $final_kepala   = ($lok_kepala !== '' && $lok_kepala !== '0') ? $lok_kepala : null;

        $insert = array(
            'nomor_bast'         => $nomor_bast,
            'nomor_pakta'        => $nomor_pakta !== '' ? $nomor_pakta : null,
            'kode_lokasi'        => $kode_lokasi,
            'jenis_aset'         => $jenis,
            'aset_id'            => $aset_id,
            'kode_aset'          => isset($aset->$code_col) ? (string) $aset->$code_col : '',
            'nama_aset'          => isset($aset->$name_col) ? (string) $aset->$name_col : '',
            'pegawai_id'         => $pegawai_id,
            'pengurus_barang_id' => $final_pengurus,
            'kepala_id'          => $final_kepala,
            'tanggal_serah'      => $tgl_serah,
            'status'             => 'draft',
            'keterangan'         => $keterangan !== '' ? $keterangan : null,
            'created_by'         => isset($this->jwt->user_id) ? $this->jwt->user_id : null,
        );

        $ok = $this->db->insert('bast_aset', $insert);
        if (!$ok) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Gagal menyimpan data BAST.',
            )));
            return;
        }

        $newId = (int) $this->db->insert_id();
        $row = $this->db->query(
            "SELECT b.*, p1.nama_pegawai AS _pegawai_nama, p2.nama_pegawai AS _pengurus_nama "
                . "FROM bast_aset b "
                . "LEFT JOIN pegawai p1 ON p1.id_pegawai = b.pegawai_id "
                . "LEFT JOIN pegawai p2 ON p2.id_pegawai = b.pengurus_barang_id "
                . "WHERE b.id_bast = {$newId}"
        )->row();

        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'success' => true,
            'message' => 'BAST & Pakta Integritas berhasil dibuat. Silakan unggah dokumen bertanda tangan.',
            'bast'    => $row ? $this->_format_bast_row($row) : null,
        )));
    }

    /**
     * Upload dokumen scan/foto BAST Penyerahan atau Pakta Integritas
     */
    public function uploadBastDoc()
    {
        $id_bast  = (int) $this->input->post('id_bast');
        $doc_type = trim((string) $this->input->post('doc_type'));

        $allowed_map = array(
            'bast_penyerahan'  => 'file_bast_penyerahan',
            'pakta_integritas' => 'file_pakta_integritas',
        );

        if ($id_bast <= 0 || !isset($allowed_map[$doc_type]) || empty($_FILES['doc_file']['name'])) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Parameter atau file dokumen tidak valid.',
            )));
            return;
        }

        $bast = $this->db->get_where('bast_aset', array('id_bast' => $id_bast))->row();
        if (!$bast || $bast->status === 'selesai') {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'BAST tidak ditemukan atau sudah berstatus selesai.',
            )));
            return;
        }

        $upload_dir = FCPATH . 'uploads/bast_aset/';
        if (!is_dir($upload_dir)) {
            @mkdir($upload_dir, 0755, true);
        }

        $ext = strtolower(pathinfo($_FILES['doc_file']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, array('jpg', 'jpeg', 'png', 'webp', 'pdf'), true)) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Format dokumen harus JPG, PNG, WEBP, atau PDF.',
            )));
            return;
        }

        $filename = $doc_type . '_' . $id_bast . '_' . time() . '.' . $ext;
        $this->load->library('upload');
        $this->upload->initialize(array(
            'upload_path'   => $upload_dir,
            'allowed_types' => 'jpg|jpeg|png|webp|pdf',
            'max_size'      => 10240,
            'file_name'     => $filename,
            'overwrite'     => true,
        ));

        if (!$this->upload->do_upload('doc_file')) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => strip_tags($this->upload->display_errors('', '')),
            )));
            return;
        }

        $up   = $this->upload->data();
        $col  = $allowed_map[$doc_type];
        $upd  = array(
            $col         => $up['file_name'],
            'updated_at' => date('Y-m-d H:i:s'),
            'updated_by' => isset($this->jwt->user_id) ? $this->jwt->user_id : null,
        );

        // Otomatis aktifkan BAST begitu file BAST Penyerahan diunggah
        if ($doc_type === 'bast_penyerahan' || !empty($bast->file_bast_penyerahan)) {
            $upd['status'] = 'aktif';
        }

        $this->db->where('id_bast', $id_bast)->update('bast_aset', $upd);

        $row = $this->db->query(
            "SELECT b.*, p1.nama_pegawai AS _pegawai_nama, p2.nama_pegawai AS _pengurus_nama "
                . "FROM bast_aset b "
                . "LEFT JOIN pegawai p1 ON p1.id_pegawai = b.pegawai_id "
                . "LEFT JOIN pegawai p2 ON p2.id_pegawai = b.pengurus_barang_id "
                . "WHERE b.id_bast = {$id_bast}"
        )->row();

        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'success' => true,
            'message' => 'Dokumen berhasil diunggah.',
            'bast'    => $row ? $this->_format_bast_row($row) : null,
        )));
    }

    /**
     * Selesaikan BAST lama saat barang dikembalikan (WAJIB upload BAST Pengembalian dari pemegang ke pengurus barang)
     */
    public function completeBastReturn()
    {
        $id_bast      = (int) $this->input->post('id_bast');
        $nomor_kemb   = trim((string) $this->input->post('nomor_bast_kembali'));
        $tgl_kembali  = trim((string) $this->input->post('tanggal_kembali'));
        $kondisi_kemb = trim((string) $this->input->post('kondisi_kembali'));
        $keterangan   = trim((string) $this->input->post('keterangan'));

        if ($id_bast <= 0 || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl_kembali)) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Tanggal pengembalian wajib diisi.',
            )));
            return;
        }

        if (empty($_FILES['file_bast_pengembalian']['name'])) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Wajib mengunggah dokumen BAST Pengembalian (dari pemegang barang ke pengurus barang) agar BAST lama dianggap selesai.',
            )));
            return;
        }

        $bast = $this->db->get_where('bast_aset', array('id_bast' => $id_bast))->row();
        if (!$bast || $bast->status === 'selesai') {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'BAST tidak ditemukan atau sudah selesai.',
            )));
            return;
        }

        $upload_dir = FCPATH . 'uploads/bast_aset/';
        if (!is_dir($upload_dir)) {
            @mkdir($upload_dir, 0755, true);
        }

        $ext = strtolower(pathinfo($_FILES['file_bast_pengembalian']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, array('jpg', 'jpeg', 'png', 'webp', 'pdf'), true)) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Format BAST Pengembalian harus JPG, PNG, WEBP, atau PDF.',
            )));
            return;
        }

        $filename = 'bast_pengembalian_' . $id_bast . '_' . time() . '.' . $ext;
        $this->load->library('upload');
        $this->upload->initialize(array(
            'upload_path'   => $upload_dir,
            'allowed_types' => 'jpg|jpeg|png|webp|pdf',
            'max_size'      => 10240,
            'file_name'     => $filename,
            'overwrite'     => true,
        ));

        if (!$this->upload->do_upload('file_bast_pengembalian')) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => strip_tags($this->upload->display_errors('', '')),
            )));
            return;
        }

        $up = $this->upload->data();

        // 1. Tandai BAST lama menjadi SELESAI (tersimpan sebagai arsip permanen)
        $this->db->where('id_bast', $id_bast)->update('bast_aset', array(
            'status'                 => 'selesai',
            'nomor_bast_kembali'     => $nomor_kemb !== '' ? $nomor_kemb : null,
            'tanggal_kembali'        => $tgl_kembali,
            'kondisi_kembali'        => $kondisi_kemb !== '' ? $kondisi_kemb : null,
            'file_bast_pengembalian' => $up['file_name'],
            'keterangan'             => $keterangan !== '' ? $keterangan : $bast->keterangan,
            'updated_at'             => date('Y-m-d H:i:s'),
            'updated_by'             => isset($this->jwt->user_id) ? $this->jwt->user_id : null,
        ));

        // 2. Kosongkan pemegang aset (pegawai_id) pada tabel aset terkait agar siap untuk pemegang baru
        $registry = $this->_get_aset_registry();
        if (isset($registry[$bast->jenis_aset])) {
            $cfg = $registry[$bast->jenis_aset];
            $this->db->where($cfg['pk'], $bast->aset_id)
                ->update($cfg['table'], array('pegawai_id' => 0));
        }

        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'success' => true,
            'message' => 'Pengembalian barang tercatat. BAST lama berstatus SELESAI dan tersimpan sebagai arsip dokumen.',
        )));
    }

    /**
     * Halaman Rekap Data BAST & Pakta Integritas Mobile
     */
    public function bast()
    {
        $this->_render_mobile('mobile/v_bast', array(), 'menu', 'BAST & Pakta Integritas · E-BMD Mobile');
    }

    /**
     * Endpoint JSON daftar BAST & Pakta Integritas (filter status & pencarian)
     */
    public function getBastFeed()
    {
        $wilayahId = isset($this->jwt->wilayah_id) ? $this->jwt->wilayah_id : '1';
        $status    = trim((string) $this->input->post('status'));
        $fsearch   = trim((string) $this->input->post('fsearch'));
        $start     = max(0, (int) $this->input->post('start'));
        $length    = (int) $this->input->post('length');
        if ($length <= 0) $length = 20;

        $where = array();
        if ($wilayahId != '1') {
            $where[] = 'b.kode_lokasi = ' . $this->db->escape($wilayahId);
        }
        if (in_array($status, array('draft', 'aktif', 'selesai'), true)) {
            $where[] = 'b.status = ' . $this->db->escape($status);
        }
        if ($fsearch !== '') {
            $kw = $this->db->escape_like_str(strtolower($fsearch));
            $where[] = "(LOWER(COALESCE(b.nomor_bast, '')) LIKE '%{$kw}%' OR LOWER(COALESCE(b.nomor_pakta, '')) LIKE '%{$kw}%' OR LOWER(COALESCE(b.kode_aset, '')) LIKE '%{$kw}%' OR LOWER(COALESCE(b.nama_aset, '')) LIKE '%{$kw}%' OR LOWER(COALESCE(p1.nama_pegawai, '')) LIKE '%{$kw}%')";
        }

        $where_sql = count($where) > 0 ? (' WHERE ' . implode(' AND ', $where)) : '';

        $cnt = $this->db->query(
            "SELECT COUNT(*) AS cnt FROM bast_aset b LEFT JOIN pegawai p1 ON p1.id_pegawai = b.pegawai_id{$where_sql}"
        )->row();
        $total = $cnt ? (int) $cnt->cnt : 0;

        $rows = $this->db->query(
            "SELECT b.*, p1.nama_pegawai AS _pegawai_nama, p2.nama_pegawai AS _pengurus_nama "
                . "FROM bast_aset b "
                . "LEFT JOIN pegawai p1 ON p1.id_pegawai = b.pegawai_id "
                . "LEFT JOIN pegawai p2 ON p2.id_pegawai = b.pengurus_barang_id"
                . "{$where_sql} ORDER BY b.id_bast DESC LIMIT {$start}, {$length}"
        )->result();

        $items = array();
        foreach ($rows as $r) {
            $items[] = $this->_format_bast_row($r);
        }

        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'success' => true,
            'total'   => $total,
            'items'   => $items,
        )));
    }

    /**
     * Helper internal untuk memuat data lengkap BAST + Aset + Lokasi + Pegawai untuk cetak PDF
     */
    private function _load_bast_pdf_context($id_bast)
    {
        $id_bast = (int) $id_bast;
        if ($id_bast <= 0 || !$this->db->table_exists('bast_aset')) {
            show_404();
            return null;
        }

        $bast = $this->db->query(
            "SELECT b.*, "
                . "p1.nama_pegawai AS pemegang_nama, p1.nip AS pemegang_nip, p1.pangkat AS pemegang_pangkat, p1.gol_ruang AS pemegang_gol, p1.jabatan AS pemegang_jabatan, "
                . "p2.nama_pegawai AS pengurus_nama, p2.nip AS pengurus_nip, p2.pangkat AS pengurus_pangkat, p2.gol_ruang AS pengurus_gol, p2.jabatan AS pengurus_jabatan, "
                . "p3.nama_pegawai AS kepala_nama, p3.nip AS kepala_nip, p3.pangkat AS kepala_pangkat, p3.gol_ruang AS kepala_gol, p3.jabatan AS kepala_jabatan, "
                . "l.nama_lokasi, l.kepala_id AS lokasi_kepala_id, l.pengurus_barang_id AS lokasi_pengurus_id "
                . "FROM bast_aset b "
                . "LEFT JOIN pegawai p1 ON p1.id_pegawai = b.pegawai_id "
                . "LEFT JOIN pegawai p2 ON p2.id_pegawai = b.pengurus_barang_id "
                . "LEFT JOIN pegawai p3 ON p3.id_pegawai = b.kepala_id "
                . "LEFT JOIN master_lokasi l ON l.id_master_lokasi = b.kode_lokasi "
                . "WHERE b.id_bast = {$id_bast} LIMIT 1"
        )->row();

        if (!$bast) {
            show_404();
            return null;
        }

        // Ambil Kepala OPD langsung dari bast_aset.kepala_id (p3)
        $kepala = null;
        if (!empty($bast->kepala_nama)) {
            $kepala = (object) array(
                'nama_pegawai' => $bast->kepala_nama,
                'nip'          => $bast->kepala_nip ?? '',
                'pangkat'      => $bast->kepala_pangkat ?? '',
                'gol_ruang'    => $bast->kepala_gol ?? '',
                'jabatan'      => $bast->kepala_jabatan ?? '',
            );
        } elseif (!empty($bast->lokasi_kepala_id)) {
            // Fallback untuk data BAST lama yang dibuat sebelum kolom kepala_id ada
            $kepala = $this->db->get_where('pegawai', array('id_pegawai' => $bast->lokasi_kepala_id))->row();
        }

        // Fallback pengurus barang hanya untuk data BAST lama yang pengurus_barang_id-nya masih kosong
        if (empty($bast->pengurus_nama) && !empty($bast->lokasi_pengurus_id)) {
            $pb = $this->db->get_where('pegawai', array('id_pegawai' => $bast->lokasi_pengurus_id))->row();
            if ($pb) {
                $bast->pengurus_nama    = $pb->nama_pegawai ?? '';
                $bast->pengurus_nip     = $pb->nip ?? '';
                $bast->pengurus_pangkat = $pb->pangkat ?? '';
                $bast->pengurus_gol     = $pb->gol_ruang ?? '';
                $bast->pengurus_jabatan = $pb->jabatan ?? 'Pengurus Barang';
            }
        }

        // Ambil detail aset asli dari tabel KIB
        $registry = $this->_get_aset_registry();
        $aset_row = null;
        $aset_cfg = null;
        if (isset($registry[$bast->jenis_aset])) {
            $aset_cfg = $registry[$bast->jenis_aset];
            $aset_row = $this->db->where($aset_cfg['pk'], $bast->aset_id)->get($aset_cfg['table'])->row();
        }

        return array(
            'bast'     => $bast,
            'kepala'   => $kepala,
            'aset_row' => $aset_row,
            'aset_cfg' => $aset_cfg,
        );
    }

    /**
     * Format tanggal Indonesia untuk dokumen resmi (mis. 30 November 2026)
     */
    private function _tgl_indo_resmi($dateStr)
    {
        $ts = strtotime((string) $dateStr);
        if (!$ts) $ts = time();
        $hari  = array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');
        $bulan = array(1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
        return array(
            'hari'    => $hari[(int) date('w', $ts)],
            'tanggal' => date('d', $ts),
            'bulan'   => $bulan[(int) date('n', $ts)],
            'tahun'   => date('Y', $ts),
            'lengkap' => date('d', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts),
        );
    }

    /**
     * Bangun blok spesifikasi aset HTML untuk tabel dokumen PDF
     */
    private function _build_aset_spec_html($bast, $aset_row, $aset_cfg)
    {
        $kib   = $aset_cfg ? $aset_cfg['kib'] : 'BMD';
        $kode  = htmlspecialchars((string) ($bast->kode_aset ?: '-'), ENT_QUOTES, 'UTF-8');
        $nama  = htmlspecialchars((string) ($bast->nama_aset ?: '-'), ENT_QUOTES, 'UTF-8');
        $reg   = ($aset_row && !empty($aset_row->no_register)) ? htmlspecialchars((string) $aset_row->no_register, ENT_QUOTES, 'UTF-8') : '-';
        $tahun = ($aset_row && !empty($aset_row->tahun_perolehan)) ? htmlspecialchars((string) $aset_row->tahun_perolehan, ENT_QUOTES, 'UTF-8') : '-';
        $nilai = ($aset_row && isset($aset_row->nilai_perolehan)) ? 'Rp ' . number_format((float) $aset_row->nilai_perolehan, 0, ',', '.') : '-';

        $spek_parts = array();
        if ($aset_row) {
            if (!empty($aset_row->merk))         $spek_parts[] = 'Merk: ' . $aset_row->merk;
            if (!empty($aset_row->tipe))         $spek_parts[] = 'Tipe: ' . $aset_row->tipe;
            if (!empty($aset_row->nomor_polisi)) $spek_parts[] = 'Nopol: ' . $aset_row->nomor_polisi;
            if (!empty($aset_row->nomor_rangka)) $spek_parts[] = 'No. Rangka: ' . $aset_row->nomor_rangka;
            if (!empty($aset_row->nomor_mesin))  $spek_parts[] = 'No. Mesin: ' . $aset_row->nomor_mesin;
            if (!empty($aset_row->letak))        $spek_parts[] = 'Letak: ' . $aset_row->letak;
            if (!empty($aset_row->luas_tanah))   $spek_parts[] = 'Luas: ' . $aset_row->luas_tanah . ' m2';
            if (!empty($aset_row->bahan))        $spek_parts[] = 'Bahan: ' . $aset_row->bahan;
        }
        $spek = !empty($spek_parts) ? htmlspecialchars(implode(', ', $spek_parts), ENT_QUOTES, 'UTF-8') : '-';

        return '<table border="1" cellpadding="5" cellspacing="0" width="100%" style="font-size:9.5pt; border-collapse:collapse;">'
            . '<tr style="background-color:#eef2f7; font-weight:bold; text-align:center;">'
            . '<th width="7%">No</th>'
            . '<th width="20%">Kode / Register</th>'
            . '<th width="24%">Nama Barang (' . $kib . ')</th>'
            . '<th width="27%">Spesifikasi</th>'
            . '<th width="8%">Tahun</th>'
            . '<th width="14%">Nilai Perolehan</th>'
            . '</tr>'
            . '<tr>'
            . '<td align="center">1</td>'
            . '<td>' . $kode . '<br/><span style="font-size:8.5pt; color:#555;">Reg: ' . $reg . '</span></td>'
            . '<td><strong>' . $nama . '</strong></td>'
            . '<td>' . $spek . '</td>'
            . '<td align="center">' . $tahun . '</td>'
            . '<td align="right">' . $nilai . '</td>'
            . '</tr>'
            . '</table>';
    }

    /**
     * Inisialisasi TCPDF standar A4 resmi
     */
    private function _init_pdf($docTitle)
    {
        $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetCreator('E-BMD Setda Inventori');
        $pdf->SetAuthor('Pengurus Barang');
        $pdf->SetTitle($docTitle);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(16, 12, 16);
        $pdf->SetAutoPageBreak(true, 12);
        $pdf->AddPage();
        $pdf->SetFont('helvetica', '', 9.5);
        return $pdf;
    }

    /**
     * Cetak PDF Berita Acara Serah Terima (BAST Penyerahan)
     */
    public function cetakBast($id_bast = 0)
    {
        $ctx = $this->_load_bast_pdf_context($id_bast);
        if (!$ctx) return;

        $b       = $ctx['bast'];
        $kepala  = $ctx['kepala'];
        $opd     = !empty($b->nama_lokasi) && strtolower($b->nama_lokasi) !== 'tidak diketahui'
            ? strtoupper($b->nama_lokasi) : 'SEKRETARIAT DAERAH';
        $tgl     = $this->_tgl_indo_resmi($b->tanggal_serah);
        $tblAset = $this->_build_aset_spec_html($b, $ctx['aset_row'], $ctx['aset_cfg']);

        $p1Nama = htmlspecialchars((string) ($b->pengurus_nama ?: '........................................'), ENT_QUOTES, 'UTF-8');
        $p1Nip  = htmlspecialchars((string) ($b->pengurus_nip ?: '........................................'), ENT_QUOTES, 'UTF-8');
        $p1Jab  = htmlspecialchars((string) ($b->pengurus_jabatan ?: 'Pengurus Barang'), ENT_QUOTES, 'UTF-8');

        $p2Nama = htmlspecialchars((string) ($b->pemegang_nama ?: '........................................'), ENT_QUOTES, 'UTF-8');
        $p2Nip  = htmlspecialchars((string) ($b->pemegang_nip ?: '........................................'), ENT_QUOTES, 'UTF-8');
        $p2Pang = htmlspecialchars(trim((string) ($b->pemegang_pangkat ?? '') . ' ' . (string) ($b->pemegang_gol ?? '')) ?: '-', ENT_QUOTES, 'UTF-8');
        $p2Jab  = htmlspecialchars((string) ($b->pemegang_jabatan ?: '-'), ENT_QUOTES, 'UTF-8');

        $kepNama = ($kepala && !empty($kepala->nama_pegawai)) ? htmlspecialchars((string) $kepala->nama_pegawai, ENT_QUOTES, 'UTF-8') : '........................................';
        $kepNip  = ($kepala && !empty($kepala->nip)) ? 'NIP. ' . htmlspecialchars((string) $kepala->nip, ENT_QUOTES, 'UTF-8') : 'NIP. ...................................';

        $html = '<div style="text-align:center; border-bottom:2.5px solid #000; padding-bottom:6px;">'
            . '<div style="font-size:12pt; font-weight:bold;">PEMERINTAH KABUPATEN SUMENEP</div>'
            . '<div style="font-size:13pt; font-weight:bold;">' . htmlspecialchars($opd, ENT_QUOTES, 'UTF-8') . '</div>'
            . '<div style="font-size:8.5pt; color:#333;">Sistem Informasi Manajemen Barang Milik Daerah (E-BMD)</div>'
            . '</div>'
            . '<br/>'
            . '<div style="text-align:center;">'
            . '<div style="font-size:12pt; font-weight:bold; text-decoration:underline;">BERITA ACARA SERAH TERIMA BARANG MILIK DAERAH</div>'
            . '<div style="font-size:10pt;">Nomor: ' . htmlspecialchars((string) $b->nomor_bast, ENT_QUOTES, 'UTF-8') . '</div>'
            . '</div>'
            . '<br/>'
            . '<p style="text-align:justify; line-height:1.5;">Pada hari ini <strong>' . $tgl['hari'] . '</strong> tanggal <strong>' . $tgl['tanggal'] . '</strong> bulan <strong>' . $tgl['bulan'] . '</strong> tahun <strong>' . $tgl['tahun'] . '</strong>, kami yang bertanda tangan di bawah ini:</p>'
            . '<table cellpadding="2" cellspacing="0" width="100%" style="font-size:9.5pt;">'
            . '<tr><td width="5%"><strong>1.</strong></td><td width="22%">Nama</td><td width="3%">:</td><td width="70%"><strong>' . $p1Nama . '</strong></td></tr>'
            . '<tr><td></td><td>NIP</td><td>:</td><td>' . $p1Nip . '</td></tr>'
            . '<tr><td></td><td>Jabatan</td><td>:</td><td>' . $p1Jab . '</td></tr>'
            . '<tr><td></td><td colspan="3">Selanjutnya disebut sebagai <strong>PIHAK PERTAMA</strong> (Yang Menyerahkan).</td></tr>'
            . '<tr><td colspan="4" height="6"></td></tr>'
            . '<tr><td><strong>2.</strong></td><td>Nama</td><td>:</td><td><strong>' . $p2Nama . '</strong></td></tr>'
            . '<tr><td></td><td>NIP</td><td>:</td><td>' . $p2Nip . '</td></tr>'
            . '<tr><td></td><td>Pangkat / Gol.</td><td>:</td><td>' . $p2Pang . '</td></tr>'
            . '<tr><td></td><td>Jabatan</td><td>:</td><td>' . $p2Jab . '</td></tr>'
            . '<tr><td></td><td colspan="3">Selanjutnya disebut sebagai <strong>PIHAK KEDUA</strong> (Yang Menerima / Pemegang Barang).</td></tr>'
            . '</table>'
            . '<p style="text-align:justify; line-height:1.5;"><strong>PIHAK PERTAMA</strong> menyerahkan kepada <strong>PIHAK KEDUA</strong>, dan <strong>PIHAK KEDUA</strong> menyatakan menerima Barang Milik Daerah (BMD) untuk keperluan pelaksanaan tugas kedinasan dengan rincian sebagai berikut:</p>'
            . $tblAset
            . '<p style="text-align:justify; line-height:1.5;">Sejak ditandatanganinya Berita Acara Serah Terima ini, segala tanggung jawab penggunaan, pengamanan, dan pemeliharaan atas Barang Milik Daerah tersebut beralih kepada <strong>PIHAK KEDUA</strong>. Apabila barang tersebut tidak lagi digunakan atau <strong>PIHAK KEDUA</strong> mengalami mutasi/pensiun, maka wajib mengembalikan barang tersebut kepada <strong>PIHAK PERTAMA</strong> disertai Berita Acara Pengembalian.</p>'
            . '<p style="text-align:justify; line-height:1.5;">Demikian Berita Acara Serah Terima ini dibuat dengan sebenarnya untuk dipergunakan sebagaimana mestinya.</p>'
            . '<br/>'
            . '<table nobr="true" cellpadding="2" cellspacing="0" width="100%" style="font-size:9.5pt; text-align:center;">'
            . '<tr>'
            . '<td width="50%"><strong>PIHAK KEDUA</strong><br/>Yang Menerima / Pemegang Barang</td>'
            . '<td width="50%">Sumenep, ' . $tgl['lengkap'] . '<br/><strong>PIHAK PERTAMA</strong><br/>Yang Menyerahkan</td>'
            . '</tr>'
            . '<tr><td height="44"></td><td></td></tr>'
            . '<tr>'
            . '<td><strong><u>' . $p2Nama . '</u></strong><br/>NIP. ' . $p2Nip . '</td>'
            . '<td><strong><u>' . $p1Nama . '</u></strong><br/>NIP. ' . $p1Nip . '</td>'
            . '</tr>'
            . '<tr><td colspan="2" height="10"></td></tr>'
            . '<tr><td colspan="2">Mengetahui,<br/><strong>Kepala ' . htmlspecialchars($opd, ENT_QUOTES, 'UTF-8') . '</strong></td></tr>'
            . '<tr><td colspan="2" height="42"></td></tr>'
            . '<tr><td colspan="2"><strong><u>' . $kepNama . '</u></strong><br/>' . $kepNip . '</td></tr>'
            . '</table>';

        $pdf = $this->_init_pdf('BAST_' . $b->nomor_bast);
        $pdf->writeHTML($html, true, false, true, false, '');
        $pdf->Output('BAST_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $b->nomor_bast) . '.pdf', 'I');
    }

    /**
     * Cetak PDF Pakta Integritas Pemegang Barang Milik Daerah
     */
    public function cetakPakta($id_bast = 0)
    {
        $ctx = $this->_load_bast_pdf_context($id_bast);
        if (!$ctx) return;

        $b       = $ctx['bast'];
        $opd     = !empty($b->nama_lokasi) && strtolower($b->nama_lokasi) !== 'tidak diketahui'
            ? strtoupper($b->nama_lokasi) : 'SEKRETARIAT DAERAH';
        $tgl     = $this->_tgl_indo_resmi($b->tanggal_serah);
        $tblAset = $this->_build_aset_spec_html($b, $ctx['aset_row'], $ctx['aset_cfg']);

        $p2Nama = htmlspecialchars((string) ($b->pemegang_nama ?: '........................................'), ENT_QUOTES, 'UTF-8');
        $p2Nip  = htmlspecialchars((string) ($b->pemegang_nip ?: '........................................'), ENT_QUOTES, 'UTF-8');
        $p2Pang = htmlspecialchars(trim((string) ($b->pemegang_pangkat ?? '') . ' ' . (string) ($b->pemegang_gol ?? '')) ?: '-', ENT_QUOTES, 'UTF-8');
        $p2Jab  = htmlspecialchars((string) ($b->pemegang_jabatan ?: '-'), ENT_QUOTES, 'UTF-8');
        $noPakta = !empty($b->nomor_pakta) ? htmlspecialchars((string) $b->nomor_pakta, ENT_QUOTES, 'UTF-8') : htmlspecialchars((string) $b->nomor_bast, ENT_QUOTES, 'UTF-8');

        $html = '<div style="text-align:center; border-bottom:2.5px solid #000; padding-bottom:6px;">'
            . '<div style="font-size:12pt; font-weight:bold;">PEMERINTAH KABUPATEN SUMENEP</div>'
            . '<div style="font-size:13pt; font-weight:bold;">' . htmlspecialchars($opd, ENT_QUOTES, 'UTF-8') . '</div>'
            . '<div style="font-size:8.5pt; color:#333;">Sistem Informasi Manajemen Barang Milik Daerah (E-BMD)</div>'
            . '</div>'
            . '<br/>'
            . '<div style="text-align:center;">'
            . '<div style="font-size:12pt; font-weight:bold; text-decoration:underline;">PAKTA INTEGRITAS PEMEGANG BARANG MILIK DAERAH</div>'
            . '<div style="font-size:10pt;">Nomor: ' . $noPakta . '</div>'
            . '</div>'
            . '<br/>'
            . '<p style="text-align:justify; line-height:1.45;">Saya yang bertanda tangan di bawah ini:</p>'
            . '<table cellpadding="2" cellspacing="0" width="100%" style="font-size:9.5pt;">'
            . '<tr><td width="24%">Nama</td><td width="3%">:</td><td width="73%"><strong>' . $p2Nama . '</strong></td></tr>'
            . '<tr><td>NIP</td><td>:</td><td>' . $p2Nip . '</td></tr>'
            . '<tr><td>Pangkat / Gol.</td><td>:</td><td>' . $p2Pang . '</td></tr>'
            . '<tr><td>Jabatan</td><td>:</td><td>' . $p2Jab . '</td></tr>'
            . '<tr><td>Unit Kerja / OPD</td><td>:</td><td>' . htmlspecialchars($opd, ENT_QUOTES, 'UTF-8') . '</td></tr>'
            . '</table>'
            . '<p style="text-align:justify; line-height:1.45;">Sehubungan dengan penunjukan saya sebagai pemegang/pengguna Barang Milik Daerah (BMD) sebagaimana tercantum dalam BAST Nomor <strong>' . htmlspecialchars((string) $b->nomor_bast, ENT_QUOTES, 'UTF-8') . '</strong>:</p>'
            . $tblAset
            . '<p style="text-align:justify; line-height:1.45;">Dengan ini menyatakan dengan penuh kesadaran dan tanggung jawab bahwa saya:</p>'
            . '<ol style="font-size:9.5pt; line-height:1.5; text-align:justify;">'
            . '<li>Akan menggunakan Barang Milik Daerah tersebut semata-mata untuk menunjang pelaksanaan tugas dan fungsi kedinasan.</li>'
            . '<li>Akan memelihara, merawat, dan menjaga keamanan fisik serta kelengkapan dokumen barang (termasuk STNK/BPKB bila kendaraan) dengan sebaik-baiknya.</li>'
            . '<li>Tidak akan memindahtangankan, meminjamkan kepada pihak yang tidak berhak, menggadaikan, menyewakan, atau mengubah bentuk/spesifikasi barang tanpa izin tertulis dari pejabat yang berwenang.</li>'
            . '<li>Bersedia melakukan pelaporan kondisi barang dan mengikuti inventarisasi/pengecekan fisik sewaktu-waktu diperlukan oleh Pengurus Barang atau tim pemeriksa.</li>'
            . '<li>Bersedia menyerahkan kembali Barang Milik Daerah beserta seluruh kelengkapannya kepada Pengurus Barang disertai <strong>Berita Acara Pengembalian</strong> apabila saya pindah tugas (mutasi), purna tugas (pensiun), atau sewaktu-waktu ditarik oleh pimpinan.</li>'
            . '<li>Bersedia menerima sanksi sesuai ketentuan peraturan perundang-undangan yang berlaku, termasuk Tuntutan Ganti Rugi (TGR), apabila terjadi kehilangan atau kerusakan berat akibat kelalaian saya.</li>'
            . '</ol>'
            . '<p style="text-align:justify; line-height:1.45;">Demikian Pakta Integritas ini saya buat dan tandatangani dengan sebenarnya tanpa paksaan dari pihak mana pun.</p>'
            . '<br/>'
            . '<table nobr="true" cellpadding="2" cellspacing="0" width="100%" style="font-size:9.5pt; text-align:center;">'
            . '<tr>'
            . '<td width="50%"></td>'
            . '<td width="50%">Sumenep, ' . $tgl['lengkap'] . '<br/><strong>Yang Membuat Pernyataan,</strong></td>'
            . '</tr>'
            . '<tr><td></td><td height="46" style="vertical-align:middle; font-size:8pt; color:#777;">(Meterai Rp 10.000 &amp; Tanda Tangan)</td></tr>'
            . '<tr>'
            . '<td></td>'
            . '<td><strong><u>' . $p2Nama . '</u></strong><br/>NIP. ' . $p2Nip . '</td>'
            . '</tr>'
            . '</table>';

        $pdf = $this->_init_pdf('Pakta_Integritas_' . $noPakta);
        $pdf->writeHTML($html, true, false, true, false, '');
        $pdf->Output('Pakta_Integritas_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $noPakta) . '.pdf', 'I');
    }

    /**
     * Cetak PDF Berita Acara Pengembalian Barang (Pemegang Barang -> Pengurus Barang)
     */
    public function cetakBastKembali($id_bast = 0)
    {
        $ctx = $this->_load_bast_pdf_context($id_bast);
        if (!$ctx) return;

        $b       = $ctx['bast'];
        $kepala  = $ctx['kepala'];
        $opd     = !empty($b->nama_lokasi) && strtolower($b->nama_lokasi) !== 'tidak diketahui'
            ? strtoupper($b->nama_lokasi) : 'SEKRETARIAT DAERAH';
        $tglKemb = $this->_tgl_indo_resmi(!empty($b->tanggal_kembali) ? $b->tanggal_kembali : date('Y-m-d'));
        $tblAset = $this->_build_aset_spec_html($b, $ctx['aset_row'], $ctx['aset_cfg']);

        $noKemb  = !empty($b->nomor_bast_kembali) ? htmlspecialchars((string) $b->nomor_bast_kembali, ENT_QUOTES, 'UTF-8') : ('BAST-K/' . $b->id_bast . '/' . date('Y'));
        $kondisi = !empty($b->kondisi_kembali) ? htmlspecialchars((string) $b->kondisi_kembali, ENT_QUOTES, 'UTF-8') : 'Baik';

        $p1Nama = htmlspecialchars((string) ($b->pemegang_nama ?: '........................................'), ENT_QUOTES, 'UTF-8');
        $p1Nip  = htmlspecialchars((string) ($b->pemegang_nip ?: '........................................'), ENT_QUOTES, 'UTF-8');
        $p1Jab  = htmlspecialchars((string) ($b->pemegang_jabatan ?: 'Pemegang Barang'), ENT_QUOTES, 'UTF-8');

        $p2Nama = htmlspecialchars((string) ($b->pengurus_nama ?: '........................................'), ENT_QUOTES, 'UTF-8');
        $p2Nip  = htmlspecialchars((string) ($b->pengurus_nip ?: '........................................'), ENT_QUOTES, 'UTF-8');
        $p2Jab  = htmlspecialchars((string) ($b->pengurus_jabatan ?: 'Pengurus Barang'), ENT_QUOTES, 'UTF-8');

        $kepNama = ($kepala && !empty($kepala->nama_pegawai)) ? htmlspecialchars((string) $kepala->nama_pegawai, ENT_QUOTES, 'UTF-8') : '........................................';
        $kepNip  = ($kepala && !empty($kepala->nip)) ? 'NIP. ' . htmlspecialchars((string) $kepala->nip, ENT_QUOTES, 'UTF-8') : 'NIP. ...................................';

        $html = '<div style="text-align:center; border-bottom:2.5px solid #000; padding-bottom:6px;">'
            . '<div style="font-size:12pt; font-weight:bold;">PEMERINTAH KABUPATEN SUMENEP</div>'
            . '<div style="font-size:13pt; font-weight:bold;">' . htmlspecialchars($opd, ENT_QUOTES, 'UTF-8') . '</div>'
            . '<div style="font-size:8.5pt; color:#333;">Sistem Informasi Manajemen Barang Milik Daerah (E-BMD)</div>'
            . '</div>'
            . '<br/>'
            . '<div style="text-align:center;">'
            . '<div style="font-size:12pt; font-weight:bold; text-decoration:underline;">BERITA ACARA PENGEMBALIAN BARANG MILIK DAERAH</div>'
            . '<div style="font-size:10pt;">Nomor: ' . $noKemb . '</div>'
            . '</div>'
            . '<br/>'
            . '<p style="text-align:justify; line-height:1.5;">Pada hari ini <strong>' . $tglKemb['hari'] . '</strong> tanggal <strong>' . $tglKemb['tanggal'] . '</strong> bulan <strong>' . $tglKemb['bulan'] . '</strong> tahun <strong>' . $tglKemb['tahun'] . '</strong>, kami yang bertanda tangan di bawah ini:</p>'
            . '<table cellpadding="2" cellspacing="0" width="100%" style="font-size:9.5pt;">'
            . '<tr><td width="5%"><strong>1.</strong></td><td width="22%">Nama</td><td width="3%">:</td><td width="70%"><strong>' . $p1Nama . '</strong></td></tr>'
            . '<tr><td></td><td>NIP</td><td>:</td><td>' . $p1Nip . '</td></tr>'
            . '<tr><td></td><td>Jabatan</td><td>:</td><td>' . $p1Jab . '</td></tr>'
            . '<tr><td></td><td colspan="3">Selanjutnya disebut sebagai <strong>PIHAK PERTAMA</strong> (Pemegang Barang yang Mengembalikan).</td></tr>'
            . '<tr><td colspan="4" height="6"></td></tr>'
            . '<tr><td><strong>2.</strong></td><td>Nama</td><td>:</td><td><strong>' . $p2Nama . '</strong></td></tr>'
            . '<tr><td></td><td>NIP</td><td>:</td><td>' . $p2Nip . '</td></tr>'
            . '<tr><td></td><td>Jabatan</td><td>:</td><td>' . $p2Jab . '</td></tr>'
            . '<tr><td></td><td colspan="3">Selanjutnya disebut sebagai <strong>PIHAK KEDUA</strong> (Pengurus Barang yang Menerima Kembali).</td></tr>'
            . '</table>'
            . '<p style="text-align:justify; line-height:1.5;"><strong>PIHAK PERTAMA</strong> mengembalikan kepada <strong>PIHAK KEDUA</strong> Barang Milik Daerah (BMD) yang sebelumnya diserahkan berdasarkan BAST Nomor <strong>' . htmlspecialchars((string) $b->nomor_bast, ENT_QUOTES, 'UTF-8') . '</strong> dalam kondisi <strong>' . $kondisi . '</strong>, dengan rincian sebagai berikut:</p>'
            . $tblAset
            . '<p style="text-align:justify; line-height:1.5;">Dengan ditandatanganinya Berita Acara Pengembalian ini, maka Berita Acara Serah Terima Nomor <strong>' . htmlspecialchars((string) $b->nomor_bast, ENT_QUOTES, 'UTF-8') . '</strong> dinyatakan <strong>SELESAI</strong> dan tanggung jawab pengelolaan barang kembali kepada <strong>PIHAK KEDUA</strong> (Pengurus Barang).</p>'
            . '<br/>'
            . '<table nobr="true" cellpadding="2" cellspacing="0" width="100%" style="font-size:9.5pt; text-align:center;">'
            . '<tr>'
            . '<td width="50%"><strong>PIHAK KEDUA</strong><br/>Pengurus Barang (Yang Menerima)</td>'
            . '<td width="50%">Sumenep, ' . $tglKemb['lengkap'] . '<br/><strong>PIHAK PERTAMA</strong><br/>Pemegang Barang (Yang Mengembalikan)</td>'
            . '</tr>'
            . '<tr><td height="44"></td><td></td></tr>'
            . '<tr>'
            . '<td><strong><u>' . $p2Nama . '</u></strong><br/>NIP. ' . $p2Nip . '</td>'
            . '<td><strong><u>' . $p1Nama . '</u></strong><br/>NIP. ' . $p1Nip . '</td>'
            . '</tr>'
            . '<tr><td colspan="2" height="10"></td></tr>'
            . '<tr><td colspan="2">Mengetahui,<br/><strong>Kepala ' . htmlspecialchars($opd, ENT_QUOTES, 'UTF-8') . '</strong></td></tr>'
            . '<tr><td colspan="2" height="42"></td></tr>'
            . '<tr><td colspan="2"><strong><u>' . $kepNama . '</u></strong><br/>' . $kepNip . '</td></tr>'
            . '</table>';

        $pdf = $this->_init_pdf('BAST_Pengembalian_' . $noKemb);
        $pdf->writeHTML($html, true, false, true, false, '');
        $pdf->Output('BAST_Pengembalian_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $noKemb) . '.pdf', 'I');
    }

    /**
     * Halaman Kelola Pegawai khusus Mobile (Tambah, Ubah, Nonaktifkan)
     */
    public function pegawai()
    {
        $this->_render_mobile('mobile/v_pegawai', array(), 'menu', 'Data Pegawai · E-BMD Mobile');
    }

    /**
     * Endpoint JSON daftar pegawai mobile (filter status aktif/nonaktif & pencarian)
     */
    public function getPegawaiFeed()
    {
        $status  = trim((string) $this->input->post('status'));
        $fsearch = trim((string) $this->input->post('fsearch'));
        $start   = max(0, (int) $this->input->post('start'));
        $length  = (int) $this->input->post('length');
        if ($length <= 0) $length = 20;

        $where = array();
        if ($status === '1') {
            $where[] = '(status_aktif = 1 OR status_aktif IS NULL)';
        } elseif ($status === '0') {
            $where[] = 'status_aktif = 0';
        }

        if ($fsearch !== '') {
            $kw = $this->db->escape_like_str(strtolower($fsearch));
            $where[] = "(LOWER(COALESCE(nama_pegawai, '')) LIKE '%{$kw}%' OR LOWER(COALESCE(nip, '')) LIKE '%{$kw}%' OR LOWER(COALESCE(jabatan, '')) LIKE '%{$kw}%' OR LOWER(COALESCE(telepon, '')) LIKE '%{$kw}%')";
        }

        $where_sql = count($where) > 0 ? (' WHERE ' . implode(' AND ', $where)) : '';

        $cnt   = $this->db->query("SELECT COUNT(*) AS cnt FROM pegawai{$where_sql}")->row();
        $total = $cnt ? (int) $cnt->cnt : 0;

        $rows = $this->db->query(
            "SELECT id_pegawai, nip, nama_pegawai, pangkat, gol_ruang, jabatan, telepon, alamat, status_aktif, img_ktp "
                . "FROM pegawai{$where_sql} "
                . "ORDER BY COALESCE(status_aktif, 1) DESC, nama_pegawai ASC "
                . "LIMIT {$start}, {$length}"
        )->result();

        $items = array();
        foreach ($rows as $r) {
            $is_aktif = ($r->status_aktif === null || (int) $r->status_aktif === 1) ? 1 : 0;
            $fimg = trim((string) ($r->img_ktp ?? ''));
            $foto_url = ($fimg !== '' && is_file(FCPATH . 'uploads/pegawai/' . $fimg))
                ? base_url('uploads/pegawai/' . $fimg) : '';
            $items[] = array(
                'id_pegawai'   => (string) $r->id_pegawai,
                'nip'          => (string) ($r->nip ?? ''),
                'nama_pegawai' => (string) ($r->nama_pegawai ?? ''),
                'pangkat'      => (string) ($r->pangkat ?? ''),
                'gol_ruang'    => (string) ($r->gol_ruang ?? ''),
                'jabatan'      => (string) ($r->jabatan ?? ''),
                'telepon'      => (string) ($r->telepon ?? ''),
                'alamat'       => (string) ($r->alamat ?? ''),
                'status_aktif' => $is_aktif,
                'foto_url'     => $foto_url,
            );
        }

        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'success' => true,
            'total'   => $total,
            'items'   => $items,
        )));
    }

    /**
     * Tambah atau Ubah data pegawai dari mobile
     */
    public function savePegawai()
    {
        $id_pegawai   = trim((string) $this->input->post('id_pegawai'));
        $nama_pegawai = trim((string) $this->input->post('nama_pegawai'));
        $nip          = trim((string) $this->input->post('nip'));
        $pangkat      = trim((string) $this->input->post('pangkat'));
        $gol_ruang    = trim((string) $this->input->post('gol_ruang'));
        $jabatan      = trim((string) $this->input->post('jabatan'));
        $telepon      = trim((string) $this->input->post('telepon'));
        $alamat       = trim((string) $this->input->post('alamat'));
        $wilayahId    = isset($this->jwt->wilayah_id) ? $this->jwt->wilayah_id : '1';
        $userId       = isset($this->jwt->user_id) ? $this->jwt->user_id : null;

        if ($nama_pegawai === '') {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Nama pegawai wajib diisi.',
            )));
            return;
        }

        $payload = array(
            'nip'          => $nip,
            'nama_pegawai' => $nama_pegawai,
            'pangkat'      => $pangkat,
            'gol_ruang'    => $gol_ruang,
            'jabatan'      => $jabatan,
            'telepon'      => $telepon,
            'alamat'       => $alamat,
        );

        if ($id_pegawai === '') {
            $new_id = function_exists('getKey') ? getKey($userId) : ('PEG' . time() . mt_rand(100, 999));
            $target_id = (string) $new_id;
        } else {
            $target_id = $id_pegawai;
        }

        // Proses upload foto pegawai jika diunggah (disimpan ke uploads/pegawai/ & kolom img_ktp)
        if (!empty($_FILES['foto_pegawai']['name'])) {
            $upload_dir = FCPATH . 'uploads/pegawai/';
            if (!is_dir($upload_dir)) {
                @mkdir($upload_dir, 0755, true);
            }
            $ext = strtolower(pathinfo($_FILES['foto_pegawai']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, array('jpg', 'jpeg', 'png', 'webp', 'gif'), true)) {
                $this->output->set_content_type('application/json')->set_output(json_encode(array(
                    'success' => false,
                    'message' => 'Format foto pegawai harus JPG, PNG, atau WEBP.',
                )));
                return;
            }
            $safe_id  = preg_replace('/[^a-zA-Z0-9_-]/', '', $target_id);
            $filename = 'peg_' . $safe_id . '_' . time() . '.' . $ext;
            $this->load->library('upload');
            $this->upload->initialize(array(
                'upload_path'   => $upload_dir,
                'allowed_types' => 'jpg|jpeg|png|webp|gif',
                'max_size'      => 10240,
                'file_name'     => $filename,
                'overwrite'     => true,
            ));
            if (!$this->upload->do_upload('foto_pegawai')) {
                $this->output->set_content_type('application/json')->set_output(json_encode(array(
                    'success' => false,
                    'message' => strip_tags($this->upload->display_errors('', '')),
                )));
                return;
            }
            $up = $this->upload->data();
            $payload['img_ktp'] = $up['file_name'];
        }

        if ($id_pegawai === '') {
            $payload['id_pegawai']       = $target_id;
            $payload['master_lokasi_id'] = (string) $wilayahId;
            $payload['status_aktif']     = 1;
            $payload['created_at']       = date('Y-m-d H:i:s');
            $payload['created_by']       = $userId;

            $ok = $this->db->insert('pegawai', $payload);
            $msg = 'Pegawai baru berhasil ditambahkan.';
        } else {
            $payload['updated_at'] = date('Y-m-d H:i:s');
            $payload['updated_by'] = $userId;

            $ok = $this->db->where('id_pegawai', $id_pegawai)->update('pegawai', $payload);
            $msg = 'Data pegawai berhasil diperbarui.';
        }

        if ($ok) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => true,
                'message' => $msg,
            )));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Gagal menyimpan data pegawai.',
            )));
        }
    }

    /**
     * Nonaktifkan atau aktifkan kembali pegawai (status_aktif: 0 / 1)
     */
    public function togglePegawaiStatus()
    {
        $id_pegawai   = trim((string) $this->input->post('id_pegawai'));
        $status_aktif = ((int) $this->input->post('status_aktif') === 1) ? 1 : 0;

        if ($id_pegawai === '') {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'ID pegawai tidak valid.',
            )));
            return;
        }

        $ok = $this->db->where('id_pegawai', $id_pegawai)->update('pegawai', array(
            'status_aktif' => $status_aktif,
            'updated_at'   => date('Y-m-d H:i:s'),
            'updated_by'   => isset($this->jwt->user_id) ? $this->jwt->user_id : null,
        ));

        if ($ok) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success'      => true,
                'status_aktif' => $status_aktif,
                'message'      => $status_aktif === 1 ? 'Pegawai berhasil diaktifkan kembali.' : 'Pegawai berhasil dinonaktifkan.',
            )));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Gagal mengubah status pegawai.',
            )));
        }
    }

    /**
     * Ambil daftar seluruh aset (lintas KIB A-E) yang dipegang oleh 1 pegawai
     */
    public function getPegawaiAset()
    {
        $id_pegawai = trim((string) $this->input->post('id_pegawai'));
        $wilayahId  = isset($this->jwt->wilayah_id) ? $this->jwt->wilayah_id : '1';

        if ($id_pegawai === '') {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success'         => false,
                'total_items'     => 0,
                'total_nilai_fmt' => 'Rp 0',
                'items'           => array(),
            )));
            return;
        }

        $registry    = $this->_get_aset_registry();
        $hasBastTbl  = $this->db->table_exists('bast_aset');
        $bastMap     = array();

        if ($hasBastTbl) {
            $bRows = $this->db->query(
                "SELECT jenis_aset, aset_id, status FROM bast_aset "
                    . "WHERE pegawai_id = " . $this->db->escape($id_pegawai) . " "
                    . "ORDER BY FIELD(status, 'aktif', 'draft', 'selesai'), id_bast DESC"
            )->result();
            foreach ($bRows as $br) {
                $key = $br->jenis_aset . '|' . $br->aset_id;
                if (!isset($bastMap[$key])) {
                    $bastMap[$key] = (string) $br->status;
                }
            }
        }

        $items       = array();
        $total_nilai = 0;

        foreach ($registry as $jenis => $cfg) {
            $where = array("pegawai_id = " . $this->db->escape($id_pegawai));
            if ($wilayahId != '1') {
                $where[] = "kode_lokasi = " . $this->db->escape($wilayahId);
            }
            $rows = $this->db->query(
                "SELECT * FROM {$cfg['table']} WHERE " . implode(' AND ', $where)
                    . " ORDER BY CAST(COALESCE(tahun_perolehan, 0) AS UNSIGNED) DESC LIMIT 100"
            )->result();

            $pk       = $cfg['pk'];
            $code_col = $cfg['code_col'];
            $name_col = $cfg['name_col'];
            $sub_col  = $cfg['sub_col'];

            foreach ($rows as $r) {
                $aid   = isset($r->$pk) ? (string) $r->$pk : '';
                $nilai = isset($r->nilai_perolehan) ? (float) $r->nilai_perolehan : 0;
                $total_nilai += $nilai;
                $bKey = $jenis . '|' . $aid;

                $items[] = array(
                    'jenis'       => $jenis,
                    'kib'         => $cfg['kib'],
                    'kategori'    => $cfg['title'],
                    'id'          => $aid,
                    'code'        => isset($r->$code_col) && $r->$code_col !== '' ? (string) $r->$code_col : '-',
                    'name'        => isset($r->$name_col) && $r->$name_col !== '' ? (string) $r->$name_col : 'Tanpa Nama',
                    'subtitle'    => isset($r->$sub_col) && trim((string) $r->$sub_col) !== '' ? (string) $r->$sub_col : '-',
                    'tahun'       => isset($r->tahun_perolehan) && $r->tahun_perolehan !== '' ? (string) $r->tahun_perolehan : '-',
                    'nilai_fmt'   => 'Rp ' . number_format($nilai, 0, ',', '.'),
                    'bast_status' => isset($bastMap[$bKey]) ? $bastMap[$bKey] : 'belum',
                    'aset_url'    => site_url('mobile/aset_list/' . $jenis) . '?open_id=' . rawurlencode($aid),
                );
            }
        }

        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'success'         => true,
            'total_items'     => count($items),
            'total_nilai_fmt' => 'Rp ' . number_format($total_nilai, 0, ',', '.'),
            'items'           => $items,
        )));
    }

    /**
     * Halaman Pengaturan Pejabat Lokasi (hanya ubah kepala_id, bendahara_id, pengurus_barang_id)
     */
    public function lokasi()
    {
        $this->_render_mobile('mobile/v_lokasi', array(), 'menu', 'Pengaturan Lokasi · E-BMD Mobile');
    }

    /**
     * Endpoint JSON daftar master_lokasi beserta nama Kepala, Bendahara, Pengurus Barang
     */
    public function getLokasiFeed()
    {
        $wilayahId = isset($this->jwt->wilayah_id) ? $this->jwt->wilayah_id : '1';
        $fsearch   = trim((string) $this->input->post('fsearch'));
        $where     = array("TRIM(COALESCE(l.id_master_lokasi, '')) != ''");

        if ($wilayahId != '1') {
            $where[] = 'l.id_master_lokasi = ' . $this->db->escape($wilayahId);
        }

        if ($fsearch !== '') {
            $kw = $this->db->escape_like_str(strtolower($fsearch));
            $where[] = "(LOWER(COALESCE(l.nama_lokasi, '')) LIKE '%{$kw}%' OR LOWER(COALESCE(l.kode_sipd, '')) LIKE '%{$kw}%')";
        }

        $where_sql = ' WHERE ' . implode(' AND ', $where);

        $rows = $this->db->query(
            "SELECT l.id_master_lokasi, l.kode_sipd, l.nama_lokasi, l.kepala_id, l.bendahara_id, l.pengurus_barang_id, "
                . "pk.nama_pegawai AS _kepala_nama, pb.nama_pegawai AS _bendahara_nama, pp.nama_pegawai AS _pengurus_nama "
                . "FROM master_lokasi l "
                . "LEFT JOIN pegawai pk ON pk.id_pegawai = l.kepala_id "
                . "LEFT JOIN pegawai pb ON pb.id_pegawai = l.bendahara_id "
                . "LEFT JOIN pegawai pp ON pp.id_pegawai = l.pengurus_barang_id"
                . "{$where_sql} ORDER BY l.nama_lokasi ASC LIMIT 100"
        )->result();

        $items = array();
        foreach ($rows as $r) {
            $items[] = array(
                'id_master_lokasi'   => (string) $r->id_master_lokasi,
                'kode_sipd'          => (string) ($r->kode_sipd ?? ''),
                'nama_lokasi'        => (string) ($r->nama_lokasi ?? '-'),
                'kepala_id'          => trim((string) ($r->kepala_id ?? '')),
                'kepala_nama'        => trim((string) ($r->_kepala_nama ?? '')) !== '' ? (string) $r->_kepala_nama : 'Belum ditetapkan',
                'bendahara_id'       => trim((string) ($r->bendahara_id ?? '')),
                'bendahara_nama'     => trim((string) ($r->_bendahara_nama ?? '')) !== '' ? (string) $r->_bendahara_nama : 'Belum ditetapkan',
                'pengurus_barang_id' => trim((string) ($r->pengurus_barang_id ?? '')),
                'pengurus_nama'      => trim((string) ($r->_pengurus_nama ?? '')) !== '' ? (string) $r->_pengurus_nama : 'Belum ditetapkan',
            );
        }

        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'success' => true,
            'items'   => $items,
        )));
    }

    /**
     * Update HANYA kepala_id, bendahara_id, dan pengurus_barang_id pada master_lokasi
     */
    public function updateLokasiPejabat()
    {
        $id_lokasi = trim((string) $this->input->post('id_master_lokasi'));
        $wilayahId = isset($this->jwt->wilayah_id) ? $this->jwt->wilayah_id : '1';

        if ($id_lokasi === '') {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'ID lokasi tidak valid.',
            )));
            return;
        }

        if ($wilayahId != '1' && $id_lokasi !== (string) $wilayahId) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk mengubah lokasi ini.',
            )));
            return;
        }

        $kepala_id    = trim((string) $this->input->post('kepala_id'));
        $bendahara_id = trim((string) $this->input->post('bendahara_id'));
        $pengurus_id  = trim((string) $this->input->post('pengurus_barang_id'));

        $update = array(
            'kepala_id'          => $kepala_id !== '' ? $kepala_id : null,
            'bendahara_id'       => $bendahara_id !== '' ? $bendahara_id : null,
            'pengurus_barang_id' => $pengurus_id !== '' ? $pengurus_id : null,
            'updated_at'         => date('Y-m-d H:i:s'),
            'updated_by'         => isset($this->jwt->user_id) ? $this->jwt->user_id : null,
        );

        $ok = $this->db->where('id_master_lokasi', $id_lokasi)->update('master_lokasi', $update);

        if ($ok) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => true,
                'message' => 'Data pejabat lokasi berhasil diperbarui.',
            )));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Gagal menyimpan perubahan pejabat lokasi.',
            )));
        }
    }

    /**
     * Tab 3 (Tengah): Halaman Auto-Scan QR Code Aset Mobile
     */
    public function scan()
    {
        $this->_render_mobile('mobile/v_scan', array(), 'scan', 'Scan QR Aset · E-BMD Mobile');
    }

    /**
     * Cari data barang lintas seluruh tabel KIB A-E berdasarkan kode hasil scan QR
     */
    public function findAsetByCode()
    {
        $rawCode = trim((string) $this->input->post('code'));
        if ($rawCode === '') {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Kode QR kosong.',
            )));
            return;
        }

        // Bersihkan jika QR berisi URL atau ekstensi .png
        $cleanCode = $rawCode;
        if (strpos($cleanCode, '/') !== false) {
            $parts = explode('/', rtrim($cleanCode, '/'));
            $cleanCode = trim((string) end($parts));
        }
        $cleanNoExt = preg_replace('/\.png$/i', '', $cleanCode);

        $registry = $this->_get_aset_registry();
        $found = null;

        foreach ($registry as $jenis => $cfg) {
            $table    = $cfg['table'];
            $pk       = $cfg['pk'];
            $code_col = $cfg['code_col'];

            $hasQrCol = $this->db->field_exists('qrcode', $table);
            $conds = array(
                "a.{$code_col} = " . $this->db->escape($cleanNoExt),
                "a.{$pk} = " . $this->db->escape($cleanNoExt),
            );
            if ($cleanCode !== $cleanNoExt) {
                $conds[] = "a.{$code_col} = " . $this->db->escape($cleanCode);
            }
            if ($hasQrCol) {
                $conds[] = "a.qrcode = " . $this->db->escape($cleanNoExt . '.png');
                $conds[] = "a.qrcode = " . $this->db->escape($cleanCode);
            }

            $q = "SELECT a.*, p.nama_pegawai AS _pegawai_nama, r.nama_ruangan AS _ruangan_nama "
                . "FROM {$table} a "
                . "LEFT JOIN pegawai p ON p.id_pegawai = a.pegawai_id "
                . "LEFT JOIN master_ruangan r ON r.id_master_ruangan = a.ruangan_id "
                . "WHERE (" . implode(' OR ', $conds) . ") LIMIT 1";

            $row = $this->db->query($q)->row();
            if ($row) {
                $name_col = $cfg['name_col'];
                $sub_col  = $cfg['sub_col'];
                $aid_str  = isset($row->$pk) ? (string) $row->$pk : '';
                $nilai    = isset($row->nilai_perolehan) ? (float) $row->nilai_perolehan : 0;

                $details = array();
                foreach ($cfg['details'] as $col => $label) {
                    $val = isset($row->$col) && trim((string) $row->$col) !== '' ? (string) $row->$col : '-';
                    $details[] = array('label' => $label, 'value' => $val);
                }

                // Cek status BAST jika tabel bast_aset tersedia
                $bast_status = 'belum';
                if ($aid_str !== '' && $this->db->table_exists('bast_aset')) {
                    $br = $this->db->query(
                        "SELECT status FROM bast_aset WHERE jenis_aset = " . $this->db->escape($jenis)
                            . " AND aset_id = " . $this->db->escape($aid_str)
                            . " ORDER BY FIELD(status, 'aktif', 'draft', 'selesai'), id_bast DESC LIMIT 1"
                    )->row();
                    if ($br) $bast_status = (string) $br->status;
                }

                // Cek foto barang (mendukung gambar_komputer_img & gambar_barang_img)
                $img_barang = '';
                $img_stnk   = '';
                $ic = isset($cfg['img_col']) ? $cfg['img_col'] : 'gambar_barang_img';
                $id_dir = isset($cfg['img_dir']) ? $cfg['img_dir'] : ($table . '_gambar_barang');
                if (!empty($row->$ic)) {
                    if (is_file(FCPATH . 'uploads/' . $id_dir . '/' . $row->$ic)) {
                        $img_barang = base_url('uploads/' . $id_dir . '/' . $row->$ic);
                    }
                }
                if ($jenis === 'kendaraan' && !empty($row->gambar_stnk_img)) {
                    if (is_file(FCPATH . 'uploads/data_alat_angkutan_gambar_barang/' . $row->gambar_stnk_img)) {
                        $img_stnk = base_url('uploads/data_alat_angkutan_gambar_barang/' . $row->gambar_stnk_img);
                    }
                }

                $found = array(
                    'jenis'        => $jenis,
                    'kib'          => $cfg['kib'],
                    'kategori'     => $cfg['title'],
                    'id'           => $aid_str,
                    'code'         => isset($row->$code_col) && $row->$code_col !== '' ? (string) $row->$code_col : $aid_str,
                    'name'         => isset($row->$name_col) && $row->$name_col !== '' ? (string) $row->$name_col : 'Tanpa Nama',
                    'subtitle'     => isset($row->$sub_col) && trim((string) $row->$sub_col) !== '' ? (string) $row->$sub_col : '-',
                    'tahun'        => isset($row->tahun_perolehan) && $row->tahun_perolehan !== '' ? (string) $row->tahun_perolehan : '-',
                    'nilai_fmt'    => 'Rp ' . number_format($nilai, 0, ',', '.'),
                    'pegawai_nama' => !empty($row->_pegawai_nama) ? (string) $row->_pegawai_nama : 'Belum ditetapkan',
                    'ruangan_nama' => !empty($row->_ruangan_nama) ? (string) $row->_ruangan_nama : 'Belum ditetapkan',
                    'status_label' => isset($row->status_label) ? (int) $row->status_label : -1,
                    'bast_status'  => $bast_status,
                    'img_barang'   => $img_barang,
                    'img_stnk'     => $img_stnk,
                    'details'      => $details,
                    'aset_url'     => site_url('mobile/aset_list/' . $jenis),
                );
                break;
            }
        }

        if ($found) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => true,
                'item'    => $found,
            )));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Aset dengan kode "' . $cleanNoExt . '" tidak ditemukan pada database KIB.',
            )));
        }
    }

    /**
     * Halaman Kartu Inventaris Ruangan (KIR) khusus Mobile dari master_ruangan
     */
    public function kir()
    {
        $wilayahId = isset($this->jwt->wilayah_id) ? $this->jwt->wilayah_id : '1';
        $data = array();
        $data['is_super_admin'] = ($wilayahId == '1');
        $data['wilayah_id']     = (string) $wilayahId;

        $wherePeg = array("COALESCE(status_aktif, 1) = 1");
        if ($wilayahId != '1') {
            $wherePeg[] = "master_lokasi_id = " . $this->db->escape($wilayahId);
        }
        $data['pegawai_list'] = $this->db->query(
            "SELECT id_pegawai, nama_pegawai, nip FROM pegawai WHERE " . implode(' AND ', $wherePeg) . " ORDER BY nama_pegawai ASC"
        )->result();

        $data['lokasi_list'] = array();
        if ($wilayahId == '1') {
            $data['lokasi_list'] = $this->db->query(
                "SELECT id_master_lokasi, nama_lokasi FROM master_lokasi ORDER BY nama_lokasi ASC"
            )->result();
        }

        $this->_render_mobile('mobile/v_kir', $data, 'menu', 'Kartu Inventaris Ruangan · E-BMD Mobile');
    }

    /**
     * Tambah data ruangan baru ke master_ruangan dari Mobile KIR
     */
    public function saveKirRuangan()
    {
        $wilayahId        = isset($this->jwt->wilayah_id) ? (string) $this->jwt->wilayah_id : '1';
        $userId           = isset($this->jwt->user_id) ? (string) $this->jwt->user_id : null;
        $nama_ruangan     = trim((string) $this->input->post('nama_ruangan'));
        $penanggung_jawab = trim((string) $this->input->post('penanggung_jawab'));
        $keterangan       = trim((string) $this->input->post('keterangan'));
        $posted_lokasi    = trim((string) $this->input->post('master_lokasi_id'));

        if ($nama_ruangan === '') {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Nama ruangan wajib diisi.',
            )));
            return;
        }

        $lokasi_id = ($wilayahId != '1') ? $wilayahId : ($posted_lokasi !== '' ? $posted_lokasi : '1');
        $new_id    = function_exists('getKey') ? (string) getKey($userId) : ('RNG' . time() . mt_rand(100, 999));

        $payload = array(
            'id_master_ruangan' => $new_id,
            'nama_ruangan'      => $nama_ruangan,
            'keterangan'        => $keterangan !== '' ? $keterangan : null,
            'master_lokasi_id'  => $lokasi_id,
            'penanggung_jawab'  => $penanggung_jawab !== '' ? $penanggung_jawab : null,
            'created_at'        => date('Y-m-d H:i:s'),
            'created_by'        => $userId,
        );

        if (!empty($_FILES['foto_ruangan']['name'])) {
            $upload_dir = FCPATH . 'uploads/master_ruangan_gambar_ruangan/';
            if (!is_dir($upload_dir)) {
                @mkdir($upload_dir, 0755, true);
            }
            $ext = strtolower(pathinfo($_FILES['foto_ruangan']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, array('jpg', 'jpeg', 'png', 'webp', 'gif'), true)) {
                $this->output->set_content_type('application/json')->set_output(json_encode(array(
                    'success' => false,
                    'message' => 'Format foto ruangan harus JPG, PNG, atau WEBP.',
                )));
                return;
            }
            $safe_id  = preg_replace('/[^a-zA-Z0-9_-]/', '', $new_id);
            $filename = 'ruang_' . $safe_id . '_' . time() . '.' . $ext;
            $this->load->library('upload');
            $this->upload->initialize(array(
                'upload_path'   => $upload_dir,
                'allowed_types' => 'jpg|jpeg|png|webp|gif',
                'max_size'      => 10240,
                'file_name'     => $filename,
                'overwrite'     => true,
            ));
            if (!$this->upload->do_upload('foto_ruangan')) {
                $this->output->set_content_type('application/json')->set_output(json_encode(array(
                    'success' => false,
                    'message' => strip_tags($this->upload->display_errors('', '')),
                )));
                return;
            }
            $up = $this->upload->data();
            $payload['gambar_ruangan_img'] = $up['file_name'];
        }

        $ok = $this->db->insert('master_ruangan', $payload);
        if ($ok) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => true,
                'message' => 'Ruangan baru berhasil ditambahkan.',
            )));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Gagal menyimpan data ruangan.',
            )));
        }
    }

    /**
     * Endpoint JSON daftar ruangan dari master_ruangan
     */
    public function getKirFeed()
    {
        $wilayahId = isset($this->jwt->wilayah_id) ? $this->jwt->wilayah_id : '1';
        $fsearch   = trim((string) $this->input->post('fsearch'));
        $start     = max(0, (int) $this->input->post('start'));
        $length    = (int) $this->input->post('length');
        if ($length <= 0) $length = 20;

        $where = array();
        if ($wilayahId != '1') {
            $where[] = 'r.master_lokasi_id = ' . $this->db->escape($wilayahId);
        }
        if ($fsearch !== '') {
            $kw = $this->db->escape_like_str(strtolower($fsearch));
            $where[] = "(LOWER(COALESCE(r.nama_ruangan, '')) LIKE '%{$kw}%' OR LOWER(COALESCE(r.keterangan, '')) LIKE '%{$kw}%' OR LOWER(COALESCE(p.nama_pegawai, '')) LIKE '%{$kw}%')";
        }

        $where_sql = count($where) > 0 ? (' WHERE ' . implode(' AND ', $where)) : '';

        $cnt = $this->db->query(
            "SELECT COUNT(*) AS cnt FROM master_ruangan r LEFT JOIN pegawai p ON p.id_pegawai = r.penanggung_jawab{$where_sql}"
        )->row();
        $total = $cnt ? (int) $cnt->cnt : 0;

        $rows = $this->db->query(
            "SELECT r.id_master_ruangan, r.nama_ruangan, r.keterangan, r.gambar_ruangan_img, r.master_lokasi_id, "
                . "p.nama_pegawai AS _pj_nama, l.nama_lokasi AS _lokasi_nama "
                . "FROM master_ruangan r "
                . "LEFT JOIN pegawai p ON p.id_pegawai = r.penanggung_jawab "
                . "LEFT JOIN master_lokasi l ON l.id_master_lokasi = r.master_lokasi_id"
                . "{$where_sql} ORDER BY r.nama_ruangan ASC LIMIT {$start}, {$length}"
        )->result();

        $items = array();
        foreach ($rows as $r) {
            $img = trim((string) ($r->gambar_ruangan_img ?? ''));
            $foto_url = '';
            if ($img !== '') {
                if (is_file(FCPATH . 'uploads/master_ruangan_gambar_ruangan/' . $img)) {
                    $foto_url = base_url('uploads/master_ruangan_gambar_ruangan/' . $img);
                } elseif (is_file(FCPATH . 'uploads/master_ruangan/' . $img)) {
                    $foto_url = base_url('uploads/master_ruangan/' . $img);
                }
            }
            $items[] = array(
                'id_master_ruangan' => (string) $r->id_master_ruangan,
                'nama_ruangan'      => (string) ($r->nama_ruangan ?? '-'),
                'keterangan'        => (string) ($r->keterangan ?? ''),
                'pj_nama'           => !empty($r->_pj_nama) ? (string) $r->_pj_nama : 'Belum ditetapkan',
                'lokasi_nama'       => !empty($r->_lokasi_nama) ? (string) $r->_lokasi_nama : '-',
                'foto_url'          => $foto_url,
            );
        }

        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'success' => true,
            'total'   => $total,
            'items'   => $items,
        )));
    }

    /**
     * Ambil daftar seluruh aset (lintas KIB A-E) yang berada pada 1 ruangan (ruangan_id)
     */
    public function getKirAset()
    {
        $ruangan_id = trim((string) $this->input->post('ruangan_id'));
        $wilayahId  = isset($this->jwt->wilayah_id) ? $this->jwt->wilayah_id : '1';

        if ($ruangan_id === '') {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success'         => false,
                'total_items'     => 0,
                'total_nilai_fmt' => 'Rp 0',
                'items'           => array(),
            )));
            return;
        }

        $registry    = $this->_get_aset_registry();
        $items       = array();
        $total_nilai = 0;

        foreach ($registry as $jenis => $cfg) {
            $where = array("a.ruangan_id = " . $this->db->escape($ruangan_id));
            if ($wilayahId != '1') {
                $where[] = "a.kode_lokasi = " . $this->db->escape($wilayahId);
            }
            $rows = $this->db->query(
                "SELECT a.*, p.nama_pegawai AS _pegawai_nama FROM {$cfg['table']} a "
                    . "LEFT JOIN pegawai p ON p.id_pegawai = a.pegawai_id "
                    . "WHERE " . implode(' AND ', $where)
                    . " ORDER BY CAST(COALESCE(a.tahun_perolehan, 0) AS UNSIGNED) DESC LIMIT 100"
            )->result();

            $pk       = $cfg['pk'];
            $code_col = $cfg['code_col'];
            $name_col = $cfg['name_col'];
            $sub_col  = $cfg['sub_col'];

            foreach ($rows as $r) {
                $aid   = isset($r->$pk) ? (string) $r->$pk : '';
                $nilai = isset($r->nilai_perolehan) ? (float) $r->nilai_perolehan : 0;
                $total_nilai += $nilai;

                $items[] = array(
                    'jenis'        => $jenis,
                    'kib'          => $cfg['kib'],
                    'kategori'     => $cfg['title'],
                    'id'           => $aid,
                    'code'         => isset($r->$code_col) && $r->$code_col !== '' ? (string) $r->$code_col : '-',
                    'name'         => isset($r->$name_col) && $r->$name_col !== '' ? (string) $r->$name_col : 'Tanpa Nama',
                    'subtitle'     => isset($r->$sub_col) && trim((string) $r->$sub_col) !== '' ? (string) $r->$sub_col : '-',
                    'tahun'        => isset($r->tahun_perolehan) && $r->tahun_perolehan !== '' ? (string) $r->tahun_perolehan : '-',
                    'pegawai_nama' => !empty($r->_pegawai_nama) ? (string) $r->_pegawai_nama : 'Belum ditetapkan',
                    'nilai_fmt'    => 'Rp ' . number_format($nilai, 0, ',', '.'),
                    'aset_url'     => site_url('mobile/aset_list/' . $jenis) . '?open_id=' . rawurlencode($aid),
                );
            }
        }

        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'success'         => true,
            'total_items'     => count($items),
            'total_nilai_fmt' => 'Rp ' . number_format($total_nilai, 0, ',', '.'),
            'items'           => $items,
        )));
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

<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ShbSubSubRincianObjekModel extends MY_Model
{
    public $table       = 'shb_sub_sub_rincian_objek';
    public $primary_key = 'id_shb_sub_sub_rincian_objek';
    public $label       = 'nama_shb_sub_sub_rincian_objek';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_shb_sub_sub_rincian_objek'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
        $this->has_one['shbSubRincianObjek'] = array('shbSubRincianObjekModel','id_shb_sub_rincian_objek','shb_sub_rincian_obyek_id');
    }
    
    // get dataTable
    function getData() 
    {
        $order  = $this->input->post('order');
        $length = $this->input->post('length');
        $start  = $this->input->post('start');

        $result['draw'] = $this->input->post('draw');
        
        $dataOrder = array();
        $where     = array();

        $i = 0;
        $dataOrder[$i++] = $this->primary_key;
        $dataOrder[$i++] = 'kd_shb_sub_sub_rincian_objek';
        $dataOrder[$i++] = 'nama_shb_sub_sub_rincian_objek';
        $dataOrder[$i++] = 'shb_sub_rincian_obyek_id'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('kd_shb_sub_sub_rincian_objek')) )
        {
            $where[] = " LOWER(kd_shb_sub_sub_rincian_objek) LIKE '%".strtolower($this->input->post('kd_shb_sub_sub_rincian_objek'))."%'";
        }
        if( !empty($this->input->post('nama_shb_sub_sub_rincian_objek')) )
        {
            $where[] = " LOWER(nama_shb_sub_sub_rincian_objek) LIKE '%".strtolower($this->input->post('nama_shb_sub_sub_rincian_objek'))."%'";
        }
        if( !empty($this->input->post('shb_sub_rincian_obyek_id')) )
        {
            $where[] = " shb_sub_rincian_obyek_id = ". $this->input->post('shb_sub_rincian_obyek_id');
        }

        $q .= "
    		LEFT JOIN shb_sub_rincian_objek ON shb_sub_rincian_obyek_id = id_shb_sub_rincian_objek ";

        if ( count($where) > 0 ) 
        {
            $where = implode(' AND ', $where);
            $q .= " WHERE $where"; 
        }

        $result['total_rows'] = $this->db->query($q)->num_rows();

        if ($order)
        {
            $q .= " ORDER BY ". $dataOrder[$order[0]['column']] ." ". $order[0]['dir'];
        }
        else
        {
            $q .= " ORDER BY created_at DESC ";
        }

        $q .= " LIMIT $start , $length ";

        $result['rows'] = $this->db->query($q)->result();

        return $result;
    }

    public function getShbSubSubRincianObjekTabel($tabel,$lokasi)
    {
        $this->db->select("DISTINCT(id_shb_sub_sub_rincian_objek), upper (nama_shb_sub_sub_rincian_objek) as nama_shb_sub_sub_rincian_objek ");
        $this->db->from("shb_sub_sub_rincian_objek");
        $this->db->join("$tabel", "$tabel.shb_sub_sub_rincian_objek_id = shb_sub_sub_rincian_objek.id_shb_sub_sub_rincian_objek", "inner");
        $this->db->where("$tabel.kode_lokasi", $lokasi);
        $result=$this->db->get();
        return $this->cekRows($result);
    }
    
    public function getBarangShbRincianTabel($tabel,$lokasi,$shb)
    {
        $cond=array("kode_lokasi"=>$lokasi,"shb_sub_sub_rincian_objek_id"=>$shb, "status <> " => '99');
        switch ($tabel) {
            case 'data_alat_angkutan':
                $this->db->select(" id_data_alat_angkutan as id, no_register, kode_alat_angkutan as kode_alat,kode_lokasi, nama_alat_angkutan as nama_barang, '' as letak, '' as luas_tanah, '' as luas_bangunan, '' as kontruksi, '' as tingkat, '' as pondasi,'' as lantai, '' as dinding, '' as plafon, '' as atap, merk, tipe, kapasitas_mesin,warna, nomor_rangka,nomor_mesin,nomor_polisi,nomor_bpkb,nilai_baru,nilai_perolehan, tahun_perolehan, gambar_barang_img,gambar_stnk_img,gambar_bpkb_img,qrcode,satuan,jumlah, kondisi_id,pegawai_id,ruangan_id, tgl_bpkb,'' as bahan, ifnull(concat('Merk : ',merk,' Nopol : ',nomor_polisi),'Tanpa keterangan') as keterangan ");
                break;
            case 'data_tugu_titik_kontrol':
                $this->db->select(" id_data_tugu_titik_kontrol as id, no_register, kode_tugu_titik_kontrol as kode_alat, kode_lokasi , nama_tugu_titik_kontrol as nama_barang , letak, luas_tanah, luas_bangunan, kontruksi, tingkat, pondasi, lantai, dinding, plafon, atap, '' as merk, '' as tipe, '' as kapasitas_mesin, '' as warna, '' as nomor_rangka, '' as nomor_mesin,'' as nomor_polisi,'' as nomor_bpkb, nilai_baru, nilai_perolehan, tahun_perolehan, gambar_img as gambar_barang_img, '' as gambar_stnk_img, '' as gambar_bpkb_img,qrcode, satuan, jumlah, kondisi_id,pegawai_id,ruangan_id,'' as tgl_bpkb, '' as bahan, ifnull(concat('Letak : ',letak),'Tanpa keterangan') as keterangan ");
                break;
            case 'data_bangunan_air':
                $this->db->select(" id_data_bangunan_air as id, no_register, kode_bangunan_air as kode_alat, kode_lokasi , nama_bangunan_air as nama_barang , letak, '' as luas_tanah,'' as luas_bangunan, kontruksi, '' as tingkat, '' as pondasi, '' as lantai,'' as dinding,'' as plafon,'' as atap, '' as merk, '' as tipe, '' as kapasitas_mesin, '' as warna, '' as nomor_rangka, '' as nomor_mesin,'' as nomor_polisi,'' as nomor_bpkb, nilai_baru, nilai_perolehan,  tahun_perolehan, gambar_barang_img, '' as gambar_stnk_img, '' as gambar_bpkb_img,qrcode, satuan, jumlah, kondisi_id,pegawai_id,ruangan_id, '' as tgl_bpkb, bahan, ifnull(concat('Letak : ',letak),'Tanpa keterangan') as keterangan ");
                break;
            case 'data_bangunan_gedung':
                $this->db->select(" id_data_bangunan_gedung as id, no_register, kode_bangunan_gedung as kode_alat, kode_lokasi, nama_bangunan_gedung as nama_barang , letak, luas_tanah, luas_bangunan, kontruksi, tingkat, pondasi, lantai, dinding, plafon, atap, '' as merk, '' as tipe, '' as kapasitas_mesin, '' as warna, '' as nomor_rangka, '' as nomor_mesin,'' as nomor_polisi,'' as nomor_bpkb, nilai_baru, nilai_perolehan, tahun_perolehan,  gambar_barang_img, '' as gambar_stnk_img, '' as gambar_bpkb_img,qrcode, satuan, jumlah, kondisi_id,pegawai_id,ruangan_id, '' as tgl_bpkb, '' as bahan, ifnull(concat('Letak : ',letak),'Tanpa keterangan') as keterangan ");
                break;
            case 'data_barang_kesenian':
                $this->db->select(" id_data_barang_kesenian as id,no_register, kode_barang_kesenian as kode_alat ,kode_lokasi ,nama_barang_kesenian as nama_barang ,'' as letak, '' as luas_tanah,'' as luas_bangunan,'' as kontruksi,'' as tingkat, '' as pondasi, '' as lantai, '' as dinding, '' as plafon, '' as atap, merk, tipe, '' as kapasitas_mesin, '' as warna, '' as nomor_rangka, '' as nomor_mesin,'' as nomor_polisi,'' as nomor_bpkb, nilai_baru, nilai_perolehan, tahun_perolehan, gambar_barang_img, '' as gambar_stnk_img, '' as gambar_bpkb_img,qrcode, satuan, jumlah, kondisi_id,pegawai_id,ruangan_id, '' as tgl_bpkb, bahan, ifnull(concat('Merk : ',merk),'Tanpa keterangan') as keterangan ");
                break;
            case 'data_buku':
                $this->db->select(" id_data_buku as id,no_register, kode_buku as kode_alat ,kode_lokasi, nama_buku as nama_barang , judul as letak, '' as luas_tanah,'' as luas_bangunan,'' as kontruksi,'' as tingkat, '' as pondasi, '' as lantai, '' as dinding, '' as plafon, '' as atap, judul as merk,'' as tipe, '' as kapasitas_mesin, '' as warna, '' as nomor_rangka, '' as nomor_mesin,'' as nomor_polisi,'' as nomor_bpkb, nilai_baru, nilai_perolehan, tahun_perolehan, gambar_barang_img, '' as gambar_stnk_img, '' as gambar_bpkb_img,qrcode, satuan, jumlah, kondisi_id,pegawai_id,ruangan_id, '' as tgl_bpkb, '' as bahan, ifnull(concat('Judul : ',judul),'Tanpa keterangan') as keterangan ");
                break;
            case 'data_instalasi':
                $this->db->select(" id_data_instalasi as id, no_register, kode_instalasi as kode_alat ,kode_lokasi, nama_instalasi as nama_barang , letak, '' as luas_tanah, '' as luas_bangunan,kontruksi,'' as tingkat, '' as pondasi, '' as lantai, '' as dinding, '' as plafon, '' as atap, '' as merk,'' as tipe, '' as kapasitas_mesin, '' as warna, '' as nomor_rangka, '' as nomor_mesin,'' as nomor_polisi,'' as nomor_bpkb, nilai_baru, nilai_perolehan, tahun_perolehan, gambar_barang_img, '' as gambar_stnk_img, '' as gambar_bpkb_img,qrcode, satuan, jumlah, kondisi_id,pegawai_id,ruangan_id, '' as tgl_bpkb, bahan, ifnull(concat('Letak : ',letak),'Tanpa keterangan') as keterangan ");
                break;
            case 'data_jalan':
                $this->db->select(" id_data_jalan as id, no_register, kode_jalan as kode_alat ,kode_lokasi , nama_jalan as nama_barang, letak, '' as luas_tanah, '' as luas_bangunan,'' as kontruksi,'' as tingkat, '' as pondasi, '' as lantai, '' as dinding, '' as plafon, '' as atap, '' as merk,'' as tipe, '' as kapasitas_mesin, '' as warna, '' as nomor_rangka, '' as nomor_mesin,'' as nomor_polisi,'' as nomor_bpkb, nilai_baru, nilai_perolehan, tahun_perolehan, '' as gambar_barang_img, '' as gambar_stnk_img, '' as gambar_bpkb_img,'' as qrcode, satuan, jumlah, kondisi_id,pegawai_id,ruangan_id, '' as tgl_bpkb, '' as bahan, ifnull(concat('Letak : ',letak),'Tanpa keterangan') as keterangan ");
                break;
            case 'data_jaringan':
                $this->db->select(" id_data_jaringan as id, no_register, kode_jaringan as kode_alat ,kode_lokasi , nama_jaringan as nama_barang , letak, '' as luas_tanah, '' as luas_bangunan,'' as kontruksi,'' as tingkat, '' as pondasi, '' as lantai, '' as dinding, '' as plafon, '' as atap, '' as merk,'' as tipe, '' as kapasitas_mesin, '' as warna, '' as nomor_rangka, '' as nomor_mesin,'' as nomor_polisi,'' as nomor_bpkb, nilai_baru, nilai_perolehan, tahun_perolehan, gambar_jaringan_img as gambar_barang_img, '' as gambar_stnk_img, '' as gambar_bpkb_img,'' as qrcode, satuan, jumlah, kondisi_id,pegawai_id,ruangan_id, '' as tgl_bpkb, bahan, ifnull(concat('Letak : ',letak),'Tanpa keterangan') as keterangan ");
                break;
            case 'data_jembatan':
                $this->db->select(" id_data_jembatan as id,  no_register, kode_jembatan as kode_alat ,kode_lokasi , nama_jembatan as nama_barang ,letak, '' as luas_tanah, '' as luas_bangunan,'' as kontruksi,'' as tingkat, '' as pondasi, '' as lantai, '' as dinding, '' as plafon, '' as atap, '' as merk,'' as tipe, '' as kapasitas_mesin, '' as warna, '' as nomor_rangka, '' as nomor_mesin,'' as nomor_polisi,'' as nomor_bpkb, nilai_baru, nilai_perolehan, tahun_perolehan, gambar_jalan_img as gambar_barang_img, '' as gambar_stnk_img, '' as gambar_bpkb_img,'' as qrcode, satuan, jumlah, kondisi_id,pegawai_id,ruangan_id,'' as tgl_bpkb, '' as bahan, ifnull(concat('Letak : ',letak),'Tanpa keterangan') as keterangan ");
                break;

             case 'data_komputer':
                $this->db->select(" id_data_komputer as id,  no_register, kode_komputer as kode_alat ,kode_lokasi , nama_komputer as nama_barang , '' as letak, '' as luas_tanah, '' as luas_bangunan,'' as kontruksi,'' as tingkat, '' as pondasi, '' as lantai, '' as dinding, '' as plafon, '' as atap, merk, tipe, bahan as kapasitas_mesin, '' as warna, '' as nomor_rangka, '' as nomor_mesin,'' as nomor_polisi,'' as nomor_bpkb, nilai_baru, nilai_perolehan, tahun_perolehan, gambar_komputer_img as gambar_barang_img, '' as gambar_stnk_img, '' as gambar_bpkb_img,'' as qrcode, satuan, jumlah, kondisi_id,pegawai_id,ruangan_id, '' as tgl_bpkb, bahan, ifnull(concat('Tipe : ',tipe),'Tanpa keterangan') as keterangan ");
                break;
            
            case 'data_monumen':
                $this->db->select(" id_data_monumen as id, no_register, kode_monumen as kode_alat ,kode_lokasi , nama_monumen as nama_barang , letak, luas_tanah, luas_bangunan,  kontruksi,  tingkat, pondasi, lantai, dinding, plafon, atap, '' as merk, '' as tipe, ''  as kapasitas_mesin, '' as warna, '' as nomor_rangka, '' as nomor_mesin,'' as nomor_polisi,'' as nomor_bpkb, nilai_baru, nilai_perolehan, tahun_perolehan, gambar_monumen_img as gambar_barang_img, '' as gambar_stnk_img, '' as gambar_bpkb_img,'' as qrcode, satuan, jumlah, kondisi_id,pegawai_id,ruangan_id, '' as tgl_bpkb, '' as bahan, ifnull(concat('Letak : ',letak),'Tanpa keterangan') as keterangan ");
                break;

            case 'data_tanah':
                $this->db->select(" id_data_tanah as id, no_register, kode_tanah as kode_alat ,kode_lokasi  , nama_tanah as nama_barang , letak, luas_tanah, '' as luas_bangunan,'' as  kontruksi, '' as tingkat,'' as pondasi,'' as lantai, '' as dinding, '' as plafon, '' as atap, '' as merk, '' as tipe, ''  as kapasitas_mesin, '' as warna, no_sertifikat as nomor_rangka, '' as nomor_mesin,'' as nomor_polisi,'' as nomor_bpkb, nilai_baru, nilai_perolehan, tahun_perolehan, gambar_tanah_img as gambar_barang_img, '' as gambar_stnk_img, '' as gambar_bpkb_img,'' as qrcode, satuan, jumlah, '' as kondisi_id,pegawai_id,ruangan_id, '' as tgl_bpkb, '' as bahan, ifnull(concat('Letak : ',letak),'Tanpa keterangan') as keterangan ");
                break;
            case 'data_alat_keselamatan_kerja':
                $this->db->select(" id_data_alat_keselamatan_kerja as id,  no_register, kode_alat_keselamatan_kerja as kode_alat ,kode_lokasi , nama_alat_keselamatan_kerja as nama_barang , '' as letak, '' as luas_tanah, '' as luas_bangunan,'' as  kontruksi, '' as tingkat,'' as pondasi,'' as lantai, '' as dinding, '' as plafon, '' as atap, merk, tipe, ''  as kapasitas_mesin, '' as warna, '' as nomor_rangka, '' as nomor_mesin,'' as nomor_polisi,'' as nomor_bpkb, nilai_baru, nilai_perolehan, tahun_perolehan,  gambar_barang_img, '' as gambar_stnk_img, '' as gambar_bpkb_img,'' as qrcode, satuan, jumlah, kondisi_id,pegawai_id,ruangan_id, '' as tgl_bpkb, bahan, ifnull(concat('Merk : ',merk),'Tanpa keterangan') as keterangan ");
                break;
            case 'data_alat_bengkel':
                $this->db->select(" id_data_alat_bengkel as id, no_register, kode_alat_bengkel as kode_alat ,kode_lokasi , nama_alat_bengkel as nama_barang ,  '' as letak, '' as luas_tanah, '' as luas_bangunan,'' as  kontruksi, '' as tingkat,'' as pondasi,'' as lantai, '' as dinding, '' as plafon, '' as atap,  merk, tipe, bahan  as kapasitas_mesin, '' as warna, '' as nomor_rangka, '' as nomor_mesin,'' as nomor_polisi,'' as nomor_bpkb, nilai_baru, nilai_perolehan, tahun_perolehan,  gambar_barang_img, '' as gambar_stnk_img, '' as gambar_bpkb_img,'' as qrcode, satuan, jumlah, kondisi_id,pegawai_id,ruangan_id, '' as tgl_bpkb, bahan, ifnull(concat('Merk : ',merk),'Tanpa keterangan') as keterangan ");
                break;
            case 'data_alat_kantor':
                $this->db->select(" id_data_alat_kantor as id, no_register, kode_alat_kantor as kode_alat ,kode_lokasi , nama_alat_kantor as nama_barang , '' as letak, '' as luas_tanah, '' as luas_bangunan,'' as  kontruksi, '' as tingkat,'' as pondasi,'' as lantai, '' as dinding, '' as plafon, '' as atap,  merk, tipe, bahan  as kapasitas_mesin, '' as warna, '' as nomor_rangka, '' as nomor_mesin,'' as nomor_polisi,'' as nomor_bpkb, nilai_baru, nilai_perolehan, tahun_perolehan,  gambar_barang_img, '' as gambar_stnk_img, '' as gambar_bpkb_img,'' as qrcode, satuan, jumlah, kondisi_id,pegawai_id,ruangan_id, '' as tgl_bpkb, bahan, ifnull(concat('Merk : ',merk),'Tanpa keterangan') as keterangan ");
                break;
            case 'data_alat_lab':
                $this->db->select(" id_data_alat_lab as id, no_register, kode_alat_lab as kode_alat ,kode_lokasi, nama_alat_lab as nama_barang , '' as letak, '' as luas_tanah, '' as luas_bangunan,'' as  kontruksi, '' as tingkat,'' as pondasi,'' as lantai, '' as dinding, '' as plafon, '' as atap,  merk, tipe, bahan  as kapasitas_mesin, '' as warna, '' as nomor_rangka, '' as nomor_mesin,'' as nomor_polisi,'' as nomor_bpkb, nilai_baru, nilai_perolehan, tahun_perolehan,  gambar_barang_img, '' as gambar_stnk_img, '' as gambar_bpkb_img,'' as qrcode, satuan, jumlah, kondisi_id,pegawai_id,ruangan_id, '' as tgl_bpkb, bahan, ifnull(concat('Merk : ',merk),'Tanpa keterangan') as keterangan ");
                break;
            case 'data_alat_studio':
                $this->db->select(" id_data_alat_studio as id,  no_register, kode_alat_studio as kode_alat ,kode_lokasi , nama_alat_studio as nama_barang , '' as letak, '' as luas_tanah, '' as luas_bangunan,'' as  kontruksi, '' as tingkat,'' as pondasi,'' as lantai, '' as dinding, '' as plafon, '' as atap,  merk, tipe, bahan  as kapasitas_mesin, '' as warna, '' as nomor_rangka, '' as nomor_mesin,'' as nomor_polisi,'' as nomor_bpkb, nilai_baru, nilai_perolehan, tahun_perolehan,  gambar_barang_img, '' as gambar_stnk_img, '' as gambar_bpkb_img,'' as qrcode, satuan, jumlah, kondisi_id,pegawai_id,ruangan_id, '' as tgl_bpkb, bahan, ifnull(concat('Merk : ',merk),'Tanpa keterangan') as keterangan ");
                break;
            case 'data_alat_besar':
                $this->db->select(" id_data_alat_besar as id,  no_register, kode_alat_besar as kode_alat ,kode_lokasi , nama_alat_besar as nama_barang , '' as letak, '' as luas_tanah, '' as luas_bangunan,'' as  kontruksi, '' as tingkat,'' as pondasi,'' as lantai, '' as dinding, '' as plafon, '' as atap,  merk, tipe,'' as kapasitas_mesin, '' as warna, '' as nomor_rangka, '' as nomor_mesin,'' as nomor_polisi,'' as nomor_bpkb, nilai_baru, nilai_perolehan, tahun_perolehan,  gambar_barang_img, '' as gambar_stnk_img, '' as gambar_bpkb_img,'' as qrcode, satuan, jumlah, kondisi_id,pegawai_id,ruangan_id, '' as tgl_bpkb, '' as bahan, ifnull(concat('Merk : ',merk),'Tanpa keterangan') as keterangan ");
                break;
            
            
            default:
                # code...
                break;
        }
        
        $this->db->from("$tabel");
        $this->db->where($cond);
        $this->db->order_by('tahun_perolehan', 'desc');
        $result=$this->db->get();
        return $this->cekRows($result);  
    }

    public function getShbSubSubRincianObjekAset($shbObjId)
    {
        $result = $this->db->like('id_shb_sub_sub_rincian_objek', $shbObjId, 'after')->get('shb_sub_sub_rincian_objek');
        return $this->cekRows($result);
    }

}

/* End of file ShbSubSubRincianObjekModel.php */
/* Location: ./application/models/ShbSubSubRincianObjekModel.php */
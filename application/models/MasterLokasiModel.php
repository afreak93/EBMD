<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class MasterLokasiModel extends MY_Model
{
    public $table       = 'master_lokasi';
    public $primary_key = 'id_master_lokasi';
    public $label       = 'nama_lokasi';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_master_lokasi'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
        $this->has_one['satker'] = array('satkerModel','id_satker','satker_id');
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
        $dataOrder[$i++] = 'nama_lokasi';
        $dataOrder[$i++] = 'keterangan';
        $dataOrder[$i++] = 'gambar_img';
        $dataOrder[$i++] = 'satker_id'; 

        $q = "SELECT * FROM $this->table ";

         $lokasi = $this->jwt->wilayah_id;
            if($lokasi<>'1'){
                 $where[] = " id_master_lokasi = ". $lokasi;
            }
        
        if( !empty($this->input->post('nama_lokasi')) )
        {
            $where[] = " LOWER(nama_lokasi) LIKE '%".strtolower($this->input->post('nama_lokasi'))."%'";
        }
        if( !empty($this->input->post('keterangan')) )
        {
            $where[] = " LOWER(keterangan) LIKE '%".strtolower($this->input->post('keterangan'))."%'";
        }
        if( !empty($this->input->post('gambar_img')) )
        {
            $where[] = " LOWER(gambar_img) LIKE '%".strtolower($this->input->post('gambar_img'))."%'";
        }
        if( !empty($this->input->post('satker_id')) )
        {
            $where[] = " satker_id = ". $this->input->post('satker_id');
        }

        $q .= "
    		LEFT JOIN satker ON satker_id = id_satker ";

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


    public function getLokasiTabel($tabel)
    {
        $lokasi = $this->jwt->wilayah_id;
        if($lokasi<>'1'){
            $this->db->where('id_master_lokasi', $lokasi);
        }
        $this->db->select("DISTINCT(id_master_lokasi), upper(nama_lokasi) as nama_lokasi ");
        $this->db->from("master_lokasi");
        $this->db->join("$tabel", "$tabel.kode_lokasi = master_lokasi.id_master_lokasi", "inner");
        $this->db->where('status <>','99');
        $result=$this->db->get();
        return $this->cekRows($result);
    }

    public function getIdentitasLokasi($lokasiId)
    {
        $this->db->select(' master_lokasi.id_master_lokasi,
            master_lokasi.nama_lokasi,
            a.nip AS nip_kepala,
            a.nama_pegawai AS nama_kepala,
            a.jabatan AS jab_kepala,
            b.nip AS nip_bendahara,
            b.nama_pegawai AS nama_bendahara,
            b.jabatan AS jab_bendahara,
            c.nip AS nip_pengurus_barang,
            c.nama_pegawai AS nama_pengurus_barang,
            c.jabatan AS jab_pengurus_barang ');
        $this->db->from('master_lokasi');
        $this->db->join('pegawai a', 'a.id_pegawai = master_lokasi.kepala_id', 'left');
        $this->db->join('pegawai b', 'b.id_pegawai = master_lokasi.bendahara_id', 'left');
        $this->db->join('pegawai c', 'c.id_pegawai = master_lokasi.pengurus_barang_id', 'left');
        $this->db->where('master_lokasi.id_master_lokasi', $lokasiId);
        $result=$this->db->get();
        return $this->cekRow($result);
    }

}

/* End of file MasterLokasiModel.php */
/* Location: ./application/models/MasterLokasiModel.php */
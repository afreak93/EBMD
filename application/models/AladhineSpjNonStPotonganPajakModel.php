<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class AladhineSpjNonStPotonganPajakModel extends MY_Model
{
    public $table       = 'aladhine_spj_non_st_potongan_pajak';
    public $primary_key = 'id_aladhine_spj_non_st_potongan_pajak';
    public $label       = 'IdBillingPajak';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_aladhine_spj_non_st_potongan_pajak'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
        $this->has_one['aladhineSpjNonStRincian'] = array('aladhineSpjNonStRincianModel','id_aladhine_spj_non_st_rincian','aladhine_spj_non_st_rincian_id');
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
        $dataOrder[$i++] = 'aladhine_spj_non_st_rincian_id';
        $dataOrder[$i++] = 'IdBillingPajak';
        $dataOrder[$i++] = 'tgl_pembayaran';
        $dataOrder[$i++] = 'ntpn';
        $dataOrder[$i++] = 'npwp';
        $dataOrder[$i++] = 'JumlahPotonganKpp';
        $dataOrder[$i++] = 'MataAnggaran';
        $dataOrder[$i++] = 'KdRekening';
        $dataOrder[$i++] = 'Uraian';
        $dataOrder[$i++] = 'JnsPotongan';
        $dataOrder[$i++] = 'JumlahPotongan';
        $dataOrder[$i++] = 'status_jurnal';
        $dataOrder[$i++] = 'status_cair'; 

        $q = "SELECT * FROM $this->table ";
        
        if( !empty($this->input->post('aladhine_spj_non_st_rincian_id')) )
        {
            $where[] = " aladhine_spj_non_st_rincian_id = ". $this->input->post('aladhine_spj_non_st_rincian_id');
        }
        if( !empty($this->input->post('IdBillingPajak')) )
        {
            $where[] = " LOWER(IdBillingPajak) LIKE '%".strtolower($this->input->post('IdBillingPajak'))."%'";
        }
        if( !empty($this->input->post('tgl_pembayaran_start')) )
        {
            $where[] = " tgl_pembayaran >= '". $this->input->post('tgl_pembayaran_start') . "'";
        }
        if( !empty($this->input->post('tgl_pembayaran_end')) )
        {
            $where[] = " tgl_pembayaran <= '". $this->input->post('tgl_pembayaran_end') . "'";
        }
        if( !empty($this->input->post('ntpn')) )
        {
            $where[] = " LOWER(ntpn) LIKE '%".strtolower($this->input->post('ntpn'))."%'";
        }
        if( !empty($this->input->post('npwp')) )
        {
            $where[] = " LOWER(npwp) LIKE '%".strtolower($this->input->post('npwp'))."%'";
        }
        if( !empty($this->input->post('JumlahPotonganKpp')) )
        {
            $where[] = " LOWER(JumlahPotonganKpp) LIKE '%".strtolower($this->input->post('JumlahPotonganKpp'))."%'";
        }
        if( !empty($this->input->post('MataAnggaran')) )
        {
            $where[] = " LOWER(MataAnggaran) LIKE '%".strtolower($this->input->post('MataAnggaran'))."%'";
        }
        if( !empty($this->input->post('KdRekening')) )
        {
            $where[] = " LOWER(KdRekening) LIKE '%".strtolower($this->input->post('KdRekening'))."%'";
        }
        if( !empty($this->input->post('Uraian')) )
        {
            $where[] = " LOWER(Uraian) LIKE '%".strtolower($this->input->post('Uraian'))."%'";
        }
        if( !empty($this->input->post('JnsPotongan')) )
        {
            $where[] = " LOWER(JnsPotongan) LIKE '%".strtolower($this->input->post('JnsPotongan'))."%'";
        }
        if( !empty($this->input->post('JumlahPotongan')) )
        {
            $where[] = " LOWER(JumlahPotongan) LIKE '%".strtolower($this->input->post('JumlahPotongan'))."%'";
        }
        if( !empty($this->input->post('status_jurnal')) )
        {
            $where[] = " LOWER(status_jurnal) LIKE '%".strtolower($this->input->post('status_jurnal'))."%'";
        }
        if( !empty($this->input->post('status_cair')) )
        {
            $where[] = " LOWER(status_cair) LIKE '%".strtolower($this->input->post('status_cair'))."%'";
        }

        $q .= "
    		LEFT JOIN aladhine_spj_non_st_rincian ON aladhine_spj_non_st_rincian_id = id_aladhine_spj_non_st_rincian ";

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

        public function getListPotongan($Id)
    {
        $kondisi = $this->where('aladhine_spj_non_st_rincian_id', $Id)->get_all();
        $hasil=array('');
        if ($kondisi) {
            foreach ($kondisi as $key) {
                 $hasil[] .= $key->KdRekening;

            }
        }
        $this->db->where_not_in('kd_rekening_pajak', $hasil);
        
        $this->db->select('id_master_rekening_pajak, kd_rekening_pajak,nama_rekening_pajak');
        $this->db->from('master_rekening_pajak');
      
        
        $result = $this->db->get();
        return $this->cekRows($result);
    }

    public function getPotongan($spjId)
    {
        $q = " SELECT
    aladhine_spj_non_st_rincian.id_aladhine_spj_non_st_rincian,
    aladhine_spj_non_st_potongan_pajak.id_aladhine_spj_non_st_potongan_pajak,
    aladhine_spj_non_st_potongan_pajak.idbillingPajak,
    master_rekening_pajak.nama_rekening_pajak, 
    aladhine_spj_non_st_potongan_pajak.JumlahPotongan
FROM
    `aladhine_spj_non_st_rincian`
    INNER JOIN aladhine_spj_non_st_potongan_pajak ON aladhine_spj_non_st_potongan_pajak.aladhine_spj_non_st_rincian_id = aladhine_spj_non_st_rincian.id_aladhine_spj_non_st_rincian
    INNER JOIN master_rekening_pajak ON master_rekening_pajak.kd_rekening_pajak = aladhine_spj_non_st_potongan_pajak.KdRekening 
WHERE
    aladhine_spj_non_st_rincian.aladhine_spj_id = '$spjId' ";

    $result = $this->db->query($q);
    return $this->cekRows($result);
    }

}

/* End of file AladhineSpjNonStPotonganPajakModel.php */
/* Location: ./application/models/AladhineSpjNonStPotonganPajakModel.php */
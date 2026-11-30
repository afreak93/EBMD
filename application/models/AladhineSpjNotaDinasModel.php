<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class AladhineSpjNotaDinasModel extends MY_Model
{
    public $table       = 'aladhine_spj_nota_dinas';
    public $primary_key = 'id_aladhine_spj_nota_dinas';
    public $label       = 'no_nota_dinas';
    public $fillable    = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_aladhine_spj_nota_dinas'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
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
        $dataOrder[$i++] = 'no_nota_dinas';
        $dataOrder[$i++] = 'tgl_nota_dinas';
        $dataOrder[$i++] = 'satker_id';
        $dataOrder[$i++] = 'kd_sub_kegiatan';
        $dataOrder[$i++] = 'pptk_id'; 

        $q = " SELECT aladhine_spj_nota_dinas.*, anggaran_kegiatan.nama_sub_kegiatan FROM
        aladhine_spj_nota_dinas ";
        
        if( !empty($this->input->post('no_nota_dinas')) )
        {
            $where[] = " LOWER(no_nota_dinas) LIKE '%".strtolower($this->input->post('no_nota_dinas'))."%'";
        }
        if( !empty($this->input->post('satker_id')) )
        {
            $where[] = " LOWER(satker_id) LIKE '%".strtolower($this->input->post('satker_id'))."%'";
        }
        if( !empty($this->input->post('kd_sub_kegiatan')) )
        {
            $where[] = " LOWER(kd_sub_kegiatan) LIKE '%".strtolower($this->input->post('kd_sub_kegiatan'))."%'";
        }
        if( !empty($this->input->post('pptk_id')) )
        {
            $where[] = " LOWER(pptk_id) LIKE '%".strtolower($this->input->post('pptk_id'))."%'";
        }

        $q .= " LEFT JOIN anggaran_kegiatan ON anggaran_kegiatan.satker_id = aladhine_spj_nota_dinas.satker_id AND anggaran_kegiatan.kd_sub_kegiatan = aladhine_spj_nota_dinas.kd_sub_kegiatan AND anggaran_kegiatan.anggaran_pptk_id = aladhine_spj_nota_dinas.pptk_id  ";
          
        if($this->jwt->group_id === '999' )
        {
            $cond = array('satker_id'=>$this->jwt->wilayah_id,'pegawai_id'=>$this->jwt->email);
            $qr = $this->db->get_where('users_pptk', $cond)->result();
            $pptk= [];
            if($qr){
                foreach ($qr as $k) {
                    $pptk[] = $k->pptk_id;
                }
            }

            if(!empty($pptk)){
                $id_pptk  = implode(',',$pptk);
                $where[] = " aladhine_spj_nota_dinas.pptk_id IN ($id_pptk) ";
            }else{
                $where[] = " aladhine_spj_nota_dinas.pptk_id IN ('') ";
            }
        }



        if ( count($where) > 0 ) 
        {
            $where = implode(' AND ', $where);
            $q .= " WHERE $where"; 
        }
            $q .= " GROUP BY id_aladhine_spj_nota_dinas ";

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


     public function insert_data($data)
    {
        $this->db->insert('aladhine_spj_nota_dinas', $data);
        return $this->db->affected_rows();
    }

    public function delete_data($id)
    {
        $this->db->trans_start();
        $this->db->trans_strict(); 
        $q= $this->db->get_where('aladhine_spj_nota_dinas_detail',['aladhine_spj_nota_dinas_id'=>$id])->result();
        foreach ($q as $k) {
            $spjId[]=$k->aladhine_spj_id;
        }
        $this->db->where('id_aladhine_spj_nota_dinas', $id);
        $this->db->delete('aladhine_spj_nota_dinas');
        $this->db->where_in('id_aladhine_spj',$spjId);
        $this->db->update('aladhine_spj',['status_terima'=>2]);

        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE){
            return FALSE;
        }else{
            return TRUE;
        }
    }

    public function getRincianNotaDinas($ndId)
    {
        $rinc = $this->db->get_where('aladhine_spj_nota_dinas_detail',['aladhine_spj_nota_dinas_id'=>$ndId])->result();
        foreach ($rinc as $k) {
            $idNd[] = "'".$k->aladhine_spj_id."'";
        }
        $aladhine_spj_nota_dinas_id = implode(',',$idNd);


        $q ="SELECT
    id_aladhine_spj,
    no_spj,
    CONCAT( kd_sub_kegiatan, ' ', kd_rekening ) AS kd_sub_kegiatan,
    uraian_spj,
    GROUP_CONCAT(
    CONCAT(nama_penerima, ' = ', '', subtotal, '' ) SEPARATOR '<br>') AS keterangan,
    FORMAT(SUM(subtotal_origin),2,'id_ID') AS total,
    SUM(subtotal_origin) AS subtotal_origin,
    created_by
FROM
    (
    SELECT
        id_aladhine_spj,
        no_spj,
        satker_id,
        kd_sub_kegiatan,
        kd_rekening,
        uraian_spj,
        pegawai_id,
        nama_penerima,
        FORMAT( SUM( subtotal ), 2, 'id_ID' ) AS subtotal,
        SUM(subtotal) AS subtotal_origin,
        created_by,
        status_terima 
    FROM
        (
        SELECT
            id_aladhine_spj,
            no_spj,
            satker_id,
            kd_sub_kegiatan,
            aladhine_spj.kd_rekening,
            uraian_spj,
            pegawai_id,
            nama_penerima,
            (
                jumlah *(
                    uang_harian + uang_representasi 
                )) AS subtotal,
            aladhine_spj.created_by,
            aladhine_spj.status_terima 
        FROM
            aladhine_spj
            JOIN aladhine_spj_jadwal ON aladhine_spj_jadwal.aladhine_spj_id = aladhine_spj.id_aladhine_spj UNION ALL
        SELECT
            id_aladhine_spj,
            no_spj,
            satker_id,
            kd_sub_kegiatan,
            aladhine_spj.kd_rekening,
            uraian_spj,
            pegawai_id,
            nama_penerima,
            uang_harian AS subtotal,
            aladhine_spj.created_by,
            aladhine_spj.status_terima 
        FROM
            aladhine_spj
            JOIN aladhine_spj_jadwal_one_way ON aladhine_spj_jadwal_one_way.aladhine_spj_id = aladhine_spj.id_aladhine_spj 
        ) X 
    GROUP BY
        X.id_aladhine_spj,
        X.pegawai_id 
    ) Y 
WHERE
    Y.id_aladhine_spj in (".$aladhine_spj_nota_dinas_id.")
GROUP BY
    Y.id_aladhine_spj";

    $query= $this->db->query($q);
    return $this->cekRows($query);
    }

    public function getSubKegiatan($ndId)
    {
        $q = "SELECT DISTINCT(id_aladhine_spj_nota_dinas),anggaran_kegiatan.* FROM `aladhine_spj_nota_dinas`
INNER JOIN anggaran_kegiatan ON anggaran_kegiatan.satker_id = aladhine_spj_nota_dinas.satker_id AND anggaran_kegiatan.kd_sub_kegiatan = aladhine_spj_nota_dinas.kd_sub_kegiatan WHERE id_aladhine_spj_nota_dinas='$ndId'
GROUP BY id_aladhine_spj_nota_dinas limit 1  ";
        $query = $this->db->query($q);
        return $this->cekRow($query);
    }

    public function getSpd($ndId)
    {

        $rinc = $this->db->get_where('aladhine_spj_nota_dinas_detail',['aladhine_spj_nota_dinas_id'=>$ndId])->result();
        foreach ($rinc as $k) {
            $idNd[] = "'".$k->aladhine_spj_id."'";
        }
        $aladhine_spj_nota_dinas_id = implode(',',$idNd);
        $q = "SELECT D.kd_sub_kegiatan,D.total,anggaran_kegiatan.nama_rekening FROM (
SELECT
    id_aladhine_spj,
    no_spj,
    satker_id AS satker_id_spj,
    kd_sub_kegiatan AS kd_sub_kegiatan_spj,
    kd_rekening AS kd_rekening_spj,
    CONCAT( kd_sub_kegiatan, ' ', kd_rekening ) AS kd_sub_kegiatan,
    uraian_spj,
    GROUP_CONCAT(
        '
        ',
    CONCAT( pegawai_id, ' ', nama_penerima, ' = ', '', subtotal, '' )) AS keterangan,
    FORMAT(SUM(subtotal_origin),2,'id_ID') AS total,
    created_by
FROM
    (
    SELECT
        id_aladhine_spj,
        no_spj,
        satker_id,
        kd_sub_kegiatan,
        kd_rekening,
        uraian_spj,
        pegawai_id,
        nama_penerima,
        FORMAT( SUM( subtotal ), 2, 'id_ID' ) AS subtotal,
        SUM(subtotal) AS subtotal_origin,
        created_by,
        status_terima 
    FROM
        (
        SELECT
            id_aladhine_spj,
            no_spj,
            satker_id,
            kd_sub_kegiatan,
            aladhine_spj.kd_rekening,
            uraian_spj,
            pegawai_id,
            nama_penerima,
            (
                jumlah *(
                    uang_harian + uang_representasi 
                )) AS subtotal,
            aladhine_spj.created_by,
            aladhine_spj.status_terima 
        FROM
            aladhine_spj
            JOIN aladhine_spj_jadwal ON aladhine_spj_jadwal.aladhine_spj_id = aladhine_spj.id_aladhine_spj UNION ALL
        SELECT
            id_aladhine_spj,
            no_spj,
            satker_id,
            kd_sub_kegiatan,
            aladhine_spj.kd_rekening,
            uraian_spj,
            pegawai_id,
            nama_penerima,
            uang_harian AS subtotal,
            aladhine_spj.created_by,
            aladhine_spj.status_terima 
        FROM
            aladhine_spj
            JOIN aladhine_spj_jadwal_one_way ON aladhine_spj_jadwal_one_way.aladhine_spj_id = aladhine_spj.id_aladhine_spj 
        ) X 
    GROUP BY
        X.id_aladhine_spj,
        X.pegawai_id 
    ) Y 
WHERE
    Y.id_aladhine_spj in (".$aladhine_spj_nota_dinas_id.")
GROUP BY
        kd_sub_kegiatan_spj,kd_rekening_spj ) D
    INNER JOIN anggaran_kegiatan ON anggaran_kegiatan.satker_id=D.satker_id_spj AND anggaran_kegiatan.kd_sub_kegiatan=D.kd_sub_kegiatan_spj AND anggaran_kegiatan.kd_rekening = D.kd_rekening_spj";
    $query = $this->db->query($q);
    return $this->cekRows($query);
    }

public function getSpPptk($ndId)
    {

        $rinc = $this->db->get_where('aladhine_spj_nota_dinas_detail',['aladhine_spj_nota_dinas_id'=>$ndId])->result();
        foreach ($rinc as $k) {
            $idNd[] = "'".$k->aladhine_spj_id."'";
        }
        $aladhine_spj_nota_dinas_id = implode(',',$idNd);
        $q = "SELECT
    GROUP_CONCAT(D.kd_sub_kegiatan SEPARATOR ' & ') AS kd_sub_kegiatan ,
    SUM(D.total) AS total,
    anggaran_kegiatan.program AS program,
    anggaran_kegiatan.nama_kegiatan,
    GROUP_CONCAT(anggaran_kegiatan.nama_rekening SEPARATOR ' & ') AS nama_rekening  
FROM
    (
    SELECT
        id_aladhine_spj,
        no_spj,
        satker_id AS satker_id_spj,
        kd_sub_kegiatan AS kd_sub_kegiatan_spj,
        kd_rekening AS kd_rekening_spj,
        CONCAT( kd_sub_kegiatan, ' ', kd_rekening ) AS kd_sub_kegiatan,
        uraian_spj,
        GROUP_CONCAT(
            ' ',
        CONCAT( pegawai_id, ' ', nama_penerima, ' = ', '', subtotal, '' )) AS keterangan,
        SUM( subtotal_origin ) AS total,
        created_by 
    FROM
        (
        SELECT
            id_aladhine_spj,
            no_spj,
            satker_id,
            kd_sub_kegiatan,
            kd_rekening,
            uraian_spj,
            pegawai_id,
            nama_penerima,
            FORMAT( SUM( subtotal ), 2, 'id_ID' ) AS subtotal,
            SUM( subtotal ) AS subtotal_origin,
            created_by,
            status_terima 
        FROM
            (
            SELECT
                id_aladhine_spj,
                no_spj,
                satker_id,
                kd_sub_kegiatan,
                aladhine_spj.kd_rekening,
                uraian_spj,
                pegawai_id,
                nama_penerima,
                (
                    jumlah *(
                        uang_harian + uang_representasi 
                    )) AS subtotal,
                aladhine_spj.created_by,
                aladhine_spj.status_terima 
            FROM
                aladhine_spj
                JOIN aladhine_spj_jadwal ON aladhine_spj_jadwal.aladhine_spj_id = aladhine_spj.id_aladhine_spj UNION ALL
            SELECT
                id_aladhine_spj,
                no_spj,
                satker_id,
                kd_sub_kegiatan,
                aladhine_spj.kd_rekening,
                uraian_spj,
                pegawai_id,
                nama_penerima,
                uang_harian AS subtotal,
                aladhine_spj.created_by,
                aladhine_spj.status_terima 
            FROM
                aladhine_spj
                JOIN aladhine_spj_jadwal_one_way ON aladhine_spj_jadwal_one_way.aladhine_spj_id = aladhine_spj.id_aladhine_spj 
            ) X 
        GROUP BY
            X.id_aladhine_spj,
            X.pegawai_id 
        ) Y 
    WHERE
        Y.id_aladhine_spj IN (".$aladhine_spj_nota_dinas_id.")
    GROUP BY
        kd_sub_kegiatan_spj,kd_rekening_spj 
    ) D
    INNER JOIN anggaran_kegiatan ON anggaran_kegiatan.satker_id = D.satker_id_spj 
    AND anggaran_kegiatan.kd_sub_kegiatan = D.kd_sub_kegiatan_spj 
    AND anggaran_kegiatan.kd_rekening = D.kd_rekening_spj";
    $query = $this->db->query($q);
    return $this->cekRow($query);
    }

    public function cekStatusNotaDinas($rincId)
    {
        $this->db->where('status_nota_dinas',2);
        $this->db->where_in('id_aladhine_spj_nota_dinas', $rincId);
        $q = $this->db->get('aladhine_spj_nota_dinas');
        return $this->cekRows($q);
    }


    public function getRincianNotaDinasNonSt($ndId)
    {
         $rinc = $this->db->get_where('aladhine_spj_nota_dinas_detail',['aladhine_spj_nota_dinas_id'=>$ndId])->result();
        foreach ($rinc as $k) {
            $idNd[] = "'".$k->aladhine_spj_id."'";
        }
        $aladhine_spj_nota_dinas_id = implode(',',$idNd);

        $q = " SELECT
            id_aladhine_spj,
            no_spj,
            GROUP_CONCAT(
                '
                ',
            CONCAT(aladhine_spj.kd_sub_kegiatan,' ',aladhine_spj_non_st_rincian.kd_rekening)) AS kd_sub_kegiatan,
            uraian_spj, 
            CONCAT(nama_penerima,' = ',FORMAT(SUM(aladhine_spj_non_st_rincian.jumlah), 2,'id_ID')) AS keterangan,
            FORMAT(SUM(aladhine_spj_non_st_rincian.jumlah), 2,'id_ID') AS total,
            SUM(aladhine_spj_non_st_rincian.jumlah) AS subtotal_origin
        FROM
            aladhine_spj 
            INNER JOIN aladhine_spj_non_st_rincian ON aladhine_spj_non_st_rincian.aladhine_spj_id = aladhine_spj.id_aladhine_spj
            INNER JOIN aladhine_spj_non_st_tujuan ON aladhine_spj_non_st_tujuan.aladhine_spj_id =  aladhine_spj.id_aladhine_spj 
        WHERE
            aladhine_spj.id_aladhine_spj IN (".$aladhine_spj_nota_dinas_id.")
            GROUP BY aladhine_spj.id_aladhine_spj ";
        $query = $this->db->query($q);
        return $this->cekRows($query);
    }

    public function getSpdNonSt($ndId)
    {

        $rinc = $this->db->get_where('aladhine_spj_nota_dinas_detail',['aladhine_spj_nota_dinas_id'=>$ndId])->result();
        foreach ($rinc as $k) {
            $idNd[] = "'".$k->aladhine_spj_id."'";
        }
        $aladhine_spj_nota_dinas_id = implode(',',$idNd);
        $q = " SELECT
                CONCAT( aladhine_spj.kd_sub_kegiatan, ' ', aladhine_spj_non_st_rincian.kd_rekening ) AS kd_sub_kegiatan,
                    FORMAT(SUM(aladhine_spj_non_st_rincian.jumlah),2,'id_ID')  AS total,
                    anggaran_kegiatan.nama_rekening 
                     
                FROM
                    aladhine_spj
                    INNER JOIN aladhine_spj_non_st_rincian ON aladhine_spj_non_st_rincian.aladhine_spj_id = aladhine_spj.id_aladhine_spj
                    INNER JOIN aladhine_spj_non_st_tujuan ON aladhine_spj_non_st_tujuan.aladhine_spj_id = aladhine_spj.id_aladhine_spj 
                     INNER JOIN anggaran_kegiatan ON anggaran_kegiatan.satker_id=aladhine_spj.satker_id AND anggaran_kegiatan.kd_sub_kegiatan=aladhine_spj.kd_sub_kegiatan AND anggaran_kegiatan.kd_rekening = aladhine_spj_non_st_rincian.kd_rekening
                WHERE
                    aladhine_spj.id_aladhine_spj IN (".$aladhine_spj_nota_dinas_id.")
                GROUP BY
                    aladhine_spj_non_st_rincian.kd_rekening
                     ";
                    $query = $this->db->query($q);
                    return $this->cekRows($query);
    }

    public function getSpPptkNonSt($ndId)
    {

        $rinc = $this->db->get_where('aladhine_spj_nota_dinas_detail',['aladhine_spj_nota_dinas_id'=>$ndId])->result();
        foreach ($rinc as $k) {
            $idNd[] = "'".$k->aladhine_spj_id."'";
        }
        $aladhine_spj_nota_dinas_id = implode(',',$idNd);
        $q = "SELECT
    GROUP_CONCAT( D.kd_sub_kegiatan SEPARATOR ' & ' ) AS kd_sub_kegiatan,
    SUM( D.total ) AS total,
    anggaran_kegiatan.program AS program,
    anggaran_kegiatan.nama_kegiatan,
    GROUP_CONCAT( anggaran_kegiatan.nama_rekening SEPARATOR ' & ' ) AS nama_rekening 
FROM
    (
    SELECT
        aladhine_spj.satker_id AS satker_id_spj,
        CONCAT(aladhine_spj.kd_sub_kegiatan,' ',aladhine_spj_non_st_rincian.kd_rekening) AS kd_sub_kegiatan,
        aladhine_spj.kd_sub_kegiatan AS kd_sub_kegiatan_spj,
        aladhine_spj_non_st_rincian.kd_rekening AS kd_rekening_spj,
        SUM( aladhine_spj_non_st_rincian.jumlah ) AS total 
    FROM
        aladhine_spj
        INNER JOIN aladhine_spj_non_st_rincian ON aladhine_spj_non_st_rincian.aladhine_spj_id = aladhine_spj.id_aladhine_spj
        INNER JOIN aladhine_spj_non_st_tujuan ON aladhine_spj_non_st_tujuan.aladhine_spj_id = aladhine_spj.id_aladhine_spj 
    WHERE
        aladhine_spj.id_aladhine_spj IN (".$aladhine_spj_nota_dinas_id.")
    GROUP BY
        aladhine_spj_non_st_rincian.kd_rekening 
    ) D
    INNER JOIN anggaran_kegiatan ON anggaran_kegiatan.satker_id = D.satker_id_spj 
    AND anggaran_kegiatan.kd_sub_kegiatan = D.kd_sub_kegiatan_spj 
    AND anggaran_kegiatan.kd_rekening = D.kd_rekening_spj";
    $query = $this->db->query($q);
    return $this->cekRow($query);
    }


    


}

/* End of file AladhineSpjNotaDinasModel.php */
/* Location: ./application/models/AladhineSpjNotaDinasModel.php */
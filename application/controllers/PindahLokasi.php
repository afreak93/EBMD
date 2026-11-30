<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class PindahLokasi extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'Pindah Lokasi Barang';
        $this->areaUrl = site_url('PindahLokasi/');
        
        $this->load->model([
            'dataAlatAngkutanModel',
            'masterLokasiModel',
            'pegawaiModel',
            'masterRuanganModel',
            'shbSubSubRincianObjekModel',
            'masterDataAsetModel',
            'shbSubSubRincianObjekModel',
            'dataTanahModel',
            'dataAlatBesarModel',
            'dataAlatAngkutanModel',
            'dataAlatBengkelModel',
            'dataAlatKantorModel',
            'dataAlatStudioModel',
            'dataAlatLabModel',
            'dataKomputerModel',
            'dataAlatKeselamatanKerjaModel',
            'dataBangunanGedungModel',
            'dataMonumenModel',
            'dataTuguTitikKontrolModel',
            'dataJalanModel',
            'dataJembatanModel',
            'dataBangunanAirModel',
            'dataJaringanModel',
            'dataInstalasiModel',
            'dataBukuModel',
            'dataBarangKesenianModel',
            'trxMutasiLokasiModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_create();
        $data['action']    = $this->areaUrl.'store';
        $this->template('PindahLokasi/vList',$data);
    }



    public function getDatatable()
    {
        $this->cek_read();
        
        $customActionName = $this->input->post('customActionName');
        $records          = array();

        if ($customActionName == "destroy") 
        {
            $records=$this->destroy();
        }

        $records["data"] = array();

        $t = $this->trxMutasiLokasiModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_trx_mutasi_lokasi;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
                    btnRead($id, $d->tgl_transaksi),
                    $d->nomor_mutasi,
                    $d->trx_tabel,
                    $d->kode_lokasi_lama,
                    $d->kode_lokasi_baru,
                    $d->nm_penanggung_jawab,
                    $d->status,
                    btnEditTable($id)
                );
            }
        }
        $records["draw"]            = $t['draw'];
        $records["recordsTotal"]    = $t['total_rows'];
        $records["recordsFiltered"] = $t['total_rows'];

        $this->output->set_content_type('application/json')->set_output(json_encode($records));
    }


       public function create()
    {
        $this->cek_create();
        // $data['no_pengajuan']  = $this->pindahLokasiModel->getNoMutasi();
        $data['action']    = $this->areaUrl.'store';
        $this->template('PindahLokasi/vCreate',$data);
    }

  


    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('master_data_aset_id','Data aset lama','trim|required');
        $this->form_validation->set_rules('lokasi','kode lokasi','trim|required');
        $this->form_validation->set_rules('mutasi_no2','Nomor mutasi','trim|required');
        $this->form_validation->set_rules('nm_pb','Nama pengurus barang','trim|required');
        $this->form_validation->set_rules('nip_pb','NIP pengurus barang','trim|required');
        $this->form_validation->set_rules('jab_pb','Jabatan pengurus barang','trim|required');
        $this->form_validation->set_rules('kode_lokasi_baru','Lokasi baru','trim|required');
        $this->form_validation->set_rules('nm_penanggung_jawab','Nama penanggung jawab','trim|required');
        $this->form_validation->set_rules('nip_penanggung_jawab','NIP penanggung jawab','trim|required');
        $this->form_validation->set_rules('jab_pj','Jabatan penanggung jawab','trim|required');
      

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $getTabelAwal = $this->masterDataAsetModel->get($this->input->post('master_data_aset_id'));
             
            if( $getTabelAwal->kode_data == '13101'){
                $pindahLokasiBaru = $this->dataTanahModel->pindahLokasiBaru($getTabelAwal->nama_data_aset);
            }elseif ($getTabelAwal->kode_data == '13201') {
                $pindahLokasiBaru = $this->dataAlatBesarModel->pindahLokasiBaru($getTabelAwal->nama_data_aset);
            }elseif ($getTabelAwal->kode_data == '13202') {
                $pindahLokasiBaru = $this->dataAlatAngkutanModel->pindahLokasiBaru($getTabelAwal->nama_data_aset);
            }elseif ($getTabelAwal->kode_data == '13203') {
                $pindahLokasiBaru = $this->dataAlatBengkelModel->pindahLokasiBaru($getTabelAwal->nama_data_aset);
            }elseif ($getTabelAwal->kode_data == '13205') {
                $pindahLokasiBaru = $this->dataAlatKantorModel->pindahLokasiBaru($getTabelAwal->nama_data_aset);
            }elseif ($getTabelAwal->kode_data == '13206') {
                $pindahLokasiBaru = $this->dataAlatStudioModel->pindahLokasiBaru($getTabelAwal->nama_data_aset);
            }elseif ($getTabelAwal->kode_data == '13208') {
                $pindahLokasiBaru = $this->dataAlatLabModel->pindahLokasiBaru($getTabelAwal->nama_data_aset);
            }elseif ($getTabelAwal->kode_data == '13210') {
                $pindahLokasiBaru = $this->dataKomputerModel->pindahLokasiBaru($getTabelAwal->nama_data_aset);
            }elseif ($getTabelAwal->kode_data == '13215') {
                $pindahLokasiBaru = $this->dataAlatKeselamatanKerjaModel->pindahLokasiBaru($getTabelAwal->nama_data_aset);
            }elseif ($getTabelAwal->kode_data == '13301') {
                $pindahLokasiBaru = $this->dataBangunanGedungModel->pindahLokasiBaru($getTabelAwal->nama_data_aset);
            }elseif ($getTabelAwal->kode_data == '13302') {
                $pindahLokasiBaru = $this->dataMonumenModel->pindahLokasiBaru($getTabelAwal->nama_data_aset);
            }elseif ($getTabelAwal->kode_data == '13304') {
                $pindahLokasiBaru = $this->dataTuguTitikKontrolModel->pindahLokasiBaru($getTabelAwal->nama_data_aset);
            }elseif ($getTabelAwal->kode_data == '13401') {
                if ($getTabelAwal->kode_data == '1340101') {
                    $pindahLokasiBaru = $this->dataJalanModel->pindahLokasiBaru($getTabelAwal->nama_data_aset);
                }elseif($getTabelAwal->kode_data == '1340102') {
                    $pindahLokasiBaru = $this->dataJembatanModel->pindahLokasiBaru($getTabelAwal->nama_data_aset);
                }
                
            }elseif ($getTabelAwal->kode_data == '13402') {
                $pindahLokasiBaru = $this->dataBangunanAirModel->pindahLokasiBaru($getTabelAwal->nama_data_aset);
            }elseif ($getTabelAwal->kode_data == '13403') {
                $pindahLokasiBaru = $this->dataInstalasiModel->pindahLokasiBaru($getTabelAwal->nama_data_aset);
            }elseif ($getTabelAwal->kode_data == '13404') {
                $pindahLokasiBaru = $this->dataJaringanModel->pindahLokasiBaru($getTabelAwal->nama_data_aset);
            }elseif ($getTabelAwal->kode_data == '13501') {
                $pindahLokasiBaru = $this->dataBukuModel->pindahLokasiBaru($getTabelAwal->nama_data_aset);
            }elseif ($getTabelAwal->kode_data == '13502') {
                $pindahLokasiBaru = $this->dataBarangKesenianModel->pindahLokasiBaru($getTabelAwal->nama_data_aset);
            }
          
            if ($pindahLokasiBaru)
            {
                $res['url']     = $this->areaUrl;
                $res['success'] = true;
                $res['message'] = 'Tambah data berhasil';
            }
        }
        
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }




      public function getLokasi()
    {
        $getTabel = $this->masterDataAsetModel->get($this->input->post('master_data_aset_id'));
        $getLokasi = $this->masterLokasiModel->getLokasiTabel($getTabel->nama_data_aset);
        $res = array();
        if ($getLokasi) {
            foreach ($getLokasi as $k) {
                $res[] = array( 'id' => $k->id_master_lokasi , 'nama' => $k->nama_lokasi);
            }
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

        public function getShbRincian()
    {
        $getTabel = $this->masterDataAsetModel->get($this->input->post('master_data_aset_id'));
        $getShb = $this->shbSubSubRincianObjekModel->getShbSubSubRincianObjekTabel($getTabel->nama_data_aset,$this->input->post('lokasi_id'));
        $res = array();
        if ($getShb) {
            foreach ($getShb as $k) {
                $res[] = array( 'id' => $k->id_shb_sub_sub_rincian_objek , 'nama' => $k->nama_shb_sub_sub_rincian_objek);
            }
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }


    public function getBarangAset()
    {
        $getTabel = $this->masterDataAsetModel->get($this->input->post('master_data_aset_id'));
        $getBarangShb = $this->shbSubSubRincianObjekModel->getBarangShbRincianTabel($getTabel->nama_data_aset,$this->input->post('lokasi_id'),$this->input->post('shb_id'));
        $res['rincian']=$getBarangShb;
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

       public function ddShbObjek($m='')
    {
        
        $this->load->model($m);
        $limit  = ($this->input->get('limit')) ? $this->input->get('limit') : 30 ;
        $page   = ($this->input->get('page')) ? $this->input->get('page') : 1 ;
        $page   = $page - 1;
       
        $where =array();
        $start =  ($page*$limit);
        $length = $limit;
        $q = "SELECT * FROM shb_objek "; 

            $where[] = " kd_shb_objek IN ('13202','13203','13201','13205','13209','13207','13208','13204','13206','13402','13301','13502','13501','13403','13401','13404','13302','13101','13505','13503','13210','13211','13212','13213','13214','13215','13216','13217','13218','13219','13303','13304','13504','13506','13507') ";
        if ($this->input->get('q')) {
             $where[] = "(LOWER(kd_shb_objek) LIKE '%".strtolower($this->input->get('q'))."%' OR LOWER(nama_shb_objek) LIKE '%".strtolower($this->input->get('q'))."%') ";
        }

        if ( count($where) > 0 ) 
        {
            $where = implode(' AND ', $where);
            $q .= " WHERE $where"; 
        }
            $q .= " ORDER BY id_shb_objek";
            $q .= " LIMIT $start , $length ";
        $data_db = $this->db->query($q)->result();

        $res     =array();
        if ($data_db) {
            foreach ($data_db as $r) {
                $item=array();
                $item['id']    = $r->id_shb_objek;
                $item['title'] = "[".$r->kd_shb_objek."]"." ".$r->nama_shb_objek;
                $res[] = $item;
            }
        }
        $output["items"]=$res;
        $output["total_count"]=$this->db->query($q)->num_rows();
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

     public function getShbObjekAset()
    {
        $get = $this->shbSubSubRincianObjekModel->getShbSubSubRincianObjekAset($this->input->post('aset_baru_id'));
        $res = array();
        if ($get) {
            foreach ($get as $k) {
                $res[] = array( 'id' => $k->id_shb_sub_sub_rincian_objek , 'nama' => "[".$k->id_shb_sub_sub_rincian_objek."]"." ".$k->nama_shb_sub_sub_rincian_objek);
            }
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

    public function getLokasiById()
    {
        $id = $this->input->post('kode_lokasi_baru_id');
        $r = $this->masterLokasiModel->get($id);
        $res['r'] = $r;
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

    public function getPjById()
    {
        $id = $this->input->post('pj_id');
        $r = $this->pegawaiModel->get($id);
        $res['r']=$r;
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

    public function getPbById()
    {
        $id = $this->input->post('lokasi_id');
        $r = $this->masterLokasiModel->getIdentitasLokasi($id);
        $res['r']=$r;
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }



}

/* End of file DataAlatAngkutan.php */
/* Location: ./application/controllers/DataAlatAngkutan.php */
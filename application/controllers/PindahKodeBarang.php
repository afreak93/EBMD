<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class PindahKodeBarang extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'Pindah Kode Barang';
        $this->areaUrl = site_url('pindahKodeBarang/');
        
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
            'trxMutasiKodeModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_create();
        $data['action']    = $this->areaUrl.'store';
        $this->template('PindahKodeBarang/vList',$data);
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

        $t = $this->trxMutasiKodeModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_trx_mutasi_kode;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
                    btnRead($id, $d->tgl_transaksi),
                    $d->trx_id_lama,
                    $d->trx_id_baru,
                    $d->nama_barang,
                    $d->trx_tabel_lama,
                    $d->trx_tabel_baru,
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

        $data['action']    = $this->areaUrl.'store';
        $this->template('PindahKodeBarang/vCreate',$data);
    }

  


    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('master_data_aset_id','Data aset lama','trim|required');
        $this->form_validation->set_rules('lokasi','kode lokasi','trim|required');
        $this->form_validation->set_rules('shb','Kode barang lama','trim|required');
        $this->form_validation->set_rules('aset_baru','Data aset baru','trim|required');
        $this->form_validation->set_rules('barang_baru','Kode barang baru','trim|required');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $getTabelAwal = $this->masterDataAsetModel->get($this->input->post('master_data_aset_id'))->nama_data_aset;
             
            if( $this->input->post('aset_baru') == '13101'){
                $pindahKodeBaru = $this->dataTanahModel->pindahKodeBaru($getTabelAwal);
            }elseif ($this->input->post('aset_baru') == '13201') {
                $pindahKodeBaru = $this->dataAlatBesarModel->pindahKodeBaru($getTabelAwal);
            }elseif ($this->input->post('aset_baru') == '13202') {
                $pindahKodeBaru = $this->dataAlatAngkutanModel->pindahKodeBaru($getTabelAwal);
            }elseif ($this->input->post('aset_baru') == '13203') {
                $pindahKodeBaru = $this->dataAlatBengkelModel->pindahKodeBaru($getTabelAwal);
            }elseif ($this->input->post('aset_baru') == '13205') {
                $pindahKodeBaru = $this->dataAlatKantorModel->pindahKodeBaru($getTabelAwal);
            }elseif ($this->input->post('aset_baru') == '13206') {
                $pindahKodeBaru = $this->dataAlatStudioModel->pindahKodeBaru($getTabelAwal);
            }elseif ($this->input->post('aset_baru') == '13208') {
                $pindahKodeBaru = $this->dataAlatLabModel->pindahKodeBaru($getTabelAwal);
            }elseif ($this->input->post('aset_baru') == '13210') {
                $pindahKodeBaru = $this->dataKomputerModel->pindahKodeBaru($getTabelAwal);
            }elseif ($this->input->post('aset_baru') == '13215') {
                $pindahKodeBaru = $this->dataAlatKeselamatanKerjaModel->pindahKodeBaru($getTabelAwal);
            }elseif ($this->input->post('aset_baru') == '13301') {
                $pindahKodeBaru = $this->dataBangunanGedungModel->pindahKodeBaru($getTabelAwal);
            }elseif ($this->input->post('aset_baru') == '13302') {
                $pindahKodeBaru = $this->dataMonumenModel->pindahKodeBaru($getTabelAwal);
            }elseif ($this->input->post('aset_baru') == '13304') {
                $pindahKodeBaru = $this->dataTuguTitikKontrolModel->pindahKodeBaru($getTabelAwal);
            }elseif ($this->input->post('aset_baru') == '13401') {
                if (substr($this->input->post('barang_baru'),0,7) == '1340101') {
                    $pindahKodeBaru = $this->dataJalanModel->pindahKodeBaru($getTabelAwal);
                }elseif(substr($this->input->post('barang_baru'),0,7) == '1340102') {
                    $pindahKodeBaru = $this->dataJembatanModel->pindahKodeBaru($getTabelAwal);
                }
                
            }elseif ($this->input->post('aset_baru') == '13402') {
                $pindahKodeBaru = $this->dataBangunanAirModel->pindahKodeBaru($getTabelAwal);
            }elseif ($this->input->post('aset_baru') == '13403') {
                $pindahKodeBaru = $this->dataInstalasiModel->pindahKodeBaru($getTabelAwal);
            }elseif ($this->input->post('aset_baru') == '13404') {
                $pindahKodeBaru = $this->dataJaringanModel->pindahKodeBaru($getTabelAwal);
            }elseif ($this->input->post('aset_baru') == '13501') {
                $pindahKodeBaru = $this->dataBukuModel->pindahKodeBaru($getTabelAwal);
            }elseif ($this->input->post('aset_baru') == '13502') {
                $pindahKodeBaru = $this->dataBarangKesenianModel->pindahKodeBaru($getTabelAwal);
            }
          
            if ($pindahKodeBaru)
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



}

/* End of file DataAlatAngkutan.php */
/* Location: ./application/controllers/DataAlatAngkutan.php */
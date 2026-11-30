<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class MasterSuplier extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'Suplier';
        $this->areaUrl = site_url('masterSuplier/');
        
        $this->load->model([
            'masterSuplierModel',
            'MasterBarangModel',
            'masterBarangSuplierModel'
        ]);

        $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('MasterSuplier/vList');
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

        $t = $this->masterSuplierModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_master_suplier;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';
                $btnChk = '<button class="btn btn-outline btn-circle red btn-xs utama" data-url="'.$this->areaUrl.'utamaPilih/'.$d->id_master_suplier.'" title="Jadikan suplier utama"><i class="fa fa-close"></i></button';
                $btnPlh = '<span class="badge badge-success"> Utama</span>';
                $status = ($d->utama=='selected') ? $btnPlh : $btnChk;

                $records["data"][] = array(
                    $checkbox,
					btnRead($id, $d->nm_suplier),
					$d->alamat,
					$d->telepon,
                    $status,
                    btnEditTable($id)
                );
            }
        }
        $records["draw"]            = $t['draw'];
        $records["recordsTotal"]    = $t['total_rows'];
        $records["recordsFiltered"] = $t['total_rows'];

        $this->output->set_content_type('application/json')->set_output(json_encode($records));
    }

    public function read($id=null)
    {
        $this->cek_read();

        $row = $this->masterSuplierModel->get($id);

        if ($row) 
        {
            $data['action']     = $this->areaUrl.'storeBarangSuplier';
            $data['row'] = $row;
            $this->template('MasterSuplier/vRead',$data);
        } 
        else 
        {
            show_error('Data tidak ditemukan');
        }
    }    


    public function create()
    {
        $this->cek_create();

        $data['action']    = $this->areaUrl.'store';
        $this->template('MasterSuplier/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('nm_suplier','nm suplier','trim|required');
        $this->form_validation->set_rules('alamat','alamat','trim');
        $this->form_validation->set_rules('telepon','telepon','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $cekData = $this->{'masterSuplierModel'}->count_rows();
            $utama = ($cekData > 0) ? '': 'selected';
            $data = array(
                        'nm_suplier' => $this->input->post('nm_suplier'),
                        'alamat' => $this->input->post('alamat'),
                        'telepon' => $this->input->post('telepon'),
                        'utama'    => $utama
                    );
            if ($this->masterSuplierModel->insert($data))
            {
                $res['url']     = $this->areaUrl;
                $res['success'] = true;
                $res['message'] = 'Tambah data berhasil';
            }
        }
        
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

     public function storeBarangSuplier()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('master_barang_id','pilih barang terlebih dahulu','trim|required');
        $this->form_validation->set_rules('master_suplier_id','master suplier id','trim|required');
        $this->form_validation->set_rules('harga','harga','trim|required|integer');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'master_barang_id' => $this->input->post('master_barang_id'),
                        'master_suplier_id' => $this->input->post('master_suplier_id'),
                        'harga' => $this->input->post('harga'),
                    );
            if ($this->masterBarangSuplierModel->insert($data))
            {
                $res['url']     = site_url('masterSuplier/read/'.$this->input->post('master_suplier_id'));
                $res['success'] = true;
                $res['message'] = 'Tambah data berhasil';
            }
        }
        
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }


    public function edit($id = 0)
    {
        $this->cek_edit();

        $data['action'] = $this->areaUrl.'update';
        $row = $this->masterSuplierModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_master_suplier'] = $row->id_master_suplier;
            $this->template('MasterSuplier/vEdit',$data);
        } 
        else 
        {
            show_error('Data tidak ditemukan');
        }
    }   

    public function update()
    {
        $this->cek_edit();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';

        $id = $this->input->post('id_master_suplier');
        $this->form_validation->set_rules('id_master_suplier','id master suplier','required');
        $this->form_validation->set_rules('nm_suplier','nm suplier','trim');
        $this->form_validation->set_rules('alamat','alamat','trim');
        $this->form_validation->set_rules('telepon','telepon','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'nm_suplier' => $this->input->post('nm_suplier'),
                        'alamat' => $this->input->post('alamat'),
                        'telepon' => $this->input->post('telepon'),
                    );

            $row = $this->masterSuplierModel->get($id);
            if ($row) 
            {
                if ($this->masterSuplierModel->update($data, $id))
                {
                    
                    $res['url']     = $this->areaUrl;
                    $res['success'] = true;
                    $res['message'] = 'Ubah data berhasil';
                }
            } 
            else 
            {
                $res['success'] = false;
                $res['message'] = 'Data tidak ditemukan';
            }
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    } 


    public function destroy()
    {
        $this->cek_destroy();

        $ids = $this->input->post('id[]');
        foreach ($ids as $id) 
        {
            $row = $this->masterSuplierModel->get($id);

            if ($row) {
                $this->masterSuplierModel->delete($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }


      public function ddbarang($m='', $id = '')
    {
        

        $limit  = ($this->input->get('limit')) ? $this->input->get('limit') : 30 ;
        $page   = ($this->input->get('page')) ? $this->input->get('page') : 1 ;
        $page   = $page - 1;
        $barangId = [];
        $brgSP = $this->db->get_where('master_barang_suplier',array('master_suplier_id'=>$id))->result();
        foreach ($brgSP as $k) {
            $barangId[]="'$k->master_barang_id'";
        }
        
        $id_barang  = implode(',',$barangId);
       
        $where =array();
        $start =  ($page*$limit);
        $length = $limit;
        $q = "SELECT * FROM master_barang";    
         if ($this->input->get('q')) {
             $where[] = "(LOWER(kd_sku) LIKE '%".strtolower($this->input->get('q'))."%' OR LOWER(nm_barang) LIKE '%".strtolower($this->input->get('q'))."%') ";
         }

         if( $brgSP ){
            $where[] = "id_master_barang not in ($id_barang)";
        }

        if ( count($where) > 0 ) 
        {
            $where = implode(' AND ', $where);
            $q .= " WHERE $where"; 
        }
            $q .= " ORDER BY id_master_barang";
            $q .= " LIMIT $start , $length ";
        $data_db = $this->db->query($q);

        $res     =array();
        if ($data_db) {
            foreach ($data_db->result() as $r) {
                $item=array();
                $item['id']    = $r->id_master_barang;
                $item['title'] = "[".$r->kd_sku."]"."-".$r->nm_barang;
                $res[] = $item;
            }
        }
        $output["items"]=$res;
        $output["total_count"]=$this->{$m}->count_rows();
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function utamaPilih($id)
    {
       $utama = $this->masterSuplierModel->get($id);
       $alldata = array(
            "utama" => ''
        );
       $data = array(
            "utama" => 'selected'
        );
       if($utama){
            if($this->masterSuplierModel->update($alldata)){
                $this->masterSuplierModel->update($data,$id);
                $res['success'] = true;
            }else{
                $res['success'] = false;
            }
       }else{
         $res['success'] = false;
       }
     
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }
    

}

/* End of file MasterSuplier.php */
/* Location: ./application/controllers/MasterSuplier.php */
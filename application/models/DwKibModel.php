<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class DwKibModel extends MY_Model
{
   
   public function getDwKibBbyID($Id)
   {
       return $this->db->get_where('dw_kib_b',array('qrcode'=>'qrbarang/'.$Id.'.png'))->row();
   }

   public function getDataByKodeData($table,$colom,$id)
   {
   		return $this->db->get_where($table,array($colom=>$id))->row();;
   }


}

/* End of file DwKibModel.php */
/* Location: ./application/models/DwKibModel.php */
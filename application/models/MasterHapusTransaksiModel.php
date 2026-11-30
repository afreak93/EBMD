<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class MasterHapusTransaksiModel extends MY_Model
{
    public $table       = 'master_hapus_transaksi';
    public $primary_key = 'id_transaksi';
    public $label       = 'no_transaksi';
    public $fillable    = array('id_transaksi','no_transaksi','tgl_transaksi','total','type_transaksi_id','status_pengembalian'); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected   = array('id_transaks'); // ...Or you can set an array with the fields that cannot be filled by insert/update

    function __construct()
    {
        parent::__construct();
        $this->soft_deletes = FALSE;
        $this->has_one['typeTransaksi'] = array('typeTransaksiModel','id_type_transaksi','type_transaksi_id');
    }
    

}

/* End of file TransaksiModel.php */
/* Location: ./application/models/TransaksiModel.php */
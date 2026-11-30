<div class='row'>
    <div class='col-md-12'>
        <div class='portlet light'>
            <div class='portlet-title'>
                <div class='caption'>
                    <?php echo btnBack() ?>
                    <span class='caption-subject bold '>Edit Data</span>
                </div>
            </div>
            <div class='portlet-body form'>
            
                <?php echo form_open($action, 'id="input-form" class="form-horizontal"'); ?>
                    
                    <div class='form-body'> 

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Tgl Transaksi</label>
                                    <div class='col-md-9'>
                                        <div class='input-group date date-picker' >
                                            <span class='input-group-btn'>
                                                <button class='btn default' type='button'>
                                                    <i class='fa fa-calendar'></i> </button>
                                            </span>
                                            <input type='text' class='form-control ' readonly name="tgl_transaksi" value="<?php echo id_date($row->tgl_transaksi) ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Trx Id Lama</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="trx_id_lama" id="trx_id_lama" placeholder="Trx Id Lama" value="<?php echo $row->trx_id_lama ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Trx Id Baru</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="trx_id_baru" id="trx_id_baru" placeholder="Trx Id Baru" value="<?php echo $row->trx_id_baru ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Nama Barang</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="nama_barang" id="nama_barang" placeholder="Nama Barang" value="<?php echo $row->nama_barang ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class='row'>
                        
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Trx Tabel Lama</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="trx_tabel_lama" id="trx_tabel_lama" placeholder="Trx Tabel Lama" value="<?php echo $row->trx_tabel_lama ?>" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class='col-md-6'>
                                <div class='form-group'>
                                    <label class='col-md-3 control-label'>Trx Tabel Baru</label>
                                    <div class='col-md-9'>
                                        <input type="text" class="form-control" name="trx_tabel_baru" id="trx_tabel_baru" placeholder="Trx Tabel Baru" value="<?php echo $row->trx_tabel_baru ?>" />
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <input type="hidden" name="id_trx_mutasi_kode" value="<?php echo $id_trx_mutasi_kode; ?>" />
            
                    </div>
            
                    <div class='form-actions'>
                        <div class='row'>
                            <div class='col-md-offset-5 col-md-7'>
                                <button type='submit' class='btn blue btn-circle btn-outline' > Simpan Perubahan  </button>
                            </div>
                        </div>
                    </div>
                        
                <?php echo form_close() ?>
                    
            </div>
        </div>
    </div>
</div>
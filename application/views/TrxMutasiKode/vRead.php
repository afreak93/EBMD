<section class='content'>
    <div class='row'>
        <div class='col-xs-12'>
            <div class='portlet light'>
                <div class='portlet-title'>
                    <div class='caption'>
                        <?php echo btnBack() ?>
                        <span class='caption-subject bold'></span>
                    </div>
                    <div class="actions">
                        <?php echo btnEdit($row->id_trx_mutasi_kode) ?>
                    </div>
                </div>
                <div class='portlet-body'>
                    <table class="table">
                        <tr>
                            <td>Tgl Transaksi</td>
                            <td><?php echo $row->tgl_transaksi; ?></td>
                        </tr>
                        <tr>
                            <td>Trx Id Lama</td>
                            <td><?php echo $row->trx_id_lama; ?></td>
                        </tr>
                        <tr>
                            <td>Trx Id Baru</td>
                            <td><?php echo $row->trx_id_baru; ?></td>
                        </tr>
                        <tr>
                            <td>Nama Barang</td>
                            <td><?php echo $row->nama_barang; ?></td>
                        </tr>
                        <tr>
                            <td>Trx Tabel Lama</td>
                            <td><?php echo $row->trx_tabel_lama; ?></td>
                        </tr>
                        <tr>
                            <td>Trx Tabel Baru</td>
                            <td><?php echo $row->trx_tabel_baru; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
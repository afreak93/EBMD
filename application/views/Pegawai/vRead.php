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
                        <?php echo btnEdit($row->id_pegawai) ?>
                    </div>
                </div>
                <div class='portlet-body'>
                    <table class="table">
                        <tr>
                            <td>Nip</td>
                            <td><?php echo $row->nip; ?></td>
                        </tr>
                        <tr>
                            <td>Nama Pegawai</td>
                            <td><?php echo $row->nama_pegawai; ?></td>
                        </tr>
                        <?php $jk = ($row->jenis_kelamin==='L') ? 'Laki-laki' : 'Perempuan'; ?>
                         <tr>
                            <td>Jenis Kelamin</td>
                            <td><?php echo $jk; ?></td>
                        </tr>
                         <tr>
                            <td>Tanggal Lahir</td>
                            <td><?php echo tglid($row->tgl_lahir); ?></td>
                        </tr>
                        <tr>
                            <td>Pangkat</td>
                            <td><?php echo $row->pangkat; ?></td>
                        </tr>
                        <tr>
                            <td>Gol Ruang</td>
                            <td><?php echo $row->gol_ruang; ?></td>
                        </tr>
                        <tr>
                            <td>Jabatan</td>
                            <td><?php echo $row->jabatan; ?></td>
                        </tr>
                         <?php
                            $kode_lokasi = $row->master_lokasi_id;
                            if (!empty($kode_lokasi)) 
                            {
                                $kode_lokasi_name = $this->masterLokasiModel->get($kode_lokasi)->{$this->masterLokasiModel->label};
                            }
                            else
                            {
                                $kode_lokasi_name = '';
                            }
                        ?>
                        <tr>
                            <td>Kode Lokasi</td>
                            <td><?php echo $kode_lokasi_name; ?></td>
                        </tr>
                        <tr>
                            <td>Pendidikan</td>
                            <td><?php echo $row->pendidikan; ?></td>
                        </tr>
                         <tr>
                            <td>Telepon</td>
                            <td><?php echo $row->telepon; ?></td>
                        </tr>
                         <tr>
                            <td>Alamat</td>
                            <td><?php echo $row->alamat; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
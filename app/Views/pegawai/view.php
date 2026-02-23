<?= $this->extend('base') ?>
<?= $this->section('content') ?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <i class="fa fa-eye"></i>&nbsp;<?= $title ?>
                </div>
                <div class="card-body p-0">
                    <table class="table table-bordered table-striped mb-0">
                        <tr>
                            <th width="35%" class="pl-4">NIP</th>
                            <td><?= $result['nip']; ?></td>
                        </tr>
                        <tr>
                            <th class="pl-4">Nama Pegawai</th>
                            <td><?= $result['nama_pegawai']; ?></td>
                        </tr>
                        <tr>
                            <th class="pl-4">Tempat, Tanggal Lahir</th>
                            <td><?= $result['tempat_lahir'] . ', ' . $result['tanggal_lahir']; ?></td>
                        </tr>
                        <tr>
                            <th class="pl-4">Jenis Kelamin</th>
                            <td><?= $result['jenis_kelamin']; ?></td>
                        </tr>
                        <tr>
                            <th class="pl-4">Pendidikan</th>
                            <td><?= $result['pendidikan']; ?></td>
                        </tr>
                        <tr>
                            <th class="pl-4">Telepon</th>
                            <td><?= $result['telp']; ?></td>
                        </tr>
                        <tr>
                            <th class="pl-4">Alamat</th>
                            <td><?= $result['alamat']; ?></td>
                        </tr>
                        <tr>
                            <th class="pl-4">Created Date</th>
                            <td><?= $result['created_at']; ?></td>
                        </tr>
                    </table>
                </div>
                <div class="card-footer bg-white border-top-0">
                    <a href="<?= base_url('pegawai') ?>" class="btn btn-secondary">
                        <i class="fa fa-arrow-circle-left"></i>&nbsp;Back to List
                    </a>
                    <a href="<?= base_url('pegawai/edit/' . $result['id_pegawai']); ?>" class="btn btn-info float-right text-white">
                        <i class="fa fa-edit"></i>&nbsp;Edit Record
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
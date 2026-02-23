<?= $this->extend('base') ?>
<?= $this->section('content') ?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <i class="fa fa-edit"></i>&nbsp;<?= $title ?>
                </div>
                <div class="card-body">
                    <?= validation_list_errors() ?>
                    <?= form_open('pegawai/update/' . $result['id_pegawai']); ?>
                    <?= csrf_field(); ?>
                    <input type="hidden" name="id_pegawai" value="<?= $result['id_pegawai']; ?>">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nip">NIP</label>
                                <input type="text" name="nip" id="nip" value="<?= old('nip', $result['nip']); ?>" class="form-control <?= ($validation->hasError('nip')) ? 'is-invalid' : ''; ?>" placeholder="Enter NIP">
                                <div class="invalid-feedback">
                                    <?= $validation->getError('nip'); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nama_pegawai">Nama Pegawai</label>
                                <input type="text" name="nama_pegawai" id="nama_pegawai" value="<?= old('nama_pegawai', $result['nama_pegawai']); ?>" class="form-control <?= ($validation->hasError('nama_pegawai')) ? 'is-invalid' : ''; ?>" placeholder="Enter Full Name">
                                <div class="invalid-feedback">
                                    <?= $validation->getError('nama_pegawai'); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tempat_lahir">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" id="tempat_lahir" value="<?= old('tempat_lahir', $result['tempat_lahir']); ?>" class="form-control <?= ($validation->hasError('tempat_lahir')) ? 'is-invalid' : ''; ?>" placeholder="Enter Birth Place">
                                <div class="invalid-feedback">
                                    <?= $validation->getError('tempat_lahir'); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tanggal_lahir">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="<?= old('tanggal_lahir', $result['tanggal_lahir']); ?>" class="form-control <?= ($validation->hasError('tanggal_lahir')) ? 'is-invalid' : ''; ?>">
                                <div class="invalid-feedback">
                                    <?= $validation->getError('tanggal_lahir'); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Jenis Kelamin</label><br>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="jk_l" name="jenis_kelamin" value="Laki-laki" class="custom-control-input" <?= old('jenis_kelamin', $result['jenis_kelamin']) == 'Laki-laki' ? 'checked' : ''; ?>>
                                    <label class="custom-control-label" for="jk_l">Laki-laki</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="jk_p" name="jenis_kelamin" value="Perempuan" class="custom-control-input" <?= old('jenis_kelamin', $result['jenis_kelamin']) == 'Perempuan' ? 'checked' : ''; ?>>
                                    <label class="custom-control-label" for="jk_p">Perempuan</label>
                                </div>
                                <?php if ($validation->hasError('jenis_kelamin')): ?>
                                    <small class="text-danger"><?= $validation->getError('jenis_kelamin'); ?></small>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="pendidikan">Pendidikan</label>
                                <select name="pendidikan" id="pendidikan" class="form-control <?= ($validation->hasError('pendidikan')) ? 'is-invalid' : ''; ?>">
                                    <option value="">-- Pilih Pendidikan --</option>
                                    <option value="SMA" <?= old('pendidikan', $result['pendidikan']) == 'SMA' ? 'selected' : ''; ?>>SMA</option>
                                    <option value="D3" <?= old('pendidikan', $result['pendidikan']) == 'D3' ? 'selected' : ''; ?>>D3</option>
                                    <option value="S1" <?= old('pendidikan', $result['pendidikan']) == 'S1' ? 'selected' : ''; ?>>S1</option>
                                    <option value="S2" <?= old('pendidikan', $result['pendidikan']) == 'S2' ? 'selected' : ''; ?>>S2</option>
                                </select>
                                <div class="invalid-feedback">
                                    <?= $validation->getError('pendidikan'); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="telp">Telepon</label>
                        <input type="text" name="telp" id="telp" value="<?= old('telp', $result['telp']); ?>" class="form-control <?= ($validation->hasError('telp')) ? 'is-invalid' : ''; ?>" placeholder="Enter Phone Number">
                        <div class="invalid-feedback">
                            <?= $validation->getError('telp'); ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="alamat">Alamat</label>
                        <textarea name="alamat" id="alamat" rows="3" class="form-control <?= ($validation->hasError('alamat')) ? 'is-invalid' : ''; ?>" placeholder="Enter Address"><?= old('alamat', $result['alamat']); ?></textarea>
                        <div class="invalid-feedback">
                            <?= $validation->getError('alamat'); ?>
                        </div>
                    </div>

                    <div class="form-group mt-4">
                        <a href="<?= base_url('pegawai') ?>" class="btn btn-secondary">
                            <i class="fa fa-arrow-circle-left"></i>&nbsp;Back
                        </a>
                        <button type="submit" class="btn btn-success float-right">
                            <i class="fa fa-save"></i>&nbsp;Update Record
                        </button>
                    </div>
                    <?= form_close(); ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
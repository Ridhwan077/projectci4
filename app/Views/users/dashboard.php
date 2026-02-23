<?= $this->extend('base') ?>
<?= $this->section('content') ?>

<?php
$session = session();
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <?= $title ?>
                </div>
                <div class="card-body">
                    Welcome <?= $session->get('user_name'); ?> | 
                    <a href="<?= base_url('logout') ?>">Logout</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

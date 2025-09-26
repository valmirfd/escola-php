<?= $this->extend('Layouts/main'); ?>

<?= $this->section('title') ?>
<?= $title; ?>
<?= $this->endSection(); ?>

<?= $this->section('css') ?>

<?= $this->endSection(); ?>

<?= $this->section('content') ?>

<div class="row ">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <a href="<?= route_to('parents.show', Encrypt($parent->id)); ?>" class="btn"><i class="fa-solid fa-arrow-left" style="font-size: 14px;"></i></a>
            </div>
            <div class="card-body pb-2">

                <?= form_open_multipart(
                    action: route_to('parents.update', Encrypt($parent->id)),
                    attributes: ['class' => 'form-floating'],
                    hidden: ['_method' => 'PUT']
                ) ?>

                <?= $this->include('Parents/_form'); ?>

                <?= form_close(); ?>

            </div>

        </div>
    </div>

</div>



<?= $this->endSection(); ?>

<?= $this->section('js') ?>

<?= $this->endSection(); ?>
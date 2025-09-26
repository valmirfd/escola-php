<?= $this->extend('Layouts/main'); ?>

<?= $this->section('title') ?>
<?= $title; ?>
<?= $this->endSection(); ?>

<?= $this->section('css') ?>

<?= $this->endSection(); ?>

<?= $this->section('content') ?>

<div class="col-8">
    <div class="card h-100">
        <div class="card-header pb-0 p-3">
            <div class="row mb-0">
                <div class="col-md-12 text-end">
                    <a href="<?= route_to('parents.list', Encrypt($parent->id)); ?>" class="btn btn-sm me-2">
                        <i class="fa-solid fa-arrow-left text-secondary text-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Voltar"></i>
                    </a>

                    <a href="<?= route_to('parents.edit', Encrypt($parent->id)); ?>" class="btn btn-sm me-2">
                        <i class="fa-solid fa-user-pen text-info text-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Editar"></i>
                    </a>

                    <?= form_open(
                        action: route_to('parents.destroy', Encrypt($parent->id)),
                        attributes: ['class' => 'form-floating d-inline', 'onsubmit' => 'return confirm("Deseja mesmo excluir o registro?")'],
                        hidden: ['_method' => 'DELETE']
                    ) ?>

                    <button class="btn btn-sm" type="submit"><i class="fa-solid fa-trash text-danger text-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Excluir"></i></button>

                    <?= form_close(); ?>
                </div>
            </div>
            <hr class="horizontal gray-light my-0">
            <div class="row text-center col-md-4">
                <img src="<?= base_url('assets/images/parents/small/' . $parent->image) ?>" class="product-image img-fluid" id="parent_image">
            </div>
            <div class="card-body mt-0">
                <ul class="list-group">
                    <li class="list-group-item border-0 ps-0 pt-0 text-sm"><strong class="text-dark">Nome:</strong> &nbsp; <?= $parent->name; ?></li>
                    <li class="list-group-item border-0 ps-0 pt-0 text-sm"><strong class="text-dark">Telefone:</strong> &nbsp; <?= $parent->phone; ?></li>
                    <li class="list-group-item border-0 ps-0 pt-0 text-sm"><strong class="text-dark">CPF:</strong> &nbsp; <?= $parent->cpf; ?></li>
                    <li class="list-group-item border-0 ps-0 pt-0 text-sm"><strong class="text-dark">Email:</strong> &nbsp; <?= $parent->email; ?></li>
                    <li class="list-group-item border-0 ps-0 pt-0 text-sm"><strong class="text-dark">Criado:</strong> &nbsp; <?= $parent->created_at; ?></li>
                    <li class="list-group-item border-0 ps-0 pt-0 text-sm"><strong class="text-dark">Atualizado:</strong> &nbsp; <?= $parent->updated_at; ?></li>
                    <li class="list-group-item border-0 ps-0 pt-2 text-sm"><strong class="text-dark">Endereço:</strong> &nbsp; <?= $parent->address->getFullAddress(); ?></li>
                </ul>
            </div>
        </div>
    </div>

</div>


<?= $this->endSection(); ?>

<?= $this->section('js') ?>

<?= $this->endSection(); ?>
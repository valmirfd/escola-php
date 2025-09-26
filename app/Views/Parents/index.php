<?= $this->extend('Layouts/main'); ?>

<?= $this->section('title') ?>
<?= $title; ?>
<?= $this->endSection(); ?>

<?= $this->section('css') ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-table@1.24.2/dist/bootstrap-table.min.css">

<?= $this->endSection(); ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <a href="<?= route_to('parents.new'); ?>" class="btn btn-sm bg-gradient-dark mb-0">
                    <i class="fa-solid fa-square-plus me-2" style="font-size: 14px;"></i>Cadastrar responsável
                </a>
            </div>

            <div class="card-body pb-2">
                <div class="table-responsive">

                    <table class="table table-bordered align-items-center justify-content-center mb-0" id="table">
                        <thead>
                            <tr>
                                <th class="text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Image</th>
                                <th class="text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Nome</th>
                                <th class="text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Email</th>
                                <th class="text-secondary text-xxs font-weight-bolder opacity-7 ps-2">CPF</th>
                                <th class="text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Celular</th>
                                <th class="text-secondary text-xxs font-weight-bolder opacity-7">Ações</th>

                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($parents as $parent): ?>

                                <?php
                                $image = base_url('assets/img/parents/' . $parent->image);
                                $tmp = ROOTPATH . 'public/assets/img/parents/' . $parent->image;
                                if (!file_exists($tmp)) {
                                    $image = base_url('assets/img/user-no-image.png');
                                }
                                ?>

                                <tr>

                                    <td class="align-middle pb-0">
                                        <div>
                                            <img
                                                src="<?= $image ?>"
                                                class="avatar avatar-lg rounded-circle"
                                                alt="<?= $parent->image; ?>">
                                        </div>
                                    </td>

                                    <td class="align-middle pb-0">
                                        <p class="text-sm font-weight-bold mb-0"><?= $parent->name; ?></p>
                                    </td>

                                    <td class="align-middle pb-0">
                                        <p class="text-sm font-weight-bold mb-0"><?= $parent->email; ?></p>
                                    </td>

                                    <td class="align-middle pb-0">
                                        <p class="text-sm font-weight-bold mb-0"><?= $parent->cpf; ?></p>
                                    </td>

                                    <td class="align-middle pb-0">
                                        <p class="text-sm font-weight-bold mb-0"><?= $parent->phone; ?></p>
                                    </td>

                                    <td class="align-middle pb-0">
                                        <a
                                            href="<?= route_to('parents.show', Encrypt($parent->id)); ?>"
                                            class="btn btn-sm bg-gradient-info ">Detalhes
                                        </a>

                                    </td>

                                </tr>

                            <?php endforeach; ?>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>

<?= $this->section('js') ?>

<script src="https://cdn.jsdelivr.net/npm/jquery/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-table@1.24.2/dist/bootstrap-table.min.js"></script>

<script>
    $('#table').bootstrapTable({
        search: true,
        pagination: true,
        pageSize: 10,
        paginationHAlign: 'left',
        paginationParts: ['pageList'],
        columns: [{
                field: 'image',
                title: 'Image',
                sortable: false,
            },
            {
                field: 'name',
                title: 'Nome',
                sortable: true,
            },
            {
                field: 'email',
                title: 'Email',
                sortable: true,
            },
            {
                field: 'cpf',
                title: 'CPF',
                sortable: true,
            },
            {
                field: 'phone',
                title: 'Celular',
                sortable: false,
            },
            {
                field: 'action',
                title: 'Ações',
                sortable: false,
            },
        ],


    })
</script>

<?= $this->endSection(); ?>
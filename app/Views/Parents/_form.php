<style>
    .product-image {
        width: 200px;
        height: 200px;
    }
</style>

<div class="row">
    <div class="col-md-6 mb-3">

        <?php if ($parent->image === null): ?>
            <!-- image -->
            <div class="text-center">
                <img src="<?= base_url('assets/images/no_image.png') ?>" class="product-image img-fluid" id="parent_image">
            </div>
        <?php else: ?>
            <div class="text-center">
                <img src="<?= base_url('assets/images/parents/small/' . $parent->image) ?>" class="product-image img-fluid" id="parent_image">
            </div>
        <?php endif; ?>



        <!-- file upload -->
        <div class="mt-3 text-start">
            <label for="image" class="form-label">Foto do responsável</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/png,image/jpeg,image/jpg,image/webp">
            <?= display_error('image', $errors) ?>
        </div>

    </div>
</div>

<div class="row">
    <h6>Dados pessoais</h6>

    <div class="col-md-6">
        <div class="form-floating mb-3">
            <input type="text" class="form-control" id="name" name="name" value="<?= old('name', $parent->name); ?>" placeholder="Nome completo">
            <label for="name">Nome completo</label>
            <?= display_error('name', $errors) ?>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-floating mb-3">
            <input type="email" class="form-control" id="email" name="email" value="<?= old('email', $parent->email); ?>" placeholder="name@example.com">
            <label for="email">Email</label>
            <?= display_error('email', $errors) ?>
        </div>
    </div>


    <div class="col-md-6">
        <div class="form-floating mb-3">
            <input type="text" class="form-control cpf" id="cpf" name="cpf" value="<?= old('cpf', $parent->cpf); ?>" placeholder="Digite o CPF">
            <label for="cpf">Digite o CPF</label>
            <?= display_error('cpf', $errors) ?>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-floating">
            <input type="tel" class="form-control phone" id="phone" name="phone" value="<?= old('phone', $parent->phone); ?>" placeholder="Digite o telefone">
            <label for="floatingPassword">Telefone</label>
            <?= display_error('phone', $errors) ?>
        </div>
    </div>


</div>

<hr>

<div class="row">
    <h6>Dados de endereço</h6>
    <div class="col-md-2">
        <div class="form-floating mb-3">
            <input type="text" class="form-control cep" id="postalcode" name="postalcode" value="<?= old('postalcode', $parent->address->postalcode); ?>" placeholder="CEP válido">
            <label for="postalcode">CEP válido</label>
            <?= display_error('postalcode', $errors) ?>
        </div>
    </div>
    <div class="col-md-8">
        <div class="form-floating mb-3">
            <input type="text" class="form-control" id="street" name="street" value="<?= old('street', $parent->address->street); ?>" placeholder="Rua">
            <label for="street">Rua</label>
            <?= display_error('street', $errors) ?>
        </div>
    </div>
    <div class="col-md-2">
        <div class="form-floating mb-3">
            <input type="text" class="form-control" id="number" name="number" value="<?= old('number', $parent->address->number); ?>" placeholder="Nº">
            <label for="number">Nº</label>
        </div>
    </div>

    <div class="col-md-5">
        <div class="form-floating mb-3">
            <input type="text" class="form-control" id="city" name="city" value="<?= old('city', $parent->address->city); ?>" placeholder="Cidade">
            <label for="city">Cidade</label>
            <?= display_error('city', $errors) ?>
        </div>
    </div>
    <div class="col-md-5">
        <div class="form-floating mb-3">
            <input type="text" class="form-control" id="district" name="district" value="<?= old('district', $parent->address->district); ?>" placeholder="Bairro">
            <label for="district">Bairro</label>
            <?= display_error('district', $errors) ?>
        </div>
    </div>
    <div class="col-md-2">
        <div class="form-floating mb-3">
            <input type="text" class="form-control uf" id="state" name="state" value="<?= old('state', $parent->address->state); ?>" placeholder="Estado">
            <label for="state">Estado</label>
            <?= display_error('state', $errors) ?>
        </div>
    </div>

</div>

<div class="row mt-3">
    <div class="col-md-12">
        <button type="submit" class="btn bg-gradient-primary"><i class="fa-solid fa-floppy-disk me-2"></i>Salvar</button>
    </div>
</div>

<?= $this->section('js') ?>

<script src="https://code.jquery.com/jquery-3.7.1.slim.min.js" integrity="sha256-kmHvs0B+OpCW5GVHUNjv9rOmY0IvSIRcf7zGUDTDQM8=" crossorigin="anonymous"></script>
<script src="<?= base_url('assets/mask/jquery.mask.min.js'); ?>"></script>
<script src="<?= base_url('assets/mask/app.js'); ?>"></script>

<script>
    document.getElementById('postalcode').addEventListener('change', function() {
        const postalcode = this.value;

        if (postalcode.length === 9) {
            fetch(`https://viacep.com.br/ws/${postalcode}/json/`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('street').value = data.logradouro ?? '';
                    document.getElementById('district').value = data.bairro ?? '';
                    document.getElementById('city').value = data.localidade ?? '';
                    document.getElementById('state').value = data.uf ?? '';
                })
                .catch(error => {
                    console.log(`Erro ao consultar o CEP: ${error}`);
                });
        }
    })
</script>

<script>
    document.querySelector("#image").addEventListener('change', function() {
        const parent_image = document.querySelector("#parent_image");
        const file = this.files[0];
        let reader = new FileReader();

        reader.onloadend = function() {
            parent_image.src = reader.result;
        }

        if (file) {
            reader.readAsDataURL(file);
        } else {
            parent_image.removeAttribute('src');
        }
    });
</script>

<?= $this->endSection(); ?>
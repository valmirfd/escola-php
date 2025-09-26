<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Entities\Address;
use App\Entities\ParentStudent;
use App\Models\ParentModel;
use App\Validation\AddressValidation;
use App\Validation\ParentValidation;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class ParentsController extends BaseController
{
    private ParentModel $parentModel;

    public function __construct()
    {
        $this->parentModel = model(ParentModel::class);
    }

    public function index(): string
    {
        $data = [
            'title' => 'Gerenciar os responsáveis',
            'parents' => $this->parentModel->orderBy('id', 'DESC')->findAll(),

        ];

        return view('Parents/index', $data);
    }

    public function new(): string
    {

        $data = [
            'title' => 'Cadastrar novo responsável',
            'parent' => new ParentStudent([
                'address' => new Address()
            ])
        ];

        // form validation
        $data['errors'] = session()->getFlashdata('errors');

        return view('Parents/new', $data);
    }

    public function create(): RedirectResponse
    {
        $rules = (new ParentValidation)->getRules();

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        //$parent = new ParentStudent($this->validator->getValidated());




        $rules = (new AddressValidation)->getRules();

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        //instanciamos o endereço com os dados validados
        $address = new Address($this->validator->getValidated());

        // upload image
        $image = $this->request->getFile('image');

        $nameImage = $this->uploadImage('parents', $image);

        // prepare data to insert
        $data = [
            'name' => $this->request->getPost('name'),
            'cpf' => $this->request->getPost('cpf'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'image' => $nameImage
        ];

        $parent = new ParentStudent($data);


        $success = $this->parentModel->store(parent: $parent, address: $address);

        if (!$success) {
            return redirect()->back()->with('danger', 'Ocorreu um erro na criação do responsável!');
        }



        return redirect()->route('parents.list')->with('success', 'Success');
    }

    public function show(string $parentID): string
    {

        $parentID = Decrypt($parentID);

        $parent = $this->parentModel->getByID($parentID, withAddress: true);

        $data = [
            'title' => "Detalhes do responsável : {$parent->name}",
            'parent' => $parent,

        ];


        return view('Parents/show', $data);
    }

    public function edit(string $parentID): string
    {

        $parentID = Decrypt($parentID);

        $parent = $this->parentModel->getByID($parentID, withAddress: true);

        $data = [
            'title' => "Editar o responsável : {$parent->name}",
            'parent' => $parent,

        ];

        // form validation
        $data['errors'] = session()->getFlashdata('errors');


        return view('Parents/edit', $data);
    }

    public function update(string $parentID): RedirectResponse
    {

        $parentID = Decrypt($parentID);

        $parent = $this->parentModel->getByID($parentID, withAddress: true);

        $imageAntiga = $parent->image;

        $rules = (new ParentValidation)->getRules($parent->id);

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // upload image
        $image = $this->request->getFile('image');

        // prepare data to edit
        $parent->name = $this->request->getPost('name');
        $parent->cpf = $this->request->getPost('cpf');
        $parent->email = $this->request->getPost('email');
        $parent->phone = $this->request->getPost('phone');

        if ($image->getName() != '') {

            $nameImage = $this->uploadImage('parents', $image);
            $parent->image = $nameImage;

            if ($imageAntiga != null) {
                $this->destroyImageAntiga('parents', $imageAntiga);
            }
        }

        $rules = (new AddressValidation)->getRules();

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        //Recuparamos o endereço associado
        $address = $parent->address;

        $address->fill($this->validator->getValidated());



        $success = $this->parentModel->store(parent: $parent, address: $address);

        if (!$success) {
            return redirect()->back()->with('danger', 'Ocorreu um erro na atualização do responsável!');
        }

        return redirect()->route('parents.show', [Encrypt($parent->id)])->with('success', 'Tudo certo!');
    }

    public function destroy(string $parentID): RedirectResponse
    {
        $parentID = Decrypt($parentID);

        $parent = $this->parentModel->getByID($parentID);

        $success = $this->parentModel->destroy($parent);

        if (!$success) {
            return redirect()->back()->with('danger', 'Ocorreu um erro na exclusão do responsável!');
        }

        return redirect()->route('parents.list')->with('success', 'Tudo certo!');
    }


    private function uploadImage(string $pathToStore, object $image): string
    {

        $image->move(ROOTPATH . "public/assets/images/$pathToStore", $image->getRandomName());

        $imagePath = "{$pathToStore}/{$image->getName()}";

        $imagePath = ROOTPATH . "public/assets/images/{$imagePath}";

        $imageSmallPath =  ROOTPATH . "public/assets/images/$pathToStore/small/";


        // Existe o diretório contido na variável $imageSmallPath?
        if (!is_dir($imageSmallPath)) {
            // Não existe. Então podemos criá-lo
            mkdir($imageSmallPath);
        }

        // Manulamos a imagem para criamos uma cópia um pouco menor que a original
        service('image')
            ->withFile($imagePath) // arquivo original
            ->resize(200, 200, true, 'center')
            ->save($imageSmallPath . $image->getName());

        $this->destroyImage($pathToStore, $image->getName());

        return $image->getName();
    }

    public static function destroyImage(string $pathToImage, string $imageToDestroy)
    {
        $regularImageToDestroy  = ROOTPATH . "public/assets/images/{$pathToImage}/{$imageToDestroy}";

        // $smallImageToDestroy    = ROOTPATH . "public/assets/images/{$pathToImage}/small/{$imageToDestroy}";

        if (is_file($regularImageToDestroy)) {

            unlink($regularImageToDestroy);
        }

        /*if (is_file($smallImageToDestroy)) {

            unlink($smallImageToDestroy);
        }*/
    }

    public static function destroyImageAntiga(string $pathToImage, string $imageToDestroy)
    {

        $smallImageToDestroy    = ROOTPATH . "public/assets/images/{$pathToImage}/small/{$imageToDestroy}";


        if (is_file($smallImageToDestroy)) {

            unlink($smallImageToDestroy);
        }
    }
}

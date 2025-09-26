<?php

namespace App\Validation;

use App\Traits\CPFValidationTrait;

class ParentValidation
{
    use CPFValidationTrait;

    public function getRules(?int $id = null): array
    {
        return [
            'id' => [
                'rules' => 'permit_empty|is_natural_no_zero'
            ],
            'name' => [
                'rules' => "required|max_length[128]",
                'errors' => [
                    'required' => 'O campo nome é obrigatório. Informe o nome completo.',
                    'max_length' => 'O nome deve ter no máximo 128 caractéres',
                ],
            ],
            'cpf' => [
                'rules' => "required|exact_length[14]|validaCPF|is_unique[parents.cpf,id,{$id}]",
                'errors' => [
                    'required' => 'O campo CPF é obrigatório. Informe um CPF válido.',
                    'exact_length' => 'O CPF deve ter exatamente 14 caractéres. ex.: 000.000.000-00',
                    'is_unique' => 'Este CPF já está cadastrado.',
                ],
            ],
            'email' => [
                'rules' => "required|max_length[128]|valid_email|is_unique[parents.email,id,{$id}]",
                'errors' => [
                    'required' => 'O campo Email é obrigatório. Informe um email válido.',
                    'max_length' => 'O email deve ter no máximo 128 caractéres',
                    'is_unique' => 'Este email já está cadastrado.',
                ],
            ],
            'phone' => [
                'rules' => "required|exact_length[15]|is_unique[parents.phone,id,{$id}]",
                'errors' => [
                    'required' => 'O campo Telefone é obrigatório.',
                    'exact_length' => 'O telefone deve ter exatamente 15 caractéres. Ex.: (00) 98888-8888',
                    'is_unique' => 'Este telefone já está cadastrado.',
                ],
            ],
            'image' => [
                'rules' => "permit_empty",
            ],

        ];
    }
}

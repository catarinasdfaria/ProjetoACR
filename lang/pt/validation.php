<?php

// Mensagens de validação em português + nomes dos campos (:attribute)
return [
    'confirmed' => 'A confirmação de :attribute não coincide.',
    'email' => 'O campo :attribute tem de ser um email válido.',
    'exists' => 'O valor escolhido em :attribute é inválido.',
    'image' => 'O campo :attribute tem de ser uma imagem.',
    'integer' => 'O campo :attribute tem de ser um número inteiro.',
    'max' => [
        'file' => 'O campo :attribute não pode ter mais de :max kilobytes.',
        'numeric' => 'O campo :attribute não pode ser superior a :max.',
        'string' => 'O campo :attribute não pode ter mais de :max caracteres.',
    ],
    'mimes' => 'O campo :attribute tem de ser um ficheiro do tipo: :values.',
    'min' => [
        'file' => 'O campo :attribute tem de ter pelo menos :min kilobytes.',
        'numeric' => 'O campo :attribute tem de ser pelo menos :min.',
        'string' => 'O campo :attribute tem de ter pelo menos :min caracteres.',
    ],
    'numeric' => 'O campo :attribute tem de ser um número.',
    'required' => 'O campo :attribute é obrigatório.',
    'string' => 'O campo :attribute tem de ser texto.',
    'unique' => 'Já existe um registo com este :attribute.',
    'uploaded' => 'Não foi possível carregar :attribute.',
    'attributes' => [
        'name' => 'nome',
        'email' => 'email',
        'password' => 'palavra-passe',
        'message' => 'mensagem',
        'category_id' => 'categoria',
        'description' => 'descrição',
        'price' => 'preço',
        'pieces' => 'número de peças',
        'dimensions' => 'dimensões',
        'image' => 'imagem',
    ],
];

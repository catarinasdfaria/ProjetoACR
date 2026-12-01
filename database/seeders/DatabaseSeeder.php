<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Dados de exemplo: 2 utilizadores de teste, 6 categorias e 12 produtos.
 * Usa updateOrCreate, por isso pode ser corrido mais do que uma vez sem duplicar.
 * As imagens estão em public/images/categories e public/images/products.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---- Utilizadores de teste (is_admin não é "fillable", por isso usa-se unguarded) ----
        User::unguarded(function () {
            User::updateOrCreate(['email' => 'admin@rolife.pt'], [
                'name' => 'Administrador',
                'password' => Hash::make('Admin@2026'),
                'is_admin' => true,
            ]);

            User::updateOrCreate(['email' => 'cliente@rolife.pt'], [
                'name' => 'Cliente Teste',
                'password' => Hash::make('Cliente@2026'),
                'is_admin' => false,
            ]);
        });

        // ---- Categorias: nome => [descrição, ficheiro da imagem] ----
        $categories = [
            'Casas em Miniatura' => ['Casas em miniatura para montar, com mobiliário e luz LED.', 'casas-miniatura.jpg'],
            'Livros-Nook' => ['Cenários em miniatura para colocar entre os livros da estante.', 'livros-nook.jpg'],
            'Caixas de Música' => ['Caixas de música para montar, com melodia e cena decorativa.', 'caixas-de-musica.jpg'],
            'Puzzles 3D' => ['Puzzles em madeira que se montam peça a peça, sem cola.', 'puzzles-3d.jpg'],
            'Frames' => ['Cenas em miniatura montadas dentro de uma moldura.', 'frames.jpg'],
            'Acessórios e Ferramentas' => ['Vitrines e acessórios para proteger e expor as miniaturas.', 'acessorios-ferramentas.jpg'],
        ];

        foreach ($categories as $name => [$description, $image]) {
            Category::updateOrCreate(['name' => $name], [
                'description' => $description,
                'image_url' => "images/categories/{$image}",
            ]);
        }

        // ---- Produtos: categoria, nome, descrição, preço, peças, dimensões, imagem ----
        // Preços, peças e dimensões são valores de exemplo (editáveis na loja como admin).
        $products = [
            ['Casas em Miniatura', 'Casa em Miniatura Tronco Encantado',
                'Casa em miniatura dentro de um tronco de árvore, com dois andares, escada, cozinha, quarto e um pequeno baloiço. Inclui luz LED.',
                42.90, 480, '20 x 18 x 24 cm', 'casa-tronco-encantado.jpg'],
            ['Casas em Miniatura', 'Casa em Miniatura Loja de Flores',
                'Casa em miniatura de uma loja de flores, com estufa de vidro, telhado de telhas, vasos e caixotes de madeira. Inclui luz LED.',
                44.90, 520, '22 x 20 x 20 cm', 'casa-loja-de-flores.jpg'],

            ['Livros-Nook', 'Book Nook Casa do Jardim',
                'Estufa branca com glicínias para encaixar entre dois livros. Tem luz própria e um canto de jardinagem no interior.',
                31.90, 270, '12 x 11 x 22 cm', 'book-nook-casa-do-jardim.jpg'],
            ['Livros-Nook', 'Book Nook Sakura Densya',
                'Passagem de nível japonesa com elétrico verde, cerejeiras em flor e uma pequena estante de livros. Inclui luz LED.',
                33.90, 300, '12 x 11 x 22 cm', 'book-nook-sakura-densya.jpg'],

            ['Caixas de Música', 'Caixa de Música Carrossel',
                'Carrossel em miniatura com cobertura às riscas e cavalinhos de madeira. Funciona como caixa de música e tem iluminação.',
                39.90, 340, '20 x 20 x 24 cm', 'caixa-musica-carrossel.jpg'],
            ['Caixas de Música', 'Caixa de Música TV Retro',
                'Caixa de música em forma de televisão antiga, com antenas e um ecrã que mostra um elétrico entre cerejeiras em flor.',
                36.90, 280, '19 x 13 x 22 cm', 'caixa-musica-tv-retro.jpg'],

            ['Puzzles 3D', 'Puzzle 3D Chá na Floresta',
                'Puzzle 3D em madeira de um tronco com mesa de chá, cogumelos, rosas e borboletas. As peças encaixam sem cola.',
                34.90, 320, '20 x 16 x 21 cm', 'puzzle-3d-cha-na-floresta.jpg'],
            ['Puzzles 3D', 'Puzzle 3D Pavilhão Sakura',
                'Puzzle 3D em madeira de um pavilhão japonês rodeado de cerejeiras, com base em forma de lago. Montagem sem cola.',
                38.90, 400, '22 x 20 x 20 cm', 'puzzle-3d-pavilhao-sakura.jpg'],

            ['Frames', 'Frame Loja de Brinquedos',
                'Cena de Natal com uma loja de brinquedos, candeeiro de rua, árvore e presentes, dentro de uma moldura branca.',
                29.90, 250, '24 x 3 x 30 cm', 'frame-loja-de-brinquedos.jpg'],
            ['Frames', 'Frame Livraria Old Times',
                'Cena de uma livraria antiga com fachada de tijolo, varanda e porta amarela, dentro de uma moldura preta.',
                29.90, 240, '24 x 3 x 30 cm', 'frame-livraria-old-times.jpg'],

            ['Acessórios e Ferramentas', 'Vitrine em Acrílico',
                'Vitrine transparente com base branca para proteger as miniaturas do pó e mostrá-las de todos os lados.',
                24.90, null, '28 x 20 x 24 cm', 'vitrine-acrilico-miniaturas.jpg'],
            ['Acessórios e Ferramentas', 'Telhado de Vidro Cor-de-Rosa',
                'Cobertura com estrutura cor-de-rosa e painéis transparentes para colocar sobre as miniaturas.',
                12.90, null, '20 x 16 x 5 cm', 'telhado-vidro-rosa.jpg'],
        ];

        foreach ($products as [$categoryName, $name, $description, $price, $pieces, $dimensions, $image]) {
            Product::updateOrCreate(['name' => $name], [
                'category_id' => Category::where('name', $categoryName)->firstOrFail()->id,
                'description' => $description,
                'price' => $price,
                'pieces' => $pieces,
                'dimensions' => $dimensions,
                'image_url' => "images/products/{$image}",
            ]);
        }
    }
}

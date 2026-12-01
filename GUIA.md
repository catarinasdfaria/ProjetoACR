# Rolife Shop - guia do projeto

Laravel 13 + MySQL + Bootstrap 5 + Blade. Modelo MVC.
Contas de teste: **admin@rolife.pt / Admin@2026** (administrador) e **cliente@rolife.pt / Cliente@2026** (cliente).

## 1. Como aplicar esta versão ao teu projeto

1. Copia **o conteúdo** desta pasta para a raiz do teu projeto Laravel (aceita substituir os ficheiros existentes).
2. Na raiz do projeto corre o script que apaga o que já não se usa:
   - Windows: `powershell -ExecutionPolicy Bypass -File .\limpar-ficheiros.ps1`
   - Linux/Mac: `sh limpar-ficheiros.sh`
3. Garante o pacote do Cloudinary (uploads): `composer require cloudinary/cloudinary_php`
4. No `.env`: `APP_NAME="Rolife Shop"`, `APP_LOCALE=pt`, dados da base de dados MySQL e, para uploads em produção, `CLOUDINARY_URL=cloudinary://KEY:SECRET@CLOUD`.
5. Corre:
   ```
   php artisan optimize:clear
   php artisan storage:link
   php artisan migrate:fresh --seed
   php artisan serve
   ```
   (`migrate:fresh` é necessário porque as tabelas mudaram: já não há `slug`, `short_description`, `difficulty` nem `stock`.)

Não precisas de `npm run build`: o layout usa o Bootstrap por CDN, não usa o Vite.
Não removas o pacote `laravel/breeze` do `composer.json` (o enunciado pede autenticação com Breeze).

## 2. O que foi simplificado

| Antes | Agora |
|---|---|
| 9 controllers do Breeze em `Auth/` + ProfileController | `AuthController` (login, registo, logout) |
| Controllers `Admin/*` separados dos públicos | `ProductController` e `CategoryController` fazem tudo (público + admin) |
| HomeController + ContactController | `PageController` |
| FormRequests + serviço `ImageUploader` + middleware de admin | Validação dentro do controller; upload no trait `HasImage`; `middleware('can:admin')` |
| Painel de administração com listas próprias | Os admins usam as listas públicas, que mostram botões Editar/Eliminar só para eles |
| Layouts `public`, `admin`, `guest`, `navigation`, ~15 componentes Breeze | 1 layout: `layouts/app.blade.php` |
| `create.blade` + `edit.blade` + `_form.blade` (x2) | 1 `form.blade.php` por modelo (serve para criar e editar) |
| Perfil, recuperar palavra-passe, verificar email, "manter sessão" | Removidos (o enunciado não pede) |
| 3 seeders | 1 `DatabaseSeeder` |
| `routes/auth.php` + `routes/web.php` | só `routes/web.php` |

O destaque grande da página inicial e os blocos de destaque em todas as páginas foram removidos.
**Mantive** o destaque aleatório porque o enunciado o exige: um produto aleatório numa caixa pequena no fim das páginas
de lista e detalhe (produtos e categorias) e 4 produtos aleatórios na página inicial.

## 3. Mapa de ficheiros

| Para quê | Ficheiro |
|---|---|
| **Todas as rotas** (público / login / admin / compra) | `routes/web.php` |
| Permissão `admin` (Gate) e paginação Bootstrap | `app/Providers/AppServiceProvider.php` |
| Login, registo, logout | `app/Http/Controllers/AuthController.php` |
| Página inicial (destaques aleatórios) e contactos (envio de email) | `app/Http/Controllers/PageController.php` |
| CRUD de produtos, pesquisa, filtro, ordenação, compra | `app/Http/Controllers/ProductController.php` |
| CRUD de categorias, regra "não apagar categoria com produtos" | `app/Http/Controllers/CategoryController.php` |
| Modelos e relação 1:N (`hasMany` / `belongsTo`) | `app/Models/Category.php`, `app/Models/Product.php` |
| URL da imagem + upload (Cloudinary) | `app/Models/Concerns/HasImage.php`, `config/cloudinary.php` |
| Tabelas (relação 1:N na BD com `foreignId`) | `database/migrations/` |
| Utilizadores, 6 categorias e 12 produtos de exemplo | `database/seeders/DatabaseSeeder.php` |
| Layout comum (menu, login/logout, alertas, rodapé) | `resources/views/layouts/app.blade.php` |
| Página inicial / contactos | `resources/views/home.blade.php`, `contact.blade.php` |
| Login / registo | `resources/views/auth/login.blade.php`, `register.blade.php` |
| Lista, detalhe, formulário de produtos | `resources/views/products/index`, `show`, `form` |
| Lista, detalhe, formulário de categorias | `resources/views/categories/index`, `show`, `form` |
| Cartão de produto / caixa de destaque | `resources/views/partials/product-card`, `featured` |
| Cores e estilo | `public/css/rolife.css` |
| Imagens | `public/images/products`, `public/images/categories` |
| Mensagens em português | `lang/pt/validation.php`, `lang/pt/pagination.php`, `lang/pt.json` |
| Deploy (Render) | `Dockerfile`, `docker/start.sh`, `.dockerignore`, `certs/` |

## 4. Quem pode fazer o quê

| | Visitante | Cliente | Administrador |
|---|---|---|---|
| Ver produtos e categorias, pesquisar, ordenar | sim | sim | sim |
| Comprar (mostra mensagem de sucesso) | não (vai para o login) | sim | não |
| Criar / editar / eliminar produtos e categorias | não | não | sim |

Protegido em duas camadas: nas rotas (`middleware(['auth', 'can:admin'])`) e nas views (`@can('admin')`, `@guest`).

## 5. Checklist do enunciado

| Requisito | Onde está |
|---|---|
| Laravel, MVC, MySQL | todo o projeto |
| 2 modelos relacionados (1:N), na migration e nos Models | `categories`/`products`, `Category::products()`, `Product::category()` |
| Um modelo com vários campos descritivos / campo de imagem (url) | `Product`: descrição, preço, peças, dimensões, `image_url` |
| Listagem dos 2 modelos / detalhe de cada um | `products/index` + `show`, `categories/index` + `show` |
| CRUD dos 2 modelos por formulários | `products/form`, `categories/form` + controllers |
| Validação: campo obrigatório com mínimo, tamanho/tipo da imagem, mensagens personalizadas | `validated()` em cada controller |
| Relação 1:N apresentada | `categories/show` lista os produtos da categoria; `products/show` mostra a categoria |
| Autenticação (registo e login) | `AuthController`, `auth/*` |
| Guest / auth / admin | `routes/web.php`, `@can('admin')`, `@guest` |
| Pesquisa e ordenação com botões asc/desc | `products/index` + `ProductController@index` |
| Página de contacto | `contact.blade.php` |
| Layout comum; login substituído por nome + logout | `layouts/app.blade.php` |
| Destaque aleatório | `featured` nas listas/detalhes; `PageController@home` |
| Nomes adequados ao tema | `Product`, `Category`, `buy`, `featured`... |
| Mais-valias: paginação, email de contacto, ordenação, responsivo | sim (`paginate()`, `Mail::raw`, Bootstrap) |

## 6. Deploy (GitHub, Aiven, Cloudinary, Render)

1. **GitHub**: `git init`, `git add .`, `git commit`, `git push` (o `.env` não vai: está no `.gitignore`). Copia o CA do Aiven para `certs/aiven-ca.pem` antes do commit.
2. **Aiven**: cria um MySQL, copia Host, Port, User, Password e Database.
3. **Cloudinary**: copia o "API environment variable" (`cloudinary://KEY:SECRET@CLOUD`).
4. **Render**: New > Web Service > repositório > Runtime **Docker**. Variáveis de ambiente:

| Variável | Valor |
|---|---|
| APP_NAME | Rolife Shop |
| APP_ENV / APP_DEBUG | production / false |
| APP_KEY | resultado de `php artisan key:generate --show` |
| APP_URL | https://o-teu-servico.onrender.com |
| APP_LOCALE | pt |
| LOG_CHANNEL | stderr |
| DB_CONNECTION, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD | dados do Aiven (`mysql`) |
| MYSQL_ATTR_SSL_CA | /var/www/html/certs/aiven-ca.pem |
| SESSION_DRIVER / CACHE_STORE | database / database |
| CLOUDINARY_URL | valor do Cloudinary |
| RUN_SEED | true (só no primeiro deploy; depois apaga) |

No arranque o contentor corre `migrate` e, com `RUN_SEED=true`, o seeder.

## 7. Dados de exemplo

Os preços, peças e dimensões dos produtos são valores de exemplo: edita-os como administrador.

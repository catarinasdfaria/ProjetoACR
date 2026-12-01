#!/bin/sh
# Remove os ficheiros do Breeze e das etapas anteriores que já não são usados.
# Executar na RAIZ do projeto Laravel (onde está o ficheiro "artisan"):  sh limpar-ficheiros.sh

[ -f artisan ] || { echo "Execute este script na raiz do projeto Laravel."; exit 1; }

for p in \
  app/Http/Controllers/Auth \
  app/Http/Controllers/Admin \
  app/Http/Controllers/ProfileController.php \
  app/Http/Controllers/HomeController.php \
  app/Http/Controllers/ContactController.php \
  app/Http/Middleware/EnsureUserIsAdmin.php \
  app/Http/Requests \
  app/Services \
  app/View \
  routes/auth.php \
  resources/views/components \
  resources/views/profile \
  resources/views/admin \
  resources/views/dashboard.blade.php \
  resources/views/welcome.blade.php \
  resources/views/layouts/guest.blade.php \
  resources/views/layouts/navigation.blade.php \
  resources/views/layouts/public.blade.php \
  resources/views/layouts/admin.blade.php \
  resources/views/auth/confirm-password.blade.php \
  resources/views/auth/forgot-password.blade.php \
  resources/views/auth/reset-password.blade.php \
  resources/views/auth/verify-email.blade.php \
  resources/views/partials/flash.blade.php \
  database/seeders/UserSeeder.php \
  database/seeders/CategorySeeder.php \
  database/seeders/ProductSeeder.php \
  lang/pt/auth.php \
  lang/pt/passwords.php \
  tests/Feature/Auth \
  tests/Feature/ProfileTest.php \
  INSTALACAO.md \
  DEPLOY.md
do
  [ -e "$p" ] && rm -rf "$p" && echo "Removido: $p"
done
echo "Concluido."

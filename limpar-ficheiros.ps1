# Remove os ficheiros do Breeze e das etapas anteriores que já não são usados.
# Executar na RAIZ do projeto Laravel (onde está o ficheiro "artisan"):
#   powershell -ExecutionPolicy Bypass -File .\limpar-ficheiros.ps1

if (-not (Test-Path "artisan")) { Write-Host "Execute este script na raiz do projeto Laravel."; exit 1 }

$paths = @(
  "app/Http/Controllers/Auth",
  "app/Http/Controllers/Admin",
  "app/Http/Controllers/ProfileController.php",
  "app/Http/Controllers/HomeController.php",
  "app/Http/Controllers/ContactController.php",
  "app/Http/Middleware/EnsureUserIsAdmin.php",
  "app/Http/Requests",
  "app/Services",
  "app/View",
  "routes/auth.php",
  "resources/views/components",
  "resources/views/profile",
  "resources/views/admin",
  "resources/views/dashboard.blade.php",
  "resources/views/welcome.blade.php",
  "resources/views/layouts/guest.blade.php",
  "resources/views/layouts/navigation.blade.php",
  "resources/views/layouts/public.blade.php",
  "resources/views/layouts/admin.blade.php",
  "resources/views/auth/confirm-password.blade.php",
  "resources/views/auth/forgot-password.blade.php",
  "resources/views/auth/reset-password.blade.php",
  "resources/views/auth/verify-email.blade.php",
  "resources/views/partials/flash.blade.php",
  "database/seeders/UserSeeder.php",
  "database/seeders/CategorySeeder.php",
  "database/seeders/ProductSeeder.php",
  "lang/pt/auth.php",
  "lang/pt/passwords.php",
  "tests/Feature/Auth",
  "tests/Feature/ProfileTest.php",
  "INSTALACAO.md",
  "DEPLOY.md"
)

foreach ($p in $paths) {
  if (Test-Path $p) { Remove-Item $p -Recurse -Force; Write-Host "Removido: $p" }
}
Write-Host "Concluido."

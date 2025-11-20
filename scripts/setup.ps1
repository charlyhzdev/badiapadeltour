<#
PowerShell setup script for BadiaPadelTour
Usage (run from project root as Administrator or user with mysql in PATH):
    powershell -ExecutionPolicy Bypass -File .\scripts\setup.ps1
Options:
    -CreateDBOnly : only create the database and exit
#>
param(
    [switch]$CreateDBOnly
)

$projectRoot = Split-Path -Parent $PSScriptRoot
Write-Host "Project root: $projectRoot"

function Exec-Command($cmd) {
    Write-Host "-> $cmd"
    try {
        Invoke-Expression $cmd
    } catch {
        Write-Host "Command failed: $_" -ForegroundColor Red
    }
}

# 1) Create database (assumes mysql client in PATH and root without password)
Write-Host "Creating MySQL database 'badiapadeltour' (requires mysql client in PATH or XAMPP)..."

# Detect mysql executable: prefer system mysql, otherwise try common XAMPP paths
$mysqlExe = "mysql"
if (-not (Get-Command $mysqlExe -ErrorAction SilentlyContinue)) {
    $possibleMysqlPaths = @(
        'C:\\xampp\\mysql\\bin\\mysql.exe',
        'C:\\Program Files\\xampp\\mysql\\bin\\mysql.exe',
        'C:\\Aplicaciones DAW\\Xampp\\mysql\\bin\\mysql.exe'
    )
    foreach ($p in $possibleMysqlPaths) {
        if (Test-Path $p) { $mysqlExe = $p; break }
    }
}

try {
    & $mysqlExe -u root -e "CREATE DATABASE IF NOT EXISTS badiapadeltour CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
    Write-Host "Database created or already exists." -ForegroundColor Green
} catch {
    Write-Host "Failed to create DB via mysql client. If you use XAMPP, open phpMyAdmin and create DB 'badiapadeltour' manually." -ForegroundColor Yellow
}

if ($CreateDBOnly) { Write-Host "--CreateDBOnly specified, exiting."; exit 0 }

# 2) Composer install
if (Test-Path (Join-Path $projectRoot 'composer.json')) {
    Write-Host "Installing PHP dependencies (composer install)..."
    Exec-Command "cd \"$projectRoot\"; composer install --no-interaction"
} else { Write-Host "composer.json not found, skipping composer install." }

# 3) NPM install and build (optional)
if (Test-Path (Join-Path $projectRoot 'package.json')) {
    Write-Host "Installing Node dependencies (npm install) and building assets (npm run build)..."
    Exec-Command "cd \"$projectRoot\"; npm install"
    Exec-Command "cd \"$projectRoot\"; npm run build"
} else { Write-Host "package.json not found, skipping npm steps." }

# 4) Generate APP_KEY
Write-Host "Generating APP_KEY..."
Exec-Command "cd \"$projectRoot\"; php artisan key:generate"

# 5) Migrate and seed
Write-Host "Running migrations and seeders..."
Exec-Command "cd \"$projectRoot\"; php artisan migrate --force"
Exec-Command "cd \"$projectRoot\"; php artisan db:seed --force"

Write-Host "Setup finished. Default admin credentials (from env or defaults):"
Write-Host "  Email: $(if ($env:ADMIN_EMAIL) { $env:ADMIN_EMAIL } else { 'admin@example.com' })"
Write-Host "  Password: $(if ($env:ADMIN_PASSWORD) { $env:ADMIN_PASSWORD } else { 'password' })"
Write-Host "Run 'php artisan serve' to start the app, or open in XAMPP."
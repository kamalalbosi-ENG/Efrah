# Setup script for Efrah Platform on Windows
# Author: Antigravity AI
# Requires: Windows 10/11 with PowerShell 5+

Write-Host "--- Efrah Platform: Windows Setup ---" -ForegroundColor Cyan

# 1. Check for Administrative Privileges
$currentPrincipal = New-Object Security.Principal.WindowsPrincipal([Security.Principal.WindowsIdentity]::GetCurrent())
if (-not $currentPrincipal.IsInRole([Security.Principal.WindowsBuiltInRole]::Administrator)) {
    Write-Warning "This script may need Administrator privileges to install PHP/Composer."
    Write-Warning "If the installation fails, please run PowerShell as Administrator."
}

# 2. Check and Install PHP
if (Get-Command "php" -ErrorAction SilentlyContinue) {
    $phpVersion = php -v | Select-Object -First 1
    Write-Host "PHP already installed: $phpVersion" -ForegroundColor Green
} else {
    Write-Host "PHP not found. Attempting to install via Winget..." -ForegroundColor Yellow
    if (Get-Command "winget" -ErrorAction SilentlyContinue) {
        winget install --id PHP.PHP --source winget
        Write-Host "PHP installation triggered. You may need to restart PowerShell after it finishes." -ForegroundColor Green
    } else {
        Write-Error "Winget not found. Please download PHP manually from https://windows.php.net/download/"
        exit 1
    }
}

# 3. Check and Install Composer
if (Get-Command "composer" -ErrorAction SilentlyContinue) {
    Write-Host "Composer is already installed." -ForegroundColor Green
} else {
    Write-Host "Composer not found. Downloading installer..." -ForegroundColor Yellow
    $composerUrl = "https://getcomposer.org/installer"
    $composerFile = "$env:TEMP\composer-setup.php"
    Invoke-WebRequest -Uri $composerUrl -OutFile $composerFile
    php $composerFile --install-dir="C:\bin" --filename=composer
    Write-Host "Composer installed to C:\bin. Adding to PATH..." -ForegroundColor Green
    $oldPath = [Environment]::GetEnvironmentVariable("Path", "User")
    if ($oldPath -notlike "*C:\bin*") {
        [Environment]::SetEnvironmentVariable("Path", "$oldPath;C:\bin", "User")
        $env:Path += ";C:\bin"
    }
}

# 4. Project Setup
Write-Host "Configuring project..." -ForegroundColor Cyan

if (-not (Test-Path ".env")) {
    Copy-Item ".env.example" ".env"
    Write-Host "@ Created .env from .env.example" -ForegroundColor DarkGray
}

Write-Host "Running Composer Install..." -ForegroundColor Yellow
composer install

Write-Host "Generating Application Key..." -ForegroundColor Yellow
php artisan key:generate

Write-Host "--- Setup Completed ---" -ForegroundColor Cyan
Write-Host "Run 'php artisan serve' to start the server."
Write-Host "Run 'php scripts/db_export.php' to backup your database."

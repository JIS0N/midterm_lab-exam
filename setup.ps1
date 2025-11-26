# Twitter-Like Application Setup Script

Write-Host "Starting Twitter-Like Application Setup..." -ForegroundColor Green
Write-Host ""

# Check if .env exists
if (-not (Test-Path ".env")) {
    Write-Host "Creating .env file from .env.example..." -ForegroundColor Yellow
    Copy-Item ".env.example" ".env"
    
    Write-Host "Generating application key..." -ForegroundColor Yellow
    php artisan key:generate
}

# Check if database exists (for SQLite)
if (-not (Test-Path "database\database.sqlite")) {
    Write-Host "Creating SQLite database..." -ForegroundColor Yellow
    New-Item "database\database.sqlite" -ItemType File
}

# Check if migrations have been run
Write-Host "Running database migrations..." -ForegroundColor Yellow
php artisan migrate

Write-Host ""
Write-Host "Setup complete!" -ForegroundColor Green
Write-Host ""
Write-Host "To start the application:" -ForegroundColor Cyan
Write-Host "  php artisan serve" -ForegroundColor White
Write-Host ""
Write-Host "Then open your browser to: http://localhost:8000" -ForegroundColor Cyan

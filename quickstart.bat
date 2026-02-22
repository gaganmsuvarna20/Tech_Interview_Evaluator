@echo off
REM Quick Start Script for Technical Interview Evaluator (Windows)

echo.
echo 🚀 Technical Interview Evaluator - Quick Start
echo =============================================
echo.

REM Check PHP
echo ✓ Checking PHP installation...
php -v | findstr /R "^PHP"

REM Check Composer
echo ✓ Checking Composer...
composer --version

REM Install dependencies
echo.
echo 📦 Installing PHP dependencies...
call composer install

REM Setup environment
echo.
echo ⚙️  Setting up environment...
if not exist .env (
    copy .env.example .env
    echo ✓ Created .env file
) else (
    echo ✓ .env file already exists
)

REM Generate app key
echo.
echo 🔑 Generating application key...
php artisan key:generate

REM Run migrations
echo.
echo 📊 Setting up database...
php artisan migrate

REM Seed sample data
echo.
echo 🌱 Loading sample evaluation...
php artisan db:seed --class=SampleEvaluationSeeder

REM Clear caches
echo.
echo 🧹 Clearing caches...
php artisan cache:clear
php artisan config:cache

echo.
echo ✅ Setup complete!
echo.
echo 📝 Next steps:
echo 1. Edit .env and add your OPENAI_API_KEY
echo 2. Start the server: php artisan serve
echo 3. Open http://localhost:8000 in your browser
echo.
echo 🎯 Quick test:
echo Visit http://localhost:8000/evaluation to see sample results
echo.
pause

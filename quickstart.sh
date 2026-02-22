#!/bin/bash
# Quick Start Script for Technical Interview Evaluator

echo "🚀 Technical Interview Evaluator - Quick Start"
echo "=============================================="

# Check PHP
echo "✓ Checking PHP installation..."
php -v | head -n 1

# Check Composer
echo "✓ Checking Composer..."
composer --version

# Install dependencies
echo "📦 Installing PHP dependencies..."
composer install

# Setup environment
echo "⚙️  Setting up environment..."
if [ ! -f .env ]; then
    cp .env.example .env
    echo "✓ Created .env file"
else
    echo "✓ .env file already exists"
fi

# Generate app key
echo "🔑 Generating application key..."
php artisan key:generate

# Run migrations
echo "📊 Setting up database..."
php artisan migrate

# Seed sample data
echo "🌱 Loading sample evaluation..."
php artisan db:seed --class=SampleEvaluationSeeder

# Clear caches
echo "🧹 Clearing caches..."
php artisan cache:clear
php artisan config:cache

echo ""
echo "✅ Setup complete!"
echo ""
echo "📝 Next steps:"
echo "1. Edit .env and add your OPENAI_API_KEY"
echo "2. Start the server: php artisan serve"
echo "3. Open http://localhost:8000 in your browser"
echo ""
echo "🎯 Quick test:"
echo "Visit http://localhost:8000/evaluation to see sample results"
echo ""

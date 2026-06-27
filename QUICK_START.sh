#!/bin/bash
# QUICK START - Sistem Tracking Ekspedisi
# Run this after downloading the project

echo "╔════════════════════════════════════════════════════════════════╗"
echo "║     🚀 SETUP SISTEM TRACKING EKSPEDISI MEDAN-PANGGURURAN     ║"
echo "╚════════════════════════════════════════════════════════════════╝"
echo ""

echo "📦 Step 1: Install Dependencies"
echo "Running: composer install"
composer install
echo "✅ Dependencies installed"
echo ""

echo "🔄 Step 2: Generate Application Key"
echo "Running: php artisan key:generate"
php artisan key:generate
echo "✅ Key generated"
echo ""

echo "💾 Step 3: Run Database Migrations"
echo "Running: php artisan migrate"
php artisan migrate
echo "✅ Migrations completed"
echo ""

echo "👤 Step 4: Create Users"
echo "⚠️  Running: php artisan tinker"
echo ""
echo "Copy & paste these commands in tinker console:"
echo ""
echo "=== ADMIN USER ==="
echo '$admin = new App\Models\User();'
echo '$admin->name = "Admin Ekspedisi";'
echo '$admin->email = "admin@exptrack.local";'
echo '$admin->password = bcrypt("admin123");'
echo '$admin->role = "admin";'
echo '$admin->no_telepon = "0812xxxxxxxx";'
echo '$admin->alamat = "Medan";'
echo '$admin->save();'
echo ""
echo "=== KEPALA GUDANG USER ==="
echo '$gudang = new App\Models\User();'
echo '$gudang->name = "Kepala Gudang";'
echo '$gudang->email = "gudang@exptrack.local";'
echo '$gudang->password = bcrypt("gudang123");'
echo '$gudang->role = "kepala_gudang";'
echo '$gudang->no_telepon = "0813xxxxxxxx";'
echo '$gudang->alamat = "Gudang Medan";'
echo '$gudang->save();'
echo ""
echo "exit"
echo ""

read -p "Press ENTER after running above commands..."
echo ""

echo "🌐 Step 5: Start Development Server"
echo "Running: php artisan serve"
echo ""
echo "✅ Server is running at: http://localhost:8000"
echo ""
echo "═══════════════════════════════════════════════════════════════"
echo "📝 CREDENTIALS:"
echo "═══════════════════════════════════════════════════════════════"
echo ""
echo "ADMIN:"
echo "  Email: admin@exptrack.local"
echo "  Password: admin123"
echo ""
echo "KEPALA GUDANG:"
echo "  Email: gudang@exptrack.local"
echo "  Password: gudang123"
echo ""
echo "═══════════════════════════════════════════════════════════════"
echo "🔗 AKSES APLIKASI:"
echo "═══════════════════════════════════════════════════════════════"
echo ""
echo "🏠 Landing Page: http://localhost:8000"
echo "📊 Dashboard: http://localhost:8000/dashboard"
echo "📋 Pengiriman: http://localhost:8000/shipments"
echo "📝 Input Pengiriman: http://localhost:8000/shipments/create"
echo "🔍 Cari Pengiriman: http://localhost:8000/shipments-search"
echo "💰 Laporan (Admin): http://localhost:8000/revenue"
echo "🚚 Public Tracking: http://localhost:8000/tracking/{kodeResi}"
echo ""
echo "═══════════════════════════════════════════════════════════════"
echo ""
echo "✨ Setup Complete! Nikmati tracking ekspedisi Anda!"
echo ""

php artisan serve

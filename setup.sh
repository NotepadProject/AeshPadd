#!/bin/bash

# ============================================================
# SereneNotepad — Full Setup Script
# ============================================================
# Run this script in the folder WHERE you want the project.
# It will create a "mynotepad" directory and set everything up.
# ============================================================

set -e

RED='\033[0;31m'
GREEN='\033[0;32m'
BLUE='\033[0;34m'
YELLOW='\033[1;33m'
NC='\033[0m'

echo -e "${BLUE}"
echo "  ███████╗███████╗██████╗ ███████╗███╗   ██╗███████╗"
echo "  ██╔════╝██╔════╝██╔══██╗██╔════╝████╗  ██║██╔════╝"
echo "  ███████╗█████╗  ██████╔╝█████╗  ██╔██╗ ██║█████╗  "
echo "  ╚════██║██╔══╝  ██╔══██╗██╔══╝  ██║╚██╗██║██╔══╝  "
echo "  ███████║███████╗██║  ██║███████╗██║ ╚████║███████╗"
echo "  ╚══════╝╚══════╝╚═╝  ╚═╝╚══════╝╚═╝  ╚═══╝╚══════╝"
echo -e "${NC}"
echo -e "${GREEN}  SereneNotepad — Futuristic Laravel Notepad App${NC}"
echo -e "  Setting up your project...\n"

# Check requirements
echo -e "${YELLOW}[1/7] Checking requirements...${NC}"
command -v php >/dev/null 2>&1 || { echo -e "${RED}PHP is required but not installed.${NC}"; exit 1; }
command -v composer >/dev/null 2>&1 || { echo -e "${RED}Composer is required but not installed.${NC}"; exit 1; }
command -v node >/dev/null 2>&1 || { echo -e "${RED}Node.js is required but not installed.${NC}"; exit 1; }
command -v npm >/dev/null 2>&1 || { echo -e "${RED}npm is required but not installed.${NC}"; exit 1; }
echo -e "  ${GREEN}✓ PHP, Composer, Node.js, npm found${NC}"

# Create Laravel project
echo -e "\n${YELLOW}[2/7] Creating Laravel 12 project (this may take a minute)...${NC}"
composer create-project laravel/laravel mynotepad --prefer-dist
cd mynotepad
echo -e "  ${GREEN}✓ Laravel project created${NC}"

# Copy all custom source files
echo -e "\n${YELLOW}[3/7] Installing SereneNotepad custom files...${NC}"

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
SOURCE_DIR="$SCRIPT_DIR/mynotepad-src"

# ── Routes ────────────────────────────────────────────────────
cp "$SOURCE_DIR/routes/web.php" routes/web.php

# ── Models ────────────────────────────────────────────────────
cp "$SOURCE_DIR/app/Models/User.php"   app/Models/User.php
cp "$SOURCE_DIR/app/Models/Note.php"   app/Models/Note.php
cp "$SOURCE_DIR/app/Models/Folder.php" app/Models/Folder.php

# ── Controllers ───────────────────────────────────────────────
mkdir -p app/Http/Controllers/Auth
cp "$SOURCE_DIR/app/Http/Controllers/NoteController.php"        app/Http/Controllers/NoteController.php
cp "$SOURCE_DIR/app/Http/Controllers/FolderController.php"      app/Http/Controllers/FolderController.php
cp "$SOURCE_DIR/app/Http/Controllers/AdminController.php"       app/Http/Controllers/AdminController.php
cp "$SOURCE_DIR/app/Http/Controllers/Auth/LoginController.php"  app/Http/Controllers/Auth/LoginController.php
cp "$SOURCE_DIR/app/Http/Controllers/Auth/RegisterController.php" app/Http/Controllers/Auth/RegisterController.php

# ── Providers ─────────────────────────────────────────────────
cp "$SOURCE_DIR/app/Providers/AppServiceProvider.php" app/Providers/AppServiceProvider.php

# ── Middleware ────────────────────────────────────────────────
cp "$SOURCE_DIR/app/Http/Middleware/Authenticate.php"          app/Http/Middleware/Authenticate.php
cp "$SOURCE_DIR/app/Http/Middleware/RedirectIfAuthenticated.php" app/Http/Middleware/RedirectIfAuthenticated.php

# ── Migrations ────────────────────────────────────────────────
cp "$SOURCE_DIR/database/migrations/"* database/migrations/

# ── Seeders ───────────────────────────────────────────────────
cp "$SOURCE_DIR/database/seeders/DatabaseSeeder.php" database/seeders/DatabaseSeeder.php

# ── Views ─────────────────────────────────────────────────────
mkdir -p resources/views/{layouts,components,auth,notes,folders,admin}
cp "$SOURCE_DIR/resources/views/layouts/app.blade.php"   resources/views/layouts/app.blade.php
cp "$SOURCE_DIR/resources/views/layouts/guest.blade.php" resources/views/layouts/guest.blade.php
cp "$SOURCE_DIR/resources/views/components/app-layout.blade.php"   resources/views/components/app-layout.blade.php
cp "$SOURCE_DIR/resources/views/components/guest-layout.blade.php" resources/views/components/guest-layout.blade.php
cp "$SOURCE_DIR/resources/views/auth/login.blade.php"    resources/views/auth/login.blade.php
cp "$SOURCE_DIR/resources/views/auth/register.blade.php" resources/views/auth/register.blade.php
cp "$SOURCE_DIR/resources/views/notes/allnotes.blade.php"  resources/views/notes/allnotes.blade.php
cp "$SOURCE_DIR/resources/views/notes/show.blade.php"      resources/views/notes/show.blade.php
cp "$SOURCE_DIR/resources/views/notes/create.blade.php"    resources/views/notes/create.blade.php
cp "$SOURCE_DIR/resources/views/notes/pinned.blade.php"    resources/views/notes/pinned.blade.php
cp "$SOURCE_DIR/resources/views/notes/favorites.blade.php" resources/views/notes/favorites.blade.php
cp "$SOURCE_DIR/resources/views/notes/archive.blade.php"   resources/views/notes/archive.blade.php
cp "$SOURCE_DIR/resources/views/notes/trash.blade.php"     resources/views/notes/trash.blade.php
cp "$SOURCE_DIR/resources/views/notes/search.blade.php"    resources/views/notes/search.blade.php
cp "$SOURCE_DIR/resources/views/notes/_editor.blade.php"   resources/views/notes/_editor.blade.php
cp "$SOURCE_DIR/resources/views/folders/create.blade.php"  resources/views/folders/create.blade.php
cp "$SOURCE_DIR/resources/views/folders/show.blade.php"    resources/views/folders/show.blade.php
cp "$SOURCE_DIR/resources/views/admin/dashboard.blade.php" resources/views/admin/dashboard.blade.php

# ── CSS & JS ──────────────────────────────────────────────────
cp "$SOURCE_DIR/resources/css/app.css" resources/css/app.css
cp "$SOURCE_DIR/resources/js/app.js"   resources/js/app.js
cp "$SOURCE_DIR/resources/js/bootstrap.js" resources/js/bootstrap.js

# ── Frontend config ───────────────────────────────────────────
cp "$SOURCE_DIR/tailwind.config.js" tailwind.config.js
cp "$SOURCE_DIR/vite.config.js"     vite.config.js
cp "$SOURCE_DIR/postcss.config.js"  postcss.config.js
cp "$SOURCE_DIR/package.json"       package.json

echo -e "  ${GREEN}✓ All custom files installed${NC}"

# Configure .env
echo -e "\n${YELLOW}[4/7] Configuring environment...${NC}"
cp .env.example .env
sed -i 's/DB_CONNECTION=.*/DB_CONNECTION=sqlite/' .env
sed -i '/^DB_HOST/d; /^DB_PORT/d; /^DB_DATABASE=/d; /^DB_USERNAME/d; /^DB_PASSWORD/d' .env
echo "SESSION_DRIVER=file" >> .env
touch database/database.sqlite
php artisan key:generate
echo -e "  ${GREEN}✓ Environment configured, app key generated${NC}"

# Install npm and build
echo -e "\n${YELLOW}[5/7] Installing frontend dependencies & building assets...${NC}"
npm install
npm run build
echo -e "  ${GREEN}✓ Frontend assets built${NC}"

# Run migrations
echo -e "\n${YELLOW}[6/7] Running database migrations...${NC}"
php artisan migrate --force
echo -e "  ${GREEN}✓ Database migrated${NC}"

# Seed database
echo -e "\n${YELLOW}[7/7] Seeding demo data...${NC}"
php artisan db:seed --force
echo -e "  ${GREEN}✓ Demo data seeded${NC}"

# Final instructions
echo -e "\n${GREEN}╔════════════════════════════════════════════════╗${NC}"
echo -e "${GREEN}║      ✅  SereneNotepad is ready!               ║${NC}"
echo -e "${GREEN}╠════════════════════════════════════════════════╣${NC}"
echo -e "${GREEN}║  Start dev server:  php artisan serve          ║${NC}"
echo -e "${GREEN}║  Then visit:        http://localhost:8000       ║${NC}"
echo -e "${GREEN}╠════════════════════════════════════════════════╣${NC}"
echo -e "${GREEN}║  DEMO ACCOUNTS:                                ║${NC}"
echo -e "${GREEN}║  Admin → admin@serene.com  / admin123          ║${NC}"
echo -e "${GREEN}║  Demo  → demo@serene.com   / demo123           ║${NC}"
echo -e "${GREEN}║  Admin panel → http://localhost:8000/admin      ║${NC}"
echo -e "${GREEN}╚════════════════════════════════════════════════╝${NC}"

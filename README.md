# SereneNotepad - Futuristic Laravel Notepad App pepeek

A premium, elegant note-taking application built with **Laravel 12 + Blade + TailwindCSS**.  
Inspired by Notion, Craft, Reflect, and Apple-style interfaces.

---

## ✨ Features

| Feature | Details |
|---|---|
| 🔐 Authentication | Login, Register, Logout, Remember Me |
| 📝 Full CRUD | Create, Edit, Delete notes |
| 📌 Pin Notes | Pin important notes to the top |
| ⭐ Favorites | Star notes you love |
| 🗂️ Folders | Organize notes in custom folders with emoji |
| 🗃️ Archive | Archive notes out of your main view |
| 🗑️ Trash | Soft delete → Restore → Permanent delete |
| 🔍 Search | Full-text search across all your notes |
| 👤 Admin Panel | User management dashboard at `/admin` |
| 🎨 Futuristic UI | Monochrome, Apple-inspired, premium design |
| 🔔 SweetAlert2 | Elegant popup notifications |
| 💾 Auto-save UI | Debounced auto-save indicator |

---

## 🚀 Quick Setup (Recommended)

### Prerequisites
- PHP 8.2+
- Composer
- Node.js 18+ & npm
- SQLite (built into PHP) or MySQL

### Step-by-step

```bash
# 1. Clone or extract the project
cd your-projects-folder

# 2. Install PHP dependencies
composer install

# 3. Configure environment
cp .env.example .env
php artisan key:generate

# 4. Set up SQLite database
touch database/database.sqlite

# 5. Run migrations
php artisan migrate

# 6. Seed demo accounts & sample notes
php artisan db:seed

# 7. Install frontend dependencies
npm install

# 8. Build assets (choose one)
npm run build      # Production build
# OR
npm run dev        # Development with hot-reload

# 9. Start the server
php artisan serve
```

Then open **http://localhost:8000** in your browser.

---

## 🔑 Demo Accounts

| Role | Email | Password |
|---|---|---|
| **Admin** | admin@serene.com | admin123 |
| **Demo User** | demo@serene.com | demo123 |

- **Admin panel:** http://localhost:8000/admin
- After login you'll land on: http://localhost:8000/all-notes

---

## 📁 Project Structure

```
mynotepad/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   ├── LoginController.php       # Login / Logout
│   │   │   │   └── RegisterController.php    # Registration
│   │   │   ├── NoteController.php            # Full note CRUD + toggles
│   │   │   ├── FolderController.php          # Folder management
│   │   │   └── AdminController.php           # Admin dashboard
│   │   └── Middleware/
│   │       ├── Authenticate.php
│   │       └── RedirectIfAuthenticated.php
│   ├── Models/
│   │   ├── User.php                          # hasMany notes, folders
│   │   ├── Note.php                          # belongsTo user, folder | SoftDeletes
│   │   └── Folder.php                        # belongsTo user, hasMany notes
│   └── Providers/
│       └── AppServiceProvider.php
│
├── database/
│   ├── migrations/
│   │   ├── ..._create_users_table.php
│   │   ├── ..._create_folders_table.php      # Must run BEFORE notes
│   │   └── ..._create_notes_table.php
│   └── seeders/
│       └── DatabaseSeeder.php                # Admin + Demo accounts + sample notes
│
├── resources/
│   ├── css/app.css                           # TailwindCSS + custom components
│   ├── js/app.js
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php                 # ★ MAIN LAYOUT with sidebar
│       │   └── guest.blade.php               # Auth pages layout
│       ├── components/
│       │   ├── app-layout.blade.php          # x-app-layout component
│       │   └── guest-layout.blade.php        # x-guest-layout component
│       ├── auth/
│       │   ├── login.blade.php
│       │   └── register.blade.php
│       ├── notes/
│       │   ├── allnotes.blade.php            # /all-notes
│       │   ├── show.blade.php                # /notes/{id}
│       │   ├── create.blade.php              # /notes/create
│       │   ├── pinned.blade.php              # /pinned
│       │   ├── favorites.blade.php           # /favorites
│       │   ├── archive.blade.php             # /archive
│       │   ├── trash.blade.php               # /trash
│       │   ├── search.blade.php              # /search
│       │   └── _editor.blade.php             # Reusable note editor partial
│       ├── folders/
│       │   ├── create.blade.php              # /folders/create
│       │   └── show.blade.php                # /folders/{id}
│       └── admin/
│           └── dashboard.blade.php           # /admin
│
├── routes/
│   └── web.php                               # All application routes
│
├── tailwind.config.js
├── vite.config.js
├── package.json
└── .env
```

---

## 🗺️ Routes Reference

| Method | URI | Name | Description |
|---|---|---|---|
| GET | `/` | — | Redirect (login or dashboard) |
| GET | `/login` | `login` | Login page |
| POST | `/login` | — | Authenticate |
| GET | `/register` | `register` | Register page |
| POST | `/register` | — | Create account |
| POST | `/logout` | `logout` | Logout |
| GET | `/all-notes` | `notes.all` | All notes |
| GET | `/pinned` | `notes.pinned` | Pinned notes |
| GET | `/favorites` | `notes.favorites` | Favorite notes |
| GET | `/archive` | `notes.archive` | Archived notes |
| GET | `/trash` | `notes.trash` | Trashed notes |
| GET | `/search` | `notes.search` | Search notes |
| GET | `/notes/create` | `notes.create` | New note form |
| POST | `/notes` | `notes.store` | Save new note |
| GET | `/notes/{note}` | `notes.show` | View/edit note |
| PUT | `/notes/{note}` | `notes.update` | Update note |
| DELETE | `/notes/{note}` | `notes.destroy` | Soft delete (trash) |
| PATCH | `/notes/{id}/restore` | `notes.restore` | Restore from trash |
| DELETE | `/notes/{id}/force-delete` | `notes.force-delete` | Permanent delete |
| DELETE | `/trash/empty` | `notes.empty-trash` | Empty all trash |
| PATCH | `/notes/{note}/pin` | `notes.toggle-pin` | Toggle pin |
| PATCH | `/notes/{note}/favorite` | `notes.toggle-favorite` | Toggle favorite |
| PATCH | `/notes/{note}/archive` | `notes.toggle-archive` | Toggle archive |
| GET | `/folders/create` | `folders.create` | New folder form |
| POST | `/folders` | `folders.store` | Create folder |
| GET | `/folders/{folder}` | `folders.show` | View folder |
| DELETE | `/folders/{folder}` | `folders.destroy` | Delete folder |
| GET | `/admin` | `admin.dashboard` | Admin dashboard |

---

## 🎨 Design System

### Color Palette (Monochrome)
```
ink-50   →  #f8f8f8  (lightest background)
ink-100  →  #f0f0f0  (card backgrounds)
ink-200  →  #e4e4e4  (borders)
ink-300  →  #d1d1d1  (subtle text)
ink-400  →  #b4b4b4  (placeholder, muted)
ink-500  →  #8a8a8a  (secondary text)
ink-600  →  #636363  (body text)
ink-700  →  #444444  (hover states)
ink-800  →  #2a2a2a  (dark elements)
ink-900  →  #1a1a1a  (primary, headings)
ink-950  →  #0d0d0d  (near black)
```

### CSS Component Classes
```css
.sidebar-link      /* Nav link with active state */
.btn-primary       /* Dark primary button */
.btn-secondary     /* Light secondary button */
.btn-ghost         /* Text-only ghost button */
.note-card         /* Note preview card */
.input-field       /* Form input field */
.grid-bg           /* Subtle grid paper background */
```

---

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 12 (PHP 8.2+) |
| Templating | Blade (.blade.php) |
| Styling | TailwindCSS 3.4 |
| Build Tool | Vite 5 |
| Database | SQLite (default) or MySQL |
| Auth | Custom (Laravel session-based) |
| Notifications | SweetAlert2 (CDN) |
| Soft Deletes | Laravel SoftDeletes trait |

---

## ⚙️ Using MySQL Instead of SQLite

Edit `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mynotepad
DB_USERNAME=root
DB_PASSWORD=your_password
```

Then run:
```bash
php artisan migrate
php artisan db:seed
```

---

## 🐛 Troubleshooting

**White screen / 500 error:**
```bash
php artisan config:clear
php artisan view:clear
php artisan cache:clear
```

**Assets not loading:**
```bash
npm run build
# or for dev:
npm run dev
```

**Permission errors:**
```bash
chmod -R 775 storage bootstrap/cache
```

**Session errors:**
Make sure `SESSION_DRIVER=file` in `.env` and `storage/framework/sessions/` is writable.

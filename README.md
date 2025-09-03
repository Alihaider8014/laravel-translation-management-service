# Laravel Translation Management Service

## Overview
This is a **Translation Management Service** built with Laravel as part of a coding test.  
It manages translations across multiple locales (`en`, `fr`, `es`, …) with support for tags like `mobile`, `desktop`, and `web`.  

The service is **API-driven** and provides:
- CRUD APIs for translations.
- Ability to search translations by locale, key, tags, or value.
- JSON export endpoint for frontend frameworks like **Vue.js**.
- Support for scalability with **100k+ translations**.

---

## Features
- CRUD for translations
- Search by key, content, tag, locale
- JSON export endpoint (key => value) suitable for frontend use
- Cache + invalidation for export endpoint
- Batch generator for 100k+ translations
- Docker dev environment
- Tests included (feature + unit)

---

## Tech Stack
- **Framework:** Laravel 10 (PHP 8+)  
- **Database:** MySQL  
- **Authentication:** Laravel Sanctum (token-based)  
- **Testing:** PHPUnit  
- **Containerization:** Docker  
- **Cache/Queue:** `Cache::remember` on export + `Cache::forget` on store/update gives consistent and fast JSON responses.  

---

## Setup (local)
1. Clone repo
2. Copy `.env.example` -> `.env` and set DB details.
3. Install deps:
   ```bash
   docker-compose up -d
   docker-compose exec app composer install
   docker-compose exec app php artisan migrate

---

## Project Structure

### **Model**
- `App\Models\Translation`
  - `id`
  - `locale` (string, e.g., `en`)
  - `key` (unique identifier for translation, e.g., `welcome_message`)
  - `value` (translated text)
  - `tags` (JSON array: `["mobile", "web"]`)

### **Migration**
Creates `translations` table with indexes for `locale`, `key`, and `tags`.

### **Controller**
- `App\Http\Controllers\TranslationController`
  - `index()` → List & search translations  
  - `store()` → Create new translation  
  - `update()` → Update translation  
  - `destroy()` → Delete translation  
  - `export()` → Export translations as JSON  

### **Request**
- `App\Http\Requests\StoreTranslationRequest`  
  - Handles validation for translation creation & updates.
- `App\Http\Requests\UpdateTranslationRequest`  
  - Handles validation for translation creation & updates.

### **Command**
- `php artisan translations:generate 100000 --batch=2000`  
  - Populates the database with **100k+ translations** for scalability testing.

### **Factory & Seeder**
- `TranslationFactory` generates fake translations.  
- `TranslationSeeder` seeds bulk translations for testing.

---

## 🌐 API Routes
Defined in `routes/api.php`:

```php
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/translations', [TranslationController::class, 'index']);
    Route::post('/translations', [TranslationController::class, 'store']);
    Route::get('/translations/{translation}', [TranslationController::class, 'show']);
    Route::put('/translations/{translation}', [TranslationController::class, 'update']);
    Route::get('/export/{locale}', [TranslationController::class, 'export']); // returns JSON map key => value
});
# Project Flow (Auth, Routes, DB)

This document explains the current request → auth → controller → view flow, the route structure, and the database/table setup for both **default users** and **admins**.

---

## 1) Routes & Middleware (HTTP entrypoints)

All browser routes are in:
- `routes/web.php`

### Admin login routes (guest only)
```php
Route::middleware('guest:admin')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'showLogin'])
        ->name('admin.login');

    Route::post('/admin/login', [AuthController::class, 'login'])
        ->name('admin.login.submit');
});
```
**Flow:**
- If the request is for `/admin/login` and the admin is **not authenticated** under guard `admin`, it renders the login page / processes login.
- If the admin *is already logged in*, `guest:admin` blocks these routes.

### Admin protected routes (authenticated only)
```php
Route::middleware('auth:admin')->group(function () {
    Route::get('/admin/dashboard', [AuthController::class, 'dashboard'])
        ->name('admin.dashboard');

    Route::post('/admin/logout', [AuthController::class, 'logout'])
        ->name('admin.logout');
});
```
**Flow:**
- `/admin/dashboard` and `/admin/logout` require an authenticated admin under guard `admin`.
- Without auth, Laravel middleware redirects/denies based on guard configuration.

### Public route
```php
Route::get('/', function () {
    return view('welcome');
});
```

---

## 2) Auth configuration (guards + providers)

Auth configuration is in:
- `config/auth.php`

### Guards
```php
'guards' => [
  'web' => ['driver' => 'session', 'provider' => 'users'],
  'admin' => ['driver' => 'session', 'provider' => 'admins'],
],
```
So:
- Normal user auth uses guard `web`.
- Admin auth uses guard `admin`.

### Providers
```php
'providers' => [
  'users' => ['driver' => 'eloquent', 'model' => App\Models\User::class],
  'admins' => ['driver' => 'eloquent', 'model' => App\Models\Admin::class],
],
```
So admin authentication reads admin records from `admins` table via `App\Models\Admin`.

---

## 3) Admin auth controller (controller flow)

Admin auth controller:
- `app/Http/Controllers/Admin/AuthController.php`

### 3.1 showLogin()
```php
public function showLogin()
{
    return view('admin.auth.login');
}
```
**Flow:** GET `/admin/login` → middleware `guest:admin` → render `resources/views/admin/auth/login.blade.php`.

### 3.2 login(Request $request)
```php
$credentials = $request->validate([
    'email'    => ['required', 'email'],
    'password' => ['required'],
]);

if (Auth::guard('admin')->attempt($credentials)) {
    $request->session()->regenerate();
    return redirect()->route('admin.dashboard');
}

return back()
  ->withErrors(['email' => 'Invalid email or password.'])
  ->onlyInput('email');
```
**Flow:** POST `/admin/login` → validate → `Auth::guard('admin')->attempt()`:
- Laravel fetches an admin by email using the `admins` provider (`App\Models\Admin`).
- It verifies the password against the stored hashed password.
- On success: session is regenerated (prevents session fixation), redirect to dashboard.
- On failure: form is returned with error.

### 3.3 dashboard()
```php
return view('admin.dashboard');
```
**Flow:** GET `/admin/dashboard` → middleware `auth:admin` → render `resources/views/admin/dashboard.blade.php`.

### 3.4 logout(Request $request)
```php
Auth::guard('admin')->logout();

$request->session()->invalidate();
$request->session()->regenerateToken();

return redirect()->route('admin.login');
```
**Flow:** POST `/admin/logout` → logout admin guard → invalidate session → refresh CSRF token → redirect to login.

---

## 4) Admin model

Admin model:
- `app/Models/Admin.php`

Key points:
- Extends `Illuminate\Foundation\Auth\User` (Authenticatable).
- Fillable: `name`, `email`, `password`.
- Hidden: `password`, `remember_token`.

This is what the `admins` auth provider uses.

---

## 5) Database/table structure

### Users tables (default user auth)
Migration:
- `database/migrations/0001_01_01_000000_create_users_table.php`

Creates:
- `users`
- `password_reset_tokens`
- `sessions`

These support standard Laravel “web” guard functionality.

### Admins table
Migration:
- `database/migrations/2026_06_28_081712_create_admins_table.php`

Creates `admins`:
- `id`
- `name`
- `email` (unique)
- `password`
- `remember_token`
- `timestamps`

---

## 6) Seed data (how to get an admin account)

Seeders:
- `database/seeders/AdminSeeder.php`
- `database/seeders/DatabaseSeeder.php`

### DatabaseSeeder
```php
$this->call([
    AdminSeeder::class,
]);
```
So admins are always seeded.

### AdminSeeder
```php
Admin::updateOrCreate(
  ['email' => 'admin@gmail.com'],
  [
    'name' => 'Super Admin',
    'password' => Hash::make('password'),
  ]
);
```
So you can log in with:
- email: `admin@gmail.com`
- password: `password`

---

## 7) Full end-to-end flow summary

### Admin Login
1. Browser → `GET /admin/login`
2. Route middleware `guest:admin` ensures admin is logged out
3. `AuthController@showLogin()` renders login view
4. Browser → `POST /admin/login` with email/password
5. `AuthController@login()` validates inputs
6. `Auth::guard('admin')->attempt($credentials)` checks `admins` table via `App\Models\Admin`
7. On success: session regenerated → redirect to `/admin/dashboard`

### Admin Dashboard
1. Browser → `GET /admin/dashboard`
2. Middleware `auth:admin` ensures admin is logged in
3. `AuthController@dashboard()` renders `admin.dashboard` view

### Admin Logout
1. Browser → `POST /admin/logout`
2. `AuthController@logout()` logs out guard `admin`
3. Session invalidated + CSRF token regenerated
4. Redirect to `/admin/login`

---

## 8) How to run migrations + seed

Typical workflow:
- `php artisan migrate`
- `php artisan db:seed`

After seeding, use the seeded credentials from section 6.

---

## 9) Notes about “default users”

This project has `users`, `password_reset_tokens`, and session tables configured in the standard way.

However, based on current `routes/web.php`, the only explicit auth routes implemented are **admin** routes:
- `/admin/login`
- `/admin/dashboard`
- `/admin/logout`

The user auth (`web` guard) may exist in the framework defaults or additional routes/controllers not shown in `routes/web.php`.

